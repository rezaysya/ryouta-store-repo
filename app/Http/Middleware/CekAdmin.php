<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Jika user berhasil login tapi emailnya BUKAN email admin kamu
        if ($user && $user->email !== 'admkrisnacahaya@mail.com') {
            auth()->logout(); // Keluarkan paksa session-nya
            abort(403, 'Akses ditolak! Anda bukan admin.');
        }

        return $next($request);
    }
}