@extends('layouts.app')

@section('title', 'Input Absensi - Absensi Kelas')
@section('page-title', 'Input Absensi')

@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-plus-circle"></i> &nbsp;Input Absensi Kelas</h3>
    </div>
    <div class="card-body">
        @if($students->count() === 0)
        <div class="empty-state">
            <i class="fas fa-user-graduate"></i>
            <p>Belum ada data siswa. Silakan tambahkan siswa terlebih dahulu.</p>
        </div>
        @else
        <form method="POST" action="{{ route('attendances.store') }}" id="form-absensi">
            @csrf
            <div class="filter-bar">
                <label style="font-size:13px; font-weight:600; color:#334155;">Tanggal:</label>
                <input type="date" name="tanggal" class="form-control" value="{{ $tanggal }}" id="input-tanggal" required>
                <button type="button" class="btn btn-secondary btn-sm" onclick="setAllStatus('hadir')" id="btn-all-hadir">
                    <i class="fas fa-check-double"></i> Semua Hadir
                </button>
            </div>

            @error('tanggal') <div class="form-error" style="margin-bottom:16px;">{{ $message }}</div> @enderror

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $index => $student)
                        <tr style="{{ in_array($student->id, $absenIds) ? 'background:#f0fdf4;' : '' }}">
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $student->nis }}</strong></td>
                            <td>{{ $student->nama }}</td>
                            <td>
                                <input type="hidden" name="attendances[{{ $index }}][student_id]" value="{{ $student->id }}">
                                <select name="attendances[{{ $index }}][status]" class="form-control status-select"
                                        id="status-{{ $student->id }}" style="width:120px;" required>
                                    <option value="hadir" {{ in_array($student->id, $absenIds) ? '' : 'selected' }}>Hadir</option>
                                    <option value="izin">Izin</option>
                                    <option value="sakit">Sakit</option>
                                    <option value="alfa">Alfa</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="attendances[{{ $index }}][keterangan]"
                                       class="form-control" placeholder="Opsional"
                                       id="keterangan-{{ $student->id }}" style="width:200px;">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top:24px; display:flex; gap:10px;">
                <button type="submit" class="btn btn-success" id="btn-save-absen">
                    <i class="fas fa-save"></i> Simpan Absensi
                </button>
                <a href="{{ route('attendances.index') }}" class="btn btn-secondary" id="btn-cancel-absen">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
function setAllStatus(status) {
    document.querySelectorAll('.status-select').forEach(select => {
        select.value = status;
    });
}
</script>
@endsection
