<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Attendance;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Student::count();
        $today = Carbon::today()->toDateString();

        $hadirHariIni = Attendance::where('tanggal', $today)->where('status', 'hadir')->count();
        $izinHariIni = Attendance::where('tanggal', $today)->where('status', 'izin')->count();
        $sakitHariIni = Attendance::where('tanggal', $today)->where('status', 'sakit')->count();
        $alfaHariIni = Attendance::where('tanggal', $today)->where('status', 'alfa')->count();

        $recentAttendances = Attendance::with('student')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'totalSiswa',
            'hadirHariIni',
            'izinHariIni',
            'sakitHariIni',
            'alfaHariIni',
            'recentAttendances'
        ));
    }
}
