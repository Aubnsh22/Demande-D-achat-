<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $userRoleId = $user->role_id;

        // Conversion des noms de rôles en IDs
        $roleMap = [
            'employee' => 1,
            'responsable' => 2,
            'directeur' => 3,
            'service_achat' => 4,
            'admin' => 5,
            'comptable' => 6,
        ];

        // Vérifier si l'utilisateur a l'un des rôles autorisés
        foreach ($roles as $role) {
            if (isset($roleMap[$role]) && $roleMap[$role] == $userRoleId) {
                return $next($request);
            }
        }

        // Si l'utilisateur n'a pas le bon rôle, rediriger vers son dashboard
        return $this->redirectToUserDashboard($userRoleId);
    }

    /**
     * Redirige l'utilisateur vers son dashboard approprié
     */
    private function redirectToUserDashboard($roleId)
    {
        $dashboards = [
            1 => 'employee.home',
            2 => 'responsable.home',
            3 => 'directeur.home',
            4 => 'service_achat.home',
            5 => 'admin.home',
            6 => 'comptable.home',
        ];

        if (isset($dashboards[$roleId])) {
            return redirect()->route($dashboards[$roleId])
                ->with('error', 'Vous n\'avez pas accès à cette page.');
        }

        return redirect()->route('login')
            ->with('error', 'Rôle non reconnu.');
    }
}
