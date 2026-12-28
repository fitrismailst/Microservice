<?php

namespace App\Http\Middleware;

use App\Models\StaffRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || $user->user_type !== 'staff') {
            return response()->json(['message' => 'Akses khusus staf.'], 403);
        }

        $staff = StaffRole::where('id_penduduk', trim((string) $user->identifier))
            ->whereIn('role', $roles)
            ->where('is_active', true)
            ->first();

        if (! $staff) {
            return response()->json([
                'message' => 'Anda tidak memiliki hak akses untuk peran ini.',
            ], 403);
        }

        $request->attributes->set('staff_role', $staff);

        return $next($request);
    }
}
