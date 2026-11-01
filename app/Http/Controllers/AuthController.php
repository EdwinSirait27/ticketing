<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use App\Helpers\StorageHelper;

class AuthController extends Controller
{
   
    public function loginPage()
    {
        return view('auth.login');
    }

    // public function login(Request $request)
    // {

    //     $request->validate([
    //         'username' => 'required',
    //         'password' => 'required',
    //     ]);

    //     Log::info('Login attempt', ['username' => $request->username]);

    //     $user = User::with('employee')
    //         ->where('username', $request->username)
    //         ->first();

    //     if (!$user) {
    //         return back()->with('error', 'Wrong username or password');
    //     }

    //     if (
    //         !$user->employee ||
    //         !in_array($user->employee->status, ['Active', 'Pending', 'Mutation'])
    //     ) {
    //         return back()->with('error', 'Account is inactive');
    //     }

    //     if (! $user->hasAnyRole(['human', 'admin', 'executor'])) {
    //         return back()->with('error', 'Account has no access role. Please contact Edwin Sirait.');
    //     }
    //     if (!Auth::attempt($request->only('username', 'password'))) {
    //         return back()->with('error', 'Wrong username or password');
    //     }

    //     $request->session()->regenerate();

    //     return redirect()
    //         ->intended(route('dashboard'))
    //         ->with('success', 'Login successful');
    // }
    public function login(Request $request)
{
    $request->validate([
        'username' => 'required|string|max:100',
        'password' => 'required|string|max:255',
    ]);

    $username = strtolower(trim($request->username));
    $ip       = $request->ip();

    // 3 lapis limiter:
    // - username+ip : 5x gagal / 1 menit   (brute force biasa)
    // - username    : 10x gagal / 15 menit (brute force dari banyak IP / IP spoofing)
    // - ip          : 30x gagal / 15 menit (password spraying ke banyak username)
    $limits = [
        'login-attempt:' . $username . '|' . $ip => [5, 60],
        'login-user:' . $username                => [10, 900],
        'login-ip:' . $ip                        => [30, 900],
    ];

    foreach ($limits as $key => [$max, $decay]) {
        if (RateLimiter::tooManyAttempts($key, $max)) {
            $seconds = RateLimiter::availableIn($key);
            Log::warning('Login rate limited', ['username' => $username, 'ip' => $ip, 'key' => $key]);
            return back()->with('error', "Too many failed attempts. Try again in {$seconds} seconds.");
        }
    }

    $credentials = [
        'username' => $request->username,
        'password' => $request->password,
    ];

    // Tolak login bila password masih sama dengan username (password default).
    // Dicek pakai Auth::validate dulu supaya pesan ini hanya muncul kalau kredensialnya memang benar,
    // dan tetap dihitung ke rate limiter agar tidak bisa dipakai untuk menebak akun.
    if (strcasecmp(trim($request->password), trim($request->username)) === 0) {
        foreach ($limits as $key => [$max, $decay]) {
            RateLimiter::hit($key, $decay);
        }

        if (! Auth::validate($credentials)) {
            Log::info('Login failed', ['username' => $username, 'ip' => $ip]);
            return back()->with('error', 'Wrong username or password');
        }

        Log::warning('Login blocked: password same as username', ['username' => $username, 'ip' => $ip]);
        return back()
            ->withInput($request->only('username'))
            ->with('warning', 'Password Anda masih sama dengan username. Silahkan ganti password terlebih dahulu.');
    }

    if (! Auth::attempt($credentials)) {
        foreach ($limits as $key => [$max, $decay]) {
            RateLimiter::hit($key, $decay);
        }
        Log::info('Login failed', ['username' => $username, 'ip' => $ip]);
        return back()->with('error', 'Wrong username or password');
    }

    RateLimiter::clear('login-attempt:' . $username . '|' . $ip);
    RateLimiter::clear('login-user:' . $username);

    /** @var \App\Models\User $user */
        $user = Auth::user();

    $user = $user->load('employee');

    if (
        !$user->employee ||
        !in_array($user->employee->status, ['Active', 'Pending', 'Mutation'])
    ) {
        $this->endSession($request);
        return back()->with('error', 'Account is inactive');
    }

    if (! $user->hasAnyRole(['human', 'admin', 'executor'])) {
        $this->endSession($request);
        return back()->with('error', 'Account has no access role. Please contact Edwin Sirait.');
    }

    $request->session()->regenerate();

    Log::info('Login successful', ['username' => $username, 'ip' => $ip]);

    return redirect()
        ->intended(route('dashboard'))
        ->with('success', 'Login successful');
}
    public function logout(Request $request)
    {
        $this->endSession($request);
        return redirect()->route('login');
    }

    // Logout + hapus session & CSRF token lama supaya tidak bisa dipakai ulang
    private function endSession(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
