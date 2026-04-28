<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 🔹 FORM LOGIN
    public function showLogin()
    {
        return view('auth.login');
    }

    // 🔹 PROSES LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        $login = $request->login;
        $password = $request->password;

        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'nama_lengkap';

        if (Auth::attempt([$field => $login, 'password' => $password])) {
            return redirect('/dashboard');
        }

        return back()->with('error', 'Login gagal!');
    }

    // 🔹 FORM REGISTER
    public function showRegister()
    {
        return view('auth.register');
    }

    // 🔹 PROSES REGISTER
    public function register(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:3'
        ]);

        // 🔥 ROLE
        if (strtolower($request->email) == 'kartikamekar@gmail.com') {
            $role = 'guru';
        } else {
            $role = 'siswa';
        }

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role
        ]);

        // ❌ SUDAH DIHAPUS SUCCESS MESSAGE
        return redirect('/login');
    }

    // 🔹 LOGOUT
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}