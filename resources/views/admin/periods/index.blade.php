@extends('layouts.admin')

@section('title', 'Periode Magang')
@section('breadcrumb', 'Setting / Periode')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-navy-900">Periode &amp; Kuota Magang</h2>
                <p class="mt-1 text-sm text-slate-500">Kelola jadwal pendaftaran dan kuota setiap periode.</p>
            </div>
            <button type="button" data-period-create class="btn-primary">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                Tambah Periode
            </button>
        </div>

        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Periode</th>
                            <th>Magang</th>
                            <th>Pendaftaran</th>
                            <th>Kuota</th>
                            <th>Diterima</th>
                            <th>Sisa</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($periods as $period)
                            <tr>
                                <td>
                                    <p class="font-semibold text-navy-900">{{ $period->name }}</p>
                                    @if ($period->description)
                                        <p class="mt-0.5 max-w-xs truncate text-xs text-slate-500">{{ $period->description }}</p>
                                    @endif
                                </td>
                                <td class="text-xs">{{ $period->start_date->translatedFormat('d M Y') }}<br>{{ $period->end_date->translatedFormat('d M Y') }}</td>
                                <td class="text-xs">{{ $period->registration_start->translatedFormat('d M Y') }}<br>{{ $period->registration_end->translatedFormat('d M Y') }}</td>
                                <td class="font-semibold text-navy-900">{{ $period->quota }}</td>
                                <td class="text-emerald-700">{{ $period->occupiedCount() }}</td>
                                <td class="font-semibold text-gov-700">{{ $period->availableQuota() }}</td>
                                <td><x-badge :tone="$period->statusTone()">{{ $period->registrationStatus() }}</x-badge></td>
                                <td>
                                    <div class="flex items-center justify-end gap-1">
                                        <button type="button" data-period-edit data-period-id="{{ $period->id }}" data-url="{{ route('admin.periods.update', $period) }}" data-name="{{ $period->name }}" data-description="{{ $period->description }}" data-start-date="{{ $period->start_date->format('Y-m-d') }}" data-end-date="{{ $period->end_date->format('Y-m-d') }}" data-registration-start="{{ $period->registration_start->format('Y-m-d') }}" data-registration-end="{{ $period->registration_end->format('Y-m-d') }}" data-quota="{{ $period->quota }}" data-active="{{ $period->is_active ? 1 : 0 }}" class="flex h-10 w-10 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-gov-700" title="Edit" aria-label="Edit periode {{ $period->name }}">
                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/></svg>
                                        </button>
                                        <form method="POST" action="{{ route('admin.periods.destroy', $period) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" data-confirm="Hapus periode {{ $period->name }}?" class="flex h-10 w-10 items-center justify-center rounded-lg text-slate-500 transition hover:bg-red-50 hover:text-red-600" title="Hapus" aria-label="Hapus">
                                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-10 text-center text-sm text-slate-500">Belum ada periode magang. <button type="button" data-period-create class="font-semibold text-gov-700 hover:text-gov-800">Tambah periode pertama</button></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="period-modal" data-has-errors="{{ $errors->any() ? '1' : '0' }}" data-old-mode="{{ old('form_mode', 'create') }}" data-old-period-id="{{ old('form_period_id') }}" data-update-base="{{ url('/admin/periods') }}" class="fixed inset-0 z-[90] hidden items-center justify-center bg-navy-950/60 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="period-modal-title">
        <div class="no-scrollbar max-h-[90dvh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white shadow-2xl">
            <div class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white px-5 py-4 sm:px-6">
                <h3 id="period-modal-title" class="text-base font-semibold text-navy-900">Tambah Periode Magang</h3>
                <button type="button" data-period-close class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-navy-900" aria-label="Tutup modal">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
                </button>
            </div>

            <form id="period-form" method="POST" action="{{ route('admin.periods.store') }}" data-loading data-store-url="{{ route('admin.periods.store') }}">
                @csrf
                <input type="hidden" id="period-method" name="_method" value="POST">
                <input type="hidden" id="period-form-mode" name="form_mode" value="create">
                <input type="hidden" id="period-form-id" name="form_period_id" value="">
                <div class="px-5 py-5 sm:px-6">
                    @include('admin.periods._form', ['period' => null])
                </div>
                <div class="sticky bottom-0 flex flex-col-reverse gap-3 border-t border-slate-100 bg-white px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
                    <button type="button" data-period-close class="btn-secondary">Batal</button>
                    <button type="submit" data-submit class="btn-primary">Simpan Periode</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const modal = document.getElementById('period-modal');
            const form = document.getElementById('period-form');
            if (!modal || !form) return;

            const title = document.getElementById('period-modal-title');
            const methodField = document.getElementById('period-method');
            const modeField = document.getElementById('period-form-mode');
            const idField = document.getElementById('period-form-id');
            const activeCheckbox = form.querySelector('input[type="checkbox"][name="is_active"]');
            let lastTrigger = null;

            const fields = {
                name: form.querySelector('#name'),
                description: form.querySelector('#description'),
                start_date: form.querySelector('#start_date'),
                end_date: form.querySelector('#end_date'),
                registration_start: form.querySelector('#registration_start'),
                registration_end: form.querySelector('#registration_end'),
                quota: form.querySelector('#quota'),
            };

            const showModal = () => {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.documentElement.style.overflow = 'hidden';
                fields.name?.focus();
            };

            const hideModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.documentElement.style.overflow = '';
                lastTrigger?.focus();
            };

            const openCreate = (trigger) => {
                lastTrigger = trigger;
                form.action = form.dataset.storeUrl;
                methodField.value = 'POST';
                modeField.value = 'create';
                idField.value = '';
                title.textContent = 'Tambah Periode Magang';
                fields.name.value = '';
                fields.description.value = '';
                fields.start_date.value = '';
                fields.end_date.value = '';
                fields.registration_start.value = '';
                fields.registration_end.value = '';
                fields.quota.value = '10';
                if (activeCheckbox) activeCheckbox.checked = true;
                showModal();
            };

            const openEdit = (trigger) => {
                lastTrigger = trigger;
                const data = trigger.dataset;
                form.action = data.url;
                methodField.value = 'PUT';
                modeField.value = 'edit';
                idField.value = data.periodId;
                title.textContent = 'Edit Periode Magang';
                fields.name.value = data.name || '';
                fields.description.value = data.description || '';
                fields.start_date.value = data.startDate || '';
                fields.end_date.value = data.endDate || '';
                fields.registration_start.value = data.registrationStart || '';
                fields.registration_end.value = data.registrationEnd || '';
                fields.quota.value = data.quota || '10';
                if (activeCheckbox) activeCheckbox.checked = data.active === '1';
                showModal();
            };

            document.querySelectorAll('[data-period-create]').forEach((button) => {
                button.addEventListener('click', () => openCreate(button));
            });

            document.querySelectorAll('[data-period-edit]').forEach((button) => {
                button.addEventListener('click', () => openEdit(button));
            });

            modal.querySelectorAll('[data-period-close]').forEach((button) => {
                button.addEventListener('click', hideModal);
            });

            modal.addEventListener('click', (event) => {
                if (event.target === modal) hideModal();
            });

            document.addEventListener('keydown', (event) => {
                if (modal.classList.contains('hidden')) return;

                if (event.key === 'Escape') {
                    hideModal();
                    return;
                }

                if (event.key === 'Tab') {
                    const focusable = Array.from(modal.querySelectorAll(
                        'button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), a[href], [tabindex]:not([tabindex="-1"])'
                    )).filter((element) => element.offsetParent !== null);

                    if (focusable.length === 0) return;

                    const first = focusable[0];
                    const last = focusable[focusable.length - 1];

                    if (event.shiftKey && document.activeElement === first) {
                        event.preventDefault();
                        last.focus();
                    } else if (!event.shiftKey && document.activeElement === last) {
                        event.preventDefault();
                        first.focus();
                    }
                }
            });

            if (modal.dataset.hasErrors === '1') {
                lastTrigger = document.querySelector('[data-period-create]');
                if (modal.dataset.oldMode === 'edit' && modal.dataset.oldPeriodId) {
                    form.action = `${modal.dataset.updateBase}/${modal.dataset.oldPeriodId}`;
                    methodField.value = 'PUT';
                    modeField.value = 'edit';
                    idField.value = modal.dataset.oldPeriodId;
                    title.textContent = 'Edit Periode Magang';
                }
                showModal();
                fields.name?.focus();
            }
        })();
    </script>
@endsection
