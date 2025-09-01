<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BarangDipinjamNotification extends Notification
{
    use Queueable;

    public $barang;
    public $tanggal;

    public function __construct($barang, $tanggal)
    {
        $this->barang = $barang;
        $this->tanggal = $tanggal;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Konfirmasi Peminjaman Barang')
            ->greeting('Halo, ' . $notifiable->nama_lengkap)
            ->line('Anda telah meminjam barang dari sistem E-Inventory.')
            ->line('📦 Barang: ' . $this->barang->nama_barang)
            ->line('📅 Tanggal Pinjam: ' . $this->tanggal)
            ->line('Harap barang dikembalikan tepat waktu.')
            ->line('Terima kasih telah menggunakan sistem E-Inventory.');
    }
}
