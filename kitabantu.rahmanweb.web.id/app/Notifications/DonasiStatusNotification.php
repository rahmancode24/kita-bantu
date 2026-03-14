<?php

namespace App\Notifications;

use App\Models\Donasi;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class DonasiStatusNotification extends Notification
{
    use Queueable;

    protected Donasi $donasi;
    protected string $statusText;

    public function __construct(Donasi $donasi, string $statusText)
    {
        $this->donasi = $donasi;
        $this->statusText = $statusText;
    }

    public function via($notifiable)
    {
        // AMAN untuk hosting: tidak pakai email sama sekali
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'judul'     => 'Update Donasi',
            'pesan'     => "Donasi kamu telah {$this->statusText}.",
            'donasi_id' => $this->donasi->id,
            'bantuan_id'=> $this->donasi->bantuan_id,
            'jumlah'    => $this->donasi->jumlah,
            'status'    => $this->donasi->status,
            'waktu'     => now()->toDateTimeString(),
        ];
    }
}
