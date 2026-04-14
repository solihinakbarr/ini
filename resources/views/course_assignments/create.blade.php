@extends('layouts.app')

@section('title', 'Tambah Batch')

@section('header', 'Tambah Batch')

@section('content')

<div class="row">
    <div class="col-md-12">

        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">Form Batch</h3>
            </div>

            <form action="{{ route('course-assignments.store') }}" method="POST">
                @csrf

                <div class="card-body">

                    <div class="row">

                        {{-- NAMA --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Batch</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                        </div>

                        {{-- COURSE --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Course</label>
                                <select name="course_id" class="form-control" required>
                                    <option value="">-- Pilih Course --</option>
                                    @foreach($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- START --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Mulai</label>
                                <input type="date" name="start_date" class="form-control">
                            </div>
                        </div>

                        {{-- END --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Selesai</label>
                                <input type="date" name="end_date" class="form-control">
                            </div>
                        </div>

                        {{-- POSITIONS 🔥 --}}
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Pilih Position</label>

                                <select name="positions[]"
                                    class="form-control select2bs4"
                                    multiple="multiple"
                                    data-placeholder="Pilih Position"
                                    style="width: 100%;"
                                    required>

                                    @foreach($positions as $pos)
                                    <option value="{{ $pos->id }}">
                                        {{ $pos->name }}
                                    </option>
                                    @endforeach

                                </select>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="card-footer">
                    <button class="btn btn-danger">Simpan</button>
                    <a href="{{ route('course-assignments.index') }}" class="btn btn-secondary">Batal</a>
                </div>

            </form>

        </div>

    </div>
</div>

@endsection