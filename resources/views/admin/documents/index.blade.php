@extends('layouts.admin')

@section('title', 'Dokumen Pendaftar')
@section('breadcrumb', 'Dokumen')

@section('content')
    <div class="space-y-6">
        <div>
            <h2 class="text-lg font-semibold text-navy-900">Dokumen Pendaftar</h2>
            <p class="mt-1 text-sm text-slate-500">Seluruh surat pengantar terunggah. Dokumen bersifat privat dan hanya dapat diakses admin yang masuk.</p>
        </div>

        <div class="card card-body">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div><h3 class="text-sm font-semibold text-navy-900">SOP Magang</h3><p class="mt-1 text-xs text-slate-500">PDF maksimal 20 MB. File ini tersedia untuk diunduh pada menu publik SOP Magang.</p></div>
                @if($sopPath)<a class="btn-secondary btn-sm" href="{{ route('sop.download') }}">SOP saat ini tersedia</a>@endif
            </div>
            <form method="POST" action="{{ route('admin.sop.upload') }}" enctype="multipart/form-data" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">@csrf<div class="flex-1"><label for="sop" class="label">{{ $sopPath ? 'Ganti dokumen SOP' : 'Pilih dokumen SOP' }}</label><input type="file" name="sop" id="sop" accept="application/pdf" required class="input">@error('sop')<p class="error">{{ $message }}</p>@enderror</div><button class="btn-primary">Unggah SOP</button></form>
        </div>

        <div class="card card-body">
            <form method="GET" action="{{ route('admin.documents.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="lg:col-span-2">
                    <label for="search" class="label">Cari Pendaftar</label>
                    <input type="text" id="search" name="search" value="{{ $filters['search'] }}" class="input" placeholder="Nama, no. registrasi, NIM, atau institusi...">
                </div>
                <div>
                    <label for="period" class="label">Periode</label>
                    <select id="period" name="period" class="input">
                        <option value="">Semua periode</option>
                        @foreach ($periods as $period)
                            <option value="{{ $period->id }}" @selected($filters['period'] === $period->id)>{{ $period->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary">Terapkan</button>
                    <a href="{{ route('admin.documents.index') }}" class="btn-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-3">
                <p class="text-sm font-semibold text-navy-900">{{ $documents->total() }} dokumen terunggah</p>
            </div>
            <div class="overflow-x-auto">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Pendaftar</th>
                            <th>Periode</th>
                            <th>Nama File</th>
                            <th>Ukuran</th>
                            <th>Tanggal Upload</th>
                            <th>Status Dokumen</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($documents as $document)
                            @php $applicant = $document['applicant']; @endphp
                            <tr>
                                <td>
                                    <p class="font-semibold text-navy-900">{{ $applicant->full_name }}</p>
                                    <p class="font-mono text-[11px] text-slate-500">{{ $applicant->registration_number }}</p>
                                </td>
                                <td class="text-xs">{{ $applicant->period?->name ?? '-' }}</td>
                                <td class="max-w-56 truncate font-mono text-xs">{{ $document['filename'] }}</td>
                                <td class="text-xs">{{ $document['size'] !== null ? number_format($document['size'] / 1024, 1).' KB' : 'Tidak ditemukan' }}</td>
                                <td class="whitespace-nowrap text-xs">{{ $document['uploaded_at']?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td>
                                    @if ($applicant->isDocumentVerified())
                                        <x-badge tone="success">Terverifikasi</x-badge>
                                    @else
                                        <x-badge tone="warning">Belum verifikasi</x-badge>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.documents.preview', $applicant) }}" target="_blank" class="btn-secondary btn-sm">Preview</a>
                                        <a href="{{ route('admin.applicants.document', $applicant) }}" class="btn-primary btn-sm">Unduh</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center">
                                    <svg class="mx-auto h-10 w-10 text-slate-300" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/></svg>
                                    <p class="mt-3 text-sm font-semibold text-slate-500">Tidak ada dokumen</p>
                                    <p class="mt-1 text-xs text-slate-500">Belum ada dokumen yang cocok dengan filter ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($documents->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">{{ $documents->links() }}</div>
            @endif
        </div>
    </div>
@endsection
