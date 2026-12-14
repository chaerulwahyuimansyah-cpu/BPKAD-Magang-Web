@extends('layouts.admin')

@section('title', 'Laporan Pendaftar')
@section('breadcrumb', 'Laporan')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-navy-900">Laporan Pendaftaran</h2>
                <p class="mt-1 text-sm text-slate-500">Filter, cetak, dan ekspor data pendaftar magang.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.reports.excel', request()->query()) }}" class="btn-secondary">
                    <svg class="h-4 w-4 text-emerald-600" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/></svg>
                    Export Excel
                </a>
                <a href="{{ route('admin.reports.pdf', request()->query()) }}" class="btn-secondary">
                    <svg class="h-4 w-4 text-red-600" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/></svg>
                    Export PDF
                </a>
                <a href="{{ route('admin.reports.print', request()->query()) }}" target="_blank" class="btn-primary">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z" clip-rule="evenodd"/></svg>
                    Cetak Laporan
                </a>
            </div>
        </div>

        <div class="card card-body">
            <form method="GET" action="{{ route('admin.reports.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="lg:col-span-2">
                    <label for="period" class="label">Periode</label>
                    <select id="period" name="period" class="input">
                        <option value="">Semua periode</option>
                        @foreach ($periods as $period)
                            <option value="{{ $period->id }}" @selected($periodId === $period->id)>{{ $period->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="label">Status</label>
                    <select id="status" name="status" class="input">
                        <option value="">Semua status</option>
                        @foreach ($statuses as $item)
                            <option value="{{ $item }}" @selected($status === $item)>{{ ucfirst(strtolower(str_replace('_', ' ', $item))) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="institution" class="label">Institusi Pendidikan</label>
                    <input type="text" id="institution" name="institution" value="{{ $filters['institution'] ?? '' }}" class="input" placeholder="Nama institusi...">
                </div>
                <div>
                    <label for="date_from" class="label">Tanggal Dari</label>
                    <input type="date" id="date_from" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="input">
                </div>
                <div>
                    <label for="date_to" class="label">Tanggal Sampai</label>
                    <input type="date" id="date_to" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="input">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary">Terapkan</button>
                    <a href="{{ route('admin.reports.index') }}" class="btn-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
            @foreach ([
                ['Total', $summary['total'], 'text-navy-900'],
                ['Menunggu', $summary['pending'], 'text-amber-600'],
                ['Perlu Perbaikan', $summary['revision'], 'text-orange-600'],
                ['Diterima', $summary['accepted'], 'text-emerald-600'],
                ['Ditolak', $summary['rejected'], 'text-red-600'],
                ['Selesai', $summary['completed'], 'text-sky-600'],
            ] as $item)
                <div class="card card-body">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $item[0] }}</p>
                    <p class="mt-1 text-xl font-semibold {{ $item[2] }}">{{ $item[1] }}</p>
                </div>
            @endforeach
        </div>

        <div class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                <p class="text-sm font-semibold text-navy-900">Data laporan ({{ $applicants->total() }} baris)</p>
                @if ($status || $periodId || ($filters['institution'] ?? null) || ($filters['date_from'] ?? null) || ($filters['date_to'] ?? null))
                    <span class="text-xs text-slate-500">Filter aktif</span>
                @endif
            </div>
            <div class="overflow-x-auto">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>No. Registrasi</th>
                            <th>Nama</th>
                            <th>Instansi</th>
                            <th>Periode</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($applicants as $applicant)
                            <tr>
                                <td class="font-mono text-xs font-semibold text-navy-900">{{ $applicant->registration_number }}</td>
                                <td class="font-medium text-navy-900">{{ $applicant->full_name }}</td>
                                <td class="text-xs">{{ $applicant->institution }}</td>
                                <td class="text-xs">{{ $applicant->period?->name ?? '-' }}</td>
                                <td class="text-xs">{{ $applicant->created_at->format('d/m/Y') }}</td>
                                <td><x-badge :tone="$applicant->statusTone()">{{ $applicant->statusLabel() }}</x-badge></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-sm text-slate-500">Tidak ada data pada filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($applicants->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">{{ $applicants->links() }}</div>
            @endif
        </div>

        <div class="card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-3">
                <p class="text-sm font-semibold text-navy-900">Rekapitulasi per Institusi</p>
                <p class="mt-1 text-xs text-slate-500">Berdasarkan filter periode, institusi, dan tanggal di atas.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Institusi Pendidikan</th>
                            <th>Total</th>
                            <th>Menunggu</th>
                            <th>Perlu Perbaikan</th>
                            <th>Diterima</th>
                            <th>Ditolak</th>
                            <th>Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($institutionRecap as $row)
                            <tr>
                                <td class="font-medium text-navy-900">{{ $row->institution }}</td>
                                <td class="font-semibold">{{ (int) $row->total }}</td>
                                <td>{{ (int) $row->pending }}</td>
                                <td>{{ (int) $row->revision }}</td>
                                <td>{{ (int) $row->accepted }}</td>
                                <td>{{ (int) $row->rejected }}</td>
                                <td>{{ (int) $row->completed }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-sm text-slate-500">Tidak ada data institusi pada filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
