<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class LoanCreatedNotification extends Notification
{
    use Queueable;

    protected $barangDipinjam;
    protected $tanggalMulai;
    protected $tanggalKembali;

    public function __construct($barangDipinjam, $tanggalMulai, $tanggalKembali)
    {
        $this->barangDipinjam   = $barangDipinjam;
        $this->tanggalMulai     = $tanggalMulai;
        $this->tanggalKembali   = $tanggalKembali;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Konfirmasi Peminjaman Barang')
            ->greeting('Halo ' . ($notifiable->email ?? 'Karyawan'))
            ->line('Anda telah meminjam barang berikut:')
            ->line(implode(", ", $this->barangDipinjam))
            ->line('Tanggal pinjam: ' . $this->tanggalMulai)
            ->line('Tanggal harus dikembalikan: ' . $this->tanggalKembali)
            ->line('Terima kasih telah menggunakan sistem E-Inventory.');
    }
}
