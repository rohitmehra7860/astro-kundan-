<?php

namespace App\Providers;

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

    public function boot(): void
    {
        Gate::policy(\Spatie\Activitylog\Models\Activity::class, \App\Policies\ActivityPolicy::class);

        // Load SMTP config dynamically from settings database table
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                $mailHost = \App\Models\Setting::get('mail_host');
                if ($mailHost) {
                    $from = \App\Models\Setting::get('mail_from_address', '');
                    \App\Support\ContactLeadMailer::configure($mailHost, $from ?: config('mail.from.address'));
                }
            }
        } catch (\Exception $e) {
            // Prevent failure during migrations or installation before DB is ready
        }
    }
}
