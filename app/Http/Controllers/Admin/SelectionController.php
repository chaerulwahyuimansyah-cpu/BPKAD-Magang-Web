<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\InternshipPeriod;
use Illuminate\Http\Request;

class SelectionController extends Controller
{
    public function index(Request $request)
    {
        $periodId = $request->integer('period') ?: null;

        $applicants = Applicant::query()
            ->with('period')
            ->whereIn('status', [Applicant::STATUS_MENUNGGU, Applicant::STATUS_PERLU_PERBAIKAN])
            ->period($periodId)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.selection.index', [
            'applicants' => $applicants,
            'periods' => InternshipPeriod::query()->orderByDesc('registration_start')->get(),
            'periodId' => $periodId,
            'pendingCount' => Applicant::query()->where('status', Applicant::STATUS_MENUNGGU)->count(),
            'revisionCount' => Applicant::query()->where('status', Applicant::STATUS_PERLU_PERBAIKAN)->count(),
        ]);
    }
}
