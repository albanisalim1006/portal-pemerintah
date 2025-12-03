<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengaduan;
use App\Models\Tanggapan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('petugas.dashboard', compact('user'));
    }

    public function dataChartPengaduanTanggapan()
    {
        // Hitung hanya pengaduan ACTIVE
        $totalPengaduan = Pengaduan::where('status', 'active')->count();

        // Hitung hanya tanggapan dari pengaduan yang ACTIVE
        $totalTanggapan = Tanggapan::whereHas('pengaduan', function ($q) {
            $q->where('status', 'active');
        })->count();

        return response()->json([
            'labels' => ['Total Pengaduan Active', 'Total Tanggapan'],
            'data' => [$totalPengaduan, $totalTanggapan]
        ]);
    }
}
