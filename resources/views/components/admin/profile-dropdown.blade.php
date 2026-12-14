@props([
    'user',
])

<div class="relative" data-profile-dropdown>
    <button type="button" data-profile-toggle aria-expanded="false" aria-haspopup="true" aria-label="Menu profil {{ $user->name }}" class="flex min-h-11 items-center gap-2.5 rounded-full bg-slate-100 py-1 pl-1 pr-2.5 transition hover:bg-slate-200">
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gov-700 text-xs font-bold text-white">
            {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
        </span>
        <span class="hidden text-left leading-tight sm:block">
            <span class="block max-w-36 truncate text-[13px] font-semibold text-slate-800">{{ $user->name }}</span>
            <span class="block text-[11px] text-slate-500">Administrator</span>
        </span>
        <svg data-profile-chevron class="hidden h-4 w-4 shrink-0 text-slate-500 transition-transform sm:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
    </button>

    <div data-profile-menu class="dropdown-panel absolute right-0 top-full z-50 mt-2 hidden w-60 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">
        <div class="border-b border-slate-100 px-4 py-3">
            <p class="truncate text-sm font-semibold text-navy-900">{{ $user->name }}</p>
            <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
            <p class="mt-0.5 text-[11px] font-medium uppercase tracking-wide text-slate-400">Administrator</p>
        </div>
        <a href="{{ route('admin.settings.index') }}#akun" class="block px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">Pengaturan Akun</a>
        <a href="{{ route('admin.activities.index', ['admin' => $user->id]) }}" class="block px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">Aktivitas Saya</a>
        <a href="{{ route('home') }}" target="_blank" class="block px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">Lihat Website</a>
        <form method="POST" action="{{ route('admin.logout') }}" class="border-t border-slate-100">
            @csrf
            <button type="submit" class="block w-full px-4 py-2.5 text-left text-sm font-medium text-red-600 transition hover:bg-red-50">Logout</button>
        </form>
    </div>
</div>
