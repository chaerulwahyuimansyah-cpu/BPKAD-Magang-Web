<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') &middot; Admin {{ $site['institution_short'] ?? 'BPKAD' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="admin-body bg-paper">
    <div class="min-h-screen lg:flex">
        <div data-sidebar-overlay class="fixed inset-0 z-30 hidden bg-navy-950/50 backdrop-blur-sm lg:hidden"></div>

        <aside id="admin-sidebar" data-sidebar class="sidebar-scroll fixed inset-y-0 left-0 z-40 flex w-[250px] -translate-x-full flex-col overflow-y-auto bg-navy-900 transition-all duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
            <div class="flex h-16 shrink-0 items-center gap-3 border-b border-white/10 px-5">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white/10 text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18M4 21V9l8-5 8 5v12M9 21v-6h6v6M8 12h.01M12 12h.01M16 12h.01"/></svg>
                </span>
                <div class="sidebar-brand-text min-w-0">
                    <p class="truncate text-sm font-semibold text-white">{{ $site['institution_short'] ?? 'BPKAD Tegal' }}</p>
                    <p class="text-[11px] text-navy-300">Admin Panel</p>
                </div>
            </div>

            <nav class="flex-1 space-y-0.5 px-3 py-4" aria-label="Navigasi admin">
                <p class="sidebar-group-label px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-navy-300">Menu Utama</p>

                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'nav-link-active' : '' }}" aria-label="Dashboard">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9.5"/></svg>
                    <span class="sidebar-label">Dashboard</span>
                </a>

                <a href="{{ route('admin.applicants.index') }}" class="nav-link {{ request()->routeIs('admin.applicants.*') ? 'nav-link-active' : '' }}" aria-label="Data Pendaftar">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.3 2.9-5.5 6.5-5.5s6.5 2.2 6.5 5.5"/><circle cx="17.5" cy="9" r="2.8"/><path d="M17.2 14.7c2.4.4 4.3 2.3 4.3 5.3"/></svg>
                    <span class="sidebar-label">Data Pendaftar</span>
                </a>

                <a href="{{ route('admin.periods.index') }}" class="nav-link {{ request()->routeIs('admin.periods.*') ? 'nav-link-active' : '' }}" aria-label="Periode Magang">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>
                    <span class="sidebar-label">Periode Magang</span>
                </a>

                <a href="{{ route('admin.selection.index') }}" class="nav-link {{ request()->routeIs('admin.selection.*') ? 'nav-link-active' : '' }}" aria-label="Seleksi Magang">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="4" width="12" height="17" rx="2"/><path d="m9 14 2 2 4-4.5"/></svg>
                    <span class="sidebar-label">Seleksi Magang</span>
                    @if (($pendingSelectionCount ?? 0) > 0)
                        <span class="sidebar-label ml-auto inline-flex min-h-5 min-w-5 items-center justify-center rounded-full bg-amber-500 px-1.5 text-[10px] font-bold text-white">{{ $pendingSelectionCount > 99 ? '99+' : $pendingSelectionCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.documents.index') }}" class="nav-link {{ request()->routeIs('admin.documents.*') ? 'nav-link-active' : '' }}" aria-label="Dokumen">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3h6l5 5v13H7z"/><path d="M13 3v5h5M10 13h5M10 17h4"/></svg>
                    <span class="sidebar-label">Dokumen</span>
                </a>
                <a href="{{ route('admin.stories.index') }}" class="nav-link {{ request()->routeIs('admin.stories.*') ? 'nav-link-active' : '' }}" aria-label="Cerita dan Produk Magang">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16v14H4zM8 9h8M8 13h5"/><path d="m8 19-4 3v-7"/></svg>
                    <span class="sidebar-label">Cerita &amp; Produk</span>
                </a>
                <a href="{{ route('admin.certificates.index') }}" class="nav-link {{ request()->routeIs('admin.certificates.*') ? 'nav-link-active' : '' }}" aria-label="Sertifikat">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h12v18l-6-3-6 3z"/><path d="m9 9 2 2 4-4"/></svg>
                    <span class="sidebar-label">Sertifikat</span>
                </a>

                <div class="pt-4">
                    <p class="sidebar-group-label px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-navy-300">Kelola</p>

                    <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'nav-link-active' : '' }}" aria-label="Laporan">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h16"/><path d="M7 20v-6M12 20V6M17 20v-9"/></svg>
                        <span class="sidebar-label">Laporan</span>
                    </a>

                    <a href="{{ route('admin.contents.index') }}" class="nav-link {{ request()->routeIs('admin.contents.*') ? 'nav-link-active' : '' }}" aria-label="Konten Website">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h7M7 16h10"/></svg>
                        <span class="sidebar-label">Konten Website</span>
                    </a>

                    <a href="{{ route('admin.media.index') }}" class="nav-link {{ request()->routeIs('admin.media.*') ? 'nav-link-active' : '' }}" aria-label="Media dan Galeri">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="1.6"/><path d="m4 17 5-4 3 3 4-3 4 4"/></svg>
                        <span class="sidebar-label">Media &amp; Galeri</span>
                    </a>
                </div>

                <div class="pt-4">
                    <p class="sidebar-group-label px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-navy-300">Akun</p>

                    <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'nav-link-active' : '' }}" aria-label="Pengaturan">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h9m4 0h3M4 12h3m4 0h9M4 17h11m4 0h1"/><circle cx="15" cy="7" r="2"/><circle cx="9" cy="12" r="2"/><circle cx="17" cy="17" r="2"/></svg>
                        <span class="sidebar-label">Pengaturan</span>
                    </a>

                    <a href="{{ route('home') }}" target="_blank" class="nav-link" aria-label="Lihat Website">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        <span class="sidebar-label">Lihat Website</span>
                    </a>

                </div>
            </nav>

            <div class="shrink-0 border-t border-white/10 p-4">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="nav-link w-full text-left hover:bg-red-500/20 hover:text-red-100" aria-label="Logout">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/></svg>
                        <span class="sidebar-label">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/95 shadow-[0_1px_3px_rgba(16,42,67,0.05)] backdrop-blur">
                <div class="flex h-16 items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
                    <div class="flex min-w-0 items-center gap-3">
                        <button type="button" data-sidebar-toggle class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-600 lg:hidden" aria-label="Buka menu">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/></svg>
                        </button>
                        <button type="button" data-sidebar-collapse aria-expanded="true" aria-label="Perkecil sidebar" class="hidden h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-50 hover:text-navy-900 lg:inline-flex">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16"/></svg>
                        </button>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">@yield('breadcrumb', 'Dashboard')</p>
                            <h1 class="truncate text-base font-semibold text-navy-900 sm:text-lg">@yield('title', 'Dashboard')</h1>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-3">
                        <button type="button" data-topbar-search-toggle aria-expanded="false" aria-controls="topbar-mobile-search" aria-label="Buka pencarian" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-50 hover:text-navy-900 md:hidden">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                        </button>
                        <form method="GET" action="{{ route('admin.applicants.index') }}" role="search" class="relative hidden md:block">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                            <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari data pendaftar..." aria-label="Cari data pendaftar" class="input w-52 pl-9 lg:w-72">
                        </form>
                        <a href="{{ route('home') }}" target="_blank" class="hidden items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 lg:inline-flex">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                            Website
                        </a>

                        <x-admin.notification-dropdown :count="$pendingSelectionCount ?? 0" :notifications="$selectionNotifications ?? collect()" />

                        <x-admin.profile-dropdown :user="auth('admin')->user()" />
                    </div>
                </div>
                <div id="topbar-mobile-search" class="hidden border-t border-slate-200 px-4 py-3 md:hidden">
                    <form method="GET" action="{{ route('admin.applicants.index') }}" role="search" class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                        <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari data pendaftar..." aria-label="Cari data pendaftar" class="input w-full pl-9">
                    </form>
                </div>
            </header>

            <main class="flex-1 px-4 py-5 sm:px-6 lg:px-8">
                @yield('content')
            </main>

            <footer class="border-t border-slate-200 bg-white px-4 py-4 text-center text-xs text-slate-500 sm:px-6 lg:px-8">
                &copy; {{ now()->year }} {{ $site['institution_name'] ?? 'BPKAD Kabupaten Tegal' }} &middot; Sistem Pendaftaran Magang
            </footer>
        </div>
    </div>

    @include('partials.flash')

    <div data-confirm-modal class="fixed inset-0 z-[90] hidden items-center justify-center bg-navy-950/60 p-4 backdrop-blur-sm">
        <div class="w-full max-w-md rounded-2xl bg-white p-5 shadow-2xl">
            <div class="flex items-start gap-4">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-red-50 text-red-600">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4 3 20h18L12 4z"/><path d="M12 10v4M12 17.5h.01"/></svg>
                </span>
                <div>
                    <h3 class="text-base font-semibold text-navy-900">Konfirmasi Tindakan</h3>
                    <p data-confirm-message class="mt-1 text-sm text-slate-600">Apakah Anda yakin ingin melanjutkan?</p>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" data-confirm-close class="btn-secondary">Batal</button>
                <button type="button" data-confirm-accept class="btn-danger">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>
</body>
</html>
