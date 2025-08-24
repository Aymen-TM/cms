<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\PackagePurchase;
use Illuminate\Support\Facades\Auth;

class CheckPackageExpiration
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        
        // Skip for guest users or specific routes
        if (!$user || in_array($request->route()->getName(), ['customer_package', 'customer_free_enroll', 'customer_logout', 'customer_login', 'customer_register'])) {
            return $next($request);
        }
        
        // Check if user is active
        if ($user->status == 0) {
            Auth::logout();
            return redirect()->route('front_pricing')
                ->with('error', 'Votre compte a été désactivé. Veuillez contacter le support.');
        }
        
        // Check if package is expired
        $package = PackagePurchase::where('user_id', $user->id)
            ->where('currently_active', 1)
            ->first();
            
        if ($package && now()->gt($package->package_end_date)) {
            // Update user status to inactive
            $user->status = 0;
            $user->save();
            
            Auth::logout();
            return redirect()->route('front_pricing')
                ->with('error', 'Votre forfait a expiré et votre compte a été désactivé. Veuillez contacter le support pour renouveler votre abonnement.');
        }
        
        return $next($request);
    }
}
