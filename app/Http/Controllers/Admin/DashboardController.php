<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Applicant;
use App\Models\InternshipPeriod;

class DashboardController extends Controller
{
    public function index()
    {
        $periods = InternshipPeriod::query()
            ->withQuotaStats()
            ->orderByDesc('is_active')
            ->orderByDesc('registration_start')
            ->get();

        $activePeriod = $periods->first(fn (InternshipPeriod $period) => $period->is_active);

        $stats = [
            'total' => Applicant::query()->count(),
            'pending' => Applicant::query()->where('status', Applicant::STATUS_MENUNGGU)->count(),
            'revision' => Applicant::query()->where('status', Applicant::STATUS_PERLU_PERBAIKAN)->count(),
            'accepted' => Applicant::query()->where('status', Applicant::STATUS_DITERIMA)->count(),
            'rejected' => Applicant::query()->where('status', Applicant::STATUS_DITOLAK)->count(),
            'completed' => Applicant::query()->where('status', Applicant::STATUS_SELESAI)->count(),
            'availableQuota' => $periods->where('is_active', true)->sum(fn (InternshipPeriod $period) => $period->availableQuota()),
        ];

        $chart = [];
        for ($i = 5; $i >= 0; $i--) {
            $start = now()->subMonths($i)->startOfMonth();
            $end = now()->subMonths($i)->endOfMonth();

            $chart[] = [
                'label' => $start->translatedFormat('M'),
                'value' => Applicant::query()
                    ->whereBetween('created_at', [$start, $end])
                    ->count(),
            ];
        }

        return view('admin.dashboard', [
            'stats' => $stats,
            'periods' => $periods,
            'activePeriod' => $activePeriod,
            'chart' => $chart,
            'recentApplicants' => Applicant::query()
                ->with('period')
                ->latest()
                ->limit(6)
                ->get(),
            'activities' => ActivityLog::query()
                ->with('admin')
                ->latest()
                ->limit(8)
                ->get(),
        ]);
    }
}
