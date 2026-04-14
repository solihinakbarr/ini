@extends('layouts.app')

@section('title', 'Departemen')

@section('header', 'Departemen')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item active">Departemen</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-danger card-outline">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Daftar Departemen</h3>
                <div class="card-tools ml-auto">
                    <a href="{{ route('departments.create') }}" class="btn btn-danger btn-sm">Tambah Departemen</a>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <table id="example2" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kode Departemen</th>
                            <th>Nama Departemen</th>
                            <th>Divisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($departments as $department)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $department->code }}</td>
                            <td>{{ $department->name }}</td>
                            <td>{{ $department->division->name }}</td>
                            <td>
                                <a href="{{ route('departments.edit', $department->id) }}" class="btn btn-warning btn-sm">Edit</a>


                                <form action="{{ route('departments.destroy', $department->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>

                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection