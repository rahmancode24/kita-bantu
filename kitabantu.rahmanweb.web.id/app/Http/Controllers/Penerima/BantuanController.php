<?php

namespace App\Http\Controllers\Penerima;

use App\Http\Controllers\Controller;
use App\Models\Bantuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class BantuanController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();

        $bantuan_pending = Bantuan::where('user_id', $userId)->where('status', 'pending')->count();
        $bantuan_disetujui = Bantuan::where('user_id', $userId)->where('status', 'disetujui')->count();
        $bantuan_ditolak = Bantuan::where('user_id', $userId)->where('status', 'ditolak')->count();

        $total_donasi_masuk = \App\Models\Donasi::whereHas('bantuan', function ($q) use ($userId) {
            $q->where('user_id', $userId)->where('status', 'disetujui');
        })->where('status', 'sukses')->sum('jumlah');

        return view('penerima.dashboard', compact(
            'bantuan_pending',
            'bantuan_disetujui',
            'bantuan_ditolak',
            'total_donasi_masuk'
        ));
    }

    public function index()
    {
        $bantuans = Bantuan::where('user_id', Auth::id())->latest()->get();
        return view('penerima.bantuan.index', compact('bantuans'));
    }

    /**
     * 🧱 BLOK: hanya penerima TERVERIFIKASI yang boleh buat bantuan
     */
    public function create()
    {
        if (!Auth::user()->is_verified) {
            return redirect()
                ->route('donatur.dashboard')
                ->with('error', 'Akun Anda belum diverifikasi oleh admin. Silakan ajukan verifikasi penerima.');
        }

        return view('penerima.bantuan.create');
    }

    /**
     * 🧱 BLOK: cegah submit manual jika belum diverifikasi
     */
    public function store(Request $request)
    {
        if (!Auth::user()->is_verified) {
            return redirect()
                ->route('donatur.dashboard')
                ->with('error', 'Akun Anda belum diverifikasi oleh admin.');
        }

        try {
            $request->validate([
                'judul' => 'required|string|max:255',
                'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'target_dana' => 'required|numeric|min:10000',
                'deskripsi' => 'required|string|min:20',
            ]);

            $path = null;
            if ($request->hasFile('gambar')) {
                $path = $request->file('gambar')->store('bantuans', 'public');
            }

            $bantuan = Bantuan::create([
                'user_id' => Auth::id(),
                'judul' => $request->judul,
                'gambar' => $path,
                'target_dana' => $request->target_dana,
                'deskripsi' => $request->deskripsi,
                'status' => 'pending',
            ]);

            Log::info('Pengajuan bantuan baru berhasil dibuat', [
                'user_id' => Auth::id(),
                'bantuan_id' => $bantuan->id,
            ]);

            return redirect()
                ->route('penerima.bantuan.index')
                ->with('success', 'Pengajuan bantuan berhasil dikirim dan menunggu verifikasi admin.');
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan pengajuan bantuan', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data. Coba lagi nanti.'])
                ->withInput();
        }
    }

    public function edit($id)
    {
        $bantuan = Bantuan::where('user_id', Auth::id())->findOrFail($id);

        if ($bantuan->status !== 'pending') {
            return redirect()->route('penerima.bantuan.index')
                ->with('error', 'Bantuan yang sudah diverifikasi tidak dapat diedit.');
        }

        return view('penerima.bantuan.edit', compact('bantuan'));
    }

    public function update(Request $request, $id)
    {
        $bantuan = Bantuan::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'target_dana' => 'required|numeric|min:10000',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $bantuan->judul = $request->judul;
        $bantuan->target_dana = $request->target_dana;
        $bantuan->deskripsi = $request->deskripsi;

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('bantuans', 'public');
            $bantuan->gambar = $path;
        }

        $bantuan->save();

        return redirect()->route('penerima.bantuan.index')
            ->with('success', 'Bantuan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $bantuan = Bantuan::where('user_id', Auth::id())->findOrFail($id);

        if ($bantuan->status !== 'pending') {
            return redirect()->route('penerima.bantuan.index')
                ->with('error', 'Bantuan yang sudah diverifikasi tidak dapat dihapus.');
        }

        if ($bantuan->gambar && Storage::disk('public')->exists($bantuan->gambar)) {
            Storage::disk('public')->delete($bantuan->gambar);
        }

        $bantuan->delete();

        return redirect()->route('penerima.bantuan.index')->with('success', 'Bantuan berhasil dihapus.');
    }

    public function show($id)
    {
        $bantuan = Bantuan::where('user_id', Auth::id())
            ->with(['donasis' => function ($q) {
                $q->where('status', 'sukses')->latest();
            }])
            ->findOrFail($id);

        $total_donasi = $bantuan->donasis->sum('jumlah');

        return view('penerima.bantuan.show', compact('bantuan', 'total_donasi'));
    }
}
