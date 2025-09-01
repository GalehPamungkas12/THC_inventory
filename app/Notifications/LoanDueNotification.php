<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class LoanDueNotification extends Notification
{
    use Queueable;

    public $loan;

    /**
     * Create a new notification instance.
     *
     * @param  \App\Models\Loan  $loan
     */
    public function __construct($loan)
    {
        $this->loan = $loan;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Peringatan Pengembalian Barang')
                    ->greeting('Halo ' . $notifiable->nama_lengkap)
                    ->line('Barang yang Anda pinjam: ' . $this->loan->item->nama_barang)
                    ->line('Seharusnya dikembalikan pada: ' . \Carbon\Carbon::parse($this->loan->tanggal_kembali)->format('d M Y'))
                    ->line('Mohon segera kembalikan barang tersebut.')
                    ->line('Terima kasih telah menggunakan sistem E-Inventory.');
    }
}
