<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PenerimaRequest;
use Illuminate\Support\Facades\Storage;

class VerificationController extends Controller
{
    /**
     * Daftar pengajuan verifikasi penerima
     */
    public function index()
    {
        $requests = PenerimaRequest::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.verifikasi.index', compact('requests'));
    }

    /**
     * Lihat dokumen verifikasi (aman: hanya admin)
     */
    public function dokumen($id)
    {
        $request = PenerimaRequest::with('user')->findOrFail($id);

        if (!$request->dokumen) {
            abort(404, 'Dokumen tidak tersedia.');
        }

        if (!Storage::disk('public')->exists($request->dokumen)) {
            abort(404, 'File dokumen tidak ditemukan di storage.');
        }

        $absolutePath = Storage::disk('public')->path($request->dokumen);
        $mime = Storage::disk('public')->mimeType($request->dokumen) ?? 'application/octet-stream';
        $filename = basename($request->dokumen);

        return response()->file($absolutePath, [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    /**
     * Setujui pengajuan
     * OPSI 1: role user tidak diubah, cukup pakai flag is_verified
     */
    public function approve($id)
    {
        $request = PenerimaRequest::with('user')->findOrFail($id);

        // 1) Update status pengajuan
        $request->status = 'approved';
        $request->save();

        // 2) Update user: verifikasi
        $user = $request->user;
        $user->is_verified = true;
        $user->save();

        return back()->with('success', 'Pengajuan berhasil disetujui. Akun user sudah terverifikasi sebagai penerima.');
    }

    /**
     * Tolak pengajuan
     */
    public function reject($id)
    {
        $request = PenerimaRequest::findOrFail($id);
        $request->status = 'rejected';
        $request->save();

        return back()->with('error', 'Pengajuan verifikasi ditolak.');
    }
}
