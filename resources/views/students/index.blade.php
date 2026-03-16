@extends('layouts.app')

@section('title', 'Data Siswa - Absensi Kelas')
@section('page-title', 'Data Siswa')

@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-user-graduate"></i> &nbsp;Daftar Siswa</h3>
        @if(Auth::user()->isWaliKelas())
        <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm" id="btn-add-student">
            <i class="fas fa-plus"></i> Tambah Siswa
        </a>
        @endif
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('students.index') }}" class="filter-bar">
            <input type="text" name="search" class="form-control" placeholder="Cari nama, NIS, atau kelas..."
                   value="{{ request('search') }}" style="width: 300px;" id="search-input">
            <button type="submit" class="btn btn-primary btn-sm" id="btn-search">
                <i class="fas fa-search"></i> Cari
            </button>
            @if(request('search'))
            <a href="{{ route('students.index') }}" class="btn btn-secondary btn-sm" id="btn-reset">
                <i class="fas fa-times"></i> Reset
            </a>
            @endif
        </form>

        @if($students->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>L/P</th>
                        <th>Kelas</th>
                        <th>Alamat</th>
                        @if(Auth::user()->isWaliKelas())
                        <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $index => $student)
                    <tr>
                        <td>{{ $students->firstItem() + $index }}</td>
                        <td><strong>{{ $student->nis }}</strong></td>
                        <td>{{ $student->nama }}</td>
                        <td>
                            <span class="badge {{ $student->jenis_kelamin === 'L' ? 'badge-izin' : 'badge-sakit' }}">
                                {{ $student->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                            </span>
                        </td>
                        <td>{{ $student->kelas }}</td>
                        <td>{{ $student->alamat ?? '-' }}</td>
                        @if(Auth::user()->isWaliKelas())
                        <td>
                            <div style="display:flex; gap:6px;">
                                <a href="{{ route('students.edit', $student) }}" class="btn btn-warning btn-sm" id="btn-edit-{{ $student->id }}">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST"
                                      onsubmit="return confirm('Yakin hapus siswa {{ $student->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" id="btn-delete-{{ $student->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination">
            {{ $students->links() }}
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
