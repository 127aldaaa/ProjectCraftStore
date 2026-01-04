<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    // protected $redirectTo = '/home'; // Kita matikan ini karena kita pakai logika di bawah

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * LOGIKA MANUAL: CEK EMAIL ADMIN
     * Fungsi ini jalan otomatis setelah email & password benar.
     */
    protected function authenticated(Request $request, $user)
    {
        // GANTI 'admin@gmail.com' DENGAN EMAIL ASLI KAMU YANG MAU JADI ADMIN
        if ($user->email == 'admin@gmail.com') {
            return redirect()->route('admin.dashboard');
        }

        // Selain email di atas, dianggap pembeli biasa -> Masuk ke Katalog
        return redirect()->route('user.home');
    }
}
