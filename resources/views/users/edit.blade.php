@extends('layouts.app')

@section('title', 'Edit User - Absensi Kelas')
@section('page-title', 'Edit User')

@section('content')
<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h3><i class="fas fa-user-edit"></i> &nbsp;Edit User</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('users.update', $user) }}" id="form-edit-user">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Nama <span style="color:red;">*</span></label>
                <input type="text" name="name" id="name" class="form-control"
                       value="{{ old('name', $user->name) }}" required>
                @error('name') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email <span style="color:red;">*</span></label>
                <input type="email" name="email" id="email" class="form-control"
                       value="{{ old('email', $user->email) }}" required>
                @error('email') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="role">Role <span style="color:red;">*</span></label>
                <select name="role" id="role" class="form-control" required>
                    <option value="wali_kelas" {{ old('role', $user->role) === 'wali_kelas' ? 'selected' : '' }}>Wali Kelas (Superadmin)</option>
                    <option value="sekretaris" {{ old('role', $user->role) === 'sekretaris' ? 'selected' : '' }}>Sekretaris (Admin)</option>
                </select>
                @error('role') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="password">Password <small style="color:#94a3b8;">(kosongkan jika tidak ingin mengubah)</small></label>
                <input type="password" name="password" id="password" class="form-control"
                       placeholder="Masukkan password baru">
                @error('password') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                       placeholder="Ulangi password baru">
            </div>

            <div style="display:flex; gap:10px; margin-top:24px;">
                <button type="submit" class="btn btn-primary" id="btn-update-user">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary" id="btn-cancel-user">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
