<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Laporan Pendaftar Magang</title>
    @php
        $institution = \App\Models\WebsiteSetting::get('institution_name', 'Badan Pengelola Keuangan dan Aset Daerah Kabupaten Tegal');
        $address = \App\Models\WebsiteSetting::get('address', 'Jl. Ahmad Yani, Slawi, Kabupaten Tegal');
    @endphp
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; color: #111827; margin: 0; background: #f1f5f9; }
        .toolbar { position: sticky; top: 0; display: flex; justify-content: flex-end; gap: 8px; padding: 12px 24px; background: #0f1f3d; }
        .toolbar button { border: 0; border-radius: 6px; padding: 8px 16px; font-size: 13px; font-weight: 700; cursor: pointer; }
        .btn-print { background: #2563eb; color: #fff; }
        .btn-close { background: #e2e8f0; color: #0f1f3d; }
        .sheet { max-width: 1000px; margin: 24px auto; background: #fff; padding: 40px; box-shadow: 0 4px 20px rgba(15, 31, 61, 0.12); }
        .header { text-align: center; border-bottom: 3px double #0f1f3d; padding-bottom: 14px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; letter-spacing: 0.5px; }
        .header h2 { margin: 4px 0 0; font-size: 15px; font-weight: 600; }
        .header p { margin: 4px 0 0; font-size: 12px; color: #4b5563; }
        .title { margin: 24px 0 4px; text-align: center; font-size: 14px; font-weight: 700; text-decoration: underline; }
        .meta { text-align: center; font-size: 11px; color: #4b5563; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        th, td { border: 1px solid #94a3b8; padding: 6px 7px; text-align: left; }
        th { background: #e2e8f0; font-size: 11px; }
        .center { text-align: center; }
        .signature { margin-top: 40px; display: flex; justify-content: flex-end; }
        .signature div { text-align: center; font-size: 12px; }
        .signature .name { margin-top: 64px; font-weight: 700; text-decoration: underline; }
        .footer { margin-top: 20px; font-size: 10px; color: #6b7280; }
        @media print {
            body { background: #fff; }
            .toolbar { display: none !important; }
            .sheet { margin: 0; padding: 0; box-shadow: none; max-width: none; }
            @page { size: A4 landscape; margin: 14mm; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button type="button" class="btn-print" onclick="window.print()">Cetak Sekarang</button>
        <button type="button" class="btn-close" onclick="window.close()">Tutup</button>
    </div>

    <div class="sheet">
        <div class="header">
            <h1>{{ $institution }}</h1>
            <h2>Laporan Pendaftar Magang</h2>
            <p>{{ $address }}</p>
        </div>

        <p class="title">DAFTAR PESERTA MAGANG DITERIMA</p>
        <p class="meta">
            Periode: {{ $period?->name ?? 'Semua Periode' }} &nbsp;|&nbsp;
            Status: {{ $status ? ucfirst(strtolower($status)) : 'Semua Status' }} &nbsp;|&nbsp;
            Dicetak: {{ $generatedAt->translatedFormat('d F Y H:i') }}
        </p>

        <table>
            <thead>
                <tr>
                    <th style="width: 30px;" class="center">No</th>
                    <th>No. Registrasi</th>
                    <th>Nama Lengkap</th>
                    <th>NIM/NIS</th>
                    <th>Asal Instansi</th>
                    <th>Jurusan</th>
                    <th>Periode</th>
                    <th>Status</th>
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
                    </tr>
                @empty
                    <tr><td colspan="8" class="center">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="signature">
            <div>
                <p>Slawi, {{ $generatedAt->translatedFormat('d F Y') }}</p>
                <p>Kepala BPKAD Kabupaten Tegal</p>
                <p class="name">(...................................)</p>
            </div>
        </div>

        <p class="footer">Dokumen dihasilkan otomatis oleh Sistem Informasi Pendaftaran Magang BPKAD Kabupaten Tegal.</p>
    </div>
</body>
</html>
