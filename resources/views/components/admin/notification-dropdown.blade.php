@props([
    'count' => 0,
    'notifications' => collect(),
])

<div class="relative" data-notification-dropdown>
    <button type="button" data-notification-toggle aria-expanded="false" aria-haspopup="true" aria-label="Notifikasi seleksi: {{ $count }} pendaftaran menunggu" class="relative inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-50 hover:text-navy-900">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 16v-5a6 6 0 0 1 12 0v5l1.5 3h-15L6 16z"/><path d="M10.3 21a1.9 1.9 0 0 0 3.4 0"/></svg>
        @if ($count > 0)
            <span class="absolute -right-1.5 -top-1.5 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-amber-500 px-1 text-[10px] font-bold text-white">{{ $count > 99 ? '99+' : $count }}</span>
        @endif
    </button>

    <div data-notification-menu class="dropdown-panel absolute right-0 top-full z-50 mt-2 hidden w-80 max-w-[calc(100vw-2rem)] overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
            <p class="text-sm font-semibold text-navy-900">Notifikasi Seleksi</p>
            @if ($count > 0)
                <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-amber-500 px-1.5 text-[10px] font-bold text-white">{{ $count > 99 ? '99+' : $count }}</span>
            @endif
        </div>

        @if ($notifications->isEmpty())
            <div class="px-4 py-8 text-center">
                <svg class="mx-auto h-8 w-8 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 16v-5a6 6 0 0 1 12 0v5l1.5 3h-15L6 16z"/><path d="M10.3 21a1.9 1.9 0 0 0 3.4 0"/></svg>
                <p class="mt-3 text-sm font-semibold text-slate-600">Tidak ada notifikasi</p>
                <p class="mt-1 text-xs text-slate-500">Tidak ada pendaftaran yang menunggu keputusan seleksi.</p>
            </div>
        @else
            <ul class="max-h-80 divide-y divide-slate-100 overflow-y-auto">
                @foreach ($notifications as $notification)
                    <li>
                        <a href="{{ route('admin.applicants.show', $notification) }}" class="block px-4 py-3 transition hover:bg-slate-50">
                            <span class="flex items-center gap-2">
                                <span class="h-2 w-2 shrink-0 rounded-full {{ $notification->status === \App\Models\Applicant::STATUS_PERLU_PERBAIKAN ? 'bg-orange-500' : 'bg-amber-500' }}" aria-hidden="true"></span>
                                <span class="truncate text-sm font-semibold text-navy-900">{{ $notification->full_name }}</span>
                            </span>
                            <span class="mt-1 block text-xs leading-relaxed text-slate-500">{{ $notification->registration_number }} &middot; {{ $notification->statusLabel() }} &middot; {{ $notification->period?->name ?? '-' }}</span>
                            <span class="mt-0.5 block text-[11px] text-slate-500">{{ $notification->created_at->diffForHumans() }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif

        <a href="{{ route('admin.selection.index') }}" class="block border-t border-slate-100 px-4 py-3 text-center text-sm font-semibold text-gov-700 transition hover:bg-slate-50">Lihat semua antrean seleksi</a>
    </div>
</div>
