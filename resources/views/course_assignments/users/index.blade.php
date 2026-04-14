@extends('layouts.app')

@section('title', 'Assign Users - ' . ($position->name ?? ''))

@section('header', 'Assign Users untuk Position: ' . ($position->name ?? ''))

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">
        <i class="fas fa-home"></i>
    </a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('course-assignments.index') }}">Course Assignments</a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('course-assignments.show', $assignment->id) }}">{{ $assignment->name }}</a>
</li>
<li class="breadcrumb-item active">Assign {{ $position->name ?? '' }}</li>
@endsection

@section('content')

<div class="row">

    {{-- FORM ASSIGN --}}
    <div class="col-md-4">
        <div class="card card-danger card-outline">

            <div class="card-header">
                <h3 class="card-title">Assign User untuk {{ $position->name ?? '' }}</h3>
            </div>

            {{-- ✅ Gunakan route dengan position --}}
            <form action="{{ route('course-assignments.positions.users.store', [$assignment->id, $position->id]) }}" method="POST">
                @csrf

                <div class="card-body">

                    {{-- POSITION INFO --}}
                    <div class="form-group">
                        <label>Target Position</label>
                        <div class="form-control" style="background-color: #e8f0fe;">
                            <strong>{{ $position->name ?? '' }}</strong>
                        </div>
                        <small class="form-text text-muted">
                            Hanya user dengan position <strong>{{ $position->name ?? '' }}</strong> yang muncul
                        </small>
                    </div>

                    {{-- PROGRAM --}}
                    <div class="form-group">
                        <label>Program</label>
                        <select name="program_id" id="program_id" class="form-control">
                            <option value="">-- Pilih Program --</option>
                            @foreach($programs as $program)
                            <option value="{{ $program->id }}">{{ $program->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- TRAINING --}}
                    <div class="form-group">
                        <label>Training</label>
                        <select name="training_id" id="training_id" class="form-control" disabled>
                            <option value="">-- Pilih Training --</option>
                        </select>
                    </div>

                    {{-- MATERIAL --}}
                    <div class="form-group">
                        <label>Material</label>
                        <select name="material_id" id="material_id" class="form-control" disabled>
                            <option value="">-- Pilih Material --</option>
                        </select>
                    </div>

                    {{-- USERS --}}
                    <div class="form-group">
                        <label>Pilih Users <span class="text-danger">*</span></label>
                        <select name="users[]"
                            class="form-control select2"
                            multiple="multiple"
                            style="width: 100%;"
                            required>

                            @if($users->count() > 0)
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">
                                {{ $user->employee->name ?? $user->name }}
                                - {{ $user->employee->position->name ?? 'No Position' }}
                            </option>
                            @endforeach
                            @else
                            <option disabled>Tidak ada user dengan position {{ $position->name ?? '' }}</option>
                            @endif
                        </select>

                        @if($users->count() == 0)
                        <div class="alert alert-warning mt-2">
                            <i class="fas fa-exclamation-triangle"></i>
                            Tidak ada user dengan position <strong>{{ $position->name ?? '' }}</strong>.
                        </div>
                        @endif
                    </div>

                </div>

                <div class="card-footer">
                    <button class="btn btn-danger btn-sm" {{ $users->count() == 0 ? 'disabled' : '' }}>
                        Assign
                    </button>
                    <a href="{{ route('course-assignments.show', $assignment->id) }}" class="btn btn-secondary btn-sm">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

    {{-- LIST ASSIGNED --}}
    <div class="col-md-8">
        <div class="card card-danger card-outline">

            <div class="card-header">
                <h3 class="card-title">Assigned Users ({{ $position->name ?? '' }})</h3>
            </div>

            <div class="card-body">

                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Position</th>
                                <th>Program</th>
                                <th>Training</th>
                                <th>Material</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($assignedUsers as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $item->user->employee->name ?? $item->user->name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $item->user->username }}</small>


                                <td>{{ $item->user->employee->position->name ?? '-' }}</td>
                                <td>{{ $item->program->name ?? '-' }}</td>
                                <td>{{ $item->training->name ?? '-' }}</td>
                                <td>{{ $item->material->title ?? '-' }}</td>
                                <td>
                                    {{-- ✅ Route dengan position --}}
                                    <form action="{{ route('course-assignments.positions.users.destroy', [$assignment->id, $position->id, $item->id]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus user ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada user yang di-assign</td>
                            </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>

        </div>
    </div>

</div>

@push('scripts')
<script>
    $(document).ready(function() {

        $('.select2').select2({
            placeholder: "Pilih user",
            allowClear: true
        });

        $('#program_id').on('change', function() {
            let programId = $(this).val();

            $('#training_id').html('<option value="">Loading...</option>').prop('disabled', true);
            $('#material_id').html('<option value="">-- Pilih Material --</option>').prop('disabled', true);

            if (programId) {
                $.ajax({
                    url: "{{ url('/get-trainings') }}/" + programId,
                    type: 'GET',
                    success: function(data) {
                        let html = '<option value="">-- Pilih Training --</option>';
                        data.forEach(function(item) {
                            html += `<option value="${item.id}">${item.code} - ${item.name}</option>`;
                        });
                        $('#training_id').html(html).prop('disabled', false);
                    },
                    error: function(xhr) {
                        alert('Training gagal load');
                        $('#training_id').html('<option value="">-- Gagal load --</option>');
                    }
                });
            } else {
                $('#training_id').html('<option value="">-- Pilih Training --</option>').prop('disabled', true);
            }
        });

        $('#training_id').on('change', function() {
            let trainingId = $(this).val();

            $('#material_id').html('<option value="">Loading...</option>').prop('disabled', true);

            if (trainingId) {
                $.ajax({
                    url: "{{ url('/get-materials') }}/" + trainingId,
                    type: 'GET',
                    success: function(data) {
                        let html = '<option value="">-- Pilih Material --</option>';
                        data.forEach(function(item) {
                            html += `<option value="${item.id}">${item.title}</option>`;
                        });
                        $('#material_id').html(html).prop('disabled', false);
                    },
                    error: function(xhr) {
                        alert('Material gagal load');
                        $('#material_id').html('<option value="">-- Gagal load --</option>');
                    }
                });
            } else {
                $('#material_id').html('<option value="">-- Pilih Material --</option>').prop('disabled', true);
            }
        });
    });
</script>
@endpush
@endsection