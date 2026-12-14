<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin &middot; BPKAD Kabupaten Tegal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100">
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="relative hidden overflow-hidden bg-navy-900 lg:flex lg:flex-col lg:justify-between lg:p-12">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(37,99,235,0.4),transparent_55%)]"></div>
            <div class="absolute -left-20 bottom-10 h-72 w-72 rounded-full bg-gov-600/20 blur-3xl"></div>

            <div class="relative">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 text-white">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M4 21V9l8-5 8 5v12M9 21v-6h6v6"/></svg>
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-white">BPKAD Kabupaten Tegal</p>
                        <p class="text-xs text-navy-200">Sistem Informasi Pendaftaran Magang</p>
                    </div>
                </div>
            </div>

            <div class="relative max-w-md">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-gov-300">Admin Panel</p>
                <h1 class="mt-3 text-[28px] font-bold leading-[1.2] text-white">Kelola pendaftaran magang secara profesional.</h1>
                <p class="mt-4 text-sm leading-relaxed text-navy-100">
                    Verifikasi dokumen, kelola kuota, dan pantau seluruh pendaftar dalam satu dashboard terintegrasi.
                </p>
                <ul class="mt-6 space-y-3 text-sm text-navy-100">
                    <li class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span> Verifikasi berkas pendaftar</li>
                    <li class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span> Pengelolaan kuota otomatis</li>
                    <li class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span> Laporan dan export data</li>
                </ul>
            </div>

            <p class="relative text-xs text-navy-300">&copy; {{ now()->year }} BPKAD Kabupaten Tegal</p>
        </div>

        <div class="flex items-center justify-center p-6 sm:p-10">
            <div class="w-full max-w-md">
                <div class="mb-8 text-center lg:text-left">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gov-700 text-white shadow-lg lg:mx-0">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <h2 class="mt-5 text-xl font-semibold text-navy-900">Masuk ke Dashboard</h2>
                    <p class="mt-1 text-sm text-slate-500">Gunakan akun administrator yang telah terdaftar.</p>
                </div>

                @include('partials.flash')

                <form method="POST" action="{{ route('admin.login.attempt') }}" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    @csrf

                    <div>
                        <label for="email" class="label">Email Admin</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                               class="input @error('email') input-error @enderror" placeholder="admin@bpkad.go.id">
                        @error('email') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <label for="password" class="label">Password</label>
                            <button type="button" data-password-toggle="#password" class="mb-1.5 text-xs font-semibold text-gov-700 hover:text-gov-800">Tampilkan</button>
                        </div>
                        <input type="password" id="password" name="password" required
                               class="input @error('password') input-error @enderror" placeholder="Masukkan password">
                        @error('password') <p class="error">{{ $message }}</p> @enderror
                    </div>

                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-gov-600 focus:ring-gov-500">
                        Ingat saya
                    </label>

                    <button type="submit" class="btn-primary w-full">Masuk Dashboard</button>

                    @if (app()->environment('local'))
                        <div class="rounded-lg bg-slate-50 p-3 text-center text-xs text-slate-500">
                            <p class="font-semibold text-slate-600">Akun demo</p>
                            <p class="mt-1">admin@bpkad.go.id / password</p>
                        </div>
                    @endif
                </form>

                <p class="mt-6 text-center text-xs text-slate-400">
                    <a href="{{ route('home') }}" class="font-semibold text-gov-700 hover:text-gov-800">&larr; Kembali ke website</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
