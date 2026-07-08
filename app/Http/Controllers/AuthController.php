<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Menampilkan halaman registrasi
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses registrasi pengguna baru
    public function register(Request $request)
    {
        // Validasi input data registrasi
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'min:6', 'confirmed'],
        ]);

        // Membuat user baru dengan password terenkripsi
        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_STAFF, // Default role untuk user baru adalah staff
        ]);

        // Jangan login otomatis setelah registrasi
        // Auth::login($user);
        // $request->session()->regenerate();

        // Redirect ke halaman login setelah berhasil registrasi
        return redirect()
            ->route('login')
            ->with('status', 'Registrasi berhasil. Silakan login.');
    }

    // Proses login pengguna
    public function login(Request $request)
    {
        // Validasi input email dan password
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Cek kecocokan kredensial dengan database
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Regenerasi session untuk mencegah fixation attack
            $request->session()->regenerate();

            // Redirect ke halaman yang dituju sebelumnya (intended) atau dashboard
            return redirect()->intended(route('dashboard'));
        }

        // Jika login gagal, kembali dengan error message
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password salah.']);
    }

    // Proses logout pengguna
    public function logout(Request $request)
    {
        // Logout user dari sistem
        Auth::logout();

        // Invalidate session untuk keamanan
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect ke halaman login setelah logout
        return redirect()->route('login');
    }
}