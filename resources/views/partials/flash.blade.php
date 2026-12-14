@php
    $toasts = [];
    foreach (['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'] as $key => $tone) {
        if (session()->has($key)) {
            $toasts[] = ['tone' => $tone, 'message' => session($key)];
        }
    }

    if ($errors->any()) {
        $toasts[] = ['tone' => 'danger', 'message' => $errors->first()];
    }

    $tones = [
        'success' => ['border-emerald-200', 'bg-emerald-50', 'text-emerald-800', 'text-emerald-500'],
        'danger' => ['border-red-200', 'bg-red-50', 'text-red-800', 'text-red-500'],
        'warning' => ['border-amber-200', 'bg-amber-50', 'text-amber-800', 'text-amber-500'],
        'info' => ['border-sky-200', 'bg-sky-50', 'text-sky-800', 'text-sky-500'],
    ];
@endphp

@if (! empty($toasts))
    <div class="pointer-events-none fixed inset-x-0 top-4 z-[100] flex flex-col items-center gap-2 px-4 sm:items-end sm:px-6">
        @foreach ($toasts as $toast)
            @php $tone = $tones[$toast['tone']] ?? $tones['info']; @endphp
            <div data-toast class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-xl border {{ $tone[0] }} {{ $tone[1] }} p-4 shadow-lg transition duration-200">
                <div class="mt-0.5 {{ $tone[3] }}">
                    @if ($toast['tone'] === 'success')
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                    @elseif ($toast['tone'] === 'danger')
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>
                    @elseif ($toast['tone'] === 'warning')
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                    @else
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" /></svg>
                    @endif
                </div>
                <p class="flex-1 text-sm font-medium {{ $tone[2] }}">{{ $toast['message'] }}</p>
                <button type="button" data-toast-close class="rounded-md p-1 {{ $tone[2] }} opacity-60 transition hover:opacity-100">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                </button>
            </div>
        @endforeach
    </div>
@endif
