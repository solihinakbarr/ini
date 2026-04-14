{{-- resources/views/employees/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Karyawan')

@section('header', 'Karyawan')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item active">Karyawan</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-danger card-outline">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Daftar Karyawan</h3>
                <div class="card-tools ml-auto">
                    @can('Karyawan Create')
                    <a href="{{ route('employees.create') }}" class="btn btn-danger btn-sm">Tambah Karyawan</a>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>NIK</th>
                                <th>Nama</th>
                                <th>Divisi</th>
                                <th>Departemen</th>
                                <th>Bagian</th>
                                <th>Posisi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employees as $employee)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $employee->employee_code }}</td>
                                <td>{{ $employee->name }}</td>
                                <td>{{ $employee->division->code ?? '-' }}</td>
                                <td>{{ $employee->department->code ?? '-' }}</td>
                                <td>{{ $employee->section->name ?? '-' }}</td>
                                <td>{{ $employee->position->name ?? '-' }}</td>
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
                                <td>
                                    @can('Karyawan Index')
                                    <a href="{{ route('employees.show', $employee->id) }}" class="btn btn-info btn-sm">Detail</a>
                                    @endcan

                                    @can('Karyawan Edit')
                                    <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    @endcan

                                    @can('Karyawan Delete')
                                    <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                    </form>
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
@endsection