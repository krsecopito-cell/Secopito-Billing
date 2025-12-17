<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use App\Models\Setting;
use App\Policies\InvoicePolicy;
use App\Policies\PaymentPolicy;
use App\Policies\UserPolicy;
use App\Policies\SettingPolicy;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        Invoice::class => InvoicePolicy::class,
        Payment::class => PaymentPolicy::class,
        User::class => UserPolicy::class,
        Setting::class => SettingPolicy::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
        
        // Define gates for admin settings
        Gate::define('viewAdmin', function ($user) {
            return $user->role === 'admin';
        });

        Gate::define('editAdmin', function ($user) {
            return $user->role === 'admin';
        });
    }

    /**
     * Register the application's policies.
     */
    protected function registerPolicies(): void
    {
        foreach ($this->policies as $model => $policy) {
            Gate::policy($model, $policy);
        }
    }
}
