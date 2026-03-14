<?php

namespace App\Http\Controllers\Donatur;

use App\Http\Controllers\Controller;
use App\Models\Bantuan;
use App\Models\Donasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonasiController extends Controller
{
    // Form donasi
    public function create($bantuan_id)
    {
        $bantuan = Bantuan::where('id', $bantuan_id)
            ->where('status', 'disetujui')
            ->withSum([
                'donasis as total_terkumpul' => function ($q) {
                    $q->where('status', 'sukses');
                }
            ], 'jumlah')
            ->firstOrFail();

        return view('donatur.donasi.create', compact('bantuan'));
    }

    // Simpan donasi (menunggu verifikasi admin)
    public function store(Request $request, $bantuan_id)
    {
        $request->validate([
            'jumlah' => 'required|numeric|min:1000',
            'metode' => 'required|string',
        ]);

        $bantuan = Bantuan::where('id', $bantuan_id)
            ->where('status', 'disetujui')
            ->firstOrFail();

        Donasi::create([
            'user_id'    => Auth::id(),
            'bantuan_id' => $bantuan->id,
            'jumlah'     => $request->jumlah,
            'metode'     => $request->metode,
            'status'     => 'pending', // ✅ wajib diverifikasi admin
        ]);

        return redirect()
            ->route('donatur.donasi.index')
            ->with('success', 'Donasi berhasil dikirim. Status: pending (menunggu verifikasi admin).');
    }

    // Riwayat donasi user
    public function index()
    {
        $donasis = Donasi::with('bantuan')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('donatur.donasi.index', compact('donasis'));
    }
}
