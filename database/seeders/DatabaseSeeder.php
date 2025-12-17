<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Department;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create departments
        $departments = [
            Department::create(['name' => 'Finance', 'description' => 'Finance Department']),
            Department::create(['name' => 'Operations', 'description' => 'Operations Department']),
            Department::create(['name' => 'Sales', 'description' => 'Sales Department']),
        ];

        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@billing.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'department_id' => $departments[0]->id,
        ]);

        // Create manager users
        User::create([
            'name' => 'Manager User',
            'email' => 'manager@billing.com',
            'password' => bcrypt('password'),
            'role' => 'manager',
            'department_id' => $departments[0]->id,
        ]);

        // Create billing staff users
        User::create([
            'name' => 'Billing Staff',
            'email' => 'billing@billing.com',
            'password' => bcrypt('password'),
            'role' => 'billing_staff',
            'department_id' => $departments[0]->id,
        ]);

        User::create([
            'name' => 'Cashier User',
            'email' => 'cashier@billing.com',
            'password' => bcrypt('password'),
            'role' => 'cashier',
            'department_id' => $departments[1]->id,
        ]);

        // Create customers
        $customers = [];
        foreach ($departments as $department) {
            for ($i = 1; $i <= 3; $i++) {
                $customers[] = Customer::create([
                    'name' => 'Customer ' . $department->name . ' - ' . $i,
                    'email' => Str::slug('Customer ' . $department->name . ' - ' . $i) . '@example.com',
                    'phone' => '555-000' . str_pad($i, 4, '0', STR_PAD_LEFT),
                    'department_id' => $department->id,
                    'address' => $i . ' Main St, ' . $department->name . ' City',
                ]);
            }
        }

        // Create invoices and payments
        $billingUser = User::where('role', 'billing_staff')->first();
        $cashierUser = User::where('role', 'cashier')->first();

        foreach ($customers as $index => $customer) {
            // Create 2-3 invoices per customer
            for ($i = 1; $i <= rand(2, 3); $i++) {
                $amount = rand(500, 5000);
                $daysAhead = rand(5, 60);
                $daysAgoIssued = rand(5, 90);

                $invoice = Invoice::create([
                    'invoice_number' => 'INV-' . date('Y') . '-' . str_pad($index * 10 + $i, 6, '0', STR_PAD_LEFT),
                    'customer_id' => $customer->id,
                    'billing_period' => Carbon::now()->subMonths($i)->format('M Y'),
                    'amount' => $amount,
                    'due_date' => Carbon::now()->addDays($daysAhead),
                    'status' => 'unpaid',
                    'created_by' => $billingUser->id,
                    'issued_at' => Carbon::now()->subDays($daysAgoIssued),
                    'notes' => 'Invoice for services rendered in ' . Carbon::now()->subMonths($i)->format('M Y'),
                ]);

                // Randomly create payments for some invoices
                if (rand(0, 1) === 1) {
                    $paymentAmount = rand($amount * 0.25, min($amount * 0.75, $amount));
                    $payment = Payment::create([
                        'invoice_id' => $invoice->id,
                        'amount' => $paymentAmount,
                        'payment_method' => $this->arrayRandom(['cash', 'check', 'transfer', 'card', 'online']),
                        'payment_date' => Carbon::now()->subDays(rand(1, 30)),
                        'status' => $this->arrayRandom(['pending', 'completed']),
                        'reference_number' => 'REF-' . Str::random(8),
                        'recorded_by' => $cashierUser->id,
                        'notes' => 'Payment received',
                    ]);

                    // Update invoice status based on payment
                    if ($payment->status === 'completed') {
                        if ($paymentAmount >= $amount) {
                            $invoice->update(['status' => 'paid']);
                        } else {
                            $invoice->update(['status' => 'partially_paid']);
                        }
                    }
                }
            }
        }
    }

    /**
     * Helper to pick a random item from array
     */
    private function arrayRandom($array)
    {
        return $array[array_rand($array)];
    }
}
