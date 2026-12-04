<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Services\LoginThrottle;
use App\Services\HrxTwoFactor;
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

    $username = mb_strtolower(trim($request->username));
    $ip       = $request->ip();

    $user     = User::with('employee')->where('username', $request->username)->first();
    $throttle = new LoginThrottle($request, $user, $username);

    // Dihitung sebelum password dicek, supaya request paralel tidak bisa melewati batas
    if ($seconds = $throttle->attempt()) {
        Log::warning('Login rate limited', ['username' => $username, 'ip' => $ip]);
        return back()->withInput($request->only('username'))->with('error', "Too many failed attempts. Try again in {$seconds} seconds.");
    }

    // Auth::validate tetap dipanggil walau user tidak ada, agar waktu responsnya serupa
    $valid = Auth::validate([
        'username' => $request->username,
        'password' => $request->password,
    ]);

    if (! $valid || ! $user) {
        Log::info('Login failed', ['username' => $username, 'ip' => $ip]);
        return back()->withInput($request->only('username'))->with('error', 'Wrong username or password');
    }

    // Tolak password default. Dibandingkan dengan username asli dari DB, bukan input, karena MySQL
    // menganggap ejaan seperti 'budí' sama dengan 'budi'.
    if (mb_strtolower(trim($request->password)) === mb_strtolower(trim($user->username))) {
        Log::warning('Login blocked: password same as username', ['user_id' => $user->id, 'ip' => $ip]);
        return back()
            ->withInput($request->only('username'))
            ->with('warning', 'Password Anda masih sama dengan username. Silakan ganti password di HRX terlebih dahulu, lalu login kembali.');
    }

    if ($reason = $user->accessDeniedReason()) {
        return back()->withInput($request->only('username'))->with('error', $reason);
    }

    // Diwajibkan 2FA oleh HRX tapi belum mengaktifkannya: aktivasi hanya bisa di HRX
    if ($user->requiresTwoFactor() && ! $user->hasTwoFactorEnabled()) {
        Log::warning('Login blocked: 2FA required but not enabled', ['user_id' => $user->id, 'ip' => $ip]);
        return back()->withInput($request->only('username'))
            ->with('error', 'Akun Anda diwajibkan memakai 2FA. Aktifkan 2FA di HRX terlebih dahulu, lalu login kembali.');
    }

    $throttle->succeeded();

    // 2FA aktif: belum login sama sekali sampai kode valid (sama seperti HRX)
    if ($user->hasTwoFactorEnabled()) {
        if (! HrxTwoFactor::isConfigured()) {
            Log::error('Login blocked: HRX_APP_KEY not configured for 2FA', ['user_id' => $user->id]);
            return back()->withInput($request->only('username'))
                ->with('error', 'Verifikasi 2FA belum tersedia. Silakan hubungi admin IT.');
        }

        $request->session()->regenerate();
        $request->session()->put('2fa', [
            'user_id'    => $user->id,
            'expires_at' => now()->addMinutes(10)->timestamp,
        ]);

        return redirect()->route('2fa.verify');
    }

    return $this->completeLogin($request, $user);
}

    // Dipakai login biasa dan setelah kode 2FA valid
    public function completeLogin(Request $request, User $user)
    {
        Auth::login($user);
        $request->session()->regenerate();

        Log::info('Login successful', ['user_id' => $user->id, 'ip' => $request->ip()]);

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
