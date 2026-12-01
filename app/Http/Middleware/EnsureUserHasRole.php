<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $activeRole = ($request->hasSession() ? $request->session()->get('active_role') : null) ?: $user->role;

        // Super Admin & Admin SIAKAD memiliki hak akses universal ke seluruh modul (Superadmin Override)
        if (in_array($user->role, ['superadmin', 'admin_siakad', 'admin'], true)
            || in_array($activeRole, ['superadmin', 'admin_siakad', 'admin'], true)) {
            return $next($request);
        }

        // Normalisasi alias role
        $normalizedRoles = $roles;
        $aliases = [
            'admin_siakad' => ['admin'],
            'admin' => ['admin_siakad'],
            'akademik' => ['admin_akademik'],
            'admin_wr2' => ['wr2', 'wr_2'],
            'admin_wr3' => ['wr3', 'wr_3'],
            'dosen' => ['lecturer'],
            'asisten_dosen' => ['asdos'],
            'tu' => ['tata_usaha'],
        ];

        foreach ($roles as $r) {
            if (isset($aliases[$r])) {
                foreach ($aliases[$r] as $alias) {
                    if (! in_array($alias, $normalizedRoles, true)) {
                        $normalizedRoles[] = $alias;
                    }
                }
            }
        }

        // Cek apakah activeRole atau salah satu role yang dimiliki user cocok
        $userRoleKeys = array_column($user->available_roles, 'key');
        $allowed = in_array($activeRole, $normalizedRoles, true)
            || count(array_intersect($userRoleKeys, $normalizedRoles)) > 0;

        if (! $allowed) {
            abort(403, 'Akses Ditolak: Peran ('.($user->role_label ?? $activeRole).') tidak memiliki izin untuk membuka halaman ini.');
        }

        return $next($request);
    }
}
