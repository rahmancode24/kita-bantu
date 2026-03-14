<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenyaluranDana extends Model
{
    use HasFactory;

    protected $fillable = [
        'bantuan_id',
        'admin_id',
        'tanggal',
        'jumlah',
        'bukti',
        'catatan'
    ];

    public function bantuan()
    {
        return $this->belongsTo(Bantuan::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
