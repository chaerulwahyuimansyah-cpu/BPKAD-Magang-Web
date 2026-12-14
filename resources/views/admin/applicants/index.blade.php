@extends('layouts.admin')

@section('title', 'Data Pendaftar Magang')
@section('breadcrumb', 'Magang')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-navy-900">Data Pendaftar</h2>
                <p class="mt-1 text-sm text-slate-500">Kelola seluruh pendaftar magang, verifikasi dokumen, dan keputusan seleksi.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.reports.excel', array_filter([
                    'search' => $filters['search'],
                    'status' => $filters['status'],
                    'period' => $filters['period'] ?: null,
                    'date_from' => $filters['date_from'] ?? null,
                    'date_to' => $filters['date_to'] ?? null,
                ], fn ($value) => $value !== null && $value !== '')) }}" class="btn-secondary">
                    <svg class="h-4 w-4 text-emerald-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/></svg>
                    Export Excel
                </a>
                <a href="{{ route('admin.applicants.create') }}" class="btn-primary">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                    Tambah Pendaftar
                </a>
            </div>
        </div>

        <div class="card card-body">
            <form method="GET" action="{{ route('admin.applicants.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="lg:col-span-2">
                    <label for="search" class="label">Cari</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/></svg>
                        </span>
                        <input type="text" id="search" name="search" value="{{ $filters['search'] }}" class="input pl-9" placeholder="Nama, no. registrasi, NIM, instansi, email...">
                    </div>
                </div>
                <div>
                    <label for="status" class="label">Status</label>
                    <select id="status" name="status" class="input">
                        <option value="">Semua status</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ ucfirst(strtolower(str_replace('_', ' ', $status))) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="period" class="label">Periode</label>
                    <select id="period" name="period" class="input">
                        <option value="">Semua periode</option>
                        @foreach ($periods as $period)
                            <option value="{{ $period->id }}" @selected((int) $filters['period'] === $period->id)>{{ $period->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="date_from" class="label">Tanggal Daftar Dari</label>
                    <input type="date" id="date_from" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="input">
                </div>
                <div>
                    <label for="date_to" class="label">Tanggal Daftar Sampai</label>
                    <input type="date" id="date_to" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="input">
                </div>
                <div>
                    <label for="sort" class="label">Urutkan</label>
                    <select id="sort" name="sort" class="input">
                        <option value="latest" @selected(($filters['sort'] ?? 'latest') === 'latest')>Paling baru</option>
                        <option value="name" @selected(($filters['sort'] ?? '') === 'name')>Nama A-Z</option>
                        <option value="name_desc" @selected(($filters['sort'] ?? '') === 'name_desc')>Nama Z-A</option>
                        <option value="status" @selected(($filters['sort'] ?? '') === 'status')>Status</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary">Terapkan Filter</button>
                    <a href="{{ route('admin.applicants.index') }}" class="btn-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                <p class="text-sm font-semibold text-navy-900">Total {{ $applicants->total() }} pendaftar</p>
            </div>
            <div class="overflow-x-auto">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Pendaftaran</th>
                            <th>Nama Lengkap</th>
                            <th>NIM/NIS</th>
                            <th>Institusi</th>
                            <th>Jurusan</th>
                            <th>Periode Magang</th>
                            <th>Tanggal Daftar</th>
                            <th>Dokumen</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($applicants as $applicant)
                            <tr>
                                <td>{{ $applicants->firstItem() + $loop->index }}</td>
                                <td>
                                    <span class="font-mono text-xs font-semibold text-navy-900">{{ $applicant->registration_number }}</span>
                                </td>
                                <td>
                                    <p class="font-semibold text-navy-900">{{ $applicant->full_name }}</p>
                                    <p class="text-xs text-slate-500">{{ $applicant->email }}</p>
                                </td>
                                <td class="font-mono text-xs">{{ $applicant->identity_number }}</td>
                                <td class="text-sm">{{ $applicant->institution }}</td>
                                <td class="text-sm">{{ $applicant->major }}</td>
                                <td class="text-xs">{{ $applicant->period?->name ?? '-' }}</td>
                                <td class="whitespace-nowrap text-xs">{{ $applicant->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if ($applicant->document_path)
                                        @if ($applicant->isDocumentVerified())
                                            <x-badge tone="success">Terverifikasi</x-badge>
                                        @else
                                            <x-badge tone="warning">Belum verifikasi</x-badge>
                                        @endif
                                    @else
                                        <x-badge tone="muted">Tidak ada</x-badge>
                                    @endif
                                </td>
                                <td><x-badge :tone="$applicant->statusTone()">{{ $applicant->statusLabel() }}</x-badge></td>
                                <td>
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.applicants.show', $applicant) }}" class="flex h-10 w-10 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-gov-700" title="Detail" aria-label="Detail">
                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg>
                                        </a>
                                        <a href="{{ route('admin.applicants.edit', $applicant) }}" class="flex h-10 w-10 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-gov-700" title="Edit" aria-label="Edit">
                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/></svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.applicants.destroy', $applicant) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" data-confirm="Hapus pendaftar {{ $applicant->full_name }}? Tindakan ini tidak dapat dibatalkan." class="flex h-10 w-10 items-center justify-center rounded-lg text-slate-500 transition hover:bg-red-50 hover:text-red-600" title="Hapus" aria-label="Hapus">
                                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="py-12 text-center">
                                    <svg class="mx-auto h-10 w-10 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                                    <p class="mt-3 text-sm font-semibold text-slate-500">Tidak ada data pendaftar</p>
                                    <p class="mt-1 text-xs text-slate-500">Coba ubah filter atau tambahkan pendaftar baru.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($applicants->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">
                    {{ $applicants->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
