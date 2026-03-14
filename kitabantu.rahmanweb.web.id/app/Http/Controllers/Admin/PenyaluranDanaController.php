<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bantuan;
use App\Models\PenyaluranDana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenyaluranDanaController extends Controller
{
    public function index()
    {
        $bantuans = Bantuan::where('status', 'disetujui')->latest()->get();
        return view('admin.penyaluran.index', compact('bantuans'));
    }

    public function create(Request $request)
    {
        $bantuans = Bantuan::where('status', 'disetujui')->latest()->get();
        $selected = $request->get('bantuan_id');
        return view('admin.penyaluran.create', compact('bantuans', 'selected'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bantuan_id' => 'required|exists:bantuans,id',
            'tanggal'    => 'required|date',
            'jumlah'     => 'required|numeric|min:1000',
            'bukti'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'catatan'    => 'nullable|string'
        ]);

        $path = null;
        if ($request->hasFile('bukti')) {
            $path = $request->file('bukti')->store('penyaluran', 'public');
        }

        PenyaluranDana::create([
            'bantuan_id' => $request->bantuan_id,
            'admin_id'   => Auth::id(),
            'tanggal'    => $request->tanggal,
            'jumlah'     => $request->jumlah,
            'bukti'      => $path,
            'catatan'    => $request->catatan
        ]);

        return redirect()->route('admin.penyaluran.show', $request->bantuan_id)
            ->with('success', '✅ Penyaluran dana berhasil dicatat.');
    }

    public function show($bantuanId)
    {
        $bantuan = Bantuan::findOrFail($bantuanId);
        $penyalurans = PenyaluranDana::where('bantuan_id', $bantuanId)->latest()->get();

        return view('admin.penyaluran.show', compact('bantuan', 'penyalurans'));
    }
}
