<?php

namespace App\Exports;

use App\Models\Donasi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DonasiExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Donasi::with('user', 'bantuan')
            ->select('id', 'user_id', 'bantuan_id', 'jumlah', 'status', 'created_at')
            ->get()
            ->map(function ($item) {
                return [
                    'ID Donasi' => $item->id,
                    'Donatur' => $item->user->name ?? '-',
                    'Bantuan' => $item->bantuan->judul ?? '-',
                    'Jumlah' => $item->jumlah,
                    'Status' => ucfirst($item->status),
                    'Tanggal' => $item->created_at->format('d M Y'),
                ];
            });
    }

    public function headings(): array
    {
        return ['ID Donasi', 'Donatur', 'Bantuan', 'Jumlah (Rp)', 'Status', 'Tanggal'];
    }
}
