@extends('layouts.public')

@section('title', $contents['site_title'] ?? 'Pendaftaran Magang BPKAD Kabupaten Tegal')

@section('content')
    @php
        $heroImage = $contents['hero_image'] ?? null;
        $profileImage = $contents['profile_image'] ?? null;
        $profileImageSize = $profileImage ? @getimagesize(public_path('storage/'.$profileImage)) : null;
        $canRegister = $featuredPeriod && $featuredPeriod->isRegistrationOpen();
        $registrationStatusLabel = $featuredPeriod ? $featuredPeriod->registrationStatus() : 'Belum Ada Periode';
        $acceptedTotal = $periods->sum(fn ($period) => $period->acceptedCount());
        $availableTotal = $periods->sum(fn ($period) => $period->availableQuota());

        $requirementItems = array_values(array_filter(array_map(
            fn ($line) => trim(preg_replace('/^\d+[\.\)]\s*/', '', trim($line))),
            preg_split('/\r\n|\r|\n/', $contents['requirements'] ?? '')
        )));

        $defaultFaqs = [
            ['Siapa yang dapat mendaftar program magang?', 'Mahasiswa aktif atau siswa aktif dari perguruan tinggi atau sekolah yang terakreditasi, sesuai persyaratan yang tercantum di halaman ini.'],
            ['Dokumen apa saja yang diperlukan?', 'Surat pengantar magang resmi dari kampus atau sekolah dalam format PDF dengan ukuran maksimal 5 MB. Isi formulir dengan data yang valid agar pendaftaran dapat diproses.'],
            ['Bagaimana proses seleksi pendaftaran?', 'Isi formulir pendaftaran, unggah surat pengantar, kemudian admin memverifikasi kelengkapan data dan dokumen. Pengumuman hasil mengikuti tahap verifikasi tersebut.'],
            ['Berapa lama program magang berlangsung?', 'Durasi mengikuti tanggal pelaksanaan pada periode yang dipilih. Tanggal pendaftaran dan pelaksanaan tercantum pada kartu periode di halaman ini dan halaman Informasi Magang.'],
            ['Bagaimana cara mengetahui status pendaftaran?', 'Simpan nomor registrasi yang muncul setelah pendaftaran berhasil. Status pendaftaran diverifikasi oleh admin dan dapat ditanyakan melalui kontak resmi instansi pada halaman ini.'],
        ];

        $faqItems = [];
        foreach (preg_split('/\r\n|\r|\n/', $contents['faq_items'] ?? '') as $faqLine) {
            $parts = array_map('trim', explode('|', $faqLine, 2));
            if (count($parts) === 2 && $parts[0] !== '' && $parts[1] !== '') {
                $faqItems[] = [$parts[0], $parts[1]];
            }
        }
        if ($faqItems === []) {
            $faqItems = $defaultFaqs;
        }

        $steps = [
            [
                'title' => 'Isi Formulir',
                'description' => 'Lengkapi data diri dan informasi pendidikan pada formulir pendaftaran.',
                'icon' => 'M7 3h6l5 5v13H7V3zM13 3v5h5M10 13h5M10 17h5',
            ],
            [
                'title' => 'Unggah Dokumen',
                'description' => 'Unggah surat pengantar kampus atau sekolah dalam format PDF.',
                'icon' => 'M12 16V4m0 0L7 9m5-5 5 5M4 16v3.5A1.5 1.5 0 0 0 5.5 21h13A1.5 1.5 0 0 0 20 19.5V16',
            ],
            [
                'title' => 'Verifikasi Admin',
                'description' => 'Admin memverifikasi kelengkapan dokumen dan data pendaftar.',
                'icon' => 'M12 3l7 3v5c0 4.6-3 8.4-7 10-4-1.6-7-5.4-7-10V6l7-3zM9 12l2.2 2.2L15.4 10',
            ],
            [
                'title' => 'Pengumuman',
                'description' => 'Status pendaftaran dapat diketahui melalui admin atau email yang terdaftar.',
                'icon' => 'M6 16v-5a6 6 0 0 1 12 0v5l1.5 3h-15L6 16zM10.3 21a1.9 1.9 0 0 0 3.4 0',
            ],
        ];
    @endphp

    {{-- Hero --}}
    @if ($heroImage)
        @push('head')
            <link rel="preload" as="image" href="{{ asset('storage/'.$heroImage) }}" fetchpriority="high">
        @endpush
    @endif
    <section class="relative flex min-h-[620px] items-center overflow-hidden bg-navy-900 lg:min-h-[700px]">
        @if ($heroImage)
            <div class="hero-bg absolute inset-0" style="background-image: url('{{ asset('storage/'.$heroImage) }}');" aria-hidden="true"></div>
        @else
            <div class="pointer-events-none absolute -right-28 -top-28 h-80 w-80 rounded-full border border-white/10" aria-hidden="true"></div>
            <div class="pointer-events-none absolute right-16 top-1/2 hidden -translate-y-1/2 lg:block" aria-hidden="true">
                <svg class="h-80 w-80 text-white/15" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 56h52M10 56V24l22-12 22 12v32M22 56V40h20v16M18 30h4M30 30h4M42 30h4M18 38h4M42 38h4"/>
                </svg>
            </div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-r from-navy-950/95 via-navy-900/75 to-navy-900/35" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-navy-950/70 to-transparent" aria-hidden="true"></div>
        <div class="container-page relative z-10 grid w-full items-center gap-12 py-28 lg:grid-cols-[1.05fr_0.95fr] lg:gap-16 lg:py-32">
            <div class="animate-fade-up max-w-2xl">
                <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-semibold text-gov-100">
                    <span class="h-2 w-2 shrink-0 rounded-full bg-emerald-400" aria-hidden="true"></span>
                    {{ $canRegister ? 'Pendaftaran sedang dibuka' : 'Informasi program magang' }}
                </span>
                <span class="mt-7 block h-1 w-14 rounded-full bg-accent" aria-hidden="true"></span>
                <h1 class="mt-5 text-balance text-[clamp(30px,4.5vw,48px)] font-bold leading-[1.15] tracking-tight text-white">
                    {{ $contents['hero_title'] ?? 'Bangun Pengalaman, Wujudkan Masa Depan' }}
                </h1>
                <p class="mt-4 text-sm font-semibold uppercase tracking-wider text-gov-300">
                    {{ $contents['hero_subtitle'] ?? ($settings['institution_name'] ?? 'Badan Pengelola Keuangan dan Aset Daerah Kabupaten Tegal') }}
                </p>
                <p class="mt-4 max-w-xl text-[15px] leading-relaxed text-navy-100 sm:text-base">
                    {{ $contents['hero_description'] ?? 'Mulai perjalanan profesionalmu melalui program magang di Badan Pengelolaan Keuangan dan Aset Daerah Kabupaten Tegal.' }}
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    @if ($canRegister)
                        <a href="{{ route('registration.create') }}" class="btn-primary w-full sm:w-auto">
                            Daftar Magang Sekarang
                        </a>
                    @else
                        <button type="button" disabled class="btn w-full cursor-not-allowed border border-white/20 bg-white/10 text-white/60 sm:w-auto">
                            Pendaftaran Belum Dibuka
                        </button>
                    @endif
                    <a href="{{ url('/#program') }}" class="btn w-full border border-white/30 bg-transparent text-white hover:bg-white/10 focus:ring-white sm:w-auto">
                        Pelajari Program
                    </a>
                </div>
            </div>

            <div class="animate-fade-up mx-auto w-full max-w-md lg:max-w-none">
                <figure class="rotate-[2.5deg] overflow-hidden rounded-2xl border border-white/25 shadow-2xl ring-1 ring-black/20 transition-transform duration-300 motion-safe:hover:rotate-0">
                    <img src="{{ asset('images/hero-kegiatan.webp') }}" alt="Foto tujuh orang dalam acara resmi di dalam ruangan, sebagian memegang dokumen" width="1272" height="812" fetchpriority="low" class="h-auto w-full">
                </figure>
            </div>
        </div>
    </section>

    {{-- Informasi singkat --}}
    <section class="container-page py-10 sm:py-12" aria-label="Ringkasan program magang">
        <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
            <div class="card p-4 shadow-sm sm:p-5">
                <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-gov-50 text-gov-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>
                </span>
                <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-ink-soft">Periode Magang Aktif</p>
                <p class="mt-1.5 text-[15px] font-semibold leading-snug text-navy-900 sm:text-base">{{ $featuredPeriod && $featuredPeriod->is_active ? $featuredPeriod->name : 'Belum ada periode aktif' }}</p>
            </div>
            <div class="card p-4 shadow-sm sm:p-5">
                <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-gov-50 text-gov-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.3 2.9-5.5 6.5-5.5s6.5 2.2 6.5 5.5"/><circle cx="17.5" cy="9" r="2.8"/><path d="M17.2 14.7c2.4.4 4.3 2.3 4.3 5.3"/></svg>
                </span>
                <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-ink-soft">Kuota Tersedia</p>
                <p class="mt-1.5 text-[22px] font-semibold leading-none text-navy-900 sm:text-2xl" data-count-up="{{ $availableTotal }}">{{ $availableTotal }}</p>
                <p class="mt-1 text-xs text-ink-soft">dari total <span data-count-up="{{ $periods->sum('quota') }}">{{ $periods->sum('quota') }}</span> kuota</p>
            </div>
            <div class="card p-4 shadow-sm sm:p-5">
                <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-gov-50 text-gov-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.2 2.4 2.4 4.6-5"/></svg>
                </span>
                <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-ink-soft">Peserta Diterima</p>
                <p class="mt-1.5 text-[22px] font-semibold leading-none text-navy-900 sm:text-2xl" data-count-up="{{ $acceptedTotal }}">{{ $acceptedTotal }}</p>
                <p class="mt-1 text-xs text-ink-soft">peserta diterima</p>
            </div>
            <div class="card p-4 shadow-sm sm:p-5">
                <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-gov-50 text-gov-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 21V4"/><path d="M5 4h12l-2.5 4L17 12H5"/></svg>
                </span>
                <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-ink-soft">Status Pendaftaran</p>
                <p class="mt-1.5 text-[22px] font-semibold leading-none text-navy-900 sm:text-2xl">{{ $registrationStatusLabel }}</p>
                @if ($featuredPeriod)
                    <p class="mt-1 text-xs leading-relaxed text-ink-soft">{{ $featuredPeriod->registration_start->translatedFormat('d M Y') }} s.d. {{ $featuredPeriod->registration_end->translatedFormat('d M Y') }}</p>
                @endif
            </div>
        </div>
    </section>

    {{-- Profil --}}
    <section id="profil" class="border-y border-slate-200 bg-white">
        <div class="container-page grid items-center gap-10 py-14 sm:py-16 lg:grid-cols-2 lg:gap-14 lg:py-20">
            <div>
                <x-section-heading eyebrow="Profil Instansi" :title="$contents['about_title'] ?? 'Mengenal BPKAD Kabupaten Tegal'" :description="$contents['about_description'] ?? 'Badan Pengelola Keuangan dan Aset Daerah Kabupaten Tegal merupakan perangkat daerah yang bertugas membantu Bupati dalam pengelolaan keuangan dan aset daerah.'" />
                <a href="{{ route('information') }}" class="btn-secondary mt-8">Selengkapnya</a>
            </div>

            <div class="relative overflow-hidden rounded-3xl bg-navy-900 p-7 text-white sm:p-9">
                <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full border border-white/10" aria-hidden="true"></div>
                @if ($profileImage)
                    <img src="{{ asset('storage/'.$profileImage) }}" alt="Foto kantor BPKAD Kabupaten Tegal" width="{{ $profileImageSize[0] ?? 1200 }}" height="{{ $profileImageSize[1] ?? 800 }}" loading="lazy" class="relative mb-6 h-44 w-full rounded-xl border border-white/15 object-cover sm:h-52">
                @endif
                <p class="relative text-xs font-semibold uppercase tracking-[0.2em] text-accent">{{ $settings['institution_short'] ?? 'BPKAD Kab. Tegal' }}</p>
                <p class="relative mt-3 text-[22px] font-semibold leading-snug sm:text-[28px]">{{ $settings['institution_name'] ?? 'Badan Pengelola Keuangan dan Aset Daerah Kabupaten Tegal' }}</p>
                <dl class="relative mt-8 space-y-5 border-t border-white/15 pt-7 text-sm">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-navy-200">Alamat Kantor</dt>
                        <dd class="mt-1 leading-relaxed text-navy-100">{{ $settings['address'] ?? 'Jl. Ahmad Yani, Slawi, Kabupaten Tegal, Jawa Tengah' }}</dd>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-navy-200">Jam Layanan</dt>
                            <dd class="mt-1 text-navy-100">{{ $settings['office_hours'] ?? 'Senin - Jumat, 08.00 - 15.00 WIB' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-navy-200">Telepon</dt>
                            <dd class="mt-1 text-navy-100">{{ $settings['phone'] ?? '(0283) 491001' }}</dd>
                        </div>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-navy-200">Email</dt>
                        <dd class="mt-1 text-navy-100">{{ $settings['email'] ?? 'bpkad@tegalkab.go.id' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    {{-- Informasi program --}}
    <section id="program" class="container-page py-14 sm:py-16 lg:py-20">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <x-section-heading eyebrow="Informasi Program" title="Informasi Program Magang" description="Periode pendaftaran, tanggal pelaksanaan, dan kuota peserta diperbarui mengikuti data periode yang dibuka oleh admin." />
            <a href="{{ route('quota') }}" class="btn-secondary shrink-0">Lihat Semua Periode</a>
        </div>

        @if ($featuredPeriod)
            <div class="card mt-10 grid gap-8 p-6 shadow-sm sm:p-8 lg:grid-cols-3">
                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <h3 class="text-lg font-semibold text-navy-900">{{ $featuredPeriod->name }}</h3>
                        <x-badge :tone="$featuredPeriod->statusTone()">{{ $featuredPeriod->registrationStatus() }}</x-badge>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-ink-soft">{{ $featuredPeriod->description ?: 'Program magang untuk mahasiswa dan siswa yang ingin mengenal tata kelola keuangan dan aset daerah secara langsung.' }}</p>
                </div>
                <dl class="grid gap-5 text-sm sm:grid-cols-3 lg:col-span-1 lg:grid-cols-1 xl:grid-cols-3">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-ink-soft">Pendaftaran</dt>
                        <dd class="mt-1 font-semibold leading-relaxed text-navy-900">{{ $featuredPeriod->registration_start->translatedFormat('d M Y') }} s.d. {{ $featuredPeriod->registration_end->translatedFormat('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-ink-soft">Pelaksanaan</dt>
                        <dd class="mt-1 font-semibold leading-relaxed text-navy-900">{{ $featuredPeriod->start_date->translatedFormat('d M Y') }} s.d. {{ $featuredPeriod->end_date->translatedFormat('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-ink-soft">Kuota</dt>
                        <dd class="mt-1 font-semibold leading-relaxed text-navy-900"><span data-count-up="{{ $featuredPeriod->availableQuota() }}">{{ $featuredPeriod->availableQuota() }}</span> dari <span data-count-up="{{ $featuredPeriod->quota }}">{{ $featuredPeriod->quota }}</span> tersedia</dd>
                    </div>
                </dl>
                <div class="flex flex-col justify-center gap-3">
                    @if ($featuredPeriod->isRegistrationOpen())
                        <a href="{{ route('registration.create') }}" class="btn-primary w-full">Daftar Periode Ini</a>
                    @else
                        <button type="button" disabled class="btn w-full cursor-not-allowed bg-slate-100 text-slate-500">Pendaftaran Belum Dibuka</button>
                    @endif
                    <a href="{{ route('quota') }}" class="btn-secondary w-full">Detail Kuota Semua Periode</a>
                </div>
            </div>
        @endif

        <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($periods->take(3) as $period)
                @php
                    $barPercent = $period->quota > 0 ? min(100, round(($period->occupiedCount() / $period->quota) * 100)) : 0;
                @endphp
                <article class="card card-body flex flex-col shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="text-base font-semibold leading-snug text-navy-900 sm:text-lg">{{ $period->name }}</h3>
                        <x-badge :tone="$period->statusTone()">{{ $period->registrationStatus() }}</x-badge>
                    </div>

                    <dl class="mt-5 space-y-2.5 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-ink-soft">Pendaftaran</dt>
                            <dd class="text-right font-medium text-navy-900">{{ $period->registration_start->translatedFormat('d M Y') }} s.d. {{ $period->registration_end->translatedFormat('d M Y') }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-ink-soft">Pelaksanaan</dt>
                            <dd class="text-right font-medium text-navy-900">{{ $period->start_date->translatedFormat('d M Y') }} s.d. {{ $period->end_date->translatedFormat('d M Y') }}</dd>
                        </div>
                    </dl>

                    <div class="mt-5">
                        <div class="flex items-center justify-between text-xs font-medium">
                            <span class="text-ink-soft">Terisi <span data-count-up="{{ $period->occupiedCount() }}">{{ $period->occupiedCount() }}</span> dari <span data-count-up="{{ $period->quota }}">{{ $period->quota }}</span></span>
                            <span class="text-navy-900"><span data-count-up="{{ $barPercent }}">{{ $barPercent }}</span>%</span>
                        </div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-valuenow="{{ $barPercent }}" aria-valuemin="0" aria-valuemax="100" aria-label="Kuota terisi {{ $barPercent }} persen">
                            <div class="h-full rounded-full {{ $barPercent >= 100 ? 'bg-red-500' : 'bg-gov-600' }}" style="width: {{ $barPercent }}%"></div>
                        </div>
                    </div>

                    <div class="mt-5 grid grid-cols-3 gap-2 text-center">
                        <div class="rounded-lg bg-paper p-2.5">
                            <p class="text-base font-semibold leading-snug text-navy-900 sm:text-lg" data-count-up="{{ $period->quota }}">{{ $period->quota }}</p>
                            <p class="text-[11px] uppercase tracking-wide text-ink-soft">Kuota</p>
                        </div>
                        <div class="rounded-lg bg-paper p-2.5">
                            <p class="text-base font-semibold leading-snug text-navy-900 sm:text-lg" data-count-up="{{ $period->acceptedCount() }}">{{ $period->acceptedCount() }}</p>
                            <p class="text-[11px] uppercase tracking-wide text-ink-soft">Diterima</p>
                        </div>
                        <div class="rounded-lg bg-paper p-2.5">
                            <p class="text-base font-semibold leading-snug text-navy-900 sm:text-lg" data-count-up="{{ $period->availableQuota() }}">{{ $period->availableQuota() }}</p>
                            <p class="text-[11px] uppercase tracking-wide text-ink-soft">Sisa</p>
                        </div>
                    </div>

                    <div class="mt-5 flex-1"></div>
                    @if ($period->isRegistrationOpen())
                        <a href="{{ route('registration.create') }}" class="btn-primary mt-4 w-full">Daftar Periode Ini</a>
                    @else
                        <button type="button" disabled class="btn mt-4 w-full cursor-not-allowed bg-slate-100 text-slate-500">Tidak Tersedia</button>
                    @endif
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <p class="text-sm font-semibold text-navy-900">Belum ada periode magang.</p>
                    <p class="mt-1 text-sm text-ink-soft">Silakan hubungi admin atau cek kembali nanti.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- Konten terbaru yang dikelola admin --}}
    @if ($homeStories->isNotEmpty() || $homeCertificates->isNotEmpty() || $homeImages->isNotEmpty() || $sopAvailable)
        <section class="border-y border-slate-200 bg-white" aria-label="Konten terbaru dari kegiatan magang">
            <div class="container-page space-y-10 py-14 sm:py-16 lg:py-20">
                <x-section-heading eyebrow="Kabar Magang" title="Cerita, Karya dan Dokumentasi Terbaru" description="Konten terbaru dari kegiatan dan hasil karya peserta magang." />

                @if ($sopAvailable)
                    <a href="{{ route('sop') }}" class="flex flex-col gap-3 rounded-2xl bg-gov-50 p-5 ring-1 ring-inset ring-gov-100 transition hover:bg-gov-100 sm:flex-row sm:items-center sm:justify-between">
                        <span><span class="block text-sm font-semibold text-navy-900">SOP Magang tersedia</span><span class="mt-1 block text-sm text-slate-600">Baca dan unduh panduan pelaksanaan magang.</span></span>
                        <span class="btn-primary shrink-0">Lihat SOP</span>
                    </a>
                @endif

                @php
                    $latestQuote = $homeStories->first(fn ($story) => filled($story->quote));
                    $latestProducts = $homeStories->filter(fn ($story) => filled($story->product_name))->take(3);
                @endphp
                @if ($latestQuote || $latestProducts->isNotEmpty())
                    <div class="grid gap-6 lg:grid-cols-2">
                        @if ($latestQuote)
                            <article class="card card-body">
                                <p class="eyebrow text-gov-700">Kata Anak Magang</p>
                                <blockquote class="mt-3 text-base leading-relaxed text-slate-700">“{{ $latestQuote->quote }}”</blockquote>
                                <p class="mt-4 text-sm font-semibold text-navy-900">{{ $latestQuote->student_name }}</p>
                                <p class="text-xs text-slate-500">{{ $latestQuote->institution }}</p>
                                <a href="{{ route('stories') }}" class="mt-5 text-sm font-semibold text-gov-700 hover:text-gov-900">Lihat cerita dan produk <span aria-hidden="true">&rarr;</span></a>
                            </article>
                        @endif
                        @if ($latestProducts->isNotEmpty())
                            <div class="card card-body">
                                <p class="eyebrow text-gov-700">Produk Magang</p>
                                <div class="mt-3 divide-y divide-slate-100">
                                    @foreach ($latestProducts as $product)
                                        <div class="py-3 first:pt-0 last:pb-0">
                                            <h3 class="text-sm font-semibold text-navy-900">{{ $product->product_name }}</h3>
                                            <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $product->product_description }}</p>
                                            <p class="mt-2 text-[11px] text-slate-500">{{ $product->student_name }} &middot; {{ $product->institution }}</p>
                                        </div>
                                    @endforeach
                                </div>
                                <a href="{{ route('stories') }}" class="mt-5 text-sm font-semibold text-gov-700 hover:text-gov-900">Lihat semua produk <span aria-hidden="true">&rarr;</span></a>
                            </div>
                        @endif
                    </div>
                @endif

                @if ($homeImages->isNotEmpty())
                    <div>
                        <div class="mb-4 flex items-end justify-between gap-3"><h3 class="text-base font-semibold text-navy-900">Dokumentasi terbaru</h3><a href="{{ route('documentation') }}" class="text-sm font-semibold text-gov-700 hover:text-gov-900">Semua dokumentasi</a></div>
                        <div class="grid gap-4 sm:grid-cols-3">
                            @foreach ($homeImages as $image)
                                <a href="{{ route('documentation') }}" class="group overflow-hidden rounded-xl border border-slate-200"><img src="{{ $image['url'] }}" alt="Dokumentasi kegiatan magang" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-300 group-hover:scale-[1.03]"></a>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($homeCertificates->isNotEmpty())
                    <div class="card overflow-hidden">
                        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4"><h3 class="text-sm font-semibold text-navy-900">Sertifikat terbaru</h3><a href="{{ route('certificates') }}" class="text-xs font-semibold text-gov-700 hover:text-gov-900">Cari semua sertifikat</a></div>
                        <div class="divide-y divide-slate-100 px-5">@foreach ($homeCertificates as $certificate)<div class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between"><div><p class="text-sm font-medium text-navy-900">{{ $certificate->full_name }}</p><p class="text-xs text-slate-500">{{ $certificate->institution }}</p></div><a href="{{ route('certificates.download', $certificate) }}" download class="btn-secondary btn-sm">Unduh PDF</a></div>@endforeach</div>
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- Persyaratan --}}
    <section id="persyaratan" class="border-y border-slate-200 bg-white">
        <div class="container-page py-14 sm:py-16 lg:py-20">
            <x-section-heading eyebrow="Persyaratan" title="Persyaratan Magang" description="Pastikan seluruh persyaratan berikut terpenuhi sebelum mengirim formulir pendaftaran." />

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($requirementItems as $requirement)
                    <div class="flex gap-4 rounded-2xl border border-slate-200 bg-paper p-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-white text-gov-700 ring-1 ring-inset ring-slate-200">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.2 2.4 2.4 4.6-5"/></svg>
                        </span>
                        <p class="text-sm leading-relaxed text-slate-700">{{ $requirement }}</p>
                    </div>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-paper p-10 text-center">
                        <p class="text-sm font-semibold text-navy-900">Persyaratan belum tersedia.</p>
                        <p class="mt-1 text-sm text-ink-soft">Silakan hubungi admin untuk informasi persyaratan magang.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Alur pendaftaran --}}
    <section class="container-page py-14 sm:py-16 lg:py-20" aria-labelledby="alur-heading">
        <x-section-heading align="center" eyebrow="Alur Pendaftaran" title="Cara Mendaftar" description="Empat tahap dari pengisian formulir sampai pengumuman hasil seleksi." />

        <ol class="relative mt-12 grid gap-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-6">
            <span class="pointer-events-none absolute left-[13%] right-[13%] top-7 hidden h-px bg-gov-200 lg:block" aria-hidden="true"></span>
            @foreach ($steps as $index => $step)
                <li class="relative text-center">
                    <span class="relative z-10 mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-navy-900 text-base font-semibold text-white ring-4 ring-paper">{{ $index + 1 }}</span>
                    <span class="mx-auto mt-4 flex h-6 w-6 items-center justify-center text-gov-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $step['icon'] }}"/></svg>
                    </span>
                    <h3 class="mt-2 text-base font-semibold text-navy-900">{{ $step['title'] }}</h3>
                    <p class="mx-auto mt-1.5 max-w-xs text-sm leading-relaxed text-ink-soft">{{ $step['description'] }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    {{-- CTA --}}
    <section class="container-page pb-14 sm:pb-16 lg:pb-20">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-gov-800 to-navy-900 px-6 py-14 text-center sm:px-12 lg:py-16">
            <div class="pointer-events-none absolute -left-20 -top-20 h-56 w-56 rounded-full border border-white/10" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-2xl">
                <h2 class="text-[26px] font-bold leading-[1.2] tracking-tight text-white sm:text-[32px]">Siap Memulai Pengalaman Magangmu?</h2>
                <p class="mt-4 text-base leading-relaxed text-navy-100">Daftarkan dirimu sekarang dan dapatkan kesempatan belajar serta pengalaman kerja di lingkungan pemerintahan.</p>
                <div class="mt-8">
                    @if ($canRegister)
                        <a href="{{ route('registration.create') }}" class="btn bg-white text-navy-900 shadow-sm hover:bg-gov-50 focus:ring-white">Mulai Pendaftaran</a>
                    @else
                        <button type="button" disabled class="btn cursor-not-allowed border border-white/25 bg-transparent text-white/60">Pendaftaran Belum Dibuka</button>
                    @endif
                </div>
                <p class="mt-6 text-sm text-navy-200">Butuh bantuan? Hubungi kami di {{ $settings['phone'] ?? '(0283) 491001' }} atau {{ $settings['email'] ?? 'bpkad@tegalkab.go.id' }}.</p>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section id="faq" class="border-t border-slate-200 bg-white">
        <div class="container-page grid gap-10 py-14 sm:py-16 lg:grid-cols-3 lg:gap-14 lg:py-20">
            <div>
                <x-section-heading eyebrow="FAQ" title="Pertanyaan yang Sering Diajukan" description="Jawaban atas pertanyaan yang paling sering diajukan tentang pendaftaran magang di BPKAD Kabupaten Tegal." />
                <div class="mt-8 rounded-2xl bg-paper p-6 ring-1 ring-inset ring-slate-200">
                    <h3 class="text-base font-semibold text-navy-900">Tidak menemukan jawaban?</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">Hubungi admin melalui kontak resmi berikut pada jam layanan.</p>
                    <ul class="mt-4 space-y-2 text-sm font-medium text-navy-900">
                        <li>{{ $settings['phone'] ?? '(0283) 491001' }}</li>
                        <li>{{ $settings['email'] ?? 'bpkad@tegalkab.go.id' }}</li>
                        <li class="font-normal text-ink-soft">{{ $settings['office_hours'] ?? 'Senin - Jumat, 08.00 - 15.00 WIB' }}</li>
                    </ul>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 lg:col-span-2">
                @foreach ($faqItems as $index => [$question, $answer])
                    @php $isFirst = $index === 0; @endphp
                    <div class="{{ $index > 0 ? 'border-t border-slate-200' : '' }}">
                        <h3>
                            <button type="button" data-accordion-toggle id="faq-button-{{ $index }}" aria-expanded="{{ $isFirst ? 'true' : 'false' }}" aria-controls="faq-panel-{{ $index }}" class="flex min-h-11 w-full items-center justify-between gap-4 px-5 py-4 text-left text-[15px] font-semibold text-navy-900 transition hover:bg-paper sm:px-6">
                                {{ $question }}
                                <svg data-accordion-chevron class="h-5 w-5 shrink-0 text-gov-700 transition-transform {{ $isFirst ? 'rotate-180' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </button>
                        </h3>
                        <div id="faq-panel-{{ $index }}" role="region" aria-labelledby="faq-button-{{ $index }}" class="{{ $isFirst ? '' : 'hidden' }} px-5 pb-6 sm:px-6">
                            <p class="text-sm leading-relaxed text-ink-soft">{{ $answer }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
