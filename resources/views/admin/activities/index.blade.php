@extends('layouts.admin')

@section('title', 'Aktivitas Admin')
@section('breadcrumb', 'Aktivitas')

@section('content')
    <div class="space-y-6">
        <div>
            <h2 class="text-lg font-semibold text-navy-900">Aktivitas Admin</h2>
            <p class="mt-1 text-sm text-slate-500">Jejak tindakan admin pada sistem. Catatan ini hanya dapat dibaca dan tidak dapat diubah dari halaman ini.</p>
        </div>

        <div class="card card-body">
            <form method="GET" action="{{ route('admin.activities.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="lg:col-span-2">
                    <label for="search" class="label">Cari Aktivitas</label>
                    <input type="text" id="search" name="search" value="{{ $search }}" class="input" placeholder="Kata kunci deskripsi aktivitas...">
                </div>
                <div>
                    <label for="admin" class="label">Admin</label>
                    <select id="admin" name="admin" class="input">
                        <option value="">Semua admin</option>
                        @foreach ($admins as $adminOption)
                            <option value="{{ $adminOption->id }}" @selected($adminId === $adminOption->id)>{{ $adminOption->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary">Terapkan</button>
                    <a href="{{ route('admin.activities.index') }}" class="btn-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-3">
                <p class="text-sm font-semibold text-navy-900">{{ $activities->total() }} catatan aktivitas</p>
            </div>
            <div class="overflow-x-auto">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Admin</th>
                            <th>Jenis Aktivitas</th>
                            <th>Deskripsi</th>
                            <th>Target</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($activities as $activity)
                            <tr>
                                <td class="whitespace-nowrap text-xs">{{ $activity->created_at->translatedFormat('d/m/Y H:i') }}</td>
                                <td>
                                    <p class="font-medium text-navy-900">{{ $activity->admin?->name ?? 'Sistem' }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $activity->admin?->email ?? '-' }}</p>
                                </td>
                                <td><span class="font-mono text-[11px] font-semibold text-gov-700">{{ $activity->action }}</span></td>
                                <td class="min-w-64 text-sm">{{ $activity->description }}</td>
                                <td class="whitespace-nowrap text-xs">
                                    @if ($activity->subject instanceof \App\Models\Applicant)
                                        <a href="{{ route('admin.applicants.show', $activity->subject) }}" class="font-semibold text-gov-700 hover:text-gov-800">{{ $activity->subject->registration_number }}</a>
                                    @elseif ($activity->subject_id)
                                        {{ class_basename($activity->subject_type) }} #{{ $activity->subject_id }}
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-sm text-slate-500">Tidak ada aktivitas yang cocok dengan filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($activities->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">{{ $activities->links() }}</div>
            @endif
        </div>
    </div>
@endsection
