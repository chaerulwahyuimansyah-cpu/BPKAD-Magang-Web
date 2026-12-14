@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'align' => 'left',
])

<div class="{{ $align === 'center' ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl' }}">
    @if ($eyebrow)
        <p class="eyebrow">{{ $eyebrow }}</p>
    @endif
    <h2 class="section-title mt-2">{{ $title }}</h2>
    @if ($description)
        <p class="mt-3 text-[15px] leading-relaxed text-ink-soft">{{ $description }}</p>
    @endif
</div>
