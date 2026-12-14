@extends('layouts.admin')

@section('title', 'Konten Website')
@section('breadcrumb', 'Content')

@section('content')
    <div class="mx-auto max-w-5xl space-y-6">
        <div>
            <h2 class="text-lg font-semibold text-navy-900">Kelola Konten Website</h2>
            <p class="mt-1 text-sm text-slate-500">Ubah judul, deskripsi, profil instansi, persyaratan, dan foto hero halaman utama.</p>
        </div>

        <form method="POST" action="{{ route('admin.contents.update') }}" enctype="multipart/form-data" data-loading class="space-y-6">
            @csrf
            @method('PUT')

            <div class="card card-body space-y-5">
                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Identitas Halaman</h3>
                <div>
                    <label for="site_title" class="label">Judul Website <span class="text-red-500">*</span></label>
                    <input type="text" id="site_title" name="site_title" required maxlength="150" value="{{ old('site_title', $contents['site_title'] ?? '') }}" class="input @error('site_title') input-error @enderror">
                    @error('site_title') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="card card-body space-y-5">
                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Hero Section</h3>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="hero_title" class="label">Judul Hero <span class="text-red-500">*</span></label>
                        <input type="text" id="hero_title" name="hero_title" required maxlength="200" value="{{ old('hero_title', $contents['hero_title'] ?? '') }}" class="input @error('hero_title') input-error @enderror">
                        @error('hero_title') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="hero_subtitle" class="label">Subjudul Hero</label>
                        <input type="text" id="hero_subtitle" name="hero_subtitle" maxlength="200" value="{{ old('hero_subtitle', $contents['hero_subtitle'] ?? '') }}" class="input @error('hero_subtitle') input-error @enderror">
                        @error('hero_subtitle') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="hero_description" class="label">Deskripsi Hero <span class="text-red-500">*</span></label>
                        <textarea id="hero_description" name="hero_description" rows="4" required maxlength="1000" class="input @error('hero_description') input-error @enderror">{{ old('hero_description', $contents['hero_description'] ?? '') }}</textarea>
                        @error('hero_description') <p class="error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="label">Foto Gedung (Hero)</label>
                    <div class="grid gap-4 sm:grid-cols-[200px_1fr] sm:items-center">
                        <div class="overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                            @if (! empty($contents['hero_image']))
                                <img src="{{ asset('storage/'.$contents['hero_image']) }}" alt="Foto hero" class="h-32 w-full object-cover">
                            @else
                                <div class="flex h-32 flex-col items-center justify-center gap-1 text-slate-500">
                                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span class="text-xs">Belum ada foto</span>
                                </div>
                            @endif
                        </div>
                        <div>
                            <input type="file" id="hero_image" name="hero_image" accept="image/*" data-file-name="#hero-image-name"
                                   class="block w-full cursor-pointer rounded-lg border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-gov-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-gov-700 hover:file:bg-gov-100 @error('hero_image') input-error @enderror">
                            <p id="hero-image-name" class="mt-1 text-xs text-slate-500">Belum ada file dipilih</p>
                            @error('hero_image') <p class="error">{{ $message }}</p> @enderror
                            <p class="help">Gunakan foto gedung resmi BPKAD. Format JPG/PNG/WEBP, maksimal 4 MB.</p>
                            @if (! empty($contents['hero_image']))
                                <label class="mt-3 flex cursor-pointer items-center gap-3 text-sm text-slate-600">
                                    <input type="hidden" name="remove_hero_image" value="0">
                                    <input type="checkbox" name="remove_hero_image" value="1" class="h-4 w-4 rounded border-slate-300 text-gov-600 focus:ring-gov-500">
                                    Hapus foto hero saat disimpan
                                </label>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-body space-y-5">
                <h3 class="text-sm font-bold uppercase tracking-wide text-slate-500">Foto Profil Instansi</h3>
                <div>
                    <label class="label">Foto Profil</label>
                    <div class="grid gap-4 sm:grid-cols-[200px_1fr] sm:items-center">
                        <div class="overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                            @if (! empty($contents['profile_image']))
                                <img src="{{ asset('storage/'.$contents['profile_image']) }}" alt="Foto profil instansi" width="800" height="600" class="h-32 w-full object-cover">
                            @else
                                <div class="flex h-32 flex-col items-center justify-center gap-1 text-slate-500">
                                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="1.6"/><path d="m4 17 5-4 3 3 4-3 4 4"/></svg>
                                    <span class="text-xs">Belum ada foto</span>
                                </div>
                            @endif
                        </div>
                        <div>
                            <input type="file" id="profile_image" name="profile_image" accept="image/*" data-file-name="#profile-image-name"
                                   class="block w-full cursor-pointer rounded-lg border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-gov-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-gov-700 hover:file:bg-gov-100 @error('profile_image') input-error @enderror">
                            <p id="profile-image-name" class="mt-1 text-xs text-slate-500">Belum ada file dipilih</p>
                            @error('profile_image') <p class="error">{{ $message }}</p> @enderror
                            <p class="help">Foto kantor atau aktivitas pelayanan instansi. Format JPG/PNG/WEBP, maksimal 4 MB.</p>
                            @if (! empty($contents['profile_image']))
                                <label class="mt-3 flex cursor-pointer items-center gap-3 text-sm text-slate-600">
                                    <input type="hidden" name="remove_profile_image" value="0">
                                    <input type="checkbox" name="remove_profile_image" value="1" class="h-4 w-4 rounded border-slate-300 text-gov-600 focus:ring-gov-500">
                                    Hapus foto profil saat disimpan
                                </label>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-body space-y-5">
                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Profil Instansi</h3>
                <div>
                    <label for="about_title" class="label">Judul Profil <span class="text-red-500">*</span></label>
                    <input type="text" id="about_title" name="about_title" required maxlength="200" value="{{ old('about_title', $contents['about_title'] ?? '') }}" class="input @error('about_title') input-error @enderror">
                    @error('about_title') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="about_description" class="label">Deskripsi Profil <span class="text-red-500">*</span></label>
                    <textarea id="about_description" name="about_description" rows="5" required maxlength="3000" class="input @error('about_description') input-error @enderror">{{ old('about_description', $contents['about_description'] ?? '') }}</textarea>
                    @error('about_description') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="card card-body space-y-5">
                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Persyaratan &amp; Pendaftaran</h3>
                <div>
                    <label for="requirements" class="label">Persyaratan Magang <span class="text-red-500">*</span></label>
                    <textarea id="requirements" name="requirements" rows="8" required maxlength="5000" class="input @error('requirements') input-error @enderror">{{ old('requirements', $contents['requirements'] ?? '') }}</textarea>
                    <p class="help">Satu baris untuk satu poin persyaratan.</p>
                    @error('requirements') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="registration_intro" class="label">Pengantar Halaman Pendaftaran <span class="text-red-500">*</span></label>
                    <textarea id="registration_intro" name="registration_intro" rows="3" required maxlength="1500" class="input @error('registration_intro') input-error @enderror">{{ old('registration_intro', $contents['registration_intro'] ?? '') }}</textarea>
                    @error('registration_intro') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="card card-body space-y-5">
                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">FAQ Halaman Utama</h3>
                <div>
                    <label for="faq_items" class="label">Daftar FAQ</label>
                    <textarea id="faq_items" name="faq_items" rows="8" maxlength="5000" class="input @error('faq_items') input-error @enderror">{{ old('faq_items', $contents['faq_items'] ?? '') }}</textarea>
                    <p class="help">Satu baris untuk satu pertanyaan. Format: Pertanyaan|Jawaban. Baris kosong diabaikan.</p>
                    @error('faq_items') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Batal</a>
                <button type="submit" data-submit class="btn-primary">Simpan Konten</button>
            </div>
        </form>
    </div>
@endsection
