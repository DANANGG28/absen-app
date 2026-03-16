<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal', Carbon::today()->toDateString());

        $attendances = Attendance::with(['student', 'user'])
            ->where('tanggal', $tanggal)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('attendances.index', compact('attendances', 'tanggal'));
    }

    public function create()
    {
        $tanggal = request('tanggal', Carbon::today()->toDateString());
        $students = Student::orderBy('nama')->get();

        // Get students yang sudah diabsen hari ini
        $absenIds = Attendance::where('tanggal', $tanggal)
            ->pluck('student_id')
            ->toArray();

        return view('attendances.create', compact('students', 'tanggal', 'absenIds'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'attendances' => 'required|array',
            'attendances.*.student_id' => 'required|exists:students,id',
            'attendances.*.status' => 'required|in:hadir,izin,sakit,alfa',
            'attendances.*.keterangan' => 'nullable|max:255',
        ]);

        foreach ($validated['attendances'] as $data) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $data['student_id'],
                    'tanggal' => $validated['tanggal'],
                ],
                [
                    'status' => $data['status'],
                    'keterangan' => $data['keterangan'] ?? null,
                    'user_id' => auth()->id(),
                ]
            );
        }

        return redirect()->route('attendances.index', ['tanggal' => $validated['tanggal']])
            ->with('success', 'Absensi berhasil disimpan!');
    }

    public function report(Request $request)
    {
        $bulan = $request->get('bulan', Carbon::now()->month);
        $tahun = $request->get('tahun', Carbon::now()->year);

        $students = Student::orderBy('nama')->get();

        $startDate = Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        $daysInMonth = $startDate->daysInMonth;

        $attendances = Attendance::whereBetween('tanggal', [$startDate, $endDate])
            ->get()
            ->groupBy('student_id');

        return view('attendances.report', compact(
            'students',
            'attendances',
            'bulan',
            'tahun',
            'daysInMonth',
            'startDate'
        ));
    }
}
