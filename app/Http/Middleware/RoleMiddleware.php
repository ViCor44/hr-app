<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        // Se não estiver autenticado
        if (!$user) {
            return redirect('/login');
        }

        // Apenas utilizadores aprovados podem entrar
        if ($user->status !== 'approved') {
            auth()->logout();
            return redirect('/login')->withErrors([
                'email' => 'A sua conta ainda não foi aprovada por um administrador.',
            ]);
        }

        // Se o utilizador tiver um dos roles permitidos
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Caso contrário, bloqueia
        abort(403, 'Acesso negado.');
    }
}
