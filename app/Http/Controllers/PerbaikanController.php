<?php

namespace App\Http\Controllers;

use App\Models\Perbaikan;
use App\Models\Laporan;
use App\Models\Teknisi;
use Illuminate\Http\Request;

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
     * Menugaskan teknisi ke laporan (Admin)
     */
    public function store(Request $request)
    {
        $request->validate([
            'laporan_id' => 'required|exists:laporans,id',
            'teknisi_id' => 'required|exists:teknisis,id',
            'perintah_admin' => 'nullable|string',
        ]);

        Perbaikan::create([
            'laporan_id' => $request->laporan_id,
            'teknisi_id' => $request->teknisi_id,
            'perintah_admin' => $request->perintah_admin,
            'status' => 'Diproses',
        ]);

        // Status laporan ikut berubah
        Laporan::where('id', $request->laporan_id)
            ->update([
                'status' => 'Diproses',
            ]);

        return back()->with('success', 'Teknisi berhasil ditugaskan.');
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
     * Update status oleh Teknisi/Admin
     */
    public function update(Request $request, int $id)
    {
        $perbaikan = Perbaikan::findOrFail($id);

        $request->validate([
            'status' => 'required|in:Diproses,Selesai',
            'catatan_teknisi' => 'nullable|string',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date',
        ]);

        $perbaikan->update([
            'status' => $request->status,
            'catatan_teknisi' => $request->catatan_teknisi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
        ]);

        // Status laporan ikut berubah
        Laporan::where('id', $perbaikan->laporan_id)
            ->update([
                'status' => $request->status,
            ]);

        return back()->with('success', 'Status perbaikan berhasil diperbarui.');
    }

    /**
     * Hapus tugas perbaikan (Admin)
     */
    public function destroy(int $id)
    {
        $perbaikan = Perbaikan::findOrFail($id);

        // Kembalikan status laporan ke Menunggu
        Laporan::where('id', $perbaikan->laporan_id)
            ->update([
                'status' => 'Menunggu',
            ]);

        $perbaikan->delete();

        return back()->with('success', 'Tugas perbaikan berhasil dihapus.');
    }

    /**
     * Halaman teknisi (Tugas Saya)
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