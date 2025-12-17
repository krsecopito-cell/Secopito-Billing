@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-user-edit"></i> Edit User</h1>
    <p>Update user information and permissions</p>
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

                <form action="{{ route('users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                               value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password <span class="text-muted">(Leave blank to keep current)</span></label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                               placeholder="••••••••">
                        <small class="text-muted">Minimum 8 characters</small>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••">
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                            <option value="billing_staff" {{ old('role', $user->role) === 'billing_staff' ? 'selected' : '' }}>
                                <i class="fas fa-cash-register"></i> Billing Staff
                            </option>
                            <option value="manager" {{ old('role', $user->role) === 'manager' ? 'selected' : '' }}>
                                <i class="fas fa-chart-line"></i> Manager
                            </option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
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
                            <option value="">-- No Department --</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ old('department_id', $user->department_id) == $department->id ? 'selected' : '' }}>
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
                            <i class="fas fa-save"></i> Save Changes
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
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> User Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <small class="text-muted">Created</small>
                    <div>{{ $user->created_at->format('M d, Y H:i') }}</div>
                </div>

                <div class="mb-2">
                    <small class="text-muted">Last Updated</small>
                    <div>{{ $user->updated_at->format('M d, Y H:i') }}</div>
                </div>

                @if(auth()->user()->id === $user->id)
                    <div class="alert alert-info mt-3">
                        <i class="fas fa-lock"></i> <strong>This is your account</strong>
                        <p class="small mb-0">You cannot delete your own account.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.querySelector('[name="role"]');
    const departmentField = document.getElementById('departmentField');

    function toggleDepartmentField() {
        const deptSelect = departmentField.querySelector('select');
        if (roleSelect.value === 'admin') {
            departmentField.style.display = 'none';
            deptSelect.required = false;
        } else {
            departmentField.style.display = 'block';
            deptSelect.required = true;
        }
    }

    roleSelect.addEventListener('change', toggleDepartmentField);
    toggleDepartmentField(); // Initial check
});
</script>
@endsection
