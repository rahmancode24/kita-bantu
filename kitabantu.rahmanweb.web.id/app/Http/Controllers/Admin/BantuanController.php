<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Bantuan;
use Illuminate\Http\Request;

class BantuanController extends Controller
{
    // Menampilkan semua pengajuan bantuan
    public function index()
    {
        $bantuans = Bantuan::with('user')->latest()->get();
        return view('admin.bantuan.index', compact('bantuans'));
    }

    // Menyetujui bantuan
    public function approve($id)
    {
        $bantuan = Bantuan::findOrFail($id);
        $bantuan->status = 'disetujui';
        $bantuan->save();

        return redirect()->route('admin.bantuan.index')->with('success', 'Bantuan telah disetujui.');
    }

    // Menolak bantuan
    public function reject($id)
    {
        $bantuan = Bantuan::findOrFail($id);
        $bantuan->status = 'ditolak';
        $bantuan->save();

        return redirect()->route('admin.bantuan.index')->with('error', 'Bantuan telah ditolak.');
    }
}
