<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Middleware de restriction d'accès par rôle.
 * Utilisation dans les routes : ->middleware('role:superviseur,accueil')
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'message' => 'Non authentifié.',
            ], 401);
        }

        if (!empty($roles) && !$user->aLeRole(...$roles)) {
            return response()->json([
                'message' => "Accès refusé : rôle '{$user->role}' non autorisé pour cette action.",
            ], 403);
        }

        return $next($request);
    }
}
