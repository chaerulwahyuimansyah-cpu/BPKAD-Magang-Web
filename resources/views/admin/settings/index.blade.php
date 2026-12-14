@extends('layouts.admin')

@section('title', 'Pengaturan')
@section('breadcrumb', 'Setting')

@section('content')
    <div class="mx-auto max-w-5xl space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-navy-900">Pengaturan Sistem</h2>
                <p class="mt-1 text-sm text-slate-500">Kelola identitas instansi, akun administrator, dan periode magang.</p>
            </div>
            <a href="{{ route('admin.periods.create') }}" class="btn-primary">Tambah Periode</a>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <div class="card">
                <div class="border-b border-slate-100 px-5 py-3">
                    <h3 class="text-sm font-semibold text-navy-900">Identitas Instansi</h3>
                    <p class="mt-1 text-xs text-slate-500">Ditampilkan pada website publik dan footer.</p>
                </div>
                <form method="POST" action="{{ route('admin.settings.institution') }}" data-loading class="card-body space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="institution_name" class="label">Nama Instansi <span class="text-red-500">*</span></label>
                        <input type="text" id="institution_name" name="institution_name" required maxlength="150" value="{{ old('institution_name', $settings['institution_name'] ?? '') }}" class="input">
                    </div>
                    <div>
                        <label for="institution_short" class="label">Nama Singkat <span class="text-red-500">*</span></label>
                        <input type="text" id="institution_short" name="institution_short" required maxlength="50" value="{{ old('institution_short', $settings['institution_short'] ?? '') }}" class="input">
                    </div>
                    <div>
                        <label for="address" class="label">Alamat <span class="text-red-500">*</span></label>
                        <textarea id="address" name="address" rows="2" required maxlength="500" class="input">{{ old('address', $settings['address'] ?? '') }}</textarea>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="phone" class="label">Telepon <span class="text-red-500">*</span></label>
                            <input type="text" id="phone" name="phone" required maxlength="50" value="{{ old('phone', $settings['phone'] ?? '') }}" class="input">
                        </div>
                        <div>
                            <label for="email" class="label">Email <span class="text-red-500">*</span></label>
                            <input type="email" id="email" name="email" required maxlength="150" value="{{ old('email', $settings['email'] ?? '') }}" class="input">
                        </div>
                        <div>
                            <label for="website" class="label">Website</label>
                            <input type="text" id="website" name="website" maxlength="150" value="{{ old('website', $settings['website'] ?? '') }}" class="input">
                        </div>
                        <div>
                            <label for="office_hours" class="label">Jam Layanan</label>
                            <input type="text" id="office_hours" name="office_hours" maxlength="150" value="{{ old('office_hours', $settings['office_hours'] ?? '') }}" class="input">
                        </div>
                        <div>
                            <label for="internship_hours" class="label">Jam Magang</label>
                            <input type="text" id="internship_hours" name="internship_hours" maxlength="150" value="{{ old('internship_hours', $settings['internship_hours'] ?? 'Senin - Jumat, 07.30 - 14.30 WIB') }}" class="input">
                        </div>
                        <div>
                            <label for="internship_contact" class="label">WhatsApp Pengelola Magang</label>
                            <input type="text" id="internship_contact" name="internship_contact" maxlength="50" value="{{ old('internship_contact', $settings['internship_contact'] ?? '085293509866') }}" class="input">
                            @error('internship_contact') <p class="error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label for="footer_text" class="label">Teks Footer</label>
                        <input type="text" id="footer_text" name="footer_text" maxlength="300" value="{{ old('footer_text', $settings['footer_text'] ?? '') }}" class="input">
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" data-submit class="btn-primary">Simpan Identitas</button>
                    </div>
                </form>
            </div>

            <div id="akun" class="card self-start">
                <div class="border-b border-slate-100 px-5 py-3">
                    <h3 class="text-sm font-semibold text-navy-900">Akun Administrator</h3>
                    <p class="mt-1 text-xs text-slate-500">Ubah email dan password akun admin.</p>
                </div>
                <form method="POST" action="{{ route('admin.settings.account') }}" data-loading class="card-body space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="admin_name" class="label">Nama <span class="text-red-500">*</span></label>
                        <input type="text" id="admin_name" name="name" required maxlength="100" value="{{ old('name', $admin->name) }}" class="input">
                        @error('name') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="admin_email" class="label">Email <span class="text-red-500">*</span></label>
                        <input type="email" id="admin_email" name="email" required maxlength="150" value="{{ old('email', $admin->email) }}" class="input">
                        @error('email') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-semibold text-slate-600">Ubah Password</p>
                        <p class="mt-1 text-[11px] text-slate-500">Kosongkan jika tidak ingin mengganti password.</p>
                        <div class="mt-3 space-y-3">
                            <div>
                                <label for="current_password" class="label">Password Saat Ini</label>
                                <input type="password" id="current_password" name="current_password" class="input">
                                @error('current_password') <p class="error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="password" class="label">Password Baru</label>
                                <input type="password" id="password" name="password" class="input">
                                @error('password') <p class="error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="password_confirmation" class="label">Konfirmasi Password Baru</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="input">
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" data-submit class="btn-primary">Simpan Akun</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
