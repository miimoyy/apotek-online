<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PelangganAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('pelanggan_id')) {
            return redirect()->route('customer.login')->with('error', 'Silakan login terlebih dahulu.');
        }

        return $next($request);
    }
}
