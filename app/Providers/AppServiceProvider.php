<?php

namespace App\Providers;

use App\Models\RecruitmentApplication;
use App\Models\User;
use App\Observers\RecruitmentApplicationObserver;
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
        // Shortlisting an applicant automatically emails the CBT invitation.
        RecruitmentApplication::observe(RecruitmentApplicationObserver::class);

        // A super admin can do anything. Without this, every new Filament
        // resource is invisible until `shield:generate` has been run on the
        // server, which is how the recruitment panel ended up returning 403.
        Gate::before(function (User $user, string $ability) {
            return $user->hasRole('super_admin') ? true : null;
        });
    }
}
