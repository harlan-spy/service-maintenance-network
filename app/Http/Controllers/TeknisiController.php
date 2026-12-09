<?php

namespace App\Http\Controllers;

use App\Models\Teknisi;
use App\Models\Perbaikan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TeknisiController extends Controller
{
    /**
     * Daftar semua teknisi (Admin)
     */
    public function index()
    {
        $teknisis = Teknisi::withCount([
            'perbaikans as laporan_aktif_count' => function ($query) {
                $query->where('status', 'Diproses');
            }
        ])
            ->latest()
            ->paginate(6);

        $totalTeknisi = Teknisi::count();

        $teknisiTersedia = Teknisi::where('status', 'Tersedia')
            ->count();

        $teknisiSibuk = Teknisi::where('status', 'Sibuk')
            ->count();

        return view('admin.teknisi', compact(
            'teknisis',
            'totalTeknisi',
            'teknisiTersedia',
            'teknisiSibuk'
        ));
    }

    /**
     * Menyimpan teknisi baru (Admin)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'spesialisasi' => 'nullable|string|max:255',
        ]);

        Teknisi::create([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'spesialisasi' => $request->spesialisasi,
            'status' => 'Tersedia',
        ]);

        return back()->with(
            'success',
            'Data teknisi berhasil ditambahkan.'
        );
    }

    /**
     * Detail teknisi (Admin)
     */
    public function show(int $id)
    {
        $teknisi = Teknisi::with('perbaikans.laporan.user')
            ->findOrFail($id);

        return view(
            'admin.teknisi.detail',
            compact('teknisi')
        );
    }

    /**
     * Update data teknisi (Admin)
     */
    public function update(Request $request, int $id)
    {
        $teknisi = Teknisi::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'spesialisasi' => 'nullable|string|max:255',
            'status' => 'required|in:Tersedia,Sibuk',
        ]);

        $teknisi->update([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'spesialisasi' => $request->spesialisasi,
            'status' => $request->status,
        ]);

        return back()->with(
            'success',
            'Data teknisi berhasil diperbarui.'
        );
    }

    /**
     * Hapus teknisi (Admin)
     */
    public function destroy(int $id)
    {
        $teknisi = Teknisi::findOrFail($id);

        $teknisi->delete();

        return back()->with(
            'success',
            'Data teknisi berhasil dihapus.'
        );
    }

    /**
     * Dashboard Teknisi
     */
    public function dashboard()
    {
        $user = Auth::user();

        $teknisi = Teknisi::where('user_id', $user->id)
            ->firstOrFail();

        $perbaikans = Perbaikan::with('laporan.user')
            ->where('teknisi_id', $teknisi->id)
            ->latest()
            ->get();

        $totalTugas = $perbaikans->count();

        $menunggu = $perbaikans
            ->where('status', 'Menunggu')
            ->count();

        $dikerjakan = $perbaikans
        ->whereIn('status', ['Menunggu', 'Diproses'])
        ->count();

        $selesai = $perbaikans
            ->where('status', 'Selesai')
            ->count();

        $tugasTerbaru = $perbaikans->take(5);

        return view(
            'teknisi.index',
            compact(
                'teknisi',
                'perbaikans',
                'totalTugas',
                'menunggu',
                'dikerjakan',
                'selesai',
                'tugasTerbaru'
            )
        );
    }

    /**
     * Daftar tugas teknisi
     */
    public function tugas()
    {
        $user = Auth::user();

        $teknisi = Teknisi::where('user_id', $user->id)
            ->firstOrFail();

        $perbaikans = Perbaikan::with('laporan.user')
            ->where('teknisi_id', $teknisi->id)
            ->latest()
            ->get();

        return view('teknisi.tugas', compact(
            'teknisi',
            'perbaikans'
        ));
    }

    /**
     * Mulai mengerjakan satu tugas yang menunggu
     */
    public function mulaiTugas(int $id)
    {
        $user = Auth::user();

        $teknisi = Teknisi::where('user_id', $user->id)
            ->firstOrFail();

        $berhasil = DB::transaction(function () use ($id, $teknisi) {

            // Kunci data teknisi agar tidak memulai dua tugas bersamaan.
            $teknisi = Teknisi::where('id', $teknisi->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Ambil tugas milik teknisi yang sedang login.
            $perbaikan = Perbaikan::where('id', $id)
                ->where('teknisi_id', $teknisi->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Tugas harus berstatus Menunggu.
            if ($perbaikan->status !== 'Menunggu') {
                return false;
            }

            // Cek apakah teknisi masih punya tugas Diproses.
            $masihMengerjakan = Perbaikan::where(
                'teknisi_id',
                $teknisi->id
            )
                ->where('status', 'Diproses')
                ->exists();

            if ($masihMengerjakan) {
                return false;
            }

            // Mulai tugas yang dipilih.
            $perbaikan->update([
                'status' => 'Diproses',
                'tanggal_mulai' => now(),
            ]);

            // Update status laporan.
            $perbaikan->laporan->update([
                'status' => 'Diproses',
            ]);

            // Teknisi menjadi sibuk.
            $teknisi->update([
                'status' => 'Sibuk',
            ]);

            return true;
        });

        if (!$berhasil) {
            return back()->with(
                'error',
                'Tidak bisa memulai tugas. Selesaikan tugas yang sedang diproses terlebih dahulu.'
            );
        }

        return redirect()
            ->route('teknisi.tugas')
            ->with('success', 'Tugas berhasil dimulai.');
    }

    /**
     * Halaman akun teknisi
     */
    public function akun()
    {
        $user = Auth::user();

        $teknisi = Teknisi::where('user_id', $user->id)
            ->firstOrFail();

        return view('teknisi.akun', compact('teknisi'));
    }

    /**
     * Riwayat tugas selesai
     */
    public function riwayat()
    {
        $user = Auth::user();

        $teknisi = Teknisi::where('user_id', $user->id)
            ->firstOrFail();

        $perbaikans = Perbaikan::with('laporan.user')
            ->where('teknisi_id', $teknisi->id)
            ->where('status', 'Selesai')
            ->latest()
            ->get();

        return view('teknisi.riwayat', compact(
            'teknisi',
            'perbaikans'
        ));
    }

    /**
     * Menyelesaikan tugas yang sedang diproses
     */
    public function selesaikanTugas(int $id)
    {
        $user = Auth::user();

        $teknisi = Teknisi::where('user_id', $user->id)
            ->firstOrFail();

        DB::transaction(function () use ($id, $teknisi) {

            $teknisi = Teknisi::where('id', $teknisi->id)
                ->lockForUpdate()
                ->firstOrFail();

            $perbaikan = Perbaikan::where('id', $id)
                ->where('teknisi_id', $teknisi->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Hanya tugas Diproses yang bisa diselesaikan.
            if ($perbaikan->status !== 'Diproses') {
                abort(403, 'Tugas ini belum dalam proses pengerjaan.');
            }

            $perbaikan->update([
                'status' => 'Selesai',
                'tanggal_selesai' => now(),
            ]);

            $perbaikan->laporan->update([
                'status' => 'Selesai',
            ]);

            // Cek apakah masih ada tugas lain yang Diproses.
            $masihMengerjakan = Perbaikan::where(
                'teknisi_id',
                $teknisi->id
            )
                ->where('status', 'Diproses')
                ->exists();

            $teknisi->update([
                'status' => $masihMengerjakan
                    ? 'Sibuk'
                    : 'Tersedia',
            ]);
        });

        return redirect()
            ->route('teknisi.tugas')
            ->with('success', 'Tugas berhasil diselesaikan.');
    }
}
