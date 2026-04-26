<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    public function __invoke(Request $request): RedirectResponse|View
    {
        if ($request->user()->hasVerifiedEmail()) {
            // Redirect sesuai role setelah verified
            return redirect()->intended($this->redirectByRole($request->user()->role));
        }

        return view('auth.verify-email');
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