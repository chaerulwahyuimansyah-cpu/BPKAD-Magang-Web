@extends('layouts.public')

@section('title', 'Pendaftaran Berhasil')

@section('content')
    <section class="container-page py-16">
        <div class="mx-auto max-w-2xl">
            <div class="card overflow-hidden">
                <div class="bg-gradient-to-br from-emerald-600 to-emerald-700 px-6 py-10 text-center text-white">
                    <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-white/15">
                        <svg class="h-9 w-9" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    </span>
                    <h1 class="mt-4 text-xl font-semibold">Pendaftaran Berhasil!</h1>
                    <p class="mt-2 text-sm text-emerald-50">Terima kasih, {{ $applicant->full_name ?? session('registered_name') }}. Data pendaftaran Anda telah kami terima.</p>
                </div>

                <div class="card-body">
                    <div class="rounded-xl border-2 border-dashed border-gov-200 bg-gov-50 p-6 text-center">
                        <p class="text-xs font-semibold uppercase tracking-widest text-gov-600">Nomor Registrasi Anda</p>
                        <p class="mt-2 text-2xl font-bold tracking-wider text-navy-900">{{ $registrationNumber }}</p>
                        <p class="mt-2 text-xs text-slate-500">Simpan nomor ini untuk keperluan verifikasi dan komunikasi dengan admin.</p>
                    </div>

                    @if ($applicant)
                        <dl class="mt-6 divide-y divide-slate-100 text-sm">
                            <div class="flex justify-between gap-4 py-3">
                                <dt class="text-slate-500">Nama Lengkap</dt>
                                <dd class="text-right font-medium text-slate-800">{{ $applicant->full_name }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 py-3">
                                <dt class="text-slate-500">NIM / NIS</dt>
                                <dd class="text-right font-medium text-slate-800">{{ $applicant->identity_number }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 py-3">
                                <dt class="text-slate-500">Asal Instansi</dt>
                                <dd class="text-right font-medium text-slate-800">{{ $applicant->institution }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 py-3">
                                <dt class="text-slate-500">Periode Magang</dt>
                                <dd class="text-right font-medium text-slate-800">{{ $applicant->period?->name ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 py-3">
                                <dt class="text-slate-500">Status</dt>
                                <dd class="text-right">
                                    <x-badge :tone="$applicant->statusTone()">{{ $applicant->statusLabel() }}</x-badge>
                                </dd>
                            </div>
                        </dl>
                    @endif

                    <div class="mt-6 rounded-xl bg-amber-50 p-4 text-xs leading-relaxed text-amber-700">
                        <p class="font-semibold">Langkah selanjutnya:</p>
                        <p class="mt-1">Admin akan memverifikasi data dan dokumen Anda. Pastikan nomor WhatsApp dan email aktif agar dapat dihubungi.</p>
                    </div>

                    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('registration.check') }}" class="btn-secondary flex-1">Cek Status Pendaftaran</a>
                        <a href="{{ route('quota') }}" class="btn-secondary flex-1">Lihat Kuota Magang</a>
                        <a href="{{ route('home') }}" class="btn-primary flex-1">Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
