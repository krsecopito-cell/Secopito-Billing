@extends('layouts.app')

@section('title', 'Create New User')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-user-plus"></i> Create New User</h1>
    <p>Add a new billing staff member, manager, or administrator</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong><i class="fas fa-exclamation-circle"></i> Validation Error!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('users.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name') }}" required placeholder="John Doe">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                               value="{{ old('email') }}" required placeholder="john@example.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                               required placeholder="••••••••">
                        <small class="text-muted">Minimum 8 characters</small>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required placeholder="••••••••">
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                            <option value="">-- Select Role --</option>
                            <option value="billing_staff" {{ old('role') === 'billing_staff' ? 'selected' : '' }}>
                                <i class="fas fa-cash-register"></i> Billing Staff
                            </option>
                            <option value="manager" {{ old('role') === 'manager' ? 'selected' : '' }}>
                                <i class="fas fa-chart-line"></i> Manager
                            </option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>
                                <i class="fas fa-shield-alt"></i> Administrator
                            </option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3" id="departmentField">
                        <label class="form-label">Department</label>
                        <select name="department_id" class="form-select @error('department_id') is-invalid @enderror">
                            <option value="">-- Select Department (Optional) --</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('department_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check"></i> Create User
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card bg-light">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> User Roles</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong class="text-success"><i class="fas fa-cash-register"></i> Billing Staff</strong>
                    <p class="small text-muted mb-0">Create, edit, and delete invoices. Log and manage payments.</p>
                </div>

                <hr>

                <div class="mb-3">
                    <strong class="text-info"><i class="fas fa-chart-line"></i> Manager</strong>
                    <p class="small text-muted mb-0">View reports and analytics for their department. Correct billing records.</p>
                </div>

                <hr>

                <div>
                    <strong class="text-danger"><i class="fas fa-shield-alt"></i> Administrator</strong>
                    <p class="small text-muted mb-0">Full system access. Manage users, settings, and system configuration.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.querySelector('[name="role"]');
    const departmentField = document.getElementById('departmentField');

    function toggleDepartmentField() {
        // Department is required for billing staff, optional for managers, hidden for admins
        const deptSelect = departmentField.querySelector('select');
        if (roleSelect.value === 'billing_staff') {
            departmentField.style.display = 'block';
            deptSelect.required = true;
        } else if (roleSelect.value === 'manager') {
            departmentField.style.display = 'block';
            deptSelect.required = true;
        } else if (roleSelect.value === 'admin') {
            departmentField.style.display = 'none';
            deptSelect.required = false;
        }
    }

    roleSelect.addEventListener('change', toggleDepartmentField);
    toggleDepartmentField(); // Initial check
});
</script>
@endsection
