{{-- resources/views/partials/sidebar.blade.php --}}

<aside class="main-sidebar sidebar-dark-danger elevation-4">
    <a href="{{ route('dashboard') }}" class="brand-link d-flex align-items-center text-white">
        <img src="{{ asset('dist/img/unnamed.png') }}" class="brand-image ml-4">

        <div class="ml-2">
            <span class="brand-text font-weight-bold d-block text-white">
                Corporate University
            </span>

            <small class="text-white d-block" style="font-size:11px;">
                PT. Leuwijaya Utama Textile
            </small>
        </div>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-header">Learning Center</li>

                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active bg-danger' : '' }}">
                        <i class="nav-icon fas fa-chart-line"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">Pembelajaran</li>

                @can('Kelas Index')
                <li class="nav-item">
                    <a href="{{ route('courses.index') }}" class="nav-link {{ request()->routeIs('courses.*') ? 'active bg-danger' : '' }}">
                        <i class="nav-icon fas fa-book-open"></i>
                        <p>Course</p>
                    </a>
                </li>
                @endcan

                @can('Bank Soal Index')
                <li class="nav-item">
                    <a href="{{ route('question-banks.index') }}" class="nav-link {{ request()->routeIs('question-banks.*') ? 'active bg-danger' : '' }}">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>Bank Soal</p>
                    </a>
                </li>
                @endcan

                @can('Kelola Peserta Index')
                <li class="nav-item">
                    <a href="{{ route('course-assignments.index') }}"
                        class="nav-link {{ request()->routeIs('course-assignments.*') || request()->routeIs('course-assignment-users.*') ? 'active bg-danger' : '' }}">
                        <i class="nav-icon fas fa-tasks"></i>
                        <p>Course Assignment</p>
                    </a>
                </li>
                @endcan

                @can('Ujian Index')
                <li class="nav-item">
                    <a href="{{ route('question-access.index') }}"
                        class="nav-link {{ request()->routeIs('question-access.*') ? 'active bg-danger' : '' }}">
                        <i class="nav-icon fas fa-laptop-code"></i>
                        <p>Ujian</p>
                    </a>
                </li>
                @endcan

                {{-- USER MANAGEMENT --}}
                @canany(['Karyawan Index', 'User Index', 'Role Index'])
                <li class="nav-header">User Management</li>

                <li class="nav-item {{ request()->routeIs('employees.*') || request()->routeIs('users.*') || request()->routeIs('roles.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('employees.*') || request()->routeIs('users.*') || request()->routeIs('roles.*') ? 'active bg-danger' : '' }}">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>
                            Manajemen User
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can('Karyawan Index')
                        <li class="nav-item">
                            <a href="{{ route('employees.index') }}" class="nav-link {{ request()->routeIs('employees.*') ? 'active bg-danger' : '' }}">
                                <i class="nav-icon fas fa-id-badge"></i>
                                <p>Karyawan</p>
                            </a>
                        </li>
                        @endcan

                        @can('User Index')
                        <li class="nav-item">
                            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active bg-danger' : '' }}">
                                <i class="nav-icon fas fa-user"></i>
                                <p>User</p>
                            </a>
                        </li>
                        @endcan

                        @can('Role Index')
                        <li class="nav-item">
                            <a href="{{ route('roles.index') }}" class="nav-link {{ request()->routeIs('roles.*') ? 'active bg-danger' : '' }}">
                                <i class="nav-icon fas fa-user-shield"></i>
                                <p>Role & Permission</p>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endcanany

                {{-- ORGANIZATION --}}
                @canany(['Akses Nomenklatur Index'])
                <li class="nav-header">Organization</li>

                <li class="nav-item {{ request()->routeIs('divisions.*') || request()->routeIs('departments.*') || request()->routeIs('sections.*') || request()->routeIs('positions.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('divisions.*') || request()->routeIs('departments.*') || request()->routeIs('sections.*') || request()->routeIs('positions.*') ? 'active bg-danger' : '' }}">
                        <i class="nav-icon fas fa-sitemap"></i>
                        <p>
                            Nomenklatur
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('divisions.index') }}" class="nav-link {{ request()->routeIs('divisions.*') ? 'active bg-danger' : '' }}">
                                <i class="nav-icon fas fa-network-wired"></i>
                                <p>Divisi</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('departments.index') }}" class="nav-link {{ request()->routeIs('departments.*') ? 'active bg-danger' : '' }}">
                                <i class="nav-icon fas fa-building"></i>
                                <p>Departemen</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('sections.index') }}" class="nav-link {{ request()->routeIs('sections.*') ? 'active bg-danger' : '' }}">
                                <i class="nav-icon fas fa-project-diagram"></i>
                                <p>Bagian</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('positions.index') }}" class="nav-link {{ request()->routeIs('positions.*') ? 'active bg-danger' : '' }}">
                                <i class="nav-icon fas fa-user-tie"></i>
                                <p>Jabatan</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcanany

            </ul>
        </nav>
    </div>
</aside>