<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Auth;

class CheckSystemMaintenance
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Ambil status maintenance dari database
        // Kita gunakan cache sebentar agar tidak query DB setiap detik (opsional, tapi bagus untuk performa)
        // Di sini kita query langsung agar perubahan terasa instan
        $maintenance = SystemSetting::where('key', 'maintenance_mode')->value('value');

        // 2. Cek Logika:
        // Jika Maintenance Aktif (1) DAN User yang login BUKAN 'admin'
        if ($maintenance == '1') {
            
            // Izinkan Admin lewat
            if (Auth::check() && Auth::user()->role === 'admin') {
                return $next($request);
            }

            // Blokir Staff / User Biasa
            // Tampilkan halaman 503 (Service Unavailable)
            abort(503, 'Sistem Sedang Dalam Pemeliharaan');
        }

        return $next($request);
    }
}