<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    public function redirect(string $provider): RedirectResponse
    {
        $this->validateProvider($provider);

        // Simpan role & asal halaman ke session
        $role         = request('role', 'consumer');
        $fromRegister = request()->has('role');

        session([
            'oauth_intended_role' => $role,
            'oauth_from_register' => $fromRegister,
        ]);

        cookie()->queue('oauth_role', $role, 5);
        cookie()->queue('oauth_from_register', $fromRegister ? '1' : '0', 5);

        return Socialite::driver($provider)
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function callback(string $provider): RedirectResponse
    {
        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Gagal login dengan ' . ucfirst($provider) . '. Silakan coba lagi.');
        }

        $fromRegister = session('oauth_from_register',
                            request()->cookie('oauth_from_register') === '1');
        $intendedRole = session('oauth_intended_role',
                            request()->cookie('oauth_role') ?? 'consumer');

        session()->forget(['oauth_intended_role', 'oauth_from_register']);

        // ── Cek sudah pernah OAuth ──────────────────────────────────
        $user = User::where('oauth_prov', $provider)
                    ->where('oauth_id', $socialUser->getId())
                    ->first();

        if (!$user) {
            // Cek email sudah terdaftar (akun email+password)
            $user = User::where('email', $socialUser->getEmail())->first();

            if ($user) {
                // Hubungkan OAuth ke akun existing
                $user->update([
                    'oauth_prov'        => $provider,
                    'oauth_id'          => $socialUser->getId(),
                    'photo'             => $user->photo ?? $socialUser->getAvatar(),
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ]);

                Auth::login($user, true);

                return match($user->role) {
                    'admin'    => redirect()->route('admin.dashboard'),
                    'merchant' => $user->merchantProfile
                                    ? redirect()->route('merchant.dashboard')
                                    : redirect()->route('merchant.onboarding'),
                    default    => redirect()->route('consumer.home'),
                };
            }

            // ── Akun baru via Google ─────────────────────────────────
            if ($fromRegister) {
                // Dari halaman Register → langsung buat akun dengan role yang dipilih
                $user = User::create([
                    'name'              => $socialUser->getName() ?? 'User',
                    'email'             => $socialUser->getEmail(),
                    'password'          => Hash::make(Str::random(32)),
                    'role'              => $intendedRole,
                    'photo'             => $socialUser->getAvatar(),
                    'oauth_prov'        => $provider,
                    'oauth_id'          => $socialUser->getId(),
                    'email_verified_at' => now(), // Google sudah verified
                ]);

                Auth::login($user, true);

                return match($intendedRole) {
                    'merchant' => redirect()->route('merchant.onboarding')
                                    ->with('success', 'Akun merchant berhasil dibuat! Lengkapi profil toko Anda.'),
                    default    => redirect()->route('consumer.home')
                                    ->with('success', 'Selamat datang di Sajira! 🎉'),
                };
            }

            // Dari halaman Login → akun belum ada → simpan ke session, minta pilih role
            session([
                'oauth_pending' => [
                    'name'     => $socialUser->getName() ?? 'User',
                    'email'    => $socialUser->getEmail(),
                    'photo'    => $socialUser->getAvatar(),
                    'provider' => $provider,
                    'id'       => $socialUser->getId(),
                ],
            ]);

            return redirect()->route('oauth.choose-role');
        }

        // ── Akun lama → langsung masuk ──────────────────────────────
        // Pastikan email terverifikasi untuk akun OAuth
        if (!$user->email_verified_at) {
            $user->update(['email_verified_at' => now()]);
        }

        Auth::login($user, true);

        return match($user->role) {
            'admin'    => redirect()->route('admin.dashboard'),
            'merchant' => $user->merchantProfile
                            ? redirect()->route('merchant.dashboard')
                            : redirect()->route('merchant.onboarding'),
            default    => redirect()->route('consumer.home'),
        };
    }

    private function validateProvider(string $provider): void
    {
        if (!in_array($provider, ['google', 'facebook'])) {
            abort(404);
        }
    }
}