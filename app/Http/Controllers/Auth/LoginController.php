<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function redirectTo()
    {
        if (auth()->user()->role == 'admin') {
            return '/dashboard';
        } elseif (auth()->user()->role == 'petugas') {
            return '/penimbangan';
        } elseif (auth()->user()->role == 'orang_tua') {
            return '/dashboard';
        } else {
            return '/home';
        }
    }
}