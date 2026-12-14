<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\InternshipPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PeriodController extends Controller
{
    public function index()
    {
        return view('admin.periods.index', [
            'periods' => InternshipPeriod::query()
                ->withQuotaStats()
                ->orderByDesc('is_active')
                ->orderByDesc('registration_start')
                ->get(),
        ]);
    }

    public function create()
    {
        return view('admin.periods.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validatePeriod($request);
        $validated['is_active'] = $request->boolean('is_active');

        $period = InternshipPeriod::create($validated);

        ActivityLog::record(
            'period.created',
            'Menambahkan periode magang '.$period->name.'.',
            $period,
            Auth::guard('admin')->id(),
        );

        return redirect()->route('admin.periods.index')->with('success', 'Periode magang berhasil ditambahkan.');
    }

    public function edit(InternshipPeriod $period)
    {
        $period->loadCount([
            'applicants as accepted_count' => fn ($q) => $q->where('status', 'DITERIMA'),
            'applicants as occupied_count' => fn ($q) => $q->whereIn('status', ['DITERIMA', 'SELESAI']),
        ]);

        return view('admin.periods.edit', [
            'period' => $period,
        ]);
    }

    public function update(Request $request, InternshipPeriod $period)
    {
        $validated = $this->validatePeriod($request);
        $validated['is_active'] = $request->boolean('is_active');

        $occupied = $period->occupiedCount();

        if ($validated['quota'] < $occupied) {
            throw ValidationException::withMessages([
                'quota' => 'Kuota tidak boleh lebih kecil dari jumlah peserta yang sudah diterima ('.$occupied.' orang).',
            ]);
        }

        $period->update($validated);

        ActivityLog::record(
            'period.updated',
            'Memperbarui periode magang '.$period->name.'.',
            $period,
            Auth::guard('admin')->id(),
        );

        return redirect()->route('admin.periods.index')->with('success', 'Periode magang berhasil diperbarui.');
    }

    public function destroy(InternshipPeriod $period)
    {
        if ($period->applicants()->exists()) {
            return back()->with('error', 'Periode tidak dapat dihapus karena masih memiliki data pendaftar.');
        }

        $name = $period->name;
        $period->delete();

        ActivityLog::record(
            'period.deleted',
            'Menghapus periode magang '.$name.'.',
            null,
            Auth::guard('admin')->id(),
        );

        return redirect()->route('admin.periods.index')->with('success', 'Periode magang berhasil dihapus.');
    }

    protected function validatePeriod(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'registration_start' => ['required', 'date'],
            'registration_end' => ['required', 'date', 'after_or_equal:registration_start'],
            'quota' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'end_date.after_or_equal' => 'Tanggal selesai magang harus setelah tanggal mulai.',
            'registration_end.after_or_equal' => 'Tanggal penutupan harus setelah tanggal pembukaan.',
        ]);
    }
}
