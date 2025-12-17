<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    /**
     * Determine if the user can view any invoices
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['billing_staff', 'manager', 'admin']);
    }

    /**
     * Determine if the user can view a specific invoice
     */
    public function view(User $user, Invoice $invoice): bool
    {
        // Admins can view all
        if ($user->role === 'admin') {
            return true;
        }

        // Billing staff and managers can view invoices from their department
        if (in_array($user->role, ['billing_staff', 'manager'])) {
            return $invoice->customer->department_id === $user->department_id;
        }

        return false;
    }

    /**
     * Determine if the user can create invoices
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['billing_staff', 'admin']);
    }

    /**
     * Determine if the user can update a specific invoice
     */
    public function update(User $user, Invoice $invoice): bool
    {
        // Admins can update all
        if ($user->role === 'admin') {
            return true;
        }

        // Billing staff can update only unpaid invoices from their department
        if ($user->role === 'billing_staff') {
            return $invoice->customer->department_id === $user->department_id 
                   && $invoice->payments()->count() === 0;
        }

        // Managers can update their department's invoices for corrections
        if ($user->role === 'manager') {
            return $invoice->customer->department_id === $user->department_id;
        }

        return false;
    }

    /**
     * Determine if the user can delete a specific invoice
     */
    public function delete(User $user, Invoice $invoice): bool
    {
        // Only admins and billing staff can delete
        if (!in_array($user->role, ['billing_staff', 'admin'])) {
            return false;
        }

        // Can only delete unpaid invoices from their department
        if ($invoice->customer->department_id !== $user->department_id 
            && $user->role !== 'admin') {
            return false;
        }

        // Cannot delete if payments exist or if overdue
        return $invoice->canBeDeleted();
    }

    /**
     * Determine if the user can mark an invoice as overdue
     */
    public function markOverdue(User $user, Invoice $invoice): bool
    {
        return in_array($user->role, ['billing_staff', 'manager', 'admin'])
               && ($user->role === 'admin' || $invoice->customer->department_id === $user->department_id);
    }
}
