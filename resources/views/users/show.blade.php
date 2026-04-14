{{-- resources/views/users/show.blade.php --}}

@extends('layouts.app')

@section('title', 'Detail User')

@section('header', 'Detail User')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
<li class="breadcrumb-item active">Detail User</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Informasi User</h3>
                <div class="card-tools ml-auto">
                    @can('User Edit')
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    @endcan
                    <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="35%">Username</th>
                        <td>{{ $user->username }}</td>
                    </tr>

                    <tr>
                        <th>Employee</th>
                        <td>{{ $user->employee->name ?? '-' }} ({{ $user->employee->employee_code ?? '-' }})</td>
                    </tr>
                    <tr>
                        <th>Roles</th>
                        <td>
                            @foreach($user->roles as $role)
                            <span class="badge badge-danger">{{ $role->name }}</span>
                            @endforeach
                        </td>
                    </tr>
                    @if($user->employee)
                    <tr>
                        <th>Divisi</th>
                        <td>{{ $user->employee->division->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Departemen</th>
                        <td>{{ $user->employee->department->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Bagian</th>
                        <td>{{ $user->employee->section->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Posisi</th>
                        <td>{{ $user->employee->position->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status Karyawan</th>
                        <td>
                            @if($user->employee->status == 'active')
                            <span class="badge badge-success">Aktif</span>
                            @elseif($user->employee->status == 'inactive')
                            <span class="badge badge-warning">Tidak Aktif</span>
                            @elseif($user->employee->status == 'resigned')
                            <span class="badge badge-danger">Mengundurkan Diri</span>
                            @else
                            <span class="badge badge-dark">Diberhentikan</span>
                            @endif
                        </td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection