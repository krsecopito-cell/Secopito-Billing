<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    /**
     * Determine if the user can view any payments
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['billing_staff', 'manager', 'admin']);
    }

    /**
     * Determine if the user can view a specific payment
     */
    public function view(User $user, Payment $payment): bool
    {
        // Admins can view all
        if ($user->role === 'admin') {
            return true;
        }

        // Billing staff and managers can view payments for invoices in their department
        if (in_array($user->role, ['billing_staff', 'manager'])) {
            return $payment->invoice->customer->department_id === $user->department_id;
        }

        return false;
    }

    /**
     * Determine if the user can create payments (log payments)
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['billing_staff', 'cashier', 'admin']);
    }

    /**
     * Determine if the user can update a specific payment
     */
    public function update(User $user, Payment $payment): bool
    {
        // Admins can update all
        if ($user->role === 'admin') {
            return true;
        }

        // Billing staff and cashiers can only update pending payments from their department
        if (in_array($user->role, ['billing_staff', 'cashier'])) {
            return $payment->invoice->customer->department_id === $user->department_id 
                   && $payment->canBeModified();
        }

        // Managers can update for corrections
        if ($user->role === 'manager') {
            return $payment->invoice->customer->department_id === $user->department_id;
        }

        return false;
    }

    /**
     * Determine if the user can delete a specific payment
     */
    public function delete(User $user, Payment $payment): bool
    {
        // Only admins and billing staff can delete
        if (!in_array($user->role, ['billing_staff', 'admin'])) {
            return false;
        }

        // Can only delete from their department
        if ($payment->invoice->customer->department_id !== $user->department_id 
            && $user->role !== 'admin') {
            return false;
        }

        // Can only delete pending payments
        return $payment->canBeModified();
    }
}
