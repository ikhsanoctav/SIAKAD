<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RoleSwitchController extends Controller
{
    /**
     * Switch active role for multi-role accounts (or assignment-based Asisten Dosen).
     */
    public function switch(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'string'],
        ]);

        $user = $request->user();
        $allowedKeys = array_column($user->available_roles, 'key');

        if (! in_array($data['role'], $allowedKeys, true) && ! $user->isSuperAdmin()) {
            abort(403, 'Anda tidak memiliki hak akses untuk peran tersebut.');
        }

        $oldRole = $request->session()->get('active_role') ?: $user->role;
        $request->session()->put('active_role', $data['role']);

        AuditLogService::record(
            $request,
            'auth.role_switched',
            'User',
            $user->id,
            'Pengguna mengganti peran aktif sesi',
            ['active_role' => $oldRole],
            ['active_role' => $data['role']]
        );

        return redirect()->route('siakad.portal')
            ->with('success', 'Peran aktif berhasil dialihkan ke: '.User::labelForRole($data['role']));
    }
}
