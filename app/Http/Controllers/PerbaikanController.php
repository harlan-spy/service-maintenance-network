<?php

namespace App\Http\Controllers;

use App\Models\Perbaikan;
use App\Models\Laporan;
use App\Models\Teknisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PerbaikanController extends Controller
{
    /**
     * Daftar semua tugas perbaikan (Admin)
     */
    public function index()
    {
        $perbaikans = Perbaikan::with(['laporan.user', 'teknisi'])
            ->latest()
            ->get();

        return view('admin.perbaikan.index', compact('perbaikans'));
    }

    /**
     * Admin memberikan tugas kepada teknisi
     * Tugas baru otomatis masuk Menunggu
     */
    public function store(Request $request)
    {
        $request->validate([
            'laporan_id' => 'required|exists:laporans,id',
            'teknisi_id' => 'required|exists:teknisis,id',
            'perintah_admin' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {

            Perbaikan::create([
                'laporan_id' => $request->laporan_id,
                'teknisi_id' => $request->teknisi_id,
                'perintah_admin' => $request->perintah_admin,
                'status' => 'Menunggu',
            ]);

            Laporan::where('id', $request->laporan_id)
                ->update([
                    'status' => 'Menunggu',
                ]);
        });

        return back()->with(
            'success',
            'Tugas berhasil diberikan dan masuk ke daftar Menunggu teknisi.'
        );
    }

    /**
     * Detail tugas perbaikan
     */
    public function show(int $id)
    {
        $perbaikan = Perbaikan::with(['laporan.user', 'teknisi'])
            ->findOrFail($id);

        return view('admin.perbaikan.detail', compact('perbaikan'));
    }

    /**
     * Update status tugas oleh Teknisi/Admin
     *
     * Hanya boleh ada satu tugas Diproses
     * untuk setiap teknisi.
     */
    public function update(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Selesai',
            'catatan_teknisi' => 'nullable|string',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date',
        ]);

        DB::transaction(function () use ($request, $id) {

            $perbaikan = Perbaikan::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // Kunci data teknisi agar dua tugas
            // tidak bisa dimulai bersamaan.
            Teknisi::where('id', $perbaikan->teknisi_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Cek apakah teknisi sudah mengerjakan tugas lain.
            if ($request->status === 'Diproses') {

                $tugasAktif = Perbaikan::where(
                    'teknisi_id',
                    $perbaikan->teknisi_id
                )
                    ->where('status', 'Diproses')
                    ->where('id', '!=', $perbaikan->id)
                    ->exists();

                if ($tugasAktif) {
                    throw ValidationException::withMessages([
                        'status' => 'Kamu masih memiliki tugas yang sedang diproses. Selesaikan terlebih dahulu sebelum mengambil tugas berikutnya.',
                    ]);
                }

                // Tugas yang sudah selesai tidak boleh dimulai ulang.
                if ($perbaikan->status === 'Selesai') {
                    throw ValidationException::withMessages([
                        'status' => 'Tugas yang sudah selesai tidak dapat diproses kembali.',
                    ]);
                }
            }

            // Simpan perubahan tugas.
            $perbaikan->update([
                'status' => $request->status,
                'catatan_teknisi' => $request->catatan_teknisi,
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
            ]);

            // Sinkronkan status laporan.
            Laporan::where('id', $perbaikan->laporan_id)
                ->update([
                    'status' => $request->status,
                ]);
        });

        return back()->with(
            'success',
            'Status tugas berhasil diperbarui.'
        );
    }

    /**
     * Hapus tugas perbaikan (Admin)
     */
    public function destroy(int $id)
    {
        DB::transaction(function () use ($id) {

            $perbaikan = Perbaikan::findOrFail($id);

            $laporanId = $perbaikan->laporan_id;

            $perbaikan->delete();

            // Jika masih ada tugas lain untuk laporan ini,
            // jangan langsung mengubah status laporannya.
            $masihAdaTugas = Perbaikan::where(
                'laporan_id',
                $laporanId
            )->exists();

            if (!$masihAdaTugas) {
                Laporan::where('id', $laporanId)
                    ->update([
                        'status' => 'Menunggu',
                    ]);
            }
        });

        return back()->with(
            'success',
            'Tugas perbaikan berhasil dihapus.'
        );
    }

    /**
     * Halaman tugas teknisi
     */
    public function tugasTeknisi(int $teknisiId)
    {
        $perbaikans = Perbaikan::with('laporan.user')
            ->where('teknisi_id', $teknisiId)
            ->latest()
            ->get();

        return view('teknisi.dashboard', compact('perbaikans'));
    }
}
