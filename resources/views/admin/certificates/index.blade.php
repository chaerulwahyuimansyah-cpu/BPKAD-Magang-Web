@extends('layouts.admin')
@section('title', 'Sertifikat')
@section('breadcrumb', 'Sertifikat')
@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <div><h2 class="text-lg font-semibold text-navy-900">Kelola Sertifikat Magang</h2><p class="mt-1 text-sm text-slate-500">Masukkan nama peserta dan sekolah/universitas, lalu unggah sertifikat PDF agar dapat dicari dan diunduh publik.</p></div>
    <form method="POST" action="{{ route('admin.certificates.store') }}" enctype="multipart/form-data" class="card card-body space-y-4">@csrf
        <div class="grid gap-4 sm:grid-cols-2"><div><label for="full_name" class="label">Nama anak magang <span class="text-red-500">*</span></label><input id="full_name" name="full_name" required maxlength="150" value="{{ old('full_name') }}" class="input">@error('full_name')<p class="error">{{ $message }}</p>@enderror</div>
        <div><label for="institution" class="label">Sekolah / Universitas <span class="text-red-500">*</span></label><input id="institution" name="institution" required maxlength="150" value="{{ old('institution') }}" class="input">@error('institution')<p class="error">{{ $message }}</p>@enderror</div>
        <div class="sm:col-span-2"><label for="certificate" class="label">File sertifikat PDF <span class="text-red-500">*</span></label><input id="certificate" name="certificate" type="file" accept="application/pdf" required class="input"><p class="help">Format PDF, maksimal 10 MB.</p>@error('certificate')<p class="error">{{ $message }}</p>@enderror</div></div>
        <button class="btn-primary w-fit">Unggah Sertifikat</button>
    </form>
    <form method="GET" action="{{ route('admin.certificates.index') }}" class="card card-body flex flex-col gap-3 sm:flex-row"><input name="search" value="{{ $term }}" class="input flex-1" placeholder="Cari nama atau sekolah/universitas"><button class="btn-secondary">Cari</button></form>
    <div class="card overflow-hidden"><div class="border-b border-slate-100 px-5 py-3"><p class="text-sm font-semibold text-navy-900">{{ $certificates->total() }} sertifikat</p></div><div class="overflow-x-auto"><table class="table-modern"><thead><tr><th>Nama</th><th>Sekolah / Universitas</th><th>Tanggal unggah</th><th>Aksi</th></tr></thead><tbody>@forelse($certificates as $certificate)<tr><td>{{ $certificate->full_name }}</td><td>{{ $certificate->institution }}</td><td>{{ $certificate->created_at->format('d/m/Y') }}</td><td><form method="POST" action="{{ route('admin.certificates.destroy', $certificate) }}">@csrf @method('DELETE')<button class="btn-danger btn-sm" data-confirm="Hapus sertifikat {{ $certificate->full_name }}?">Hapus</button></form></td></tr>@empty<tr><td colspan="4" class="py-10 text-center text-sm text-slate-500">Belum ada sertifikat diunggah.</td></tr>@endforelse</tbody></table></div><div class="p-4">{{ $certificates->links() }}</div></div>
</div>
@endsection
