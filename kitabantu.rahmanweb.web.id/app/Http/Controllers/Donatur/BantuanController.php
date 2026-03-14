<?php

namespace App\Http\Controllers\Donatur;

use App\Http\Controllers\Controller;
use App\Models\Bantuan;

class BantuanController extends Controller
{
    public function index()
    {
        $bantuans = Bantuan::where('status', 'disetujui')
            ->withSum([
                'donasis as total_terkumpul' => function ($q) {
                    $q->where('status', 'sukses');
                }
            ], 'jumlah')
            ->latest()
            ->get();

        return view('donatur.bantuan.index', compact('bantuans'));
    }

    public function show($id)
    {
        $bantuan = Bantuan::where('id', $id)
            ->where('status', 'disetujui')
            ->withSum([
                'donasis as total_terkumpul' => function ($q) {
                    $q->where('status', 'sukses');
                }
            ], 'jumlah')
            ->firstOrFail();

        return view('donatur.bantuan.show', compact('bantuan'));
    }
}
