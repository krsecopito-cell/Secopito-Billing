@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col">
                <h1><i class="fas fa-tachometer-alt"></i> Administrator Dashboard</h1>
                <p class="text-muted">System management and configuration overview</p>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.users.index') }}" class="card card-hover text-decoration-none">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Manage Users</h5>
                    <p class="text-muted">Create, edit, delete accounts</p>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.settings.index') }}" class="card card-hover text-decoration-none">
                <div class="card-body text-center">
                    <i class="fas fa-cog fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">Configure System</h5>
                    <p class="text-muted">Settings & templates</p>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.invoices.delete') }}" class="card card-hover text-decoration-none">
                <div class="card-body text-center">
                    <i class="fas fa-file-invoice fa-3x text-danger mb-3"></i>
                    <h5 class="card-title">Manage Invoices</h5>
                    <p class="text-muted">Delete test/invalid records</p>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.payments.delete') }}" class="card card-hover text-decoration-none">
                <div class="card-body text-center">
                    <i class="fas fa-credit-card fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Manage Payments</h5>
                    <p class="text-muted">Delete invalid payments</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Statistics Row 1: Users -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary">
                <div class="card-body">
                    <div class="text-primary font-weight-bold text-uppercase mb-1">Total Users</div>
                    <div class="h3 mb-0">{{ $totalUsers }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-success">
                <div class="card-body">
                    <div class="text-success font-weight-bold text-uppercase mb-1">Billing Staff</div>
                    <div class="h3 mb-0">{{ $billingStaff }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-info">
                <div class="card-body">
                    <div class="text-info font-weight-bold text-uppercase mb-1">Managers</div>
                    <div class="h3 mb-0">{{ $managers }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-danger">
                <div class="card-body">
                    <div class="text-danger font-weight-bold text-uppercase mb-1">Administrators</div>
                    <div class="h3 mb-0">{{ $admins }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Row 2: Invoices -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary">
                <div class="card-body">
                    <div class="text-primary font-weight-bold text-uppercase mb-1">Total Invoices</div>
                    <div class="h3 mb-0">{{ $totalInvoices }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-warning">
                <div class="card-body">
                    <div class="text-warning font-weight-bold text-uppercase mb-1">Pending</div>
                    <div class="h3 mb-0">{{ $pendingInvoices }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-danger">
                <div class="card-body">
                    <div class="text-danger font-weight-bold text-uppercase mb-1">Overdue</div>
                    <div class="h3 mb-0">{{ $overdueInvoices }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-success">
                <div class="card-body">
                    <div class="text-success font-weight-bold text-uppercase mb-1">Paid</div>
                    <div class="h3 mb-0">{{ $paidInvoices }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Row 3: Payments -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-left-primary">
                <div class="card-body">
                    <div class="text-primary font-weight-bold text-uppercase mb-1">Total Payments</div>
                    <div class="h3 mb-0">{{ $totalPayments }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-success">
                <div class="card-body">
                    <div class="text-success font-weight-bold text-uppercase mb-1">Completed</div>
                    <div class="h3 mb-0">{{ $completedPayments }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-danger">
                <div class="card-body">
                    <div class="text-danger font-weight-bold text-uppercase mb-1">Failed</div>
                    <div class="h3 mb-0">{{ $failedPayments }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Departments -->
    @if($departments->count() > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-sitemap"></i> Departments</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($departments as $dept)
                        <div class="col-md-6 mb-3">
                            <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                                <div>
                                    <h6 class="mb-1">{{ $dept->name }}</h6>
                                    <small class="text-muted">{{ $dept->users_count }} {{ Str::plural('user', $dept->users_count) }}</small>
                                </div>
                                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-primary">View Users</a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Users -->
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user-plus"></i> Recently Created Users</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentUsers as $user)
                            <tr>
                                <td>
                                    <strong>{{ $user->name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </td>
                                <td>
                                    @if($user->role === 'admin')
                                        <span class="badge bg-danger">Admin</span>
                                    @elseif($user->role === 'manager')
                                        <span class="badge bg-info">Manager</span>
                                    @else
                                        <span class="badge bg-success">Staff</span>
                                    @endif
                                </td>
                                <td><small>{{ $user->created_at->diffForHumans() }}</small></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">No users yet</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-history"></i> Recent Activities</h5>
                </div>
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Action</th>
                                <th>User</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentActivities as $activity)
                            <tr>
                                <td>
                                    <span class="badge bg-{{ $activity->action === 'create' ? 'success' : ($activity->action === 'update' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($activity->action) }}
                                    </span>
                                    {{ $activity->model }}
                                </td>
                                <td><small>{{ $activity->user->name ?? 'System' }}</small></td>
                                <td><small>{{ $activity->created_at->diffForHumans() }}</small></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">No activities yet</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <a href="{{ route('audit-logs.index') }}" class="btn btn-sm btn-outline-primary">View All Activities</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Tools -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-tools"></i> Administration Tools</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('admin.cleanup') }}" class="btn btn-outline-warning btn-block w-100">
                                <i class="fas fa-trash"></i> Clean Up Test Data
                            </a>
                            <small class="text-muted d-block mt-2">Delete all test invoices and payments</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('audit-logs.index') }}" class="btn btn-outline-info btn-block w-100">
                                <i class="fas fa-list"></i> View Audit Logs
                            </a>
                            <small class="text-muted d-block mt-2">Complete system activity history</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card-hover {
    transition: transform 0.2s, box-shadow 0.2s;
}

.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.border-left-primary {
    border-left: 4px solid #0d6efd;
}

.border-left-success {
    border-left: 4px solid #198754;
}

.border-left-danger {
    border-left: 4px solid #dc3545;
}

.border-left-warning {
    border-left: 4px solid #ffc107;
}

.border-left-info {
    border-left: 4px solid #0dcaf0;
}
</style>
@endsection
