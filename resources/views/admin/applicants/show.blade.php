@extends('layouts.admin')

@section('title', 'Detail Pendaftar')
@section('breadcrumb', 'Magang / Detail')

@section('content')
    @php
        $period = $applicant->period;
        $canAccept = in_array($applicant->status, ['MENUNGGU', 'DITOLAK', 'PERLU_PERBAIKAN'], true);
        $canReject = in_array($applicant->status, ['MENUNGGU', 'DITERIMA', 'PERLU_PERBAIKAN'], true);
        $canRevision = in_array($applicant->status, ['MENUNGGU', 'PERLU_PERBAIKAN'], true);
        $canComplete = $applicant->status === 'DITERIMA';
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div class="flex items-start gap-3">
                <a href="{{ route('admin.applicants.index') }}" class="mt-0.5 rounded-lg border border-slate-200 p-2 text-slate-500 transition hover:bg-white">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/></svg>
                </a>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-lg font-semibold text-navy-900">{{ $applicant->full_name }}</h2>
                        <x-badge :tone="$applicant->statusTone()">{{ $applicant->statusLabel() }}</x-badge>
                        @if ($applicant->isDocumentVerified())
                            <x-badge tone="success">Dokumen terverifikasi</x-badge>
                        @endif
                    </div>
                    <p class="mt-1 font-mono text-sm text-slate-500">{{ $applicant->registration_number }}</p>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.applicants.edit', $applicant) }}" class="btn-secondary">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/></svg>
                    Edit
                </a>
                <form method="POST" action="{{ route('admin.applicants.destroy', $applicant) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" data-confirm="Hapus pendaftar {{ $applicant->full_name }}? Tindakan ini tidak dapat dibatalkan." class="btn-danger">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        Hapus
                    </button>
                </form>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                <div class="card">
                    <div class="border-b border-slate-100 px-5 py-3">
                        <h3 class="text-sm font-semibold text-navy-900">Data Pendaftar</h3>
                    </div>
                    <dl class="grid gap-x-6 gap-y-4 p-5 sm:grid-cols-2">
                        @foreach ([
                            ['NIM / NIS', $applicant->identity_number],
                            ['Asal Instansi', $applicant->institution],
                            ['Jurusan', $applicant->major],
                            ['Email', $applicant->email],
                            ['WhatsApp', $applicant->whatsapp],
                            ['Periode Magang', $period?->name ?? '-'],
                            ['Tanggal Daftar', $applicant->created_at->translatedFormat('d F Y, H:i')],
                            ['Terakhir Diperbarui', $applicant->updated_at->translatedFormat('d F Y, H:i')],
                        ] as $row)
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $row[0] }}</dt>
                                <dd class="mt-1 text-sm font-medium text-slate-700">{{ $row[1] }}</dd>
                            </div>
                        @endforeach
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Alamat</dt>
                            <dd class="mt-1 text-sm leading-relaxed text-slate-700">{{ $applicant->address }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Motivasi Magang</dt>
                            <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $applicant->motivation }}</dd>
                        </div>
                        @if ($applicant->rejection_reason)
                            <div class="sm:col-span-2 rounded-xl bg-red-50 p-4">
                                <dt class="text-xs font-semibold uppercase tracking-wide text-red-500">Alasan Penolakan</dt>
                                <dd class="mt-1 whitespace-pre-line text-sm text-red-800">{{ $applicant->rejection_reason }}</dd>
                            </div>
                        @endif
                        @if ($applicant->revision_note)
                            <div class="sm:col-span-2 rounded-xl bg-orange-50 p-4">
                                <dt class="text-xs font-semibold uppercase tracking-wide text-orange-600">Catatan Perbaikan</dt>
                                <dd class="mt-1 whitespace-pre-line text-sm text-orange-800">{{ $applicant->revision_note }}</dd>
                            </div>
                        @endif
                        @if ($applicant->status_changed_at)
                            <div class="sm:col-span-2">
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status Terakhir Diubah</dt>
                                <dd class="mt-1 text-sm text-slate-700">{{ $applicant->status_changed_at->translatedFormat('d F Y, H:i') }} oleh {{ $applicant->statusChanger?->name ?? 'Admin' }}</dd>
                            </div>
                        @endif
                        @if ($applicant->admin_note && ! $applicant->rejection_reason && ! $applicant->revision_note)
                            <div class="sm:col-span-2 rounded-xl bg-slate-50 p-4">
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Catatan Admin</dt>
                                <dd class="mt-1 whitespace-pre-line text-sm text-slate-700">{{ $applicant->admin_note }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                <div class="card">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                        <h3 class="text-sm font-semibold text-navy-900">Riwayat Aktivitas</h3>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse ($activities as $activity)
                            <div class="flex gap-3 px-6 py-3">
                                <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-gov-500"></span>
                                <div>
                                    <p class="text-xs text-slate-700">{{ $activity->description }}</p>
                                    <p class="mt-0.5 text-[11px] text-slate-500">{{ $activity->created_at->translatedFormat('d M Y H:i') }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="px-6 py-6 text-center text-xs text-slate-500">Belum ada aktivitas tercatat.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="card">
                    <div class="border-b border-slate-100 px-5 py-3">
                        <h3 class="text-sm font-semibold text-navy-900">Dokumen Surat Pengantar</h3>
                    </div>
                    <div class="p-5">
                        @if ($applicant->document_path)
                            @php
                                $docExists = \Illuminate\Support\Facades\Storage::disk('local')->exists($applicant->document_path);
                                $docSize = $docExists ? \Illuminate\Support\Facades\Storage::disk('local')->size($applicant->document_path) : null;
                                $docUploadedAt = $docExists ? \Carbon\Carbon::createFromTimestamp(\Illuminate\Support\Facades\Storage::disk('local')->lastModified($applicant->document_path)) : null;
                            @endphp
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-red-50 text-red-600">
                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/></svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-semibold text-slate-700">{{ basename($applicant->document_path) }}</p>
                                        <p class="text-[11px] text-slate-500">{{ $docSize !== null ? number_format($docSize / 1024, 1).' KB' : 'File tidak ditemukan' }} @if ($docUploadedAt) &middot; Diunggah {{ $docUploadedAt->translatedFormat('d M Y, H:i') }} @endif</p>
                                    </div>
                                </div>
                                <div class="mt-4 grid grid-cols-2 gap-2">
                                    <a href="{{ route('admin.documents.preview', $applicant) }}" target="_blank" class="btn-secondary">
                                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg>
                                        Preview
                                    </a>
                                    <a href="{{ route('admin.applicants.document', $applicant) }}" class="btn-secondary">
                                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                        Unduh
                                    </a>
                                </div>
                            </div>

                            <div class="mt-4">
                                @if ($applicant->isDocumentVerified())
                                    <div class="rounded-lg bg-emerald-50 p-3 text-xs text-emerald-700">
                                        Diverifikasi oleh {{ $applicant->documentVerifier?->name ?? 'Admin' }} pada {{ $applicant->document_verified_at?->translatedFormat('d M Y H:i') }}.
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('admin.applicants.verify-document', $applicant) }}">
                                        @csrf
                                        <button type="submit" class="btn-success w-full">Verifikasi Dokumen</button>
                                    </form>
                                @endif
                            </div>
                        @else
                            <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-5 text-center">
                                <p class="text-xs font-semibold text-slate-500">Tidak ada dokumen</p>
                                <p class="mt-1 text-[11px] text-slate-500">Pendaftar ini belum mengunggah surat pengantar.</p>
                            </div>
                        @endif
                    </div>
                </div>

                @if ($period)
                    <div class="card">
                        <div class="border-b border-slate-100 px-5 py-3">
                            <h3 class="text-sm font-semibold text-navy-900">Informasi Kuota Periode</h3>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-semibold text-navy-900">{{ $period->name }}</p>
                                <x-badge :tone="$period->statusTone()">{{ $period->registrationStatus() }}</x-badge>
                            </div>
                            <div class="mt-4 grid grid-cols-3 gap-2 text-center">
                                <div class="rounded-lg bg-slate-50 p-2">
                                    <p class="text-base font-semibold text-navy-900">{{ $period->quota }}</p>
                                    <p class="text-[10px] uppercase text-slate-500">Kuota</p>
                                </div>
                                <div class="rounded-lg bg-emerald-50 p-2">
                                    <p class="text-base font-semibold text-emerald-700">{{ $period->acceptedCount() }}</p>
                                    <p class="text-[10px] uppercase text-emerald-600">Diterima</p>
                                </div>
                                <div class="rounded-lg bg-gov-50 p-2">
                                    <p class="text-base font-semibold text-gov-700">{{ $period->availableQuota() }}</p>
                                    <p class="text-[10px] uppercase text-gov-600">Sisa</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="card">
                    <div class="border-b border-slate-100 px-5 py-3">
                        <h3 class="text-sm font-semibold text-navy-900">Keputusan Verifikasi</h3>
                        <p class="mt-1 text-xs text-slate-500">Berikan catatan sebelum menetapkan keputusan.</p>
                    </div>
                    <div class="space-y-5 p-5">
                        @if ($canAccept)
                            <form method="POST" action="{{ route('admin.applicants.accept', $applicant) }}">
                                @csrf
                                <label for="accept-note" class="label">Catatan Penerimaan (opsional)</label>
                                <textarea id="accept-note" name="note" rows="2" maxlength="1000" class="input" placeholder="Catatan untuk pendaftar..."></textarea>
                                <button type="submit" data-confirm="Terima pendaftar {{ $applicant->full_name }}? Kuota periode akan berkurang." class="btn-success mt-3 w-full">Terima Pendaftar</button>
                            </form>
                        @endif

                        @if ($canRevision)
                            <form method="POST" action="{{ route('admin.applicants.request-revision', $applicant) }}" class="border-t border-slate-100 pt-5">
                                @csrf
                                <label for="revision-note" class="label">Catatan Perbaikan <span class="text-red-500">*</span></label>
                                <textarea id="revision-note" name="revision_note" rows="3" required maxlength="1000" class="input @error('revision_note') input-error @enderror" placeholder="Contoh: Surat pengantar belum ada tanda tangan dan cap institusi.">{{ old('revision_note') }}</textarea>
                                @error('revision_note') <p class="error">{{ $message }}</p> @enderror
                                <button type="submit" data-confirm="Minta {{ $applicant->full_name }} memperbaiki dokumen atau data pendaftarannya?" class="btn-warning mt-3 w-full">Minta Perbaikan</button>
                            </form>
                        @endif

                        @if ($canReject)
                            <form method="POST" action="{{ route('admin.applicants.reject', $applicant) }}" class="border-t border-slate-100 pt-5">
                                @csrf
                                <label for="reject-reason" class="label">Alasan Penolakan <span class="text-red-500">*</span></label>
                                <textarea id="reject-reason" name="reason" rows="3" required maxlength="1000" class="input @error('reason') input-error @enderror" placeholder="Alasan penolakan akan tersimpan dan dapat dilihat pendaftar saat memeriksa status.">{{ old('reason') }}</textarea>
                                @error('reason') <p class="error">{{ $message }}</p> @enderror
                                <button type="submit" data-confirm="Tolak pendaftar {{ $applicant->full_name }}? Jika sebelumnya diterima, kuota akan tersedia kembali." class="btn-danger mt-3 w-full">Tolak Pendaftar</button>
                            </form>
                        @endif

                        @if ($canComplete)
                            <form method="POST" action="{{ route('admin.applicants.complete', $applicant) }}" class="border-t border-slate-100 pt-5">
                                @csrf
                                <label for="complete-note" class="label">Catatan Penyelesaian (opsional)</label>
                                <textarea id="complete-note" name="note" rows="2" maxlength="1000" class="input" placeholder="Catatan penyelesaian magang..."></textarea>
                                <button type="submit" data-confirm="Tandai {{ $applicant->full_name }} sebagai selesai magang?" class="btn mt-3 w-full bg-sky-600 text-white hover:bg-sky-700 focus:ring-sky-500">Tandai Selesai</button>
                            </form>
                        @endif

                        @if (! $canAccept && ! $canReject && ! $canRevision && ! $canComplete)
                            <p class="rounded-lg bg-slate-50 p-3 text-center text-xs text-slate-500">Tidak ada tindakan tersedia untuk status ini.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
