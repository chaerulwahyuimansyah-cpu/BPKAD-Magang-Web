@extends('layouts.admin')

@section('title', 'Seleksi Magang')
@section('breadcrumb', 'Seleksi')

@section('content')
    <div class="space-y-6">
        <div>
            <h2 class="text-lg font-semibold text-navy-900">Seleksi Magang</h2>
            <p class="mt-1 text-sm text-slate-500">Pendaftar yang menunggu keputusan. Saat ini {{ $pendingCount }} menunggu verifikasi dan {{ $revisionCount }} perlu perbaikan.</p>
        </div>

        <div class="card card-body">
            <form method="GET" action="{{ route('admin.selection.index') }}" class="grid gap-3 sm:grid-cols-3">
                <div class="sm:col-span-2">
                    <label for="period" class="label">Periode Magang</label>
                    <select id="period" name="period" class="input">
                        <option value="">Semua periode</option>
                        @foreach ($periods as $period)
                            <option value="{{ $period->id }}" @selected($periodId === $period->id)>{{ $period->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary">Terapkan</button>
                    <a href="{{ route('admin.selection.index') }}" class="btn-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-3">
                <p class="text-sm font-semibold text-navy-900">{{ $applicants->total() }} pendaftar dalam antrean seleksi</p>
            </div>
            <div class="overflow-x-auto">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Pendaftar</th>
                            <th>Institusi</th>
                            <th>Periode</th>
                            <th>Tanggal Daftar</th>
                            <th>Dokumen</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($applicants as $applicant)
                            <tr>
                                <td>
                                    <p class="font-semibold text-navy-900">{{ $applicant->full_name }}</p>
                                    <p class="font-mono text-[11px] text-slate-500">{{ $applicant->registration_number }}</p>
                                </td>
                                <td>
                                    <p class="text-sm">{{ $applicant->institution }}</p>
                                    <p class="text-xs text-slate-500">{{ $applicant->major }}</p>
                                </td>
                                <td class="text-xs">{{ $applicant->period?->name ?? '-' }}</td>
                                <td class="whitespace-nowrap text-xs">{{ $applicant->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if ($applicant->document_path)
                                        @if ($applicant->isDocumentVerified())
                                            <x-badge tone="success">Terverifikasi</x-badge>
                                        @else
                                            <x-badge tone="warning">Belum verifikasi</x-badge>
                                        @endif
                                    @else
                                        <x-badge tone="muted">Tidak ada</x-badge>
                                    @endif
                                </td>
                                <td><x-badge :tone="$applicant->statusTone()">{{ $applicant->statusLabel() }}</x-badge></td>
                                <td>
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.applicants.show', $applicant) }}" class="btn-secondary btn-sm">Detail &amp; Keputusan</a>
                                        <form method="POST" action="{{ route('admin.applicants.accept', $applicant) }}">
                                            @csrf
                                            <button type="submit" data-confirm="Terima {{ $applicant->full_name }}? Kuota periode akan berkurang." class="btn-success btn-sm">Terima</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center">
                                    <svg class="mx-auto h-10 w-10 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M9 12.5 11 14.5 15 9.5"/><rect x="5" y="4" width="14" height="17" rx="2"/></svg>
                                    <p class="mt-3 text-sm font-semibold text-slate-500">Antrean seleksi kosong</p>
                                    <p class="mt-1 text-xs text-slate-500">Tidak ada pendaftar yang menunggu keputusan pada filter ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($applicants->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">{{ $applicants->links() }}</div>
            @endif
        </div>
    </div>
@endsection
