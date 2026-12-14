@extends('layouts.public')

@section('title', 'Informasi Magang')
@section('meta_description', 'Informasi lengkap program magang BPKAD Kabupaten Tegal: profil, persyaratan, dan alur pendaftaran.')

@section('content')
    <section class="bg-navy-900">
        <div class="container-page py-14 sm:py-16">
            <p class="eyebrow text-gov-300">Informasi Magang</p>
            <h1 class="mt-2 text-[26px] font-bold leading-[1.2] text-white sm:text-[32px]">Program Magang BPKAD Kabupaten Tegal</h1>
            <p class="mt-4 max-w-3xl text-sm leading-relaxed text-navy-100 sm:text-[15px]">
                Informasi mengenai profil instansi, persyaratan, ketentuan, serta alur pendaftaran program magang di Badan Pengelola Keuangan dan Aset Daerah Kabupaten Tegal.
            </p>
        </div>
    </section>

    <section class="container-page py-14">
        <div class="grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2 space-y-8">
                <div class="card card-body">
                    <h2 class="text-lg font-semibold text-navy-900">{{ $contents['about_title'] ?? 'Profil BPKAD Kabupaten Tegal' }}</h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-600">
                        {{ $contents['about_description'] ?? 'BPKAD Kabupaten Tegal merupakan perangkat daerah yang bertugas membantu Bupati dalam pengelolaan keuangan dan aset daerah.' }}
                    </p>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Nama Instansi</p>
                            <p class="mt-1 text-sm font-medium text-slate-700">{{ $settings['institution_name'] ?? 'Badan Pengelola Keuangan dan Aset Daerah Kabupaten Tegal' }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Alamat</p>
                            <p class="mt-1 text-sm font-medium text-slate-700">{{ $settings['address'] ?? 'Jl. Ahmad Yani, Slawi, Kabupaten Tegal' }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Jam Magang</p>
                            <p class="mt-1 text-sm font-medium text-slate-700">{{ $settings['internship_hours'] ?? 'Senin - Jumat, 07.30 - 14.30 WIB' }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Kontak</p>
                            <p class="mt-1 text-sm font-medium text-slate-700">{{ $settings['phone'] ?? '(0283) 491001' }}</p>
                            <p class="text-sm text-slate-500">{{ $settings['email'] ?? 'bpkad@tegalkab.go.id' }}</p>
                            <p class="mt-1 text-sm text-slate-500">WhatsApp pengelola: <a class="text-gov-700 underline" href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D+/', '', $settings['internship_contact'] ?? '085293509866')) }}">{{ $settings['internship_contact'] ?? '085293509866' }} (Rifqi)</a></p>
                        </div>
                    </div>
                </div>

                <div class="card card-body">
                    <h2 class="text-lg font-semibold text-navy-900">Persyaratan &amp; Ketentuan</h2>
                    @php
                        $requirementLines = preg_split('/\r\n|\r|\n/', $contents['requirements'] ?? '');
                        $requirementLines = array_filter(array_map('trim', $requirementLines));
                    @endphp
                    <ul class="mt-4 space-y-3">
                        @foreach ($requirementLines as $line)
                            <li class="flex gap-3 text-sm leading-relaxed text-slate-600">
                                <span class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-gov-50 text-[10px] font-bold text-gov-700">{{ $loop->iteration }}</span>
                                <span>{{ $line }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="card card-body">
                    <h2 class="text-lg font-semibold text-navy-900">Alur Pendaftaran</h2>
                    <ol class="mt-5 space-y-5">
                        @foreach ([
                            ['Isi Formulir Pendaftaran', 'Lengkapi data diri, data pendidikan, dan motivasi magang melalui halaman pendaftaran.'],
                            ['Unggah Surat Pengantar', 'Unggah surat pengantar resmi dari kampus/sekolah dalam format PDF (maksimal 5 MB).'],
                            ['Verifikasi Berkas', 'Admin memeriksa kelengkapan dan keabsahan data serta dokumen yang diunggah.'],
                            ['Keputusan Pendaftaran', 'Pendaftar akan menerima keputusan berupa status diterima, ditolak, atau menunggu.'],
                        ] as $index => $step)
                            <li class="flex gap-4">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gov-700 text-sm font-semibold text-white">{{ $index + 1 }}</span>
                                <div class="border-b border-slate-100 pb-4">
                                    <p class="text-sm font-semibold text-navy-900">{{ $step[0] }}</p>
                                    <p class="mt-1 text-xs leading-relaxed text-slate-500">{{ $step[1] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                @if (($galleryImages ?? collect())->isNotEmpty())
                    <div class="card card-body">
                        <h2 class="text-lg font-semibold text-navy-900">Galeri Dokumentasi</h2>
                        <div class="mt-5 grid gap-4 sm:grid-cols-2">
                            @foreach ($galleryImages as $galleryImage)
                                <figure>
                                    <img src="{{ $galleryImage['url'] }}" alt="Dokumentasi kegiatan BPKAD Kabupaten Tegal" width="800" height="600" loading="lazy" class="aspect-[4/3] w-full rounded-xl object-cover">
                                </figure>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <aside class="space-y-6">
                <div class="card card-body">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Periode Tersedia</h3>
                    <div class="mt-4 rounded-xl bg-gov-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gov-700">Cek Status Pendaftaran</p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">Lihat perkembangan proses pendaftaran dengan nomor registrasi dan NIM/NIS.</p>
                        <a href="{{ route('registration.check') }}" class="btn-primary mt-3 w-full">Cek Status</a>
                    </div>
                    <div class="mt-4 space-y-4">
                        @forelse ($periods as $period)
                            <div class="rounded-xl border border-slate-200 p-4">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="text-sm font-semibold text-navy-900">{{ $period->name }}</p>
                                    <x-badge :tone="$period->statusTone()">{{ $period->registrationStatus() }}</x-badge>
                                </div>
                                <p class="mt-2 text-xs text-slate-500">{{ $period->registration_start->translatedFormat('d M Y') }} &ndash; {{ $period->registration_end->translatedFormat('d M Y') }}</p>
                                <p class="mt-2 text-xs text-slate-500">Sisa kuota: <span class="font-semibold text-gov-700" data-count-up="{{ $period->availableQuota() }}">{{ $period->availableQuota() }}</span> dari <span data-count-up="{{ $period->quota }}">{{ $period->quota }}</span></p>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada periode magang.</p>
                        @endforelse
                    </div>
                    <a href="{{ route('quota') }}" class="btn-secondary mt-5 w-full">Lihat Detail Kuota</a>
                </div>

                <div class="rounded-2xl bg-gradient-to-br from-gov-700 to-navy-900 p-6 text-white">
                    <h3 class="text-base font-semibold">Punya pertanyaan?</h3>
                    <p class="mt-2 text-sm text-navy-100">Hubungi kami melalui kontak resmi instansi pada jam kerja.</p>
                    <div class="mt-4 space-y-1 text-sm text-navy-100">
                        <p>WhatsApp pengelola: <a class="underline" href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D+/', '', $settings['internship_contact'] ?? '085293509866')) }}">{{ $settings['internship_contact'] ?? '085293509866' }} (Rifqi)</a></p>
                        <p>{{ $settings['email'] ?? 'bpkad@tegalkab.go.id' }}</p>
                    </div>
                </div>
            </aside>
        </div>
    </section>
@endsection
