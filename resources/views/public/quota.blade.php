@extends('layouts.public')

@section('title', 'Kuota Magang')
@section('meta_description', 'Informasi kuota dan status pendaftaran magang BPKAD Kabupaten Tegal.')

@section('content')
    <section class="bg-navy-900">
        <div class="container-page py-14 sm:py-16">
            <p class="eyebrow text-gov-300">Kuota Magang</p>
            <h1 class="mt-2 text-[26px] font-bold leading-[1.2] text-white sm:text-[32px]">Informasi Kuota &amp; Periode</h1>
            <p class="mt-4 max-w-3xl text-sm leading-relaxed text-navy-100 sm:text-[15px]">
                Pantau ketersediaan kuota dan status pendaftaran setiap periode secara transparan sebelum melakukan pendaftaran.
            </p>
        </div>
    </section>

    <section class="container-page py-14">
        @if ($periods->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M8 7V3m8 4V3M4 11h16M5 21h14a1 1 0 001-1V7a1 1 0 00-1-1H5a1 1 0 00-1 1v13a1 1 0 001 1z"/></svg>
                <p class="mt-4 text-sm font-semibold text-slate-600">Belum ada periode magang tersedia.</p>
                <p class="mt-1 text-xs text-slate-400">Silakan periksa kembali secara berkala.</p>
            </div>
        @else
            <div class="grid gap-6 lg:grid-cols-2">
                @foreach ($periods as $period)
                    @php
                        $barPercent = $period->quota > 0 ? min(100, round(($period->occupiedCount() / $period->quota) * 100)) : 0;
                    @endphp
                    <div class="card overflow-hidden">
                        <div class="flex items-start justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-6 py-5">
                            <div>
                                <h2 class="text-base font-semibold leading-snug text-navy-900 sm:text-lg">{{ $period->name }}</h2>
                                @if ($period->description)
                                    <p class="mt-1 text-xs text-slate-500">{{ $period->description }}</p>
                                @endif
                            </div>
                            <x-badge :tone="$period->statusTone()">{{ $period->registrationStatus() }}</x-badge>
                        </div>

                        <div class="p-6">
                            <div class="grid grid-cols-2 gap-4 text-sm sm:grid-cols-4">
                                <div class="rounded-xl bg-slate-50 p-3 text-center">
                                    <p class="text-lg font-semibold text-navy-900" data-count-up="{{ $period->quota }}">{{ $period->quota }}</p>
                                    <p class="mt-0.5 text-[10px] uppercase tracking-wide text-slate-400">Kuota</p>
                                </div>
                                <div class="rounded-xl bg-emerald-50 p-3 text-center">
                                    <p class="text-lg font-semibold text-emerald-700" data-count-up="{{ $period->acceptedCount() }}">{{ $period->acceptedCount() }}</p>
                                    <p class="mt-0.5 text-[10px] uppercase tracking-wide text-emerald-600">Diterima</p>
                                </div>
                                <div class="rounded-xl bg-amber-50 p-3 text-center">
                                    <p class="text-lg font-semibold text-amber-700" data-count-up="{{ $period->pending_count ?? $period->applicants()->where('status', 'MENUNGGU')->count() }}">{{ $period->pending_count ?? $period->applicants()->where('status', 'MENUNGGU')->count() }}</p>
                                    <p class="mt-0.5 text-[10px] uppercase tracking-wide text-amber-600">Menunggu</p>
                                </div>
                                <div class="rounded-xl bg-gov-50 p-3 text-center">
                                    <p class="text-lg font-semibold text-gov-700" data-count-up="{{ $period->availableQuota() }}">{{ $period->availableQuota() }}</p>
                                    <p class="mt-0.5 text-[10px] uppercase tracking-wide text-gov-600">Sisa</p>
                                </div>
                            </div>

                            <div class="mt-5">
                                <div class="flex items-center justify-between text-xs font-medium text-slate-500">
                                    <span>Kapasitas terisi</span>
                                    <span><span data-count-up="{{ $barPercent }}">{{ $barPercent }}</span>%</span>
                                </div>
                                <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full {{ $barPercent >= 100 ? 'bg-red-500' : 'bg-gov-600' }}" style="width: {{ $barPercent }}%"></div>
                                </div>
                            </div>

                            <dl class="mt-5 grid gap-3 text-sm sm:grid-cols-2">
                                <div class="flex items-center justify-between rounded-lg border border-slate-100 px-3 py-2">
                                    <dt class="text-slate-500">Mulai magang</dt>
                                    <dd class="font-medium text-slate-700">{{ $period->start_date->translatedFormat('d M Y') }}</dd>
                                </div>
                                <div class="flex items-center justify-between rounded-lg border border-slate-100 px-3 py-2">
                                    <dt class="text-slate-500">Selesai magang</dt>
                                    <dd class="font-medium text-slate-700">{{ $period->end_date->translatedFormat('d M Y') }}</dd>
                                </div>
                                <div class="flex items-center justify-between rounded-lg border border-slate-100 px-3 py-2">
                                    <dt class="text-slate-500">Pendaftaran dibuka</dt>
                                    <dd class="font-medium text-slate-700">{{ $period->registration_start->translatedFormat('d M Y') }}</dd>
                                </div>
                                <div class="flex items-center justify-between rounded-lg border border-slate-100 px-3 py-2">
                                    <dt class="text-slate-500">Pendaftaran ditutup</dt>
                                    <dd class="font-medium text-slate-700">{{ $period->registration_end->translatedFormat('d M Y') }}</dd>
                                </div>
                            </dl>

                            <div class="mt-6">
                                @if ($period->isRegistrationOpen())
                                    <a href="{{ route('registration.create') }}" class="btn-primary w-full">Daftar pada Periode Ini</a>
                                @else
                                    <button type="button" disabled class="btn-secondary w-full cursor-not-allowed">
                                        {{ $period->registrationStatus() === 'Kuota Penuh' ? 'Kuota Sudah Penuh' : 'Pendaftaran Tidak Tersedia' }}
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
