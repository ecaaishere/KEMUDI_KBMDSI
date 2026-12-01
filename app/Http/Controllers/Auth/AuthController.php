<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'identity' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'role'     => ['required', 'in:staff,pengurus'],
        ], [
            'identity.required' => 'Email UB atau NIM wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'role.required'     => 'Pilih jenis akun terlebih dahulu.',
        ]);

        $field = filter_var($credentials['identity'], FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'nim';

        // role dicocokkan dengan database, bukan dipercaya dari form
        $user = User::query()
            ->where($field, $credentials['identity'])
            ->where('role', $credentials['role'])
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors([
                'identity' => 'Data login tidak cocok. Periksa email/NIM, kata sandi, dan jenis akses kamu.',
            ])->onlyInput('identity', 'role');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendForgotPassword(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']], [
            'email.required' => 'Email UB wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
        ]);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', 'Tautan reset kata sandi sudah dikirim ke email kamu.')
            : back()->withErrors(['email' => 'Email tidak terdaftar atau terjadi kesalahan. Coba lagi.']);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'nim'      => ['required', 'string', 'max:30', 'unique:users,nim'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nim.unique'         => 'NIM sudah terdaftar.',
            'email.unique'       => 'Email sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'nim'      => $data['nim'],
            'email'    => $data['email'],
            'role'     => 'staff', 
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/dashboard')->with('success', 'Akun KEMUDI berhasil dibuat. Selamat datang!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}