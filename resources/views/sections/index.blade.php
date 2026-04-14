{{-- resources/views/sections/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Bagian')

@section('header', 'Bagian')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a></li>
<li class="breadcrumb-item active">Bagian</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-danger card-outline">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Daftar Bagian</h3>
                <div class="card-tools ml-auto">
                    <a href="{{ route('sections.create') }}" class="btn btn-danger btn-sm">Tambah Bagian</a>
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
                            <th>Kode Bagian</th>
                            <th>Nama Bagian</th>
                            <th>Departemen</th>
                            <th>Divisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sections as $section)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $section->code }}</td>
                            <td>{{ $section->name }}</td>
                            <td>{{ $section->department->name }}</td>
                            <td>{{ $section->department->division->name }}</td>
                            <td>
                                <a href="{{ route('sections.edit', $section->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                <form action="{{ route('sections.destroy', $section->id) }}" method="POST" style="display:inline;">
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