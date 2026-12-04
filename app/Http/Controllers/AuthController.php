<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\NotifikasiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Email, Username, atau NIM/NIP wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $throttleKey = Str::transliterate(Str::lower($request->input('login')) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'login' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        $loginInput = trim($request->input('login'));
        $user = User::where('email', $loginInput)
            ->orWhere('username', $loginInput)
            ->orWhere('nim_nip', $loginInput)
            ->first();

        if (!$user || !Hash::check($request->input('password'), $user->password)) {
            RateLimiter::hit($throttleKey, 60);
            throw ValidationException::withMessages([
                'login' => 'Kombinasi akun dan kata sandi tidak sesuai.',
            ]);
        }

        if ($user->status_akun !== 'aktif') {
            throw ValidationException::withMessages([
                'login' => 'Akun Anda berstatus nonaktif. Silakan hubungi Admin Sistem Laboratorium.',
            ]);
        }

        RateLimiter::clear($throttleKey);

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Selamat datang kembali di SIMLAB, ' . $user->nama . '!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari sistem SIMLAB.');
    }

    public function profil()
    {
        $user = Auth::user();
        return view('auth.profil', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'no_telepon' => ['nullable', 'string', 'max:25'],
            'prodi_unit' => ['required', 'string', 'max:100'],
            'password_lama' => ['nullable', 'required_with:password_baru', 'string'],
            'password_baru' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if ($request->filled('password_baru')) {
            if (!Hash::check($request->input('password_lama'), $user->password)) {
                return back()->withErrors(['password_lama' => 'Password saat ini tidak sesuai.']);
            }
            $user->password = Hash::make($request->input('password_baru'));
        }

        $user->nama = $validated['nama'];
        $user->no_telepon = $validated['no_telepon'] ?? null;
        $user->prodi_unit = $validated['prodi_unit'];
        $user->save();

        return back()->with('success', 'Profil dan informasi akun berhasil diperbarui.');
    }

    public function notifikasi()
    {
        $user = Auth::user();
        $notifikasi = NotifikasiService::getNotifikasiForUser($user, 40);
        return view('auth.notifikasi', compact('user', 'notifikasi'));
    }
}
