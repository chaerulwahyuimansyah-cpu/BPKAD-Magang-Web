@props(['tone' => 'muted'])

@php
    $map = [
        'success' => 'badge-success',
        'danger' => 'badge-danger',
        'warning' => 'badge-warning',
        'info' => 'badge-info',
        'muted' => 'badge-muted',
        'revision' => 'badge-revision',
    ];
    $class = $map[$tone] ?? $map['muted'];
@endphp

<span {{ $attributes->merge(['class' => $class]) }}>{{ $slot }}</span>
