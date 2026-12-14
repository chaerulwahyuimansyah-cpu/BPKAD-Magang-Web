@extends('layouts.admin')

@section('title', 'Media & Galeri')
@section('breadcrumb', 'Media')

@section('content')
    <div class="space-y-6">
        <div>
            <h2 class="text-lg font-semibold text-navy-900">Media &amp; Galeri</h2>
            <p class="mt-1 text-sm text-slate-500">Kelola foto hero, foto profil instansi, logo, dan galeri dokumentasi website.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="card overflow-hidden">
                <div class="border-b border-slate-100 px-5 py-3">
                    <h3 class="text-sm font-semibold text-navy-900">Foto Background Hero</h3>
                    <p class="mt-1 text-xs text-slate-500">Tampil sebagai latar penuh halaman utama.</p>
                </div>
                <div class="p-5">
                    @if ($heroImage)
                        <img src="{{ asset('storage/'.$heroImage) }}" alt="Preview foto background hero" width="1200" height="675" class="h-40 w-full rounded-xl object-cover">
                        <p class="mt-3 truncate font-mono text-[11px] text-slate-500">{{ $heroImage }}</p>
                    @else
                        <div class="flex h-40 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-sm text-slate-500">Belum ada foto hero</div>
                    @endif
                    <a href="{{ route('admin.contents.index') }}" class="btn-secondary mt-4 w-full">Kelola di Konten Website</a>
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="border-b border-slate-100 px-5 py-3">
                    <h3 class="text-sm font-semibold text-navy-900">Foto Profil Instansi</h3>
                    <p class="mt-1 text-xs text-slate-500">Tampil pada panel profil di halaman utama bila terisi.</p>
                </div>
                <div class="p-5">
                    @if ($profileImage)
                        <img src="{{ asset('storage/'.$profileImage) }}" alt="Preview foto profil instansi" width="1200" height="675" class="h-40 w-full rounded-xl object-cover">
                        <p class="mt-3 truncate font-mono text-[11px] text-slate-500">{{ $profileImage }}</p>
                    @else
                        <div class="flex h-40 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-sm text-slate-500">Belum ada foto profil</div>
                    @endif
                    <a href="{{ route('admin.contents.index') }}" class="btn-secondary mt-4 w-full">Kelola di Konten Website</a>
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="border-b border-slate-100 px-5 py-3">
                    <h3 class="text-sm font-semibold text-navy-900">Logo Navbar</h3>
                    <p class="mt-1 text-xs text-slate-500">Dipakai pada toolbar semua halaman publik.</p>
                </div>
                <div class="p-5">
                    <div class="flex h-40 items-center justify-center rounded-xl bg-paper p-4 ring-1 ring-inset ring-slate-200">
                        <img src="{{ asset('images/logo-bpkad-tegal.png') }}" alt="Logo BPKAD Kabupaten Tegal" width="738" height="180" class="max-h-24 w-auto">
                    </div>
                    <p class="mt-3 flex items-center justify-between text-xs text-slate-500">
                        <span class="font-mono">images/logo-bpkad-tegal.png</span>
                        <x-badge tone="muted">Terlindungi</x-badge>
                    </p>
                </div>
            </div>
        </div>

        <div class="card card-body">
            <h3 class="text-sm font-semibold text-navy-900">Unggah Gambar Galeri</h3>
            <p class="mt-1 text-xs text-slate-500">Format JPG, PNG, atau WEBP, maksimal 4 MB. Gambar galeri tampil pada halaman Informasi Magang.</p>
            <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" data-loading class="mt-5 grid gap-5 lg:grid-cols-[1fr_320px]">
                @csrf
                <div>
                    <label for="gallery-image" class="label">Pilih Gambar <span class="text-red-500">*</span></label>
                    <input type="file" id="gallery-image" name="image" accept="image/jpeg,image/png,image/webp" required data-file-name="#gallery-image-name"
                           class="block w-full cursor-pointer rounded-lg border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-gov-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-gov-700 hover:file:bg-gov-100 @error('image') input-error @enderror">
                    <p id="gallery-image-name" class="mt-1 text-xs text-slate-500">Belum ada file dipilih</p>
                    @error('image') <p class="error">{{ $message }}</p> @enderror
                    <button type="submit" data-submit class="btn-primary mt-5">Unggah Gambar</button>
                </div>
                <div>
                    <p class="label">Preview</p>
                    <div class="flex h-44 items-center justify-center overflow-hidden rounded-xl border border-dashed border-slate-300 bg-slate-50 text-sm text-slate-500">
                        <img id="gallery-preview" src="" alt="Preview gambar galeri yang dipilih" class="hidden h-full w-full object-cover">
                        <span id="gallery-preview-empty">Belum ada gambar dipilih</span>
                    </div>
                </div>
            </form>
        </div>

        <div class="card card-body">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-navy-900">Galeri Dokumentasi</h3>
                <p class="text-xs text-slate-500">{{ $gallery->count() }} gambar</p>
            </div>
            @if ($gallery->isEmpty())
                <div class="mt-5 rounded-xl border border-dashed border-slate-300 bg-slate-50 p-10 text-center">
                    <p class="text-sm font-semibold text-slate-500">Galeri masih kosong</p>
                    <p class="mt-1 text-xs text-slate-500">Unggah gambar pertama melalui form di atas.</p>
                </div>
            @else
                <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($gallery as $image)
                        <figure class="overflow-hidden rounded-xl border border-slate-200">
                            <img src="{{ $image['url'] }}" alt="Galeri dokumentasi" width="800" height="600" loading="lazy" class="aspect-[4/3] w-full object-cover">
                            <figcaption class="p-3">
                                <p class="truncate font-mono text-[11px] text-slate-500">{{ $image['filename'] }}</p>
                                <p class="mt-1 text-[11px] text-slate-500">{{ number_format($image['size'] / 1024, 1) }} KB &middot; {{ $image['uploaded_at']->translatedFormat('d M Y') }}</p>
                                <form method="POST" action="{{ route('admin.media.destroy', $image['filename']) }}" class="mt-3">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" data-confirm="Hapus gambar galeri {{ $image['filename'] }}?" class="btn-danger btn-sm w-full">Hapus</button>
                                </form>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <script>
        document.getElementById('gallery-image')?.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            const preview = document.getElementById('gallery-preview');
            const empty = document.getElementById('gallery-preview-empty');
            if (!preview || !empty) return;
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
                empty.classList.add('hidden');
            } else {
                preview.classList.add('hidden');
                empty.classList.remove('hidden');
            }
        });
    </script>
@endsection
