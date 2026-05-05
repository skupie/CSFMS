<?php

namespace App\Providers;

use App\Models\Deposit;
use App\Models\Member;
use App\Policies\DepositPolicy;
use App\Policies\MemberPolicy;
use App\Models\Team;
use App\Policies\TeamPolicy;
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
        Gate::policy(Member::class, MemberPolicy::class);
        Gate::policy(Deposit::class, DepositPolicy::class);
        Gate::policy(Team::class, TeamPolicy::class);
    }
}
