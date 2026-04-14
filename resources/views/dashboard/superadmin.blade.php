@extends('layouts.app')

@section('title', 'Dashboard Superadmin')
@section('header', 'Dashboard')
@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">
        <i class="fas fa-home"></i>
    </a>
</li>
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

{{-- ROW 1: TOTAL USERS BY ROLE --}}
<div class="row">
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-danger">
                <i class="fas fa-crown"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Superadmin</span>
                <span class="info-box-number">{{ $totalSuperadmins }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-warning">
                <i class="fas fa-user-shield"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Administrator</span>
                <span class="info-box-number">{{ $totalAdministrators }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-info">
                <i class="fas fa-chalkboard-teacher"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Trainer</span>
                <span class="info-box-number">{{ $totalTrainers }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-success">
                <i class="fas fa-users"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Employee</span>
                <span class="info-box-number">{{ $totalEmployees }}</span>
            </div>
        </div>
    </div>
</div>

{{-- ROW 2: COURSE, PROGRAM, TRAINING, MATERIAL --}}
<div class="row">
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-primary">
                <i class="fas fa-book"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Total Courses</span>
                <span class="info-box-number">{{ $totalCourses }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-primary">
                <i class="fas fa-layer-group"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Total Programs</span>
                <span class="info-box-number">{{ $totalPrograms }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-primary">
                <i class="fas fa-chalkboard"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Total Trainings</span>
                <span class="info-box-number">{{ $totalTrainings }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-primary">
                <i class="fas fa-file-alt"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Total Materials</span>
                <span class="info-box-number">{{ $totalMaterials }}</span>
            </div>
        </div>
    </div>
</div>

{{-- ROW 3: ASSIGNMENT STATISTICS --}}
<div class="row">
    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-success">
                <i class="fas fa-tasks"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Total Assignments</span>
                <span class="info-box-number">{{ $totalAssignments }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-warning">
                <i class="fas fa-question-circle"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Question Banks</span>
                <span class="info-box-number">{{ $totalQuestionBanks }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-gradient-danger">
                <i class="fas fa-user-check"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Assigned Users</span>
                <span class="info-box-number">{{ $totalAssignedUsers }}</span>
            </div>
        </div>
    </div>
</div>

{{-- ROW 4: CHARTS - First Row --}}
<div class="row">
    <div class="col-md-6">
        <div class="card card-outline card-danger">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-pie mr-2"></i>
                    User Distribution by Role
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="userRoleChart" style="min-height: 280px; height: 280px; max-height: 280px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-bar mr-2"></i>
                    Learning Resources
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="learningResourcesChart" style="min-height: 280px; height: 280px; max-height: 280px;"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- ROW 5: CHARTS - Second Row --}}
<div class="row">
    <div class="col-md-6">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-question-circle mr-2"></i>
                    Question Bank Categories
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="questionBankChart" style="min-height: 280px; height: 280px; max-height: 280px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-line mr-2"></i>
                    Assignment Progress Status
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="assignmentProgressChart" style="min-height: 280px; height: 280px; max-height: 280px;"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- ROW 6: CHARTS - Third Row --}}
<div class="row">
    <div class="col-md-6">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-line mr-2"></i>
                    Monthly User Registrations
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="monthlyUsersChart" style="min-height: 280px; height: 280px; max-height: 280px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-outline card-secondary">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-trophy mr-2"></i>
                    Top 5 Most Assigned Materials
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="topMaterialsChart" style="min-height: 280px; height: 280px; max-height: 280px;"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- ROW 7: RECENT DATA --}}
<div class="row">
    <div class="col-md-6">
        <div class="card card-outline card-danger">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-clock mr-2"></i>
                    Recent Assignments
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
                                <th width="5%">#</th>
                                <th width="70%">Assignment</th>
                                <th width="25%">Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAssignments as $key => $assignment)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $assignment->name ?? 'Assignment' }}</td>
                                <td>{{ $assignment->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                    No data available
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
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user-plus mr-2"></i>
                    Recent Users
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
                                <th width="5%">#</th>
                                <th width="70%">Name</th>
                                <th width="25%">Registered</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentUsers as $key => $recentUser)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $recentUser->employee->name ?? $recentUser->name ?? 'User' }}</td>
                                <td>{{ $recentUser->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                    No data available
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

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Chart 1: User Distribution by Role (Pie Chart)
        const userRoleLabels = @json(array_keys($userRoles));
        const userRoleData = @json(array_values($userRoles));

        if (userRoleLabels.length > 0) {
            const userRoleCtx = document.getElementById('userRoleChart').getContext('2d');
            new Chart(userRoleCtx, {
                type: 'pie',
                data: {
                    labels: userRoleLabels,
                    datasets: [{
                        data: userRoleData,
                        backgroundColor: ['#dc3545', '#ffc107', '#17a2b8', '#28a745'],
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
                    }
                }
            });
        }

        // Chart 2: Learning Resources (Bar Chart)
        const learningLabels = @json(array_keys($learningResources));
        const learningData = @json(array_values($learningResources));

        if (learningLabels.length > 0) {
            const learningCtx = document.getElementById('learningResourcesChart').getContext('2d');
            new Chart(learningCtx, {
                type: 'bar',
                data: {
                    labels: learningLabels,
                    datasets: [{
                        label: 'Total',
                        data: learningData,
                        backgroundColor: '#007bff',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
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

        // Chart 3: Question Bank Categories (Doughnut Chart)
        const qbLabels = @json(array_keys($questionBankCategories));
        const qbData = @json(array_values($questionBankCategories));

        if (qbLabels.length > 0) {
            const qbCtx = document.getElementById('questionBankChart').getContext('2d');
            new Chart(qbCtx, {
                type: 'doughnut',
                data: {
                    labels: qbLabels,
                    datasets: [{
                        data: qbData,
                        backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#dc3545', '#6c757d'],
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

        // Chart 4: Assignment Progress Status (Bar Chart)
        const progressLabels = @json(array_keys($formattedAssignmentStatus));
        const progressData = @json(array_values($formattedAssignmentStatus));

        if (progressLabels.length > 0) {
            const progressCtx = document.getElementById('assignmentProgressChart').getContext('2d');
            new Chart(progressCtx, {
                type: 'bar',
                data: {
                    labels: progressLabels,
                    datasets: [{
                        label: 'Number of Users',
                        data: progressData,
                        backgroundColor: ['#ffc107', '#17a2b8', '#28a745'],
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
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

        // Chart 5: Monthly User Registrations (Line Chart)
        const monthlyLabels = @json($monthlyLabels);
        const monthlyData = @json($monthlyData);

        if (monthlyLabels.length > 0) {
            const monthlyCtx = document.getElementById('monthlyUsersChart').getContext('2d');
            new Chart(monthlyCtx, {
                type: 'line',
                data: {
                    labels: monthlyLabels,
                    datasets: [{
                        label: 'New Users',
                        data: monthlyData,
                        borderColor: '#17a2b8',
                        backgroundColor: 'rgba(23, 162, 184, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#17a2b8',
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
                                },
                                rotation: 45,
                                maxRotation: 45,
                                minRotation: 45
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }

        // Chart 6: Top 5 Materials (Horizontal Bar Chart)
        const materialsLabels = @json($topMaterialsLabels);
        const materialsData = @json($topMaterialsData);

        if (materialsLabels.length > 0 && materialsLabels[0] !== 'No Data') {
            const materialsCtx = document.getElementById('topMaterialsChart').getContext('2d');
            new Chart(materialsCtx, {
                type: 'bar',
                data: {
                    labels: materialsLabels,
                    datasets: [{
                        label: 'Number of Assignments',
                        data: materialsData,
                        backgroundColor: '#dc3545',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    indexAxis: 'y',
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
                        x: {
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
                        y: {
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