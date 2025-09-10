<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserRole
{
    public function handle(Request $request, Closure $next, ...$types): Response
    {        
        if(Auth::check() && in_array(Auth::user()->role,$types)){
            return $next($request);
        }else if(Auth::user()->role == 1){
            return redirect()->route('profile.edit');
        }else if(Auth::user()->role == 2){
            return redirect()->route('users.index');
        }
        abort(403, 'Unauthorised access !');        
    }

    // ==================
    /*
    public function handle(Request $request, Closure $next, ...$types): Response
    {
        $user = $request->user();
        if (! $user || ! in_array($user->usertype, $types)) {
            return $this->redirectByUserType($user->usertype);
            // abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }

    protected function redirectByUserType($usertype)
    {
        $redirects = [
            1 => 'users.index',    // Admin users
            2 => 'home',     // Managers
            3 => 'home',       // Regular users
            4 => 'home',      // Guests
            5 => 'dashboard.index',      // Special access
        ];

        // Default redirect if usertype not mapped
        $route = $redirects[$usertype] ?? 'home';

        return redirect()->route($route);
    }
        */

}
// 