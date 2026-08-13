<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin' 
                ? redirect()->route('admin.dashboard')
                : redirect()->route('warga.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nik_or_email' => ['required', 'string'],
            'password' => ['required'],
        ]);

        $field = filter_var($request->nik_or_email, FILTER_VALIDATE_EMAIL) ? 'email' : 'nik';

        if (Auth::attempt([$field => $request->nik_or_email, 'password' => $request->password], $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Selamat datang kembali, Pengurus RT!');
            }

            if (!$user->is_verified) {
                return redirect()->route('warga.unverified');
            }

            return redirect()->intended(route('warga.dashboard'))
                ->with('success', 'Selamat datang di Aplikasi SIRA!');
        }

        return back()->withErrors([
            'nik_or_email' => 'NIK / Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('nik_or_email');
    }

    public function showRegisterForm()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('warga.dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nik' => ['required', 'string', 'digits:16', 'unique:users,nik'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'nik.required' => 'NIK Wajib diisi.',
            'nik.digits' => 'NIK harus berjumlah persis 16 digit angka.',
            'nik.unique' => 'NIK ini sudah terdaftar dalam sistem.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'nik' => $request->nik,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'role' => 'warga',
            'is_verified' => false,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('warga.unverified')->with('success', 'Registrasi berhasil! Akun Anda sedang menunggu verifikasi Pengurus RT.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari sistem SIRA.');
    }
}
