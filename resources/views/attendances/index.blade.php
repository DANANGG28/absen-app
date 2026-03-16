@extends('layouts.app')

@section('title', 'Rekap Absensi - Absensi Kelas')
@section('page-title', 'Rekap Absensi Harian')

@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-list-check"></i> &nbsp;Rekap Absensi</h3>
        <a href="{{ route('attendances.create', ['tanggal' => $tanggal]) }}" class="btn btn-primary btn-sm" id="btn-input-absen">
            <i class="fas fa-plus"></i> Input Absensi
        </a>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('attendances.index') }}" class="filter-bar">
            <label style="font-size:13px; font-weight:600; color:#334155;">Tanggal:</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $tanggal }}" id="filter-tanggal">
            <button type="submit" class="btn btn-primary btn-sm" id="btn-filter">
                <i class="fas fa-filter"></i> Filter
            </button>
        </form>

        @if($attendances->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th>Dicatat Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attendances as $index => $att)
                    <tr>
                        <td>{{ $attendances->firstItem() + $index }}</td>
                        <td><strong>{{ $att->student->nis }}</strong></td>
                        <td>{{ $att->student->nama }}</td>
                        <td>
                            <span class="badge badge-{{ $att->status }}">
                                {{ ucfirst($att->status) }}
                            </span>
                        </td>
                        <td>{{ $att->keterangan ?? '-' }}</td>
                        <td>{{ $att->user->name }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination">
            {{ $attendances->appends(['tanggal' => $tanggal])->links() }}
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-clipboard-list"></i>
            <p>Belum ada absensi untuk tanggal {{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
