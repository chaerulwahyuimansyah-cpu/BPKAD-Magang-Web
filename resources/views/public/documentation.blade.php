@extends('layouts.public')
@section('title', 'Dokumentasi Magang')
@section('content')
<section class="bg-navy-900"><div class="container-page py-12"><p class="eyebrow text-gov-300">Dokumentasi Magang</p><h1 class="mt-2 text-3xl font-bold text-white">Kegiatan Peserta Magang</h1><p class="mt-3 text-sm text-navy-100">Foto kegiatan dapat dilihat dan diunduh.</p></div></section>
<section class="container-page py-10"><div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@forelse($images as $image)<article class="card overflow-hidden"><img src="{{ $image['url'] }}" alt="Dokumentasi magang" loading="lazy" class="aspect-[4/3] w-full object-cover"><div class="flex items-center justify-between p-4"><span class="truncate text-xs text-slate-500">{{ $image['filename'] }}</span><a class="btn-primary btn-sm" href="{{ route('documentation.download', $image['filename']) }}" download>Unduh</a></div></article>@empty<div class="card card-body text-sm text-slate-500">Dokumentasi belum tersedia.</div>@endforelse</div></section>
@endsection
