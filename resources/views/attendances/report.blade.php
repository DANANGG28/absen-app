@extends('layouts.app')

@section('title', 'Laporan Bulanan - Absensi Kelas')
@section('page-title', 'Laporan Absensi Bulanan')

@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-chart-bar"></i> &nbsp;Laporan Bulanan</h3>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('attendances.report') }}" class="filter-bar">
            <label style="font-size:13px; font-weight:600; color:#334155;">Bulan:</label>
            <select name="bulan" class="form-control" id="filter-bulan">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
            <label style="font-size:13px; font-weight:600; color:#334155;">Tahun:</label>
            <select name="tahun" class="form-control" id="filter-tahun">
                @for($y = date('Y') - 2; $y <= date('Y') + 1; $y++)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <button type="submit" class="btn btn-primary btn-sm" id="btn-filter-report">
                <i class="fas fa-filter"></i> Tampilkan
            </button>
        </form>

        @if($students->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th style="text-align:center; background:#d1fae5; color:#065f46;">H</th>
                        <th style="text-align:center; background:#dbeafe; color:#1e40af;">I</th>
                        <th style="text-align:center; background:#fef3c7; color:#92400e;">S</th>
                        <th style="text-align:center; background:#fee2e2; color:#991b1b;">A</th>
                        <th style="text-align:center;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $index => $student)
                    @php
                        $studentAttendances = $attendances->get($student->id, collect());
                        $hadir = $studentAttendances->where('status', 'hadir')->count();
                        $izin = $studentAttendances->where('status', 'izin')->count();
                        $sakit = $studentAttendances->where('status', 'sakit')->count();
                        $alfa = $studentAttendances->where('status', 'alfa')->count();
                        $total = $hadir + $izin + $sakit + $alfa;
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $student->nis }}</strong></td>
                        <td>{{ $student->nama }}</td>
                        <td style="text-align:center;">
                            <span class="badge badge-hadir">{{ $hadir }}</span>
                        </td>
                        <td style="text-align:center;">
                            <span class="badge badge-izin">{{ $izin }}</span>
                        </td>
                        <td style="text-align:center;">
                            <span class="badge badge-sakit">{{ $sakit }}</span>
                        </td>
                        <td style="text-align:center;">
                            <span class="badge badge-alfa">{{ $alfa }}</span>
                        </td>
                        <td style="text-align:center;">
                            <strong>{{ $total }}</strong>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-user-graduate"></i>
            <p>Belum ada data siswa.</p>
        </div>
        @endif
    </div>
</div>
@endsection
