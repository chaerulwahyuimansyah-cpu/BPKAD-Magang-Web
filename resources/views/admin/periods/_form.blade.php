@php $period = $period ?? null; @endphp

<div class="space-y-5">
    <div>
        <label for="name" class="label">Nama Periode <span class="text-red-500">*</span></label>
        <input type="text" id="name" name="name" required maxlength="150" value="{{ old('name', $period?->name) }}" class="input @error('name') input-error @enderror" placeholder="Contoh: Magang Periode Januari 2026">
        @error('name') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="label">Deskripsi</label>
        <textarea id="description" name="description" rows="2" maxlength="1000" class="input @error('description') input-error @enderror">{{ old('description', $period?->description) }}</textarea>
        @error('description') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="start_date" class="label">Tanggal Mulai Magang <span class="text-red-500">*</span></label>
            <input type="date" id="start_date" name="start_date" required value="{{ old('start_date', $period?->start_date?->format('Y-m-d')) }}" class="input @error('start_date') input-error @enderror">
            @error('start_date') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="end_date" class="label">Tanggal Selesai Magang <span class="text-red-500">*</span></label>
            <input type="date" id="end_date" name="end_date" required value="{{ old('end_date', $period?->end_date?->format('Y-m-d')) }}" class="input @error('end_date') input-error @enderror">
            @error('end_date') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="registration_start" class="label">Pendaftaran Dibuka <span class="text-red-500">*</span></label>
            <input type="date" id="registration_start" name="registration_start" required value="{{ old('registration_start', $period?->registration_start?->format('Y-m-d')) }}" class="input @error('registration_start') input-error @enderror">
            @error('registration_start') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="registration_end" class="label">Pendaftaran Ditutup <span class="text-red-500">*</span></label>
            <input type="date" id="registration_end" name="registration_end" required value="{{ old('registration_end', $period?->registration_end?->format('Y-m-d')) }}" class="input @error('registration_end') input-error @enderror">
            @error('registration_end') <p class="error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="quota" class="label">Kuota <span class="text-red-500">*</span></label>
            <input type="number" id="quota" name="quota" required min="0" max="100000" value="{{ old('quota', $period?->quota ?? 10) }}" class="input @error('quota') input-error @enderror">
            @error('quota') <p class="error">{{ $message }}</p> @enderror
            @if ($period)
                <p class="help">Peserta diterima saat ini: {{ $period->occupiedCount() }} orang. Kuota tidak boleh lebih kecil dari jumlah tersebut.</p>
            @endif
        </div>
        <div>
            <label class="label">Status Periode</label>
            <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-slate-200 bg-white px-4 py-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $period?->is_active ?? true)) class="h-4 w-4 rounded border-slate-300 text-gov-600 focus:ring-gov-500">
                <span class="text-sm text-slate-700">Aktifkan periode ini</span>
            </label>
            <p class="help">Periode nonaktif tidak dapat dipilih pada formulir pendaftaran.</p>
        </div>
    </div>
</div>
