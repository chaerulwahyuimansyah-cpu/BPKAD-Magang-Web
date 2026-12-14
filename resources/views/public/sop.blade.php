@extends('layouts.public')
@section('title', 'SOP Magang')
@section('content')
<section class="bg-navy-900"><div class="container-page py-12"><p class="eyebrow text-gov-300">Informasi Magang</p><h1 class="mt-2 text-3xl font-bold text-white">SOP Magang</h1><p class="mt-3 text-sm text-navy-100">Standar operasional prosedur pelaksanaan magang.</p></div></section>
<section class="container-page py-10"><div class="card card-body max-w-3xl">@if($available)<p class="text-sm text-slate-600">Dokumen SOP Magang tersedia untuk diunduh.</p><a href="{{ route('sop.download') }}" download class="btn-primary mt-5 w-fit">Unduh SOP (PDF)</a>@else<p class="text-sm text-slate-600">Dokumen SOP belum diunggah. Silakan hubungi pengelola magang.</p>@endif</div></section>
@endsection
