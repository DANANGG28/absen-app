@extends('layouts.app')

@section('title', 'Tambah Siswa - Absensi Kelas')
@section('page-title', 'Tambah Siswa')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h3><i class="fas fa-user-plus"></i> &nbsp;Form Tambah Siswa</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('students.store') }}" id="form-create-student">
            @csrf
            <div class="form-group">
                <label for="nis">NIS <span style="color:red;">*</span></label>
                <input type="text" name="nis" id="nis" class="form-control"
                       value="{{ old('nis') }}" placeholder="Masukkan NIS" required>
                @error('nis') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="nama">Nama Lengkap <span style="color:red;">*</span></label>
                <input type="text" name="nama" id="nama" class="form-control"
                       value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required>
                @error('nama') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin <span style="color:red;">*</span></label>
                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="kelas">Kelas <span style="color:red;">*</span></label>
                <input type="text" name="kelas" id="kelas" class="form-control"
                       value="{{ old('kelas') }}" placeholder="Contoh: XII-A" required>
                @error('kelas') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea name="alamat" id="alamat" class="form-control" placeholder="Masukkan alamat">{{ old('alamat') }}</textarea>
                @error('alamat') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div style="display:flex; gap:10px; margin-top:24px;">
                <button type="submit" class="btn btn-primary" id="btn-save">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary" id="btn-cancel">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
