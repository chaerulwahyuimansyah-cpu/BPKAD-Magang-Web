@extends('layouts.public')

@section('title', 'Pendaftaran Magang')
@section('meta_description', 'Formulir pendaftaran magang BPKAD Kabupaten Tegal.')

@section('content')
    <section class="bg-navy-900">
        <div class="container-page py-12 sm:py-14">
            <p class="eyebrow text-gov-300">Pendaftaran</p>
            <h1 class="mt-2 text-[26px] font-bold leading-[1.2] text-white sm:text-[32px]">Formulir Pendaftaran Magang</h1>
            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-navy-100">
                {{ $contents['registration_intro'] ?? 'Lengkapi formulir berikut dengan data yang benar. Nomor registrasi dibuat otomatis setelah pendaftaran berhasil.' }}
            </p>
        </div>
    </section>

    <section class="container-page py-12">
        <div class="grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <form method="POST" action="{{ route('registration.store') }}" enctype="multipart/form-data" data-loading class="card card-body space-y-6">
                    @csrf
                    <div class="hidden" aria-hidden="true">
                        <label for="website">Website</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    @if ($errors->any())
                        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                            <p class="text-sm font-semibold text-red-700">Periksa kembali data Anda:</p>
                            <ul class="mt-2 list-inside list-disc space-y-1 text-xs text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div>
                        <h2 class="text-[15px] font-semibold text-navy-900">Data Diri</h2>
                        <p class="mt-1 text-xs text-slate-500">Isi sesuai dengan dokumen resmi Anda.</p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="full_name" class="label">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required maxlength="150"
                                   class="input @error('full_name') input-error @enderror" placeholder="Nama lengkap sesuai identitas">
                            @error('full_name') <p class="error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="identity_number" class="label">NIM / NIS <span class="text-red-500">*</span></label>
                            <input type="text" id="identity_number" name="identity_number" value="{{ old('identity_number') }}" required maxlength="50"
                                   class="input @error('identity_number') input-error @enderror" placeholder="Nomor induk mahasiswa/siswa">
                            @error('identity_number') <p class="error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="label">Email <span class="text-red-500">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="150"
                                   class="input @error('email') input-error @enderror" placeholder="nama@email.com">
                            @error('email') <p class="error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="institution" class="label">Asal Perguruan Tinggi / Sekolah <span class="text-red-500">*</span></label>
                            <input type="text" id="institution" name="institution" value="{{ old('institution') }}" required maxlength="150"
                                   class="input @error('institution') input-error @enderror" placeholder="Nama kampus/sekolah">
                            @error('institution') <p class="error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="major" class="label">Jurusan <span class="text-red-500">*</span></label>
                            <input type="text" id="major" name="major" value="{{ old('major') }}" required maxlength="100"
                                   class="input @error('major') input-error @enderror" placeholder="Jurusan/program studi">
                            @error('major') <p class="error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="whatsapp" class="label">Nomor WhatsApp <span class="text-red-500">*</span></label>
                            <input type="tel" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" required maxlength="30"
                                   class="input @error('whatsapp') input-error @enderror" placeholder="08xxxxxxxxxx">
                            @error('whatsapp') <p class="error">{{ $message }}</p> @enderror
                        </div>

                        @php
                            $selectedPeriod = $periods->first(fn ($period) => (int) old('internship_period_id') === $period->id && $period->isRegistrationOpen())
                                ?? $periods->first(fn ($period) => $period->isRegistrationOpen());
                            $periodDateOptions = $periods->map(fn ($period) => [
                                'id' => $period->id,
                                'name' => $period->name,
                                'start' => $period->start_date->format('Y-m-d'),
                                'end' => $period->end_date->format('Y-m-d'),
                                'open' => $period->isRegistrationOpen(),
                                'available' => $period->availableQuota(),
                            ])->values();
                        @endphp
                        <div class="sm:col-span-2">
                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="period_start_date" class="label">Tanggal Mulai Magang <span class="text-red-500">*</span></label>
                                    <input type="date" id="period_start_date" required value="{{ $selectedPeriod?->start_date->format('Y-m-d') }}" class="input @error('internship_period_id') input-error @enderror">
                                </div>
                                <div>
                                    <label for="period_end_date" class="label">Tanggal Selesai Magang <span class="text-red-500">*</span></label>
                                    <input type="date" id="period_end_date" required value="{{ $selectedPeriod?->end_date->format('Y-m-d') }}" class="input @error('internship_period_id') input-error @enderror">
                                </div>
                            </div>
                            <select id="internship_period_id" name="internship_period_id" class="sr-only" aria-hidden="true" tabindex="-1">
                                <option value="">Pilih periode magang</option>
                                @foreach ($periods as $period)
                                    <option value="{{ $period->id }}" @selected($selectedPeriod?->id === $period->id)>{{ $period->name }}</option>
                                @endforeach
                            </select>
                            <p id="period-match-info" class="help" aria-live="polite">@if ($selectedPeriod)Periode terpilih: <strong>{{ $selectedPeriod->name }}</strong> (sisa kuota {{ $selectedPeriod->availableQuota() }}).@else Belum ada periode magang yang sedang dibuka.@endif</p>
                            @error('internship_period_id') <p class="error">{{ $message }}</p> @enderror
                            @if ($periods->isEmpty())
                                <p class="help text-amber-600">Belum ada periode magang yang dapat dipilih saat ini.</p>
                            @endif
                        </div>

                        <div class="sm:col-span-2">
                            <label for="address" class="label">Alamat <span class="text-red-500">*</span></label>
                            <textarea id="address" name="address" rows="2" required maxlength="500"
                                      class="input @error('address') input-error @enderror" placeholder="Alamat lengkap">{{ old('address') }}</textarea>
                            @error('address') <p class="error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="border-t border-slate-100 pt-6">
                        <h2 class="text-[15px] font-semibold text-navy-900">Motivasi &amp; Dokumen</h2>
                    </div>

                    <div>
                        <label for="motivation" class="label">Motivasi Magang <span class="text-red-500">*</span></label>
                        <textarea id="motivation" name="motivation" rows="5" required minlength="30" maxlength="2000"
                                  class="input @error('motivation') input-error @enderror"
                                  placeholder="Jelaskan alasan dan harapan Anda mengikuti magang di BPKAD Kabupaten Tegal (minimal 30 karakter)">{{ old('motivation') }}</textarea>
                        <div class="mt-1 flex items-center justify-between">
                            @error('motivation') <p class="error">{{ $message }}</p> @else <p class="help">Minimal 30 karakter.</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="document" class="label">Surat Pengantar Kampus / Sekolah (PDF) <span class="text-red-500">*</span></label>
                        <input type="file" id="document" name="document" accept="application/pdf,.pdf" required
                               data-file-name="#document-name"
                               class="block w-full cursor-pointer rounded-lg border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-gov-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-gov-700 hover:file:bg-gov-100 @error('document') input-error @enderror">
                        <p id="document-name" class="mt-1 text-xs text-slate-500">Belum ada file dipilih</p>
                        @error('document') <p class="error">{{ $message }}</p> @enderror
                        <p class="help">Format PDF, ukuran maksimal 5 MB.</p>
                    </div>

                    <div class="flex flex-col gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs text-slate-500">Dengan mendaftar, Anda menyatakan data yang diisi benar.</p>
                        <button type="submit" data-submit class="btn-primary sm:min-w-48">
                            Kirim Pendaftaran
                        </button>
                    </div>
                </form>
            </div>

            <aside class="space-y-6">
                <div class="card card-body">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Ketentuan Pendaftaran</h3>
                    <ul class="mt-4 space-y-3 text-xs leading-relaxed text-slate-600">
                        <li class="flex gap-2"><span class="text-gov-600">&bull;</span> Pendaftaran tidak memerlukan akun.</li>
                        <li class="flex gap-2"><span class="text-gov-600">&bull;</span> Satu email hanya dapat mendaftar satu kali per periode.</li>
                        <li class="flex gap-2"><span class="text-gov-600">&bull;</span> Nomor registrasi akan dibuat otomatis.</li>
                        <li class="flex gap-2"><span class="text-gov-600">&bull;</span> Simpan nomor registrasi setelah pendaftaran berhasil.</li>
                        <li class="flex gap-2"><span class="text-gov-600">&bull;</span> Pendaftaran ditolak otomatis jika periode ditutup atau kuota penuh.</li>
                    </ul>
                </div>

                <div class="card card-body">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Ketersediaan Periode</h3>
                    <div class="mt-4 space-y-3">
                        @forelse ($periods as $period)
                            <div class="rounded-lg border border-slate-100 p-3">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-semibold text-navy-900">{{ $period->name }}</p>
                                    <x-badge :tone="$period->statusTone()">{{ $period->registrationStatus() }}</x-badge>
                                </div>
                                <p class="mt-1 text-[11px] text-slate-500">Sisa kuota: {{ $period->availableQuota() }} / {{ $period->quota }}</p>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500">Belum ada periode.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl bg-gradient-to-br from-gov-700 to-navy-900 p-5 text-white">
                    <h3 class="text-sm font-semibold">Butuh bantuan?</h3>
                    <p class="mt-2 text-xs leading-relaxed text-navy-100">Hubungi admin pada jam kerja untuk informasi lebih lanjut.</p>
                    <div class="mt-3 space-y-1 text-xs text-navy-100">
                        <p>{{ $settings['phone'] ?? '(0283) 491001' }}</p>
                        <p>{{ $settings['email'] ?? 'bpkad@tegalkab.go.id' }}</p>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <script>
        (() => {
            const periodOptions = @json($periodDateOptions ?? []);
            const startInput = document.getElementById('period_start_date');
            const endInput = document.getElementById('period_end_date');
            const periodSelect = document.getElementById('internship_period_id');
            const periodInfo = document.getElementById('period-match-info');
            if (!startInput || !endInput || !periodSelect || !periodInfo) return;

            const findPeriod = () => periodOptions.find(
                (option) => option.open && option.start === startInput.value && option.end === endInput.value
            );

            const syncPeriod = () => {
                const matched = findPeriod();
                if (matched) {
                    periodSelect.value = String(matched.id);
                    periodInfo.textContent = `Periode terpilih: ${matched.name} (sisa kuota ${matched.available}).`;
                    periodInfo.classList.remove('text-amber-600');
                } else {
                    periodSelect.value = '';
                    periodInfo.textContent = 'Tanggal tidak cocok dengan periode magang yang sedang dibuka. Periksa kembali tanggal mulai dan selesai.';
                    periodInfo.classList.add('text-amber-600');
                }
                return matched;
            };

            startInput.addEventListener('change', syncPeriod);
            endInput.addEventListener('change', syncPeriod);
            syncPeriod();

            const form = startInput.closest('form');
            form?.addEventListener('submit', (event) => {
                if (syncPeriod()) return;
                event.preventDefault();
                startInput.focus();
                const submitButton = form.querySelector('[data-submit]');
                window.setTimeout(() => {
                    if (submitButton) {
                        submitButton.disabled = false;
                        if (submitButton.dataset.original) {
                            submitButton.innerHTML = submitButton.dataset.original;
                        }
                    }
                }, 0);
            });
        })();
    </script>
@endsection
