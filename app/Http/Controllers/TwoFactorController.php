<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\HrxTwoFactor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

// Langkah kedua login untuk user yang mengaktifkan 2FA di HRX
class TwoFactorController extends Controller
{
    private const MAX_FAILS     = 10;  // sama dengan HRX
    private const DECAY_SECONDS = 300;

    public function showVerify()
    {
        if (!$this->pending()) {
            return redirect()->route('login')->with('error', 'Sesi verifikasi 2FA habis. Silakan login ulang.');
        }

        return view('auth.two-factor-verify');
    }

    public function verify(Request $request, AuthController $auth)
    {
        $pending = $this->pending();
        if (!$pending) {
            return redirect()->route('login')->with('error', 'Sesi verifikasi 2FA habis. Silakan login ulang.');
        }

        $request->validate([
            'code' => ['required', 'string', function ($attribute, $value, $fail) {
                $len = strlen(trim($value));
                if ($len !== 6 && $len !== 10) {
                    $fail('Masukkan kode 6 digit dari aplikasi Authenticator atau recovery code 10 karakter.');
                }
            }],
        ]);

        $user = User::with('employee')->find($pending['user_id']);
        if (!$user || !$user->hasTwoFactorEnabled()) {
            $request->session()->forget('2fa');
            return redirect()->route('login')->with('error', 'Silakan login ulang.');
        }

        $limitKey = "tix-2fa:{$user->id}";
        if (RateLimiter::tooManyAttempts($limitKey, self::MAX_FAILS)) {
            $request->session()->forget('2fa');
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($limitKey) / 60));
            return redirect()->route('login')
                ->with('error', "Terlalu banyak kode 2FA yang salah. Coba login lagi dalam {$minutes} menit.");
        }

        $result = HrxTwoFactor::verify($user, $request->input('code'));

        if (!$result) {
            RateLimiter::hit($limitKey, self::DECAY_SECONDS);
            HrxTwoFactor::log($user, 'failed', $request->ip(), $request->userAgent());
            Log::warning('2FA_FAILED', ['user_id' => $user->id, 'ip' => $request->ip()]);

            $left = max(0, self::MAX_FAILS - RateLimiter::attempts($limitKey));
            return back()->withErrors([
                'code' => 'Kode tidak valid atau sudah dipakai. Tunggu kode berikutnya di aplikasi Authenticator.'
                    . ($left <= 5 ? " Sisa {$left} percobaan." : ''),
            ]);
        }

        RateLimiter::clear($limitKey);
        $request->session()->forget('2fa');

        // Status akun bisa berubah selama menunggu kode
        if ($reason = $user->accessDeniedReason()) {
            return redirect()->route('login')->with('error', $reason);
        }

        HrxTwoFactor::log($user, $result === 'recovery' ? 'recovery_used' : 'verified', $request->ip(), $request->userAgent());
        if ($result === 'recovery') {
            Log::warning('2FA_RECOVERY_USED', ['user_id' => $user->id, 'ip' => $request->ip()]);
        }

        return $auth->completeLogin($request, $user);
    }

    // Login yang menunggu kode 2FA; null bila tidak ada atau sudah lewat 10 menit
    private function pending(): ?array
    {
        $pending = session('2fa');

        if (!is_array($pending) || empty($pending['user_id']) || ($pending['expires_at'] ?? 0) < now()->timestamp) {
            session()->forget('2fa');
            return null;
        }

        return $pending;
    }
}
