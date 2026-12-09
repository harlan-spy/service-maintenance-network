<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Teknisi;
use App\Models\Perbaikan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    /**
     * Dashboard User
     */
    public function dashboard()
    {
        $user = Auth::user();

        $totalReports = 0;
        $waitingReports = 0;
        $processReports = 0;
        $completedReports = 0;
        $recentReports = collect();

        if ($user) {
            $totalReports = Laporan::where('user_id', $user->id)->count();

            $waitingReports = Laporan::where('user_id', $user->id)
                ->where('status', 'Menunggu')
                ->count();

            $processReports = Laporan::where('user_id', $user->id)
                ->where('status', 'Diproses')
                ->count();

            $completedReports = Laporan::where('user_id', $user->id)
                ->where('status', 'Selesai')
                ->count();

            $recentReports = Laporan::where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();
        }

        return view('user.dashboard', compact(
            'totalReports',
            'waitingReports',
            'processReports',
            'completedReports',
            'recentReports'
        ));
    }

    /**
     * Halaman Laporan Saya
     */
    public function index()
    {
        $laporans = Laporan::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.laporan', compact('laporans'));
    }

    /**
     * Simpan laporan baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'alamat' => 'required|string|max:255',
            'perangkat' => 'required|string|max:255',
            'prioritas' => 'required|in:Rendah,Sedang,Tinggi',
        ]);

        Laporan::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'alamat' => $request->alamat,
            'perangkat' => $request->perangkat,
            'prioritas' => $request->prioritas,
            'status' => 'Menunggu',
        ]);

        return redirect()
            ->route('user.laporan')
            ->with('success', 'Laporan berhasil dikirim.');
    }

    /**
     * Detail laporan untuk user
     */
    public function show(int $id)
    {
        $laporan = Laporan::with('perbaikans.teknisi')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('user.detail-laporan', compact('laporan'));
    }

    /**
     * Update laporan oleh user
     */
    public function update(Request $request, int $id)
    {
        $laporan = Laporan::where('user_id', Auth::id())
            ->findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'alamat' => 'required|string|max:255',
            'perangkat' => 'required|string|max:255',
            'prioritas' => 'required|in:Rendah,Sedang,Tinggi',
            'status' => 'required|in:Menunggu,Diproses,Selesai',
        ]);

        $laporan->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'alamat' => $request->alamat,
            'perangkat' => $request->perangkat,
            'prioritas' => $request->prioritas,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('user.detail-laporan', [
                'id' => $laporan->id
            ])
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    /**
     * Hapus laporan
     */
    public function destroy(int $id)
    {
        $laporan = Laporan::where('user_id', Auth::id())
            ->findOrFail($id);

        $laporan->delete();

        return redirect()
            ->route('user.laporan')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    /**
     * Dashboard Admin
     */
    public function adminDashboard()
    {
        $totalReports = Laporan::count();

        $waitingReports = Laporan::where('status', 'Menunggu')
            ->count();

        $processReports = Laporan::where('status', 'Diproses')
            ->count();

        $completedReports = Laporan::where('status', 'Selesai')
            ->count();

        // INI YANG DIPERBAIKI
        $laporans = Laporan::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalReports',
            'waitingReports',
            'processReports',
            'completedReports',
            'laporans'
        ));
    }

    /**
     * Halaman Kelola Laporan Admin
     */
    public function adminIndex()
    {
        $totalReports = Laporan::count();

        $waitingReports = Laporan::where('status', 'Menunggu')
            ->count();

        $processReports = Laporan::where('status', 'Diproses')
            ->count();

        $completedReports = Laporan::where('status', 'Selesai')
            ->count();

        $laporans = Laporan::with('user')
            ->latest()
            ->paginate(5);

        return view('admin.kelola-laporan', compact(
            'totalReports',
            'waitingReports',
            'processReports',
            'completedReports',
            'laporans'
        ));
    }

    /**
     * Detail laporan untuk Admin
     */
    public function adminShow(int $id)
    {
        $laporan = Laporan::with([
            'user',
            'perbaikans.teknisi'
        ])->findOrFail($id);

        // Semua teknisi bisa dipilih admin,
        // termasuk teknisi yang sedang Sibuk.
        $teknisis = Teknisi::orderBy('nama')
            ->get();

        return view('admin.detail-laporan', compact(
            'laporan',
            'teknisis'
        ));
    }

    /**
     * Assign teknisi ke laporan
     */
    public function assignTechnician(Request $request, int $id)
    {
        $request->validate([
            'teknisi_id' => [
                'required',
                'exists:teknisis,id',
            ],
        ]);

        $laporan = Laporan::findOrFail($id);

        $teknisi = Teknisi::find($request->teknisi_id);

        if (!$teknisi) {
            return redirect()
                ->back()
                ->with('error', 'Teknisi tidak ditemukan.');
        }

        // Tugas baru selalu masuk Menunggu.
        // Tidak langsung masuk Diproses.
        Perbaikan::updateOrCreate(
            [
                'laporan_id' => $laporan->id,
            ],
            [
                'teknisi_id' => $teknisi->id,
                'status' => 'Menunggu',
                'tanggal_mulai' => null,
                'tanggal_selesai' => null,
            ]
        );

        // Status laporan tetap Menunggu
        // sampai teknisi mulai mengerjakannya.
        $laporan->update([
            'status' => 'Menunggu',
        ]);

        // Status teknisi tidak diubah di sini.
        // Status Sibuk/Tersedia ditentukan
        // berdasarkan tugas yang sedang Diproses.

        return redirect()
            ->route('admin.detail-laporan', [
                'id' => $laporan->id
            ])
            ->with('success', 'Tugas berhasil diberikan kepada teknisi dan masuk daftar Menunggu.');
    }

    /**
     * Simpan catatan admin
     */
    public function saveAdminNote(Request $request, int $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string',
        ]);

        $laporan = Laporan::findOrFail($id);

        $perbaikan = $laporan->perbaikans()
            ->latest()
            ->first();

        if (!$perbaikan) {
            return redirect()
                ->back()
                ->with('error', 'Teknisi belum ditugaskan.');
        }

        $perbaikan->update([
            'perintah_admin' => $request->catatan_admin,
        ]);

        return redirect()
            ->route('admin.detail-laporan', [
                'id' => $laporan->id
            ])
            ->with('success', 'Catatan admin berhasil disimpan.');
    }
}
