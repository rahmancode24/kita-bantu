<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Notifications\DonasiStatusNotification;
use App\Exports\DonasiExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Throwable;

class DonasiController extends Controller
{
    public function index()
    {
        $donasis = Donasi::with(['user', 'bantuan'])
            ->latest()
            ->get();

        return view('admin.donasi.index', compact('donasis'));
    }

    /**
     * APPROVE DONASI (ADMIN)
     */
    public function approve($id)
    {
        $donasi = Donasi::with('user')->findOrFail($id);

        // Update status donasi
        $donasi->update([
            'status' => 'sukses',
        ]);

        /**
         * Kirim notifikasi (OPTIONAL)
         * Jika email error, sistem tetap jalan
         */
        try {
            Notification::send(
                $donasi->user,
                new DonasiStatusNotification($donasi, 'disetujui')
            );
        } catch (Throwable $e) {
            \Log::warning('Gagal kirim notifikasi donasi: ' . $e->getMessage());
        }

        return redirect()
            ->back()
            ->with('success', '✅ Donasi berhasil disetujui.');
    }

    /**
     * REJECT DONASI
     */
    public function reject($id)
    {
        $donasi = Donasi::with('user')->findOrFail($id);

        $donasi->update([
            'status' => 'gagal',
        ]);

        try {
            Notification::send(
                $donasi->user,
                new DonasiStatusNotification($donasi, 'gagal')
            );
        } catch (Throwable $e) {
            \Log::warning('Gagal kirim notifikasi donasi: ' . $e->getMessage());
        }

        return redirect()
            ->back()
            ->with('error', '❌ Donasi ditolak.');
    }

    /**
     * DASHBOARD ADMIN
     */
    public function dashboard()
    {
        $donasi_sukses  = Donasi::where('status', 'sukses')->count();
        $donasi_pending = Donasi::where('status', 'pending')->count();
        $donasi_ditolak = Donasi::where('status', 'gagal')->count();
        $total_donasi   = Donasi::where('status', 'sukses')->sum('jumlah');

        $tanggal = collect(range(6, 0))->map(fn ($i) =>
            now()->subDays($i)->format('d M')
        );

        $total_per_hari = $tanggal->map(function ($day, $index) {
            return Donasi::whereDate('created_at', now()->subDays(6 - $index))
                ->where('status', 'sukses')
                ->sum('jumlah');
        });

        return view('admin.dashboard', compact(
            'donasi_sukses',
            'donasi_pending',
            'donasi_ditolak',
            'total_donasi',
            'tanggal',
            'total_per_hari'
        ));
    }

    /**
     * EXPORT
     */
    public function exportExcel()
    {
        return Excel::download(new DonasiExport, 'laporan_donasi.xlsx');
    }

    public function exportPdf()
    {
        $donasis = Donasi::with(['user', 'bantuan'])->get();
        $pdf = Pdf::loadView('admin.donasi.pdf', compact('donasis'));
        return $pdf->download('laporan_donasi.pdf');
    }

    /**
     * FILTER
     */
    public function filter(Request $request)
    {
        $query = Donasi::with(['user', 'bantuan']);

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $donasis = $query->latest()->get();

        return view('admin.donasi.filter', compact('donasis'))
            ->with($request->only(['start_date', 'end_date', 'status']));
    }
}
