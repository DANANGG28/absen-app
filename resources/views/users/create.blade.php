@extends('layouts.app')

@section('title', 'Tambah User - Absensi Kelas')
@section('page-title', 'Tambah User')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h3><i class="fas fa-user-plus"></i> &nbsp;Form Tambah User</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('users.store') }}" id="form-create-user">
            @csrf
            <div class="form-group">
                <label for="name">Nama <span style="color:red;">*</span></label>
                <input type="text" name="name" id="name" class="form-control"
                       value="{{ old('name') }}" placeholder="Masukkan nama" required>
                @error('name') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email <span style="color:red;">*</span></label>
                <input type="email" name="email" id="email" class="form-control"
                       value="{{ old('email') }}" placeholder="Masukkan email" required>
                @error('email') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="role">Role <span style="color:red;">*</span></label>
                <select name="role" id="role" class="form-control" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="wali_kelas" {{ old('role') === 'wali_kelas' ? 'selected' : '' }}>Wali Kelas (Superadmin)</option>
                    <option value="sekretaris" {{ old('role') === 'sekretaris' ? 'selected' : '' }}>Sekretaris (Admin)</option>
                </select>
                @error('role') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="password">Password <span style="color:red;">*</span></label>
                <input type="password" name="password" id="password" class="form-control"
                       placeholder="Minimal 6 karakter" required>
                @error('password') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password <span style="color:red;">*</span></label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                       placeholder="Ulangi password" required>
            </div>

            <div style="display:flex; gap:10px; margin-top:24px;">
                <button type="submit" class="btn btn-primary" id="btn-save-user">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary" id="btn-cancel-user">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
