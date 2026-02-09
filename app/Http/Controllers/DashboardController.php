<?php

namespace App\Http\Controllers;

use App\Models\Pindah;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        // Jika admin, tampilkan statistik
        if (Auth::user()->role === 'admin') {
            $stats = [
                'total_pengajuan' => Pindah::count(),
                'pengajuan_diajukan' => Pindah::where('status', 'diajukan')->count(),
                'pengajuan_verifikasi' => Pindah::where('status', 'verifikasi')->count(),
                'pengajuan_diterima' => Pindah::where('status', 'diterima')->count(),
                'pengajuan_ditolak' => Pindah::where('status', 'ditolak')->count(),
                'total_users' => User::where('role', '!=', 'admin')->count(),
                'pengajuan_hari_ini' => Pindah::whereDate('created_at', today())->count(),
                'pengajuan_bulan_ini' => Pindah::whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)->count(),
            ];
            
            return view('dashboard', compact('stats'));
        }
        
        return view('dashboard');
    }
}
