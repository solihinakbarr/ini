@extends('layouts.app')

@section('title', 'Edit Batch')

@section('header', 'Edit Batch')

@section('content')

<div class="row">
    <div class="col-md-12">

        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">Form Edit Batch</h3>
            </div>

            <form action="{{ route('course-assignments.update', $assignment->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-body">

                    <div class="row">

                        {{-- NAMA --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Batch</label>
                                <input type="text"
                                    name="name"
                                    class="form-control"
                                    value="{{ old('name', $assignment->name) }}"
                                    required>
                            </div>
                        </div>

                        {{-- COURSE --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Course</label>
                                <select name="course_id" class="form-control" required>
                                    <option value="">-- Pilih Course --</option>
                                    @foreach($courses as $course)
                                    <option value="{{ $course->id }}"
                                        {{ old('course_id', $assignment->course_id) == $course->id ? 'selected' : '' }}>
                                        {{ $course->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- START --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Mulai</label>
                                <input type="date"
                                    name="start_date"
                                    class="form-control"
                                    value="{{ old('start_date', $assignment->start_date) }}">
                            </div>
                        </div>

                        {{-- END --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Selesai</label>
                                <input type="date"
                                    name="end_date"
                                    class="form-control"
                                    value="{{ old('end_date', $assignment->end_date) }}">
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
                                    <option value="{{ $pos->id }}"
                                        {{ in_array(
                                                $pos->id, 
                                                old('positions', $assignment->positions->pluck('id')->toArray())
                                            ) ? 'selected' : '' }}>
                                        {{ $pos->name }}
                                    </option>
                                    @endforeach

                                </select>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="card-footer">
                    <button class="btn btn-danger">Update</button>
                    <a href="{{ route('course-assignments.index') }}" class="btn btn-secondary">Batal</a>
                </div>

            </form>

        </div>

    </div>
</div>

@endsection