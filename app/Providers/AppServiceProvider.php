<?php

namespace App\Providers;

use App\Models\Application;
use App\Models\Interview;
use App\Models\Job;
use App\Models\Offer;
use App\Models\PlacementDrive;
use App\Policies\ApplicationPolicy;
use App\Policies\InterviewPolicy;
use App\Policies\JobPolicy;
use App\Policies\OfferPolicy;
use App\Policies\PlacementDrivePolicy;
use Illuminate\Pagination\Paginator;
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
        Gate::policy(Job::class, JobPolicy::class);
        Gate::policy(Application::class, ApplicationPolicy::class);
        Gate::policy(Interview::class, InterviewPolicy::class);
        Gate::policy(Offer::class, OfferPolicy::class);
        Gate::policy(PlacementDrive::class, PlacementDrivePolicy::class);

        Paginator::useTailwind();
    }
}
