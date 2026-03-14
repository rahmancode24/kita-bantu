<?php

namespace App\Http\Controllers\Donatur;

use App\Http\Controllers\Controller;
use App\Models\PenerimaRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VerificationController extends Controller
{
    /**
     * Halaman pengajuan verifikasi penerima
     */
    public function index()
    {
        $user = Auth::user();

        // Cek apakah sudah pernah mengajukan
        $request = PenerimaRequest::where('user_id', $user->id)
            ->latest()
            ->first();

        return view('donatur.verifikasi.index', compact('user', 'request'));
    }

    /**
     * Simpan pengajuan verifikasi
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Jika sudah diverifikasi, stop
        if ($user->is_verified) {
            return back()->with('success', 'Akun Anda sudah diverifikasi.');
        }

        // Cegah submit berulang jika masih pending
        $existing = PenerimaRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($existing) {
            return back()->with('error', 'Pengajuan Anda masih menunggu verifikasi admin.');
        }

        // Validasi input
        $request->validate([
            'no_hp'   => 'required|string|max:20',
            'alamat'  => 'required|string|min:10',
            'alasan'  => 'required|string|min:20',
            'dokumen' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Upload dokumen jika ada
        $dokumenPath = null;
        if ($request->hasFile('dokumen')) {
            $dokumenPath = $request->file('dokumen')->store('verifikasi', 'public');
        }

        // Simpan ke database
        PenerimaRequest::create([
            'user_id' => $user->id,
            'no_hp'   => $request->no_hp,
            'alamat'  => $request->alamat,
            'alasan'  => $request->alasan,
            'dokumen' => $dokumenPath,
            'status'  => 'pending',
        ]);

        return redirect()
            ->route('donatur.verifikasi.index')
            ->with('success', 'Pengajuan verifikasi berhasil dikirim. Menunggu persetujuan admin.');
    }
}
