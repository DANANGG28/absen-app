@extends('layouts.app')

@section('title', 'Edit Siswa - Absensi Kelas')
@section('page-title', 'Edit Siswa')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h3><i class="fas fa-user-edit"></i> &nbsp;Edit Data Siswa</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('students.update', $student) }}" id="form-edit-student">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="nis">NIS <span style="color:red;">*</span></label>
                <input type="text" name="nis" id="nis" class="form-control"
                       value="{{ old('nis', $student->nis) }}" required>
                @error('nis') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="nama">Nama Lengkap <span style="color:red;">*</span></label>
                <input type="text" name="nama" id="nama" class="form-control"
                       value="{{ old('nama', $student->nama) }}" required>
                @error('nama') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin <span style="color:red;">*</span></label>
                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                    <option value="L" {{ old('jenis_kelamin', $student->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin', $student->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="kelas">Kelas <span style="color:red;">*</span></label>
                <input type="text" name="kelas" id="kelas" class="form-control"
                       value="{{ old('kelas', $student->kelas) }}" required>
                @error('kelas') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea name="alamat" id="alamat" class="form-control">{{ old('alamat', $student->alamat) }}</textarea>
                @error('alamat') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div style="display:flex; gap:10px; margin-top:24px;">
                <button type="submit" class="btn btn-primary" id="btn-update">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary" id="btn-cancel">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
