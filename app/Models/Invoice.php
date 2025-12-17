<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'billing_period',
        'amount',
        'due_date',
        'status',
        'created_by',
        'issued_at',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'issued_at' => 'datetime',
        'due_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationship: Invoice belongs to a Customer
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Relationship: Invoice belongs to a User (created_by)
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relationship: Invoice has many Payments
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Relationship: Invoice has many AuditLogs
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'invoice_id');
    }

    /**
     * Scope: Get unpaid invoices
     */
    public function scopeUnpaid($query)
    {
        return $query->where('status', 'unpaid');
    }

    /**
     * Scope: Get paid invoices
     */
    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    /**
     * Scope: Get partially paid invoices
     */
    public function scopePartialllyPaid($query)
    {
        return $query->where('status', 'partially_paid');
    }

    /**
     * Scope: Get overdue invoices
     */
    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue')
                     ->orWhere(function($q) {
                         $q->where('status', 'unpaid')
                           ->where('due_date', '<', Carbon::now());
                     })
                     ->orWhere(function($q) {
                         $q->where('status', 'partially_paid')
                           ->where('due_date', '<', Carbon::now());
                     });
    }

    /**
     * Get total amount paid for this invoice
     */
    public function getTotalPaidAttribute(): float
    {
        return $this->payments()->where('status', 'completed')->sum('amount');
    }

    /**
     * Get remaining balance
     */
    public function getRemainingBalanceAttribute(): float
    {
        return max(0, (float)$this->amount - $this->total_paid);
    }

    /**
     * Check if invoice is overdue
     */
    public function isOverdue(): bool
    {
        return in_array($this->status, ['unpaid', 'partially_paid']) 
               && $this->due_date < Carbon::now()->toDateString();
    }

    /**
     * Mark invoice as overdue
     */
    public function markAsOverdue(): bool
    {
        if ($this->isOverdue() && $this->status !== 'overdue') {
            return $this->update(['status' => 'overdue']);
        }
        return false;
    }

    /**
     * Check if invoice can be deleted (only before payment)
     */
    public function canBeDeleted(): bool
    {
        return $this->payments()->count() === 0 && $this->status !== 'overdue';
    }

    /**
     * Update payment status based on amount paid
     */
    public function updatePaymentStatus(): void
    {
        $totalPaid = $this->payments()->where('status', 'completed')->sum('amount');
        
        if ($totalPaid >= $this->amount) {
            $this->update(['status' => 'paid']);
        } elseif ($totalPaid > 0) {
            $this->update(['status' => 'partially_paid']);
        }
    }
}
