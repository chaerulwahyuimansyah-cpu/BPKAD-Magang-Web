<?php

namespace App\Providers;

use App\Models\Applicant;
use App\Models\InternshipPeriod;
use App\Models\WebsiteContent;
use App\Models\WebsiteSetting;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        RateLimiter::for('registration', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        View::composer(['layouts.public', 'layouts.admin'], function ($view) {
            try {
                $view->with('site', WebsiteSetting::map());
                $view->with('siteContent', WebsiteContent::map());
            } catch (\Throwable $e) {
                $view->with('site', []);
                $view->with('siteContent', []);
            }
        });

        View::composer('layouts.admin', function ($view) {
            try {
                $view->with('pendingSelectionCount', Applicant::query()
                    ->whereIn('status', [Applicant::STATUS_MENUNGGU, Applicant::STATUS_PERLU_PERBAIKAN])
                    ->count());
                $view->with('selectionNotifications', Applicant::query()
                    ->with('period')
                    ->whereIn('status', [Applicant::STATUS_MENUNGGU, Applicant::STATUS_PERLU_PERBAIKAN])
                    ->latest()
                    ->limit(5)
                    ->get(['id', 'full_name', 'registration_number', 'status', 'created_at', 'internship_period_id']));
            } catch (\Throwable $e) {
                $view->with('pendingSelectionCount', 0);
                $view->with('selectionNotifications', collect());
            }
        });

        View::composer('layouts.public', function ($view) {
            try {
                $view->with('registrationOpen', InternshipPeriod::query()
                    ->withQuotaStats()
                    ->get()
                    ->contains(fn (InternshipPeriod $period) => $period->isRegistrationOpen()));
            } catch (\Throwable $e) {
                $view->with('registrationOpen', false);
            }
        });
    }
}
