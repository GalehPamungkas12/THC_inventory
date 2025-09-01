<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Item;

class OtherController extends Controller
{
    /**
     * Konstruktor: middleware untuk auth & role
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('checkRole:superadmin,admin')->only('chart');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/login');
    }

    /**
     * Chart Statistik Barang (sama dengan Dashboard)
     */
    public function chart()
    {
        $user = Auth::user();
        $role = strtolower($user->role ?? 'user');

        // Pesan welcome sesuai role
        $welcomeMessage = match($role){
            'superadmin' => 'Welcome Super Admin',
            'admin'      => 'Welcome Admin',
            default      => 'Welcome User'
        };

        // Hitung data sama seperti dashboard
        $x = Item::distinct('kategori_id')->count('kategori_id');        // Jenis Barang
        $y = Item::where('status', 'tersedia')->count();                 // Barang Tersedia
        $z = in_array($role, ['admin','superadmin']) 
            ? Item::where('status', 'dipinjam')->count() 
            : 0;                                                        // Barang Dipinjam (hanya admin/superadmin)

        return view('dashboard.chart', compact('x','y','z','user','welcomeMessage'))->with('Pesan','Selamat datang, '.$user->name.' 👋');
    }
}
