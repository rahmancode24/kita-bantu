<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bantuan_id',
        'jumlah',
        'metode',
        'status',
    ];

    // Relasi ke User (Donatur)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Bantuan
    public function bantuan()
    {
        return $this->belongsTo(Bantuan::class);
    }
    
}
