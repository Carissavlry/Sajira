<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifyEmailController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user() ?? User::find($request->route('id'));

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Link verifikasi tidak valid.');
        }

        // Jika link dibuka langsung dari Gmail saat user belum login, login otomatis lebih dulu.
        if (!$request->user()) {
            if (!hash_equals(
                (string) $request->route('hash'),
                sha1($user->getEmailForVerification())
            )) {
                return redirect()->route('login')
                    ->with('error', 'Link verifikasi tidak valid.');
            }

            Auth::login($user, true);
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended($this->redirectByRole($user->role))
                ->with('success', 'Email sudah terverifikasi. Selamat datang kembali di Sajira.');
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return redirect()->intended($this->redirectByRole($user->role))
            ->with('success', 'Email berhasil diverifikasi. Selamat datang di Sajira.');
    }

    private function redirectByRole(string $role): string
    {
        return match ($role) {
            'admin' => route('admin.dashboard'),
            'merchant' => route('merchant.onboarding'),
            default => route('consumer.home'),
        };
    }
}
