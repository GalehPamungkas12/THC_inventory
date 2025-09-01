<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\TesEmail;

class MailController extends Controller
{
    public function kirimEmail()
    {
        $message = "Tes kirim email dari aplikasi E-Inventory menggunakan Mailtrap 🚀";

        // ganti email tujuan sesuai kebutuhanmu
        Mail::to('peminjam@example.com')->send(new TesEmail($message));

        return "Email berhasil dikirim!";
    }
}
