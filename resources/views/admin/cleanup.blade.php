@extends('layouts.app')

@section('title', 'Clean Up Data')

@section('content')
<div class="container-fluid">
    <div class="page-header mb-4">
        <h1><i class="fas fa-broom"></i> Clean Up Test Data</h1>
        <p>Delete all test invoices and payments at once</p>
    </div>

    <div class="row">
        <div class="col-lg-6 offset-lg-3">
            <div class="card border-warning">
                <div class="card-header bg-warning">
                    <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Warning: Irreversible Action</h5>
                </div>
                <div class="card-body">
                    <p>This will permanently delete ALL invoices and payments from the system.</p>

                    <div class="alert alert-info mb-3">
                        <strong><i class="fas fa-info-circle"></i> System Statistics:</strong>
                        <ul class="mb-0 mt-2">
                            <li><strong>{{ $totalInvoices }}</strong> invoices will be deleted</li>
                            <li><strong>{{ $totalPayments }}</strong> payments will be deleted</li>
                            <li><strong>{{ $totalUsers }}</strong> user accounts will be preserved</li>
                        </ul>
                    </div>

                    <div class="alert alert-danger">
                        <strong><i class="fas fa-times-circle"></i> After Cleanup:</strong>
                        <ul class="mb-0 mt-2">
                            <li>All billing data will be removed</li>
                            <li>All audit logs of invoices/payments will be cleared</li>
                            <li>User accounts will remain intact</li>
                            <li>System configuration will be preserved</li>
                            <li>This action CANNOT be undone</li>
                        </ul>
                    </div>

                    <form action="{{ route('admin.cleanup.destroy') }}" method="POST">
                        @csrf

                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="confirmDelete">
                            <label class="form-check-label" for="confirmDelete">
                                I understand that this will permanently delete all invoices and payments
                            </label>
                        </div>

                        <button type="submit" class="btn btn-danger btn-lg w-100" disabled id="deleteBtn">
                            <i class="fas fa-trash"></i> Permanently Delete All Billing Data
                        </button>
                    </form>

                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-lg w-100 mt-2">
                        <i class="fas fa-arrow-left"></i> Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('confirmDelete').addEventListener('change', function() {
    document.getElementById('deleteBtn').disabled = !this.checked;
});
</script>
@endsection
