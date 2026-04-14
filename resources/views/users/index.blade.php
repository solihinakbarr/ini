{{-- resources/views/users/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Users')

@section('header', 'Users')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item active">Users</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-danger card-outline">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Daftar Users</h3>
                <div class="card-tools ml-auto">
                    @can('User Create')
                    <a href="{{ route('users.create') }}" class="btn btn-danger btn-sm">Tambah User</a>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Username</th>
                                <th>Employee</th>
                                <th>Roles</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $user->username }}</td>
                                <td>{{ $user->employee->name ?? '-' }} ({{ $user->employee->employee_code ?? '-' }})</td>
                                <td>
                                    @foreach($user->roles as $role)
                                    <span class="badge badge-danger">{{ $role->name }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    @can('User Index')
                                    <a href="{{ route('users.show', $user->id) }}" class="btn btn-info btn-sm">Detail</a>
                                    @endcan

                                    @can('User Edit')
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <button type="button" class="btn btn-primary btn-sm" onclick="resetPassword({{ $user->id }})">Reset Password</button>
                                    @endcan

                                    @can('User Delete')
                                    @if(!in_array($user->username, ['admin', 'superadmin']))
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                    </form>
                                    @else
                                    <button class="btn btn-secondary btn-sm" disabled>Hapus</button>
                                    @endif
                                    @endcan
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="resetPasswordForm" action="" method="POST" style="display:none;">
    @csrf
</form>

<script>
    function resetPassword(userId) {
        if (confirm('Reset password user ini menjadi default (password123)?')) {
            var form = document.getElementById('resetPasswordForm');
            form.action = '/users/' + userId + '/reset-password';
            form.submit();
        }
    }
</script>
@endsection