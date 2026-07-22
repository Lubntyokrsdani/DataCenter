<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index()
    {
        return view('login');
    }

    // ==========================
    // LOGIN
    // ==========================
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

if (Auth::attempt([
    'username' => $request->username,
    'password' => $request->password,
    'status' => 'active'
])) {

    $request->session()->regenerate();

    // Simpan session
    session([
        'fullname' => Auth::user()->fullname,
        'role' => Auth::user()->role,
        'account_id' => Auth::user()->id
    ]);

    Auth::user()->update([
        'last_login' => now()
    ]);

    return redirect()->route('dashboard');
}

        return back()
            ->withErrors([
                'username' => 'Username atau password salah.'
            ])
            ->withInput();
    }

    // ==========================
    // REGISTER
    // ==========================
    public function register(Request $request)
    {
        $request->validate([
            'fullname' => 'required|max:100',
            'username' => 'required|max:50|unique:accounts,username',
            'password' => 'required|min:6|confirmed',
        ]);

        Account::create([
            'fullname' => $request->fullname,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'member',
            'status' => 'active'
        ]);

        return redirect('/login')->with(
            'success',
            'Registrasi berhasil. Silakan login.'
        );
    }

    // ==========================
    // LOGOUT
    // ==========================
public function logout(Request $request)
{
    Auth::logout();

    $request->session()->forget([
        'fullname',
        'role',
        'account_id'
    ]);

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
}
}