<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $siteContent['site_title'] ?? 'Pendaftaran Magang BPKAD Kabupaten Tegal')</title>
    <meta name="description" content="@yield('meta_description', $siteContent['hero_description'] ?? 'Sistem Informasi Pendaftaran Magang BPKAD Kabupaten Tegal')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('head')
</head>
<body class="flex min-h-screen flex-col bg-paper">
    @unless (request()->routeIs('home'))
    <div class="hidden bg-navy-900 text-navy-100 md:block">
        <div class="container-page flex h-9 items-center justify-between text-xs">
            <div class="flex items-center gap-5">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M2 4a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V4zm2 0v12h12V4H4z"/></svg>
                    {{ $site['office_hours'] ?? 'Senin - Jumat, 08.00 - 15.00 WIB' }}
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/></svg>
                    {{ $site['email'] ?? 'bpkad@tegalkab.go.id' }}
                </span>
            </div>
            <span class="inline-flex items-center gap-1.5">
                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/></svg>
                {{ $site['phone'] ?? '(0283) 491001' }}
            </span>
        </div>
    </div>
    @endunless

    <header id="site-header" class="{{ request()->routeIs('home') ? 'site-header-transparent fixed inset-x-0 top-0 z-50 transition-all duration-300' : 'sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur' }}">
        <div class="container-page flex h-16 items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center rounded-lg" aria-label="{{ $site['institution_name'] ?? 'BPKAD Kabupaten Tegal' }}">
                <img src="{{ asset('images/logo-bpkad-tegal.png') }}" alt="BPKAD Kabupaten Tegal" width="738" height="180" fetchpriority="high" class="h-8 w-auto sm:h-9">
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
                @php $navLinkBase = 'header-nav-link inline-flex min-h-11 items-center rounded-lg px-3.5 text-sm font-semibold transition'; $navLinkIdle = request()->routeIs('home') ? 'text-white hover:bg-white/10 hover:text-white' : 'text-slate-600 hover:bg-slate-50 hover:text-navy-900'; @endphp
                <a href="{{ route('home') }}" class="{{ $navLinkBase }} {{ request()->routeIs('home') ? 'header-nav-link-active bg-gov-50 text-gov-700' : $navLinkIdle }}">Beranda</a>
                <a href="{{ url('/#profil') }}" class="{{ $navLinkBase }} {{ $navLinkIdle }}">Profil</a>
                <details class="group relative">
                    <summary class="{{ $navLinkBase }} {{ $navLinkIdle }} cursor-pointer list-none">Info &amp; Layanan Magang</summary>
                    <div class="absolute left-0 top-full z-50 mt-1 w-56 rounded-xl border border-slate-200 bg-white p-2 shadow-xl">
                        <a class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-50" href="{{ route('information') }}">Profil &amp; Persyaratan</a>
                        <a class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-50" href="{{ route('registration.check') }}">Cek Status Pendaftaran</a>
                        <a class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-50" href="{{ route('sop') }}">SOP Magang</a>
                        <a class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-50" href="{{ route('documentation') }}">Dokumentasi</a>
                        <a class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-50" href="{{ route('certificates') }}">Sertifikat</a>
                        <a class="block rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-50" href="{{ route('stories') }}">Cerita &amp; Produk Magang</a>
                    </div>
                </details>
                @if ($registrationOpen ?? false)
                    <a href="{{ route('registration.create') }}" class="btn-primary ml-2">Daftar Magang</a>
                @else
                    <span class="btn ml-2 cursor-not-allowed bg-slate-100 text-slate-500" aria-disabled="true">Pendaftaran Ditutup</span>
                @endif
            </nav>

            <button type="button" data-public-menu-toggle aria-expanded="false" aria-controls="public-mobile-menu" aria-label="Buka menu navigasi" class="header-menu-button inline-flex min-h-11 items-center gap-2 rounded-lg border px-3.5 text-sm font-semibold lg:hidden {{ request()->routeIs('home') ? 'border-white/40 bg-white/10 text-white backdrop-blur' : 'border-slate-300 bg-white text-navy-900' }}">
                <svg data-menu-icon-open class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/></svg>
                <svg data-menu-icon-close class="hidden h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                Menu
            </button>
        </div>

        <div class="hidden border-t border-slate-200 bg-white shadow-xl lg:hidden" id="public-mobile-menu" data-public-mobile-menu>
            <nav class="container-page flex flex-col gap-1 py-3" aria-label="Navigasi seluler">
                <a href="{{ route('home') }}" class="flex min-h-11 items-center rounded-lg px-3 text-sm font-semibold {{ request()->routeIs('home') ? 'bg-gov-50 text-gov-700' : 'text-slate-600' }}">Beranda</a>
                <a href="{{ url('/#profil') }}" class="flex min-h-11 items-center rounded-lg px-3 text-sm font-semibold text-slate-600">Profil</a>
                <a href="{{ route('information') }}" class="flex min-h-11 items-center rounded-lg px-3 text-sm font-semibold text-slate-600">Info &amp; Layanan Magang</a>
                <a href="{{ route('registration.check') }}" class="flex min-h-11 items-center rounded-lg px-6 text-sm font-semibold text-slate-600">Cek Status Pendaftaran</a>
                <a href="{{ route('sop') }}" class="flex min-h-11 items-center rounded-lg px-6 text-sm font-semibold text-slate-600">SOP Magang</a>
                <a href="{{ route('documentation') }}" class="flex min-h-11 items-center rounded-lg px-6 text-sm font-semibold text-slate-600">Dokumentasi</a>
                <a href="{{ route('certificates') }}" class="flex min-h-11 items-center rounded-lg px-6 text-sm font-semibold text-slate-600">Sertifikat</a>
                <a href="{{ route('stories') }}" class="flex min-h-11 items-center rounded-lg px-6 text-sm font-semibold text-slate-600">Cerita &amp; Produk Magang</a>
                @if ($registrationOpen ?? false)
                    <a href="{{ route('registration.create') }}" class="btn-primary mt-2 w-full">Daftar Magang</a>
                @else
                    <span class="btn mt-2 w-full cursor-not-allowed bg-slate-100 text-slate-500" aria-disabled="true">Pendaftaran Ditutup</span>
                @endif
            </nav>
        </div>
    </header>

    @include('partials.flash')

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t-4 border-accent bg-navy-900 text-navy-100">
        <div class="container-page grid gap-10 py-12 md:grid-cols-2 lg:grid-cols-12 lg:py-14">
            <div class="lg:col-span-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-white/10 text-white">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18M4 21V9l8-5 8 5v12M9 21v-6h6v6"/></svg>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-white">{{ $site['institution_short'] ?? 'BPKAD Kab. Tegal' }}</p>
                        <p class="text-xs text-navy-200">Kabupaten Tegal</p>
                    </div>
                </div>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-navy-200">
                    {{ $site['institution_name'] ?? 'Badan Pengelola Keuangan dan Aset Daerah Kabupaten Tegal' }}
                </p>
                <p class="mt-2 max-w-md text-sm leading-relaxed text-navy-300">
                    {{ $site['footer_text'] ?? 'Sistem Informasi Pendaftaran Magang' }}
                </p>
            </div>

            <nav class="lg:col-span-2" aria-label="Navigasi footer">
                <h3 class="text-sm font-semibold text-white">Navigasi</h3>
                <ul class="mt-4 space-y-1 text-sm text-navy-200">
                    <li><a href="{{ route('home') }}" class="inline-flex min-h-11 items-center transition hover:text-white">Beranda</a></li>
                    <li><a href="{{ url('/#profil') }}" class="inline-flex min-h-11 items-center transition hover:text-white">Profil</a></li>
                    <li><a href="{{ route('information') }}" class="inline-flex min-h-11 items-center transition hover:text-white">Info &amp; Layanan Magang</a></li>
                    <li><a href="{{ url('/#persyaratan') }}" class="inline-flex min-h-11 items-center transition hover:text-white">Persyaratan</a></li>
                    <li><a href="{{ url('/#faq') }}" class="inline-flex min-h-11 items-center transition hover:text-white">FAQ</a></li>
                    <li><a href="{{ route('registration.check') }}" class="inline-flex min-h-11 items-center transition hover:text-white">Cek Status Pendaftaran</a></li>
                    <li><a href="{{ route('quota') }}" class="inline-flex min-h-11 items-center transition hover:text-white">Kuota Magang</a></li>
                    @if ($registrationOpen ?? false)
                        <li><a href="{{ route('registration.create') }}" class="inline-flex min-h-11 items-center transition hover:text-white">Pendaftaran</a></li>
                    @else
                        <li><span class="inline-flex min-h-11 items-center text-navy-300">Pendaftaran (ditutup)</span></li>
                    @endif
                </ul>
            </nav>

            <div class="lg:col-span-3">
                <h3 class="text-sm font-semibold text-white">Kontak</h3>
                <ul class="mt-4 space-y-3 text-sm text-navy-200">
                    <li class="flex gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                        <span>{{ $site['address'] ?? 'Jl. Ahmad Yani, Slawi, Kabupaten Tegal, Jawa Tengah' }}</span>
                    </li>
                    <li class="flex gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/></svg>
                        <span>{{ $site['phone'] ?? '(0283) 491001' }}</span>
                    </li>
                    <li class="flex gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/></svg>
                        <span>{{ $site['email'] ?? 'bpkad@tegalkab.go.id' }}</span>
                    </li>
                    <li class="flex gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M2 4a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V4zm2 0v12h12V4H4z"/></svg>
                        <span>{{ $site['office_hours'] ?? 'Senin - Jumat, 08.00 - 15.00 WIB' }}</span>
                    </li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h3 class="text-sm font-semibold text-white">Lokasi</h3>
                <div class="mt-4 overflow-hidden rounded-xl border border-white/15 bg-navy-800">
                    <iframe title="Peta lokasi BPKAD Kabupaten Tegal" src="https://www.openstreetmap.org/export/embed.html?bbox=109.1180%2C-7.0040%2C109.1360%2C-6.9880&amp;layer=mapnik&amp;marker=-6.9961981%2C109.127119" class="h-52 w-full lg:h-56" width="600" height="450" style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
                <a href="https://www.google.com/maps/place/?q=place_id:ChIJP1hEH1q-by4RlRUx2rAlDy4" target="_blank" rel="noopener" class="mt-2 inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold text-accent transition hover:text-white">
                    Buka di Google Maps
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                </a>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="container-page flex flex-col items-center justify-between gap-2 py-5 text-xs text-navy-300 sm:flex-row">
                <p>&copy; {{ now()->year }} {{ $site['institution_name'] ?? 'BPKAD Kabupaten Tegal' }}. Seluruh hak cipta dilindungi.</p>
                <p>{{ $site['footer_text'] ?? 'Sistem Informasi Pendaftaran Magang' }}</p>
            </div>
        </div>
    </footer>
    <script>
        document.querySelectorAll('a[href]').forEach((link) => {
            const destination = new URL(link.href, document.baseURI);
            if (destination.origin === window.location.origin && !link.hasAttribute('download') && link.target !== '_blank') {
                link.setAttribute('wire:navigate', '');
            }
        });
    </script>
    @livewireScripts
</body>
</html>
