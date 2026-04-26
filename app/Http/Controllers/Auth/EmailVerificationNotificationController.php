<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended($this->redirectByRole($request->user()->role));
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent')
            ->with('success', 'Link verifikasi baru sudah dikirim ke email Anda. Cek inbox Gmail atau folder spam.');
    }

    private function redirectByRole(string $role): string
    {
        return match($role) {
            'admin'    => route('admin.dashboard'),
            'merchant' => route('merchant.onboarding'),
            default    => route('consumer.home'),
        };
    }
}
