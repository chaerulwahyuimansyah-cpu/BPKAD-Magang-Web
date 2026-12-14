@extends('layouts.public')

@section('title', 'Cek Status Pendaftaran')

@section('content')
    <section class="bg-navy-900">
        <div class="container-page py-12 sm:py-14">
            <p class="eyebrow text-gov-300">Cek Pendaftaran</p>
            <h1 class="mt-2 text-[26px] font-bold leading-[1.2] text-white sm:text-[32px]">Cek Status Pendaftaran</h1>
            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-navy-100 sm:text-[15px]">
                Masukkan nomor registrasi dan NIM/NIS yang digunakan saat mendaftar untuk melihat status terkini.
            </p>
        </div>
    </section>

    <section class="container-page py-12">
        <div class="mx-auto max-w-2xl space-y-6">
            <form method="POST" action="{{ route('registration.check.store') }}" class="card card-body space-y-5">
                @csrf
                <div>
                    <label for="registration_number" class="label">Nomor Registrasi <span class="text-red-500">*</span></label>
                    <input type="text" id="registration_number" name="registration_number" required maxlength="40" value="{{ old('registration_number') }}" class="input font-mono @error('registration_number') input-error @enderror" placeholder="Contoh: BPKAD-2026-0001">
                    @error('registration_number') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="identity_number" class="label">NIM / NIS <span class="text-red-500">*</span></label>
                    <input type="text" id="identity_number" name="identity_number" required maxlength="50" value="{{ old('identity_number') }}" class="input @error('identity_number') input-error @enderror" placeholder="Nomor induk mahasiswa/siswa">
                    @error('identity_number') <p class="error">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="btn-primary w-full sm:w-auto">Periksa Status</button>
            </form>

            @if ($applicant)
                @php
                    $statusMessages = [
                        'MENUNGGU' => 'Pendaftaran Anda sedang menunggu verifikasi admin.',
                        'DITERIMA' => 'Selamat, Anda diterima sebagai peserta magang pada periode ini.',
                        'DITOLAK' => 'Pendaftaran Anda belum dapat diterima. Periksa alasan penolakan di bawah ini.',
                        'SELESAI' => 'Program magang Anda telah selesai. Terima kasih atas partisipasi Anda.',
                        'PERLU_PERBAIKAN' => 'Admin meminta perbaikan dokumen atau data. Periksa catatan perbaikan di bawah ini.',
                    ];
                @endphp
                <div class="card overflow-hidden">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-5">
                        <div>
                            <p class="text-base font-semibold text-navy-900">{{ $applicant->full_name }}</p>
                            <p class="mt-0.5 font-mono text-xs text-slate-500">{{ $applicant->registration_number }}</p>
                        </div>
                        <x-badge :tone="$applicant->statusTone()">{{ $applicant->statusLabel() }}</x-badge>
                    </div>
                    <div class="space-y-5 p-6">
                        <dl class="grid gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">NIM / NIS</dt>
                                <dd class="mt-1 font-medium text-slate-700">{{ $applicant->identity_number }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Institusi</dt>
                                <dd class="mt-1 font-medium text-slate-700">{{ $applicant->institution }} &middot; {{ $applicant->major }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Periode Magang</dt>
                                <dd class="mt-1 font-medium text-slate-700">{{ $applicant->period?->name ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Tanggal Daftar</dt>
                                <dd class="mt-1 font-medium text-slate-700">{{ $applicant->created_at->translatedFormat('d F Y, H:i') }}</dd>
                            </div>
                            @if ($applicant->period)
                                <div class="sm:col-span-2">
                                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Jadwal Pelaksanaan</dt>
                                    <dd class="mt-1 font-medium text-slate-700">{{ $applicant->period->start_date->translatedFormat('d F Y') }} s.d. {{ $applicant->period->end_date->translatedFormat('d F Y') }}</dd>
                                </div>
                            @endif
                        </dl>

                        <p class="rounded-xl bg-paper p-4 text-sm leading-relaxed text-slate-700 ring-1 ring-inset ring-slate-200">{{ $statusMessages[$applicant->status] ?? 'Status pendaftaran Anda dapat berubah setelah diverifikasi admin.' }}</p>

                        @if ($applicant->status === \App\Models\Applicant::STATUS_DITOLAK && $applicant->rejection_reason)
                            <div class="rounded-xl bg-red-50 p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-red-500">Alasan Penolakan</p>
                                <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-red-800">{{ $applicant->rejection_reason }}</p>
                            </div>
                        @endif

                        @if ($applicant->status === \App\Models\Applicant::STATUS_PERLU_PERBAIKAN && $applicant->revision_note)
                            <div class="rounded-xl bg-orange-50 p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-orange-600">Catatan Perbaikan</p>
                                <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-orange-800">{{ $applicant->revision_note }}</p>
                            </div>
                        @endif

                        <div class="flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row">
                            <a href="{{ route('home') }}" class="btn-secondary flex-1">Kembali ke Beranda</a>
                            <a href="{{ route('quota') }}" class="btn-primary flex-1">Lihat Kuota Magang</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
