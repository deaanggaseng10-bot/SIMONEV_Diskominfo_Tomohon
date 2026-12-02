<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (empty($roles)) {
            return $next($request);
        }

        $normalizedRole = $this->normalizeRole((string) ($user->role ?? ''));

        $allowedRoles = [];
        foreach ($roles as $roleGroup) {
            foreach (explode('|', $roleGroup) as $r) {
                $allowedRoles[] = $this->normalizeRole($r);
            }
        }

        if (! in_array($normalizedRole, $allowedRoles, true)) {
            abort(403, 'Anda tidak memiliki hak akses untuk melakukan aksi ini.');
        }

        return $next($request);
    }

    private function normalizeRole(string $raw): string
    {
        $clean = strtolower(trim($raw));

        return match ($clean) {
            'admin', 'administrator', 'superadmin', 'super_admin' => 'administrator',
            'operator', 'operator_bidang', 'operator bidang', 'op_bidang' => 'operator',
            'pimpinan', 'kepala_dinas', 'kadis' => 'pimpinan',
            default => str_replace(' ', '_', $clean),
        };
    }
}