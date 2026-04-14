{{-- resources/views/employees/show.blade.php --}}

@extends('layouts.app')

@section('title', 'Detail Karyawan')

@section('header', 'Detail Karyawan')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Karyawan</a></li>
<li class="breadcrumb-item active">Detail Karyawan</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger card-outline">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Informasi Karyawan</h3>
                <div class="card-tools ml-auto">
                    @can('Karyawan Edit')
                    <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    @endcan
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="35%">Kode Karyawan</th>
                        <td>{{ $employee->employee_code }}</td>
                    </tr>
                    <tr>
                        <th>Nama Lengkap</th>
                        <td>{{ $employee->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $employee->email }}</td>
                    </tr>
                    <tr>
                        <th>No. Telepon</th>
                        <td>{{ $employee->phone ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Divisi</th>
                        <td>{{ $employee->division->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Departemen</th>
                        <td>{{ $employee->department->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Bagian</th>
                        <td>{{ $employee->section->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Posisi</th>
                        <td>{{ $employee->position->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($employee->status == 'active')
                            <span class="badge badge-success">Aktif</span>
                            @elseif($employee->status == 'inactive')
                            <span class="badge badge-warning">Tidak Aktif</span>
                            @elseif($employee->status == 'resigned')
                            <span class="badge badge-danger">Mengundurkan Diri</span>
                            @else
                            <span class="badge badge-dark">Diberhentikan</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection