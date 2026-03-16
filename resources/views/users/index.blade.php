@extends('layouts.app')

@section('title', 'Kelola User - Absensi Kelas')
@section('page-title', 'Kelola User')

@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-users-cog"></i> &nbsp;Daftar User</h3>
        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm" id="btn-add-user">
            <i class="fas fa-plus"></i> Tambah User
        </a>
    </div>
    <div class="card-body">
        @if($users->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $index => $user)
                    <tr>
                        <td>{{ $users->firstItem() + $index }}</td>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge {{ $user->role === 'wali_kelas' ? 'badge-wali' : 'badge-sekretaris' }}">
                                {{ $user->role === 'wali_kelas' ? 'Wali Kelas' : 'Sekretaris' }}
                            </span>
                        </td>
                        <td>
                            <div style="display:flex; gap:6px;">
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm" id="btn-edit-user-{{ $user->id }}">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($user->id !== Auth::id())
                                <form action="{{ route('users.destroy', $user) }}" method="POST"
                                      onsubmit="return confirm('Yakin hapus user {{ $user->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" id="btn-delete-user-{{ $user->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination">
            {{ $users->links() }}
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-users"></i>
            <p>Belum ada user.</p>
        </div>
        @endif
    </div>
</div>
@endsection
