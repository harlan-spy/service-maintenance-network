<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Teknisi;
use App\Models\Perbaikan;
use Illuminate\Http\Request;

class TeknisiApiController extends Controller
{
    /**
     * Dashboard teknisi
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();

        $teknisi = Teknisi::where('user_id', $user->id)->first();

        if (!$teknisi) {
            return response()->json([
                'success' => false,
                'message' => 'Data teknisi tidak ditemukan.'
            ], 404);
        }

        $perbaikans = Perbaikan::with('laporan.user')
            ->where('teknisi_id', $teknisi->id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'teknisi' => $teknisi,
                'statistik' => [
                    'total_tugas' => $perbaikans->count(),
                    'menunggu' => $perbaikans->where('status', 'Menunggu')->count(),
                    'diproses' => $perbaikans->where('status', 'Diproses')->count(),
                    'selesai' => $perbaikans->where('status', 'Selesai')->count(),
                ],
                'tugas' => $perbaikans
            ]
        ]);
    }

    /**
     * Daftar tugas teknisi
     */
    public function tugas(Request $request)
    {
        $user = $request->user();

        $teknisi = Teknisi::where('user_id', $user->id)->first();

        if (!$teknisi) {
            return response()->json([
                'success' => false,
                'message' => 'Data teknisi tidak ditemukan.'
            ], 404);
        }

        $perbaikans = Perbaikan::with('laporan.user')
            ->where('teknisi_id', $teknisi->id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $perbaikans
        ]);
    }

    /**
     * Detail tugas
     */
    public function detailTugas(Request $request, int $id)
    {
        $user = $request->user();

        $teknisi = Teknisi::where('user_id', $user->id)->first();

        if (!$teknisi) {
            return response()->json([
                'success' => false,
                'message' => 'Data teknisi tidak ditemukan.'
            ], 404);
        }

        $perbaikan = Perbaikan::with('laporan.user')
            ->where('id', $id)
            ->where('teknisi_id', $teknisi->id)
            ->first();

        if (!$perbaikan) {
            return response()->json([
                'success' => false,
                'message' => 'Tugas tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $perbaikan
        ]);
    }

    /**
     * Teknisi mengambil tugas
     */
    public function ambil(Request $request, int $id)
    {
        $user = $request->user();

        $teknisi = Teknisi::where('user_id', $user->id)->first();

        if (!$teknisi) {
            return response()->json([
                'success' => false,
                'message' => 'Data teknisi tidak ditemukan.'
            ], 404);
        }

        $perbaikan = Perbaikan::where('id', $id)
            ->where('teknisi_id', $teknisi->id)
            ->first();

        if (!$perbaikan) {
            return response()->json([
                'success' => false,
                'message' => 'Tugas tidak ditemukan.'
            ], 404);
        }

        if ($perbaikan->status !== 'Menunggu') {
            return response()->json([
                'success' => false,
                'message' => 'Tugas tidak dapat diambil.'
            ], 422);
        }

        $perbaikan->update([
            'status' => 'Diproses',
            'tanggal_mulai' => now(),
        ]);

        $perbaikan->laporan->update([
            'status' => 'Diproses',
        ]);

        $teknisi->update([
            'status' => 'Bertugas',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tugas berhasil diambil.',
            'data' => $perbaikan->fresh()
        ]);
    }

    /**
     * Teknisi menyelesaikan tugas
     */
    public function selesai(Request $request, int $id)
    {
        $user = $request->user();

        $teknisi = Teknisi::where('user_id', $user->id)->first();

        if (!$teknisi) {
            return response()->json([
                'success' => false,
                'message' => 'Data teknisi tidak ditemukan.'
            ], 404);
        }

        $perbaikan = Perbaikan::where('id', $id)
            ->where('teknisi_id', $teknisi->id)
            ->first();

        if (!$perbaikan) {
            return response()->json([
                'success' => false,
                'message' => 'Tugas tidak ditemukan.'
            ], 404);
        }

        $perbaikan->update([
            'status' => 'Selesai',
            'tanggal_selesai' => now(),
        ]);

        $perbaikan->laporan->update([
            'status' => 'Selesai',
        ]);

        $teknisi->update([
            'status' => 'Tersedia',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tugas berhasil diselesaikan.'
        ]);
    }
}
