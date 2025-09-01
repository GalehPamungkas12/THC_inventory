<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Kemana user akan diarahkan setelah login
     *
     * @return string
     */
    protected function redirectTo()
    {
        return '/dashboard'; // semua user ke dashboard
    }

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Override fungsi authenticated
     * Tambahkan pesan welcome
     */
    protected function authenticated(Request $request, $user)
    {
        // Simpan pesan welcome di session
        session()->flash('welcome_message', 'Selamat datang, ' . $user->name . '!');
    }
}
