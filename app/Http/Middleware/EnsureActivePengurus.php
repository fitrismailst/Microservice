<?php

namespace App\Http\Middleware;

use App\Models\SkVerification;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActivePengurus
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->user_type !== 'mahasiswa') {
            return response()->json(['message' => 'Hanya untuk mahasiswa.'], 403);
        }

        $activeSk = SkVerification::where('nim', $user->identifier)
            ->where('status', 'approved')
            ->first();

        if (! $activeSk) {
            return response()->json([
                'message' => 'Akses ditolak. SK kepengurusan Anda belum disetujui Admin.',
            ], 403);
        }

        // Sisipkan ormawa_id ke request agar controller tinggal pakai
        $request->attributes->set('ormawa_id', $activeSk->ormawa_id);

        return $next($request);
    }
}
