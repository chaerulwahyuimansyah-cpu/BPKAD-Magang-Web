@php $applicant = $applicant ?? null; @endphp

<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="internship_period_id" class="label">Periode Magang <span class="text-red-500">*</span></label>
        <select id="internship_period_id" name="internship_period_id" required class="input @error('internship_period_id') input-error @enderror">
            <option value="">Pilih periode</option>
            @foreach ($periods as $period)
                <option value="{{ $period->id }}" @selected((int) old('internship_period_id', $applicant?->internship_period_id) === $period->id)>{{ $period->name }}</option>
            @endforeach
        </select>
        @error('internship_period_id') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="full_name" class="label">Nama Lengkap <span class="text-red-500">*</span></label>
        <input type="text" id="full_name" name="full_name" required maxlength="150" value="{{ old('full_name', $applicant?->full_name) }}" class="input @error('full_name') input-error @enderror">
        @error('full_name') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="identity_number" class="label">NIM / NIS <span class="text-red-500">*</span></label>
        <input type="text" id="identity_number" name="identity_number" required maxlength="50" value="{{ old('identity_number', $applicant?->identity_number) }}" class="input @error('identity_number') input-error @enderror">
        @error('identity_number') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="label">Email <span class="text-red-500">*</span></label>
        <input type="email" id="email" name="email" required maxlength="150" value="{{ old('email', $applicant?->email) }}" class="input @error('email') input-error @enderror">
        @error('email') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="whatsapp" class="label">Nomor WhatsApp <span class="text-red-500">*</span></label>
        <input type="tel" id="whatsapp" name="whatsapp" required maxlength="30" value="{{ old('whatsapp', $applicant?->whatsapp) }}" class="input @error('whatsapp') input-error @enderror">
        @error('whatsapp') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="institution" class="label">Asal Perguruan Tinggi / Sekolah <span class="text-red-500">*</span></label>
        <input type="text" id="institution" name="institution" required maxlength="150" value="{{ old('institution', $applicant?->institution) }}" class="input @error('institution') input-error @enderror">
        @error('institution') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="major" class="label">Jurusan <span class="text-red-500">*</span></label>
        <input type="text" id="major" name="major" required maxlength="100" value="{{ old('major', $applicant?->major) }}" class="input @error('major') input-error @enderror">
        @error('major') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="address" class="label">Alamat <span class="text-red-500">*</span></label>
        <textarea id="address" name="address" rows="2" required maxlength="500" class="input @error('address') input-error @enderror">{{ old('address', $applicant?->address) }}</textarea>
        @error('address') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="motivation" class="label">Motivasi Magang <span class="text-red-500">*</span></label>
        <textarea id="motivation" name="motivation" rows="4" required minlength="10" maxlength="2000" class="input @error('motivation') input-error @enderror">{{ old('motivation', $applicant?->motivation) }}</textarea>
        @error('motivation') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="document" class="label">Surat Pengantar (PDF) {{ $applicant ? '(opsional, unggah untuk mengganti)' : '(opsional)' }}</label>
        @if ($applicant?->document_path)
            <p class="mb-2 text-xs text-slate-500">
                Dokumen saat ini:
                <a href="{{ route('admin.applicants.document', $applicant) }}" class="font-semibold text-gov-700 hover:text-gov-800">unduh dokumen</a>
            </p>
        @endif
        <input type="file" id="document" name="document" accept="application/pdf,.pdf" data-file-name="#document-name"
               class="block w-full cursor-pointer rounded-lg border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-gov-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-gov-700 hover:file:bg-gov-100 @error('document') input-error @enderror">
        <p id="document-name" class="mt-1 text-xs text-slate-500">Belum ada file dipilih</p>
        @error('document') <p class="error">{{ $message }}</p> @enderror
        <p class="help">Format PDF, maksimal 5 MB.</p>
    </div>
</div>
