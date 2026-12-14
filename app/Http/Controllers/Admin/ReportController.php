<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\InternshipPeriod;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$query, $periodId, $status, $filters] = $this->reportQuery($request);

        return view('admin.reports.index', [
            'applicants' => $query->paginate(20)->withQueryString(),
            'periods' => InternshipPeriod::query()->orderByDesc('registration_start')->get(),
            'periodId' => $periodId,
            'status' => $status,
            'statuses' => Applicant::STATUSES,
            'summary' => $this->summary($periodId, $status, $filters),
            'institutionRecap' => $this->institutionRecap($periodId, $filters),
            'filters' => $filters,
        ]);
    }

    public function exportExcel(Request $request)
    {
        [$query, $periodId, $status] = $this->reportQuery($request);

        $applicants = $query->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Pendaftar');

        $headers = [
            'No', 'No. Registrasi', 'Nama Lengkap', 'NIM/NIS', 'Asal Instansi',
            'Jurusan', 'Email', 'WhatsApp', 'Periode', 'Status', 'Tanggal Daftar',
        ];

        $sheet->fromArray($headers, null, 'A1');

        $sheet->getStyle('A1:K1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1E3A8A'],
            ],
        ]);

        $row = 2;
        foreach ($applicants as $index => $applicant) {
            $sheet->fromArray([
                $index + 1,
                $applicant->registration_number,
                $applicant->full_name,
                $applicant->identity_number,
                $applicant->institution,
                $applicant->major,
                $applicant->email,
                $applicant->whatsapp,
                $applicant->period?->name,
                $applicant->statusLabel(),
                $applicant->created_at?->format('d/m/Y H:i'),
            ], null, 'A'.$row);
            $row++;
        }

        foreach (range('A', 'K') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->freezePane('A2');

        $path = tempnam(sys_get_temp_dir(), 'laporan-magang-').'.xlsx';
        (new Xlsx($spreadsheet))->save($path);

        $filename = 'laporan-pendaftar-magang-'.now()->format('Ymd-His').'.xlsx';

        return response()->download($path, $filename)->deleteFileAfterSend(true);
    }

    public function exportPdf(Request $request)
    {
        [$query, $periodId, $status] = $this->reportQuery($request);

        $applicants = $query->get();

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $pdf = new Dompdf($options);
        $pdf->setPaper('A4', 'landscape');
        $pdf->loadHtml(view('admin.reports.pdf', [
            'applicants' => $applicants,
            'period' => $periodId ? InternshipPeriod::find($periodId) : null,
            'status' => $status,
            'generatedAt' => now(),
        ])->render());

        $pdf->render();

        $filename = 'laporan-pendaftar-magang-'.now()->format('Ymd-His').'.pdf';

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    public function print(Request $request)
    {
        [$query, $periodId, $status] = $this->reportQuery($request);

        return view('admin.reports.print', [
            'applicants' => $query->get(),
            'period' => $periodId ? InternshipPeriod::find($periodId) : null,
            'status' => $status,
            'generatedAt' => now(),
        ]);
    }

    protected function reportQuery(Request $request, ?string $defaultStatus = null): array
    {
        $periodId = $request->integer('period') ?: null;
        $status = $request->string('status')->toString() ?: $defaultStatus;
        $filters = [
            'search' => $request->string('search')->toString(),
            'institution' => $request->string('institution')->toString(),
            'date_from' => $request->string('date_from')->toString(),
            'date_to' => $request->string('date_to')->toString(),
        ];

        $query = $this->baseQuery($periodId, $filters)
            ->with('period')
            ->status($status)
            ->latest();

        return [$query, $periodId, $status, $filters];
    }

    protected function baseQuery(?int $periodId, array $filters = [])
    {
        return Applicant::query()
            ->period($periodId)
            ->search($filters['search'] ?? null)
            ->when($filters['institution'] ?? null, fn ($query) => $query->where('institution', 'like', '%'.$filters['institution'].'%'))
            ->when($filters['date_from'] ?? null, fn ($query) => $query->whereDate('created_at', '>=', $filters['date_from']))
            ->when($filters['date_to'] ?? null, fn ($query) => $query->whereDate('created_at', '<=', $filters['date_to']));
    }

    protected function summary(?int $periodId, ?string $status, array $filters = []): array
    {
        $base = $this->baseQuery($periodId, $filters);

        return [
            'total' => (clone $base)->count(),
            'pending' => (clone $base)->where('status', Applicant::STATUS_MENUNGGU)->count(),
            'accepted' => (clone $base)->where('status', Applicant::STATUS_DITERIMA)->count(),
            'rejected' => (clone $base)->where('status', Applicant::STATUS_DITOLAK)->count(),
            'completed' => (clone $base)->where('status', Applicant::STATUS_SELESAI)->count(),
            'revision' => (clone $base)->where('status', Applicant::STATUS_PERLU_PERBAIKAN)->count(),
            'filtered' => (clone $base)->status($status)->count(),
        ];
    }

    protected function institutionRecap(?int $periodId, array $filters = [])
    {
        return $this->baseQuery($periodId, $filters)
            ->selectRaw("institution, COUNT(*) as total,
                SUM(CASE WHEN status = 'MENUNGGU' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'DITERIMA' THEN 1 ELSE 0 END) as accepted,
                SUM(CASE WHEN status = 'DITOLAK' THEN 1 ELSE 0 END) as rejected,
                SUM(CASE WHEN status = 'SELESAI' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 'PERLU_PERBAIKAN' THEN 1 ELSE 0 END) as revision")
            ->groupBy('institution')
            ->orderByDesc('total')
            ->get();
    }
}
