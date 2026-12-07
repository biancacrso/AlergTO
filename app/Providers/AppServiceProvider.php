<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use App\Models\HealthUnit;
use App\Models\Patient;
use App\Models\Substance;
use App\Models\AllergyRecord;
use App\Observers\AuditObserver;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        User::observe(AuditObserver::class);

        HealthUnit::observe(AuditObserver::class);

        Patient::observe(AuditObserver::class);

        Substance::observe(AuditObserver::class);

        AllergyRecord::observe(AuditObserver::class);
    }
}