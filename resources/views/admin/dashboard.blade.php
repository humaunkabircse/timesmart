@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Dashboard</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Admin</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xxl-3 col-sm-6">
            <div class="card widget-flat text-bg-primary">
                <div class="card-body">
                    <div class="float-end">
                        <i class="ri-group-2-line widget-icon"></i>
                    </div>
                    <h6 class="text-uppercase mt-0" title="Total Users">Total Users</h6>
                    <h2 class="my-2">{{ $totalUsers }}</h2>
                    <p class="mb-0">
                        <span class="badge bg-white bg-opacity-10 me-1">{{ $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100, 1) : 0 }}%</span>
                        <span class="text-nowrap">Active Users</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-xxl-3 col-sm-6">
            <div class="card widget-flat text-bg-success">
                <div class="card-body">
                    <div class="float-end">
                        <i class="ri-checkbox-circle-line widget-icon"></i>
                    </div>
                    <h6 class="text-uppercase mt-0" title="Active Users">Active Users</h6>
                    <h2 class="my-2">{{ $activeUsers }}</h2>
                    <p class="mb-0">
                        <span class="badge bg-white bg-opacity-10 me-1">{{ $inactiveUsers }}</span>
                        <span class="text-nowrap">Inactive Users</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-xxl-3 col-sm-6">
            <div class="card widget-flat text-bg-info">
                <div class="card-body">
                    <div class="float-end">
                        <i class="ri-graduation-cap-line widget-icon"></i>
                    </div>
                    <h6 class="text-uppercase mt-0" title="Students">Students</h6>
                    <h2 class="my-2">{{ $totalStudents }}</h2>
                    <p class="mb-0">
                        <span class="badge bg-white bg-opacity-10 me-1">{{ $totalAdmins }}</span>
                        <span class="text-nowrap">Admins</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-xxl-3 col-sm-6">
            <div class="card widget-flat text-bg-warning">
                <div class="card-body">
                    <div class="float-end">
                        <i class="ri-admin-line widget-icon"></i>
                    </div>
                    <h6 class="text-uppercase mt-0" title="Admins">Admins</h6>
                    <h2 class="my-2">{{ $totalAdmins }}</h2>
                    <p class="mb-0">
                        <span class="badge bg-white bg-opacity-25 me-1">{{ $totalAdmins > 0 ? round(($totalAdmins / $totalUsers) * 100, 1) : 0 }}%</span>
                        <span class="text-nowrap">of Total Users</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <!-- end row -->

    <!-- Charts Row -->
    <div class="row">
        <!-- Monthly Registrations Chart -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="card-widgets">
                        <a href="javascript:;" data-bs-toggle="reload"><i class="ri-refresh-line"></i></a>
                        <a data-bs-toggle="collapse" href="#monthly-registrations-collapse" role="button" aria-expanded="false" aria-controls="monthly-registrations-collapse"><i class="ri-subtract-line"></i></a>
                    </div>
                    <h5 class="header-title mb-0">Monthly User Registrations</h5>

                    <div id="monthly-registrations-collapse" class="collapse pt-3 show">
                        <div dir="ltr">
                            <div id="monthly-registrations-chart" class="apex-charts" data-colors="#3e60d5,#47ad77"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Weekly Growth Chart -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <div class="card-widgets">
                        <a href="javascript:;" data-bs-toggle="reload"><i class="ri-refresh-line"></i></a>
                        <a data-bs-toggle="collapse" href="#weekly-growth-collapse" role="button" aria-expanded="false" aria-controls="weekly-growth-collapse"><i class="ri-subtract-line"></i></a>
                    </div>
                    <h5 class="header-title mb-0">Weekly User Growth</h5>

                    <div id="weekly-growth-collapse" class="collapse pt-3 show">
                        <div dir="ltr">
                            <div id="weekly-growth-chart" class="apex-charts" data-colors="#fa5c7c"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end row -->

    <!-- Pie Charts Row -->
    <div class="row">
        <!-- Status Distribution Pie Chart -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="header-title mb-3">User Status Distribution</h5>
                    <div dir="ltr">
                        <div id="status-distribution-chart" class="apex-charts"></div>
                    </div>
                    <div class="row text-center mt-3">
                        <div class="col-6">
                            <p class="text-muted mb-2">Active</p>
                            <h4 class="mb-0">{{ $statusDistribution['active'] }}</h4>
                        </div>
                        <div class="col-6">
                            <p class="text-muted mb-2">Inactive</p>
                            <h4 class="mb-0">{{ $statusDistribution['inactive'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Role Distribution Pie Chart -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="header-title mb-3">User Role Distribution</h5>
                    <div dir="ltr">
                        <div id="role-distribution-chart" class="apex-charts"></div>
                    </div>
                    <div class="row text-center mt-3">
                        <div class="col-6">
                            <p class="text-muted mb-2">Admins</p>
                            <h4 class="mb-0">{{ $roleDistribution['admin'] }}</h4>
                        </div>
                        <div class="col-6">
                            <p class="text-muted mb-2">Students</p>
                            <h4 class="mb-0">{{ $roleDistribution['student'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end row -->

    <!-- Recent Users Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="header-title mb-0">Recent Users</h5>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Registered</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentUsers as $user)
                                    <tr>
                                        <td>{{ $user->id }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->phone }}</td>
                                        <td>
                                            @if($user->role === 'admin')
                                                <span class="badge bg-primary">Admin</span>
                                            @else
                                                <span class="badge bg-info">Student</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($user->status === 'active')
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>{{ $user->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-primary">
                                                <i class="ri-edit-line"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No users found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end row -->
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly Registrations Chart (Bar Chart)
    var monthlyOptions = {
        series: [{
            name: 'New Users',
            data: @json(array_column($monthlyRegistrations, 'count'))
        }],
        chart: {
            type: 'bar',
            height: 350,
            toolbar: {
                show: false
            }
        },
        colors: ['#3e60d5'],
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '55%',
                endingShape: 'rounded'
            }
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            show: true,
            width: 2,
            colors: ['transparent']
        },
        xaxis: {
            categories: @json(array_column($monthlyRegistrations, 'month'))
        },
        yaxis: {
            title: {
                text: 'Number of Users'
            }
        },
        fill: {
            opacity: 1
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return val + " users"
                }
            }
        }
    };
    var monthlyChart = new ApexCharts(document.querySelector("#monthly-registrations-chart"), monthlyOptions);
    monthlyChart.render();

    // Weekly Growth Chart (Line Chart)
    var weeklyOptions = {
        series: [{
            name: 'New Users',
            data: @json(array_column($weeklyGrowth, 'count'))
        }],
        chart: {
            type: 'line',
            height: 350,
            toolbar: {
                show: false
            }
        },
        colors: ['#fa5c7c'],
        stroke: {
            curve: 'smooth',
            width: 3
        },
        markers: {
            size: 5
        },
        xaxis: {
            categories: @json(array_column($weeklyGrowth, 'day'))
        },
        yaxis: {
            title: {
                text: 'Number of Users'
            }
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return val + " users"
                }
            }
        }
    };
    var weeklyChart = new ApexCharts(document.querySelector("#weekly-growth-chart"), weeklyOptions);
    weeklyChart.render();

    // Status Distribution Pie Chart
    var statusOptions = {
        series: [{{ $statusDistribution['active'] }}, {{ $statusDistribution['inactive'] }}],
        chart: {
            type: 'pie',
            height: 300
        },
        labels: ['Active', 'Inactive'],
        colors: ['#47ad77', '#fa5c7c'],
        legend: {
            position: 'bottom'
        },
        dataLabels: {
            enabled: true,
            formatter: function (val) {
                return val.toFixed(1) + "%"
            }
        }
    };
    var statusChart = new ApexCharts(document.querySelector("#status-distribution-chart"), statusOptions);
    statusChart.render();

    // Role Distribution Pie Chart
    var roleOptions = {
        series: [{{ $roleDistribution['admin'] }}, {{ $roleDistribution['student'] }}],
        chart: {
            type: 'pie',
            height: 300
        },
        labels: ['Admin', 'Student'],
        colors: ['#3e60d5', '#ffbc00'],
        legend: {
            position: 'bottom'
        },
        dataLabels: {
            enabled: true,
            formatter: function (val) {
                return val.toFixed(1) + "%"
            }
        }
    };
    var roleChart = new ApexCharts(document.querySelector("#role-distribution-chart"), roleOptions);
    roleChart.render();
});
</script>
@endpush
@endsection
