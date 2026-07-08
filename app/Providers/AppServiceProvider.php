<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\Conversation;
use App\Models\HealthRecord;
use App\Models\Symptom;
use App\Policies\AppointmentPolicy;
use App\Policies\ConversationPolicy;
use App\Policies\HealthRecordPolicy;
use App\Policies\SymptomPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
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
        Gate::policy(Appointment::class, AppointmentPolicy::class);
        Gate::policy(Symptom::class, SymptomPolicy::class);
        Gate::policy(HealthRecord::class, HealthRecordPolicy::class);
        Gate::policy(Conversation::class, ConversationPolicy::class);
    }
}
