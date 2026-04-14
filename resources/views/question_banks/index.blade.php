{{-- resources/views/question_banks/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Question Banks')

@section('header', 'Question Banks')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">
        <i class="fas fa-home"></i>
    </a>
</li>
<li class="breadcrumb-item active">Question Banks</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-danger card-outline">
            <div class="card-header d-flex align-items-center">
                <h3 class="card-title">Daftar Question Bank</h3>
                <div class="card-tools ml-auto">
                    @can('Bank Soal Create')
                    <a href="{{ route('question-banks.create') }}" class="btn btn-danger btn-sm">
                        Tambah Question Bank
                    </a>
                    @endcan
                </div>
            </div>

            <div class="card-body">
                {{-- Alert --}}
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Material</th>
                            <th>Nama</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($questionBanks as $qb)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $qb->material->title ?? '-' }}</td>

                            <td>{{ $qb->name }}</td>

                            <td>
                                @if($qb->category == 'multiple_choice')
                                <span class="badge badge-primary">Multiple Choice</span>
                                @else
                                <span class="badge badge-info">Essays</span>
                                @endif
                            </td>

                            <td>
                                @if($qb->status)
                                <span class="badge badge-success">Aktif</span>
                                @else
                                <span class="badge badge-secondary">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                @can('Bank Soal Index')
                                <a href="{{ route('question-banks.show', $qb->id) }}" class="btn btn-info btn-sm">
                                    Detail
                                </a>
                                @endcan

                                @can('Bank Soal Edit')
                                <a href="{{ route('question-banks.edit', $qb->id) }}" class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                                @endcan

                                @can('Bank Soal Delete')
                                <form action="{{ route('question-banks.destroy', $qb->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus data ini?')">
                                        Hapus
                                    </button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Data tidak tersedia</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $questionBanks->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection