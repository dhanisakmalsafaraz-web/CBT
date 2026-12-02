<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PastikanPenempatanAktif
{
    public function handle(Request $request, Closure $next, string ...$statusDiizinkan): Response
    {
        $user = $request->user();
        if (! $user || ! $user->siswa) {
            return redirect()->route('login');
        }

        $daftarStatus = count($statusDiizinkan) > 0 ? $statusDiizinkan : ['disetujui'];

        $punyaPenempatan = $user->siswa->penempatans()
            ->whereIn('status', $daftarStatus)
            ->exists();

        // Arahkan siswa ke halaman pengajuan jika penempatan belum aktif
        if (! $punyaPenempatan) {
            return redirect()
                ->route('siswa.penempatan.index')
                ->with('galat', 'Halaman ini hanya tersedia setelah pengajuan penempatan PKL disetujui.');
        }

        return $next($request);
    }
}
