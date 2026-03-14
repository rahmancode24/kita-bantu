<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerimaRequest extends Model
{
    use HasFactory;

    protected $table = 'penerima_requests';

    protected $fillable = [
        'user_id',
        'no_hp',
        'alamat',
        'alasan',
        'dokumen',
        'status',
    ];

    /**
     * Relasi ke user (pengaju)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
