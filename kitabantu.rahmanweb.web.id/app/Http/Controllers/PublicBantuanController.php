<?php

namespace App\Http\Controllers;

use App\Models\Bantuan;
use App\Models\PenyaluranDana;
use Illuminate\Support\Facades\Storage;

class PublicBantuanController extends Controller
{
    // Halaman utama publik
    public function index()
    {
        $bantuans = Bantuan::where('status', 'disetujui')
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', compact('bantuans'));
    }

    // Detail bantuan publik + tampilkan progress + penyaluran
    public function show($id)
    {
        $bantuan = Bantuan::where('id', $id)
            ->where('status', 'disetujui')
            ->with(['penyaluranDanas' => function ($q) {
                $q->latest();
            }])
            ->firstOrFail();

        // total terkumpul dari donasi sukses (via accessor di model Bantuan)
        $terkumpul = (int) ($bantuan->total_terkumpul ?? 0);
        $target = (int) ($bantuan->target_dana ?? 0);
        $percent = ($target > 0) ? min(100, (int) round(($terkumpul / $target) * 100)) : 0;

        return view('public.detail', compact('bantuan', 'terkumpul', 'target', 'percent'));
    }

    /**
     * Serve bukti penyaluran ke publik (AMAN):
     * - hanya boleh jika bantuan disetujui
     * - file di disk public
     * - tidak butuh storage:link
     */
    public function buktiPenyaluran($id)
    {
        $penyaluran = PenyaluranDana::with('bantuan')
            ->where('id', $id)
            ->firstOrFail();

        // keamanan: publik hanya boleh akses jika bantuan sudah disetujui
        if (!$penyaluran->bantuan || $penyaluran->bantuan->status !== 'disetujui') {
            abort(403, 'Akses ditolak');
        }

        if (!$penyaluran->bukti || !Storage::disk('public')->exists($penyaluran->bukti)) {
            abort(404, 'Bukti tidak ditemukan');
        }

        return Storage::disk('public')->response($penyaluran->bukti);
    }
}
