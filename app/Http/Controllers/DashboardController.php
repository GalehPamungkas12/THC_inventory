<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Item;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $role = strtolower($user->role ?? 'user');

        // Pesan welcome sesuai role
        switch ($role) {
            case 'superadmin':
                $welcomeMessage = 'Welcome Super Admin';
                break;
            case 'admin':
                $welcomeMessage = 'Welcome Admin';
                break;
            default:
                $welcomeMessage = 'Welcome User';
                break;
        }

        // Hitung jumlah jenis/kategori barang unik
        $totalJenisBarang = Item::distinct('kategori_id')->count('kategori_id');

        // Total barang tersedia
        $totalBarangTersedia = Item::where('status', 'tersedia')->count();

        // Total barang dipinjam (hanya untuk admin/superadmin)
        $totalBarangDipinjam = 0;
        if(in_array($role, ['admin','superadmin'])){
            $totalBarangDipinjam = Item::where('status', 'dipinjam')->count();
        }

        return view('dashboard.dashboard', [
            'x' => $totalJenisBarang,
            'y' => $totalBarangTersedia,
            'z' => $totalBarangDipinjam,
            'a' => $user,
            'welcomeMessage' => $welcomeMessage
        ])->with('Pesan', 'Selamat datang, ' . $user->name . ' 👋');
    }
}
