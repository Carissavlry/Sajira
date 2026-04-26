<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMerchantStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Belum punya profil merchant → onboarding
        if (!$user->merchantProfile) {
            return redirect()->route('merchant.onboarding')
                ->with('info', 'Silakan lengkapi profil toko Anda terlebih dahulu.');
        }

        $profile = $user->merchantProfile;

        // Suspended → halaman khusus suspended
        if ($profile->isSuspended()) {
            return redirect()->route('merchant.suspended');
        }

        // Belum approved → halaman pending
        if (!$profile->isApproved()) {
            return redirect()->route('merchant.pending');
        }

        return $next($request);
    }
}