<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pendaftar Magang</title>
    <style>
        * { font-family: 'DejaVu Sans', sans-serif; }
        body { font-size: 10px; color: #1f2937; margin: 24px; }
        .header { border-bottom: 2px solid #1e3a8a; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { font-size: 16px; margin: 0 0 4px; color: #0f1f3d; }
        .header p { margin: 0; font-size: 10px; color: #4b5563; }
        .meta { margin: 10px 0 16px; font-size: 9px; color: #4b5563; }
        .meta span { margin-right: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 5px 6px; text-align: left; vertical-align: top; }
        th { background: #1e3a8a; color: #ffffff; font-size: 9px; }
        tr:nth-child(even) td { background: #f8fafc; }
        .center { text-align: center; }
        .footer { margin-top: 18px; font-size: 8px; color: #6b7280; }
        .summary { margin: 0 0 12px; }
        .summary table { width: auto; }
        .summary td { border: 0; padding: 2px 14px 2px 0; background: transparent !important; font-size: 9px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Pendaftar Magang</h1>
        <p>Badan Pengelola Keuangan dan Aset Daerah Kabupaten Tegal</p>
        <p>Jl. Ahmad Yani, Slawi, Kabupaten Tegal, Jawa Tengah</p>
    </div>

    <div class="meta">
        <span>Periode: {{ $period?->name ?? 'Semua Periode' }}</span>
        <span>Status: {{ $status ? ucfirst(strtolower($status)) : 'Semua Status' }}</span>
        <span>Dicetak: {{ $generatedAt->translatedFormat('d F Y H:i') }}</span>
        <span>Total: {{ $applicants->count() }} pendaftar</span>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 24px;">No</th>
                <th>No. Registrasi</th>
                <th>Nama Lengkap</th>
                <th>NIM/NIS</th>
                <th>Asal Instansi</th>
                <th>Jurusan</th>
                <th>Periode</th>
                <th>Status</th>
                <th>Tgl Daftar</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($applicants as $index => $applicant)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $applicant->registration_number }}</td>
                    <td>{{ $applicant->full_name }}</td>
                    <td>{{ $applicant->identity_number }}</td>
                    <td>{{ $applicant->institution }}</td>
                    <td>{{ $applicant->major }}</td>
                    <td>{{ $applicant->period?->name ?? '-' }}</td>
                    <td>{{ $applicant->statusLabel() }}</td>
                    <td>{{ $applicant->created_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="center">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dihasilkan otomatis oleh Sistem Informasi Pendaftaran Magang BPKAD Kabupaten Tegal.
    </div>
</body>
</html>
