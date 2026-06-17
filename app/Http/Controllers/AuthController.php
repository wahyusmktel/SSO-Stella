<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\IdentityResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt(['email' => strtolower($credentials['email']), 'password' => $credentials['password']], $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->user()->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended(route('home'));
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request, IdentityResolver $resolver)
    {
        $validated = $request->validate([
            'account_type' => ['required', 'in:employee,student'],
            'identifier' => ['required', 'string', 'max:64'],
            'date_of_birth' => ['required', 'date'],
            'password' => ['required', 'confirmed', Password::min(10)->mixedCase()->numbers()],
        ]);

        $identity = $resolver->resolve($validated['account_type'], $validated['identifier'], $validated['date_of_birth']);

        if (! $identity) {
            return back()
                ->withErrors(['identifier' => 'Data tidak cocok. Pastikan NIP/NIS dan tanggal lahir sesuai data sekolah serta sudah memiliki akun lokal.'])
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $existing = User::query()
            ->where('email', $identity['email'])
            ->orWhere(fn ($query) => $query
                ->where('account_type', $identity['account_type'])
                ->where('identifier', $identity['identifier']))
            ->first();

        if ($existing) {
            return redirect()->route('login')->with('status', 'Akun SSO Anda sudah terdaftar. Silakan masuk.');
        }

        $user = User::create([
            ...$identity,
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('home'))->with('status', 'Akun SSO berhasil dibuat.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
