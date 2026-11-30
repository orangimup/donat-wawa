<?php

namespace App\Http\Middleware;

use App\Models\StoreSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ShareStoreStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        View::share('storeStatus', StoreSetting::current()->publicStatus());

        return $next($request);
    }
}
