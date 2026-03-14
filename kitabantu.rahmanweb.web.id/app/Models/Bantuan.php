<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bantuan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'target_dana',
        'gambar',
        'status'
    ];

    // Relasi pemilik bantuan (penerima)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi donasi
    public function donasis()
    {
        return $this->hasMany(Donasi::class);
    }

    // ✅ Relasi penyaluran dana
    public function penyaluranDanas()
    {
        return $this->hasMany(PenyaluranDana::class);
    }

    // ✅ FIX: total terkumpul (donasi sukses)
    public function getTotalTerkumpulAttribute()
    {
        return $this->donasis()
            ->where('status', 'sukses')
            ->sum('jumlah');
    }

    // ✅ total disalurkan
    public function getTotalDisalurkanAttribute()
    {
        return $this->penyaluranDanas()->sum('jumlah');
    }

    // ✅ sisa dana
    public function getSisaDanaAttribute()
    {
        return max(0, $this->total_terkumpul - $this->total_disalurkan);
    }
}
