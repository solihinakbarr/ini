{{-- resources/views/positions/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Jabatan')

@section('header', 'Jabatan')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item active">Jabatan</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-danger card-outline">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Daftar Jabatan</h3>
                <div class="card-tools ml-auto">
                    <a href="{{ route('positions.create') }}" class="btn btn-danger btn-sm">Tambah Jabatan</a>

                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kode Jabatan</th>
                            <th>Nama Jabatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($positions as $position)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $position->code }}</td>
                            <td>{{ $position->name }}</td>
                            <td>
                                <a href="{{ route('positions.edit', $position->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                <form action="{{ route('positions.destroy', $position->id) }}" method="POST" style="display:inline;">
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