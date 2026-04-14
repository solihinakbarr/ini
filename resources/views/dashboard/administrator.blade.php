{{-- resources/views/dashboard/administrator.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard Administrator')
@section('header', 'Dashboard Administrator')
@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard.administrator') }}">
        <i class="fas fa-tachometer-alt"></i>
    </a>
</li>
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

{{-- Welcome Section --}}
<div class="row">
    <div class="col-12">
        <div class="callout callout-info">
            <h5><i class="fas fa-info-circle"></i> Welcome back, {{ Auth::user()->name }}!</h5>
            <p>Manage and monitor training activities, participant progress, and learning resources.</p>
        </div>
    </div>
</div>

{{-- ROW 1: TRAINING STATISTICS --}}
<div class="row">
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-primary">
                <i class="fas fa-chalkboard"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Active Trainings</span>
                <span class="info-box-number">{{ $activeTrainings }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-success">
                <i class="fas fa-users"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Total Participants</span>
                <span class="info-box-number">{{ $totalParticipants }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-warning">
                <i class="fas fa-tasks"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Ongoing Assignments</span>
                <span class="info-box-number">{{ $ongoingAssignments }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-info">
                <i class="fas fa-check-circle"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Completion Rate</span>
                <span class="info-box-number">{{ $completionRate }}%</span>
            </div>
        </div>
    </div>
</div>

{{-- ROW 2: COURSE & MATERIAL STATISTICS --}}
<div class="row">
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-danger">
                <i class="fas fa-book-open"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Total Courses</span>
                <span class="info-box-number">{{ $totalCourses }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-purple">
                <i class="fas fa-layer-group"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Training Programs</span>
                <span class="info-box-number">{{ $totalPrograms }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-teal">
                <i class="fas fa-file-alt"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Learning Materials</span>
                <span class="info-box-number">{{ $totalMaterials }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-orange">
                <i class="fas fa-question-circle"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Question Banks</span>
                <span class="info-box-number">{{ $totalQuestionBanks }}</span>
            </div>
        </div>
    </div>
</div>

{{-- ROW 3: PARTICIPANT PROGRESS & ASSESSMENT --}}
<div class="row">
    <div class="col-md-6">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-pie mr-2"></i>
                    Participant Status
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="participantStatusChart" style="min-height: 280px; height: 280px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-line mr-2"></i>
                    Assignment Completion Trend
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="completionTrendChart" style="min-height: 280px; height: 280px;"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- ROW 4: TRAINING PROGRAMS & ASSIGNMENTS --}}
<div class="row">
    <div class="col-md-6">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    Upcoming Trainings
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Training Program</th>
                                <th>Start Date</th>
                                <th>Participants</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($upcomingTrainings as $training)
                            <tr>
                                <td>{{ $training->name }}</td>
                                <td>{{ $training->start_date->format('d M Y') }}</td>
                                <td>{{ $training->participants_count }} people</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    <i class="fas fa-calendar-times fa-2x mb-2 d-block"></i>
                                    No upcoming trainings
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-tasks mr-2"></i>
                    Pending Assignments
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Assignment Name</th>
                                <th>Due Date</th>
                                <th>Submitted</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingAssignments as $assignment)
                            <tr>
                                <td>{{ $assignment->name }}</td>
                                <td>{{ $assignment->due_date->format('d M Y') }}</td>
                                <td>{{ $assignment->submissions_count }}/{{ $assignment->total_participants }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    <i class="fas fa-check-circle fa-2x mb-2 d-block"></i>
                                    No pending assignments
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ROW 5: PARTICIPANT PERFORMANCE --}}
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-danger">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-trophy mr-2"></i>
                    Top Performing Participants
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Participant Name</th>
                                <th>Training Program</th>
                                <th>Assignments Completed</th>
                                <th>Average Score</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topParticipants as $index => $participant)
                            <tr>
                                <td>
                                    @if($index == 0)
                                    <i class="fas fa-crown text-warning"></i> 1st
                                    @elseif($index == 1)
                                    <i class="fas fa-medal text-secondary"></i> 2nd
                                    @elseif($index == 2)
                                    <i class="fas fa-medal text-bronze"></i> 3rd
                                    @else
                                    {{ $index + 1 }}th
                                    @endif
                                </td>
                                <td>{{ $participant->name }}</td>
                                <td>{{ $participant->training_name }}</td>
                                <td>{{ $participant->completed_assignments }}/{{ $participant->total_assignments }}</td>
                                <td>
                                    <span class="badge bg-{{ $participant->avg_score >= 80 ? 'success' : ($participant->avg_score >= 60 ? 'warning' : 'danger') }}">
                                        {{ number_format($participant->avg_score, 1) }}%
                                    </span>
                                </td>
                                <td>
                                    @if($participant->status == 'completed')
                                    <span class="badge bg-success">Completed</span>
                                    @elseif($participant->status == 'in_progress')
                                    <span class="badge bg-primary">In Progress</span>
                                    @else
                                    <span class="badge bg-warning">Not Started</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fas fa-chart-line fa-2x mb-2 d-block"></i>
                                    No participant data available
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ROW 6: RECENT ACTIVITIES --}}
<div class="row">
    <div class="col-md-6">
        <div class="card card-outline card-secondary">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-history mr-2"></i>
                    Recent Activities
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="timeline timeline-inverse p-3">
                    @forelse($recentActivities as $activity)
                    <div class="time-label">
                        <span class="bg-{{ $activity->color }}">{{ $activity->date }}</span>
                    </div>
                    <div>
                        <i class="fas fa-{{ $activity->icon }} bg-{{ $activity->color }}"></i>
                        <div class="timeline-item">
                            <span class="time"><i class="far fa-clock"></i> {{ $activity->time }}</span>
                            <h3 class="timeline-header">{{ $activity->title }}</h3>
                            <div class="timeline-body">
                                {{ $activity->description }}
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                        No recent activities
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-outline card-danger">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Attention Required
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($attentionItems as $item)
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-{{ $item['icon'] }} text-{{ $item['color'] }} mr-2"></i>
                                <span>{{ $item['message'] }}</span>
                            </div>
                            <span class="badge bg-{{ $item['color'] }} badge-pill">{{ $item['count'] }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="list-group-item text-center text-muted py-4">
                        <i class="fas fa-check-circle fa-2x mb-2 d-block text-success"></i>
                        All good! No pending issues.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Chart 1: Participant Status Distribution
        const statusLabels = @json($participantStatusLabels);
        const statusData = @json($participantStatusData);

        if (statusLabels.length > 0) {
            const ctx = document.getElementById('participantStatusChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: statusData,
                        backgroundColor: ['#28a745', '#ffc107', '#dc3545', '#17a2b8'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: {
                                    size: 11
                                },
                                padding: 12
                            }
                        },
                        tooltip: {
                            bodyFont: {
                                size: 12
                            },
                            titleFont: {
                                size: 13,
                                weight: 'bold'
                            }
                        }
                    },
                    cutout: '60%'
                }
            });
        }

        // Chart 2: Assignment Completion Trend
        const trendLabels = @json($trendLabels);
        const trendData = @json($trendData);

        if (trendLabels.length > 0) {
            const ctx = document.getElementById('completionTrendChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: trendLabels,
                    datasets: [{
                        label: 'Assignments Completed',
                        data: trendData,
                        borderColor: '#28a745',
                        backgroundColor: 'rgba(40, 167, 69, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#28a745',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        tooltip: {
                            bodyFont: {
                                size: 12
                            },
                            titleFont: {
                                size: 13,
                                weight: 'bold'
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                font: {
                                    size: 11
                                }
                            },
                            grid: {
                                color: '#e9ecef'
                            }
                        },
                        x: {
                            ticks: {
                                font: {
                                    size: 11
                                }
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush