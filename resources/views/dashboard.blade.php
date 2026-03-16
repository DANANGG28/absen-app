@extends('layouts.app')

@section('title', 'Dashboard - Absensi Kelas')
@section('page-title', 'Dashboard')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon total">
            <i class="fas fa-user-graduate"></i>
        </div>
        <div class="stat-info">
            <h4>{{ $totalSiswa }}</h4>
            <p>Total Siswa</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon hadir">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h4>{{ $hadirHariIni }}</h4>
            <p>Hadir Hari Ini</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon izin">
            <i class="fas fa-envelope"></i>
        </div>
        <div class="stat-info">
            <h4>{{ $izinHariIni }}</h4>
            <p>Izin Hari Ini</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon sakit">
            <i class="fas fa-medkit"></i>
        </div>
        <div class="stat-info">
            <h4>{{ $sakitHariIni }}</h4>
            <p>Sakit Hari Ini</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon alfa">
            <i class="fas fa-times-circle"></i>
        </div>
        <div class="stat-info">
            <h4>{{ $alfaHariIni }}</h4>
            <p>Alfa Hari Ini</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-history"></i> &nbsp;Absensi Terbaru</h3>
    </div>
    <div class="card-body">
        @if($recentAttendances->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentAttendances as $attendance)
                    <tr>
                        <td>{{ $attendance->tanggal->format('d/m/Y') }}</td>
                        <td>{{ $attendance->student->nis }}</td>
                        <td>{{ $attendance->student->nama }}</td>
                        <td>
                            <span class="badge badge-{{ $attendance->status }}">
                                {{ ucfirst($attendance->status) }}
                            </span>
                        </td>
                        <td>{{ $attendance->keterangan ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-clipboard-list"></i>
            <p>Belum ada data absensi. Mulai input absensi hari ini!</p>
        </div>
        @endif
    </div>
</div>
@endsection
