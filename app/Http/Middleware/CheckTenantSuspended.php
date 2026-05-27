<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTenantSuspended
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!function_exists('tenant') || !tenant()) {
            return $next($request);
        }

        $data   = tenant()->data ?? [];
        $status = $data['status'] ?? 'active';

        if ($status === 'suspended') {
            return response()->view('tenant-suspended', [], 503);
        }

        return $next($request);
    }
}
