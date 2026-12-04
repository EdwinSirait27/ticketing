<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Encryption\Encrypter;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;

/**
 * Verifikasi 2FA memakai data yang dikelola HRX (setup/QR/recovery code dibuat di HRX).
 * Aturannya sama dengan App\Services\TwoFactorVerifier di HRX:
 * - TOTP 6 digit, toleransi 1 jendela, anti replay;
 * - recovery code 10 karakter (bcrypt, daftar dienkripsi), sekali pakai.
 * Secret & recovery code dienkripsi HRX dengan APP_KEY HRX, jadi dibaca dengan services.hrx.app_key.
 */
class HrxTwoFactor
{
    private static ?Encrypter $encrypter = null;

    // Tanpa APP_KEY HRX, kode tidak bisa diverifikasi; login 2FA ditolak (fail closed)
    public static function isConfigured(): bool
    {
        return self::encrypter() !== null;
    }

    /** @return string|null 'totp' | 'recovery' bila valid, null bila tidak */
    public static function verify(User $user, ?string $code): ?string
    {
        $code = strtoupper(trim((string) $code));

        if (strlen($code) === 10) {
            return self::useRecoveryCode($user, $code) ? 'recovery' : null;
        }

        return self::verifyTotp($user, $code) ? 'totp' : null;
    }

    private static function verifyTotp(User $user, string $code): bool
    {
        if (!preg_match('/^\d{6}$/', $code) || !$user->two_factor_secret || !($crypt = self::encrypter())) {
            return false;
        }

        try {
            $secret = $crypt->decrypt($user->two_factor_secret);
        } catch (\Throwable $e) {
            Log::error('2FA_SECRET_DECRYPT_FAILED', ['user_id' => $user->id]);
            return false;
        }

        // Anti replay: kode yang sudah dipakai di Tix tidak bisa dipakai ulang
        $tsKey = "2fa:last-ts:{$user->id}";
        $ts    = (new Google2FA())->verifyKeyNewer($secret, $code, (int) Cache::get($tsKey, 0), 1);

        if ($ts === false) {
            return false;
        }

        Cache::put($tsKey, $ts, now()->addMinutes(10));

        return true;
    }

    // Recovery code sekali pakai: dihapus dari daftar di HRX (dikunci agar tidak dipakai dua kali bersamaan)
    private static function useRecoveryCode(User $user, string $code): bool
    {
        if (!($crypt = self::encrypter())) {
            return false;
        }

        return DB::connection($user->getConnectionName())->transaction(function () use ($user, $code, $crypt) {
            $fresh = User::whereKey($user->getKey())->lockForUpdate()->first();
            if (!$fresh?->two_factor_recovery_codes) {
                return false;
            }

            try {
                $codes = json_decode($crypt->decrypt($fresh->two_factor_recovery_codes), true) ?: [];
            } catch (\Throwable $e) {
                Log::error('2FA_RECOVERY_DECRYPT_FAILED', ['user_id' => $user->id]);
                return false;
            }

            foreach ($codes as $index => $hashed) {
                if (Hash::check($code, $hashed)) {
                    unset($codes[$index]);
                    $fresh->forceFill([
                        'two_factor_recovery_codes' => $crypt->encrypt(json_encode(array_values($codes))),
                    ])->save();

                    return true;
                }
            }

            return false;
        });
    }

    // Catat ke two_factor_logs milik HRX supaya riwayat 2FA tetap di satu tempat
    public static function log(User $user, string $event, ?string $ip, ?string $userAgent): void
    {
        try {
            DB::connection($user->getConnectionName())->table('two_factor_logs')->insert([
                'id'          => (string) Str::uuid7(),
                'user_id'     => $user->id,
                'event'       => $event, // enum HRX: verified | failed | recovery_used
                'ip_address'  => $ip,
                'device_type' => Str::limit('TIX | ' . $userAgent, 250, ''),
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        } catch (\Throwable $e) {
            Log::error('2FA_LOG_FAILED', ['user_id' => $user->id, 'message' => $e->getMessage()]);
        }
    }

    private static function encrypter(): ?Encrypter
    {
        if (self::$encrypter) {
            return self::$encrypter;
        }

        $key = (string) config('services.hrx.app_key');
        if ($key === '') {
            return null;
        }

        if (str_starts_with($key, 'base64:')) {
            $key = base64_decode(substr($key, 7));
        }

        try {
            return self::$encrypter = new Encrypter($key, 'AES-256-CBC');
        } catch (\Throwable $e) {
            Log::error('HRX_APP_KEY_INVALID', ['message' => $e->getMessage()]);
            return null;
        }
    }
}
