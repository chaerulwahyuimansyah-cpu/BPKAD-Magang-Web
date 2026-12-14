@extends('layouts.admin')

@section('title', 'Dashboard')
@section('breadcrumb', 'Home')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-[24px] font-semibold leading-[1.2] text-navy-900">Selamat datang, {{ auth('admin')->user()->name }}</h2>
                <p class="mt-1 text-sm text-slate-500">Ringkasan data pendaftaran magang BPKAD Kabupaten Tegal.</p>
            </div>
            <a href="{{ route('admin.applicants.index') }}" class="btn-secondary">
                Kelola Pendaftar
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
            </a>
        </div>

        @if (($stats['pending'] ?? 0) + ($stats['revision'] ?? 0) > 0)
            <div class="flex flex-col gap-3 rounded-xl border border-amber-200 bg-amber-50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between" role="status">
                <p class="text-sm text-amber-800">
                    <strong class="font-semibold">{{ $stats['pending'] + $stats['revision'] }} pendaftaran</strong> menunggu keputusan seleksi
                    @if ($stats['revision'] > 0)({{ $stats['revision'] }} perlu perbaikan) @endif
                    dan belum diproses.
                </p>
                <a href="{{ route('admin.selection.index') }}" class="btn-secondary shrink-0">Proses Seleksi</a>
            </div>
        @endif

        <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3 xl:grid-cols-6">
            @php
                $cards = [
                    ['label' => 'Total Pendaftar', 'value' => $stats['total'], 'tone' => 'bg-gov-50 text-gov-700', 'icon' => 'users', 'desc' => 'Seluruh pendaftar'],
                    ['label' => 'Menunggu Seleksi', 'value' => $stats['pending'] + $stats['revision'], 'tone' => 'bg-amber-50 text-amber-600', 'icon' => 'clock', 'desc' => $stats['revision'] > 0 ? $stats['pending'].' menunggu, '.$stats['revision'].' perlu perbaikan' : 'Perlu ditinjau'],
                    ['label' => 'Diterima', 'value' => $stats['accepted'], 'tone' => 'bg-emerald-50 text-emerald-600', 'icon' => 'check', 'desc' => 'Peserta aktif'],
                    ['label' => 'Ditolak', 'value' => $stats['rejected'], 'tone' => 'bg-red-50 text-red-600', 'icon' => 'x', 'desc' => 'Tidak lolos'],
                    ['label' => 'Kuota Tersedia', 'value' => $stats['availableQuota'], 'tone' => 'bg-navy-50 text-navy-700', 'icon' => 'ticket', 'desc' => 'Total kuota periode aktif'],
                    ['label' => 'Periode Aktif', 'value' => $activePeriod?->name ?? 'Belum ada', 'valueClass' => 'text-[15px] leading-snug', 'tone' => 'bg-gov-50 text-gov-700', 'icon' => 'calendar', 'desc' => $activePeriod ? $activePeriod->registration_start->translatedFormat('d M Y').' s.d. '.$activePeriod->registration_end->translatedFormat('d M Y') : 'Belum ada periode aktif'],
                ];
            @endphp

            @foreach ($cards as $card)
                <div class="card card-body">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $card['tone'] }}">
                            @if ($card['icon'] === 'users')
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/></svg>
                            @elseif ($card['icon'] === 'clock')
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                            @elseif ($card['icon'] === 'check')
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 011.414-1.414l2 2a1 1 0 011.414-1.414l2.828-2.828a1 1 0 111.414 1.414l-4 4z" clip-rule="evenodd"/></svg>
                            @elseif ($card['icon'] === 'ticket')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 8a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4V8z"/><path d="M13 6v12"/></svg>
                            @elseif ($card['icon'] === 'calendar')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>
                            @else
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m9 9 6 6M15 9l-6 6"/></svg>
                            @endif
                        </span>
                        <p class="min-w-0 text-[11px] font-semibold uppercase leading-snug tracking-wide text-slate-500">{{ $card['label'] }}</p>
                    </div>
                    <p class="mt-3 font-semibold text-navy-900 {{ $card['valueClass'] ?? 'text-[26px] leading-none' }}">{{ $card['value'] }}</p>
                    <p class="mt-1.5 text-xs text-slate-500">{{ $card['desc'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="card xl:col-span-2">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                    <div>
                        <h3 class="text-sm font-semibold text-navy-900">Grafik Pendaftaran</h3>
                        <p class="text-xs text-slate-500">Jumlah pendaftar 6 bulan terakhir</p>
                    </div>
                </div>
                <div class="p-5">
                    <div class="relative h-52">
                        <canvas data-chart-monthly data-labels="{{ json_encode(collect($chart)->pluck('label')->values()) }}" data-values="{{ json_encode(collect($chart)->pluck('value')->values()) }}" role="img" aria-label="Grafik batang pendaftaran per bulan selama 6 bulan terakhir">Grafik pendaftaran per bulan</canvas>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="border-b border-slate-100 px-5 py-3">
                    <h3 class="text-sm font-semibold text-navy-900">Periode Aktif</h3>
                    <p class="text-xs text-slate-500">Status kuota terkini</p>
                </div>
                <div class="p-5">
                    @if ($activePeriod)
                        @php
                            $percent = $activePeriod->quota > 0 ? min(100, round(($activePeriod->occupiedCount() / $activePeriod->quota) * 100)) : 0;
                        @endphp
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-navy-900">{{ $activePeriod->name }}</p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $activePeriod->registration_start->translatedFormat('d M') }} &ndash; {{ $activePeriod->registration_end->translatedFormat('d M Y') }}
                                </p>
                            </div>
                            <x-badge :tone="$activePeriod->statusTone()">{{ $activePeriod->registrationStatus() }}</x-badge>
                        </div>

                        <div class="mt-5">
                            <div class="flex items-center justify-between text-xs font-medium text-slate-500">
                                <span>Terisi {{ $activePeriod->occupiedCount() }} / {{ $activePeriod->quota }}</span>
                                <span>{{ $percent }}%</span>
                            </div>
                            <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full {{ $percent >= 100 ? 'bg-red-500' : 'bg-emerald-500' }}" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-3">
                            <div class="rounded-xl bg-emerald-50 p-3 text-center">
                                <p class="text-lg font-semibold text-emerald-700">{{ $activePeriod->acceptedCount() }}</p>
                                <p class="text-[10px] uppercase tracking-wide text-emerald-600">Diterima</p>
                            </div>
                            <div class="rounded-xl bg-gov-50 p-3 text-center">
                                <p class="text-lg font-semibold text-gov-700">{{ $activePeriod->availableQuota() }}</p>
                                <p class="text-[10px] uppercase tracking-wide text-gov-600">Sisa Kuota</p>
                            </div>
                        </div>

                        <a href="{{ route('admin.periods.edit', $activePeriod) }}" class="btn-secondary mt-5 w-full">Kelola Periode</a>
                    @else
                        <div class="py-8 text-center">
                            <p class="text-sm text-slate-500">Belum ada periode aktif.</p>
                            <a href="{{ route('admin.periods.create') }}" class="btn-primary mt-4">Tambah Periode</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="card">
                <div class="border-b border-slate-100 px-5 py-3">
                    <h3 class="text-sm font-semibold text-navy-900">Status Pendaftaran</h3>
                    <p class="text-xs text-slate-500">Distribusi seluruh pendaftar</p>
                </div>
                <div class="p-5">
                    @php
                        $statusSegments = [
                            ['label' => 'Menunggu', 'value' => $stats['pending'], 'color' => '#F59E0B'],
                            ['label' => 'Diterima', 'value' => $stats['accepted'], 'color' => '#10B981'],
                            ['label' => 'Ditolak', 'value' => $stats['rejected'], 'color' => '#EF4444'],
                            ['label' => 'Selesai', 'value' => $stats['completed'], 'color' => '#38BDF8'],
                            ['label' => 'Perlu Perbaikan', 'value' => $stats['revision'], 'color' => '#F97316'],
                        ];
                        $statusTotal = array_sum(array_column($statusSegments, 'value'));
                    @endphp
                    <div class="relative mx-auto h-56 w-full max-w-56">
                        <canvas data-chart-status data-labels="{{ json_encode(collect($statusSegments)->pluck('label')->values()) }}" data-values="{{ json_encode(collect($statusSegments)->pluck('value')->values()) }}" data-colors="{{ json_encode(collect($statusSegments)->pluck('color')->values()) }}" role="img" aria-label="Grafik lingkaran distribusi status pendaftaran, total {{ $statusTotal }} pendaftar">Grafik distribusi status pendaftaran</canvas>
                        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center">
                            <p class="text-2xl font-semibold text-navy-900">{{ $statusTotal }}</p>
                            <p class="text-[11px] font-medium uppercase tracking-wide text-slate-500">Total</p>
                        </div>
                    </div>
                    <ul class="mt-6 space-y-2.5 text-sm">
                        @foreach ($statusSegments as $segment)
                            <li class="flex items-center justify-between gap-3">
                                <span class="inline-flex items-center gap-2 text-slate-600">
                                    <span class="h-2.5 w-2.5 rounded-full" style="background: {{ $segment['color'] }}"></span>
                                    {{ $segment['label'] }}
                                </span>
                                <span class="font-semibold text-navy-900">{{ $segment['value'] }} <span class="font-normal text-slate-500">({{ $statusTotal > 0 ? round(($segment['value'] / $statusTotal) * 100) : 0 }}%)</span></span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="card xl:col-span-2">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                    <div>
                        <h3 class="text-sm font-semibold text-navy-900">Pendaftar Terbaru</h3>
                        <p class="text-xs text-slate-500">6 pendaftar terakhir</p>
                    </div>
                    <a href="{{ route('admin.applicants.index') }}" class="text-xs font-semibold text-gov-700 hover:text-gov-800">Lihat semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Pendaftar</th>
                                <th>NIM/NIS</th>
                                <th>Asal Institusi</th>
                                <th>Jurusan</th>
                                <th>Periode Magang</th>
                                <th>Tanggal Pendaftaran</th>
                                <th>Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentApplicants as $applicant)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <p class="font-semibold text-navy-900">{{ $applicant->full_name }}</p>
                                        <p class="font-mono text-[11px] text-slate-500">{{ $applicant->registration_number }}</p>
                                    </td>
                                    <td class="font-mono text-xs">{{ $applicant->identity_number }}</td>
                                    <td class="text-sm">{{ $applicant->institution }}</td>
                                    <td class="text-sm">{{ $applicant->major }}</td>
                                    <td class="text-xs">{{ $applicant->period?->name ?? '-' }}</td>
                                    <td class="whitespace-nowrap text-xs">{{ $applicant->created_at->format('d/m/Y H:i') }}</td>
                                    <td><x-badge :tone="$applicant->statusTone()">{{ $applicant->statusLabel() }}</x-badge></td>
                                    <td class="text-right">
                                        <a href="{{ route('admin.applicants.show', $applicant) }}" class="flex h-10 w-10 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-gov-700" title="Detail" aria-label="Detail">
                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="py-8 text-center text-sm text-slate-500">Belum ada pendaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                <div>
                    <h3 class="text-sm font-semibold text-navy-900">Aktivitas Terbaru</h3>
                    <p class="text-xs text-slate-500">Log tindakan admin</p>
                </div>
                <a href="{{ route('admin.activities.index') }}" class="text-xs font-semibold text-gov-700 hover:text-gov-800">Lihat semua aktivitas</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($activities as $activity)
                    <div class="flex gap-3 px-5 py-3">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-medium leading-relaxed text-slate-700">{{ $activity->description }}</p>
                            <p class="mt-1 text-[11px] text-slate-500">{{ $activity->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <p class="px-6 py-8 text-center text-sm text-slate-500">Belum ada aktivitas.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
