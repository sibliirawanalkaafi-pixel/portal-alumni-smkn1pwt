<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApprovalStatus;
use App\Enums\CareerStatus;
use App\Enums\GraduationStatus;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\GraduationRecord;
use App\Models\Major;
use App\Models\PortfolioItem;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminReportController extends Controller
{
    public function index(): View
    {
        $majors = Major::withCount([
            'studentProfiles',
            'portfolioItems',
        ])->orderBy('name')->get();

        $careerStats = [];
        foreach (CareerStatus::cases() as $status) {
            $careerStats[$status->label()] = StudentProfile::where('career_status', $status)->count();
        }

        return view('admin.reports.index', [
            'summary' => [
                'students' => User::where('role', UserRole::Student)->count(),
                'teachers' => User::where('role', UserRole::Teacher)->count(),
                'graduated' => GraduationRecord::where('graduation_status', GraduationStatus::Passed)->count(),
                'works_approved' => PortfolioItem::where('approval_status', ApprovalStatus::Approved)->whereNull('taken_down_at')->count(),
                'works_taken_down' => PortfolioItem::whereNotNull('taken_down_at')->count(),
                'certificates_verified' => Certificate::where('verification_status', VerificationStatus::Verified)->count(),
            ],
            'majors' => $majors,
            'careerStats' => $careerStats,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $type = $request->string('type')->value();
        $filename = match ($type) {
            'kelulusan' => 'laporan-kelulusan-skl.csv',
            'karya' => 'laporan-galeri-karya.csv',
            default => 'laporan-alumni-tracer.csv',
        };

        return response()->streamDownload(function () use ($type): void {
            $handle = fopen('php://output', 'w');
            if (! $handle) {
                return;
            }
            fwrite($handle, "\xEF\xBB\xBF");

            if ($type === 'kelulusan') {
                fputcsv($handle, ['NISN', 'Nama Siswa', 'Jurusan', 'Tahun Lulus', 'Status', 'Nomor SKL', 'Predikat', 'Kode Verifikasi']);
                GraduationRecord::with(['studentProfile.user', 'studentProfile.major'])
                    ->orderByDesc('graduation_year')
                    ->chunk(200, function ($rows) use ($handle): void {
                        foreach ($rows as $row) {
                            $this->writeCsvRow($handle, [
                                $row->studentProfile?->user?->nisn ?? '-',
                                $row->studentProfile?->user?->name ?? '-',
                                $row->studentProfile?->major?->code ?? '-',
                                $row->graduation_year,
                                $row->graduation_status->label(),
                                $row->skl_number ?? '-',
                                $row->predicate ?? '-',
                                $row->verification_code,
                            ]);
                        }
                    });
            } elseif ($type === 'karya') {
                fputcsv($handle, ['Judul Karya', 'Kategori', 'Pembuat', 'Jurusan', 'Status Review', 'Moderasi', 'Dilihat', 'Suka']);
                PortfolioItem::with(['studentProfile.user', 'studentProfile.major'])
                    ->latest()
                    ->chunk(200, function ($rows) use ($handle): void {
                        foreach ($rows as $row) {
                            $this->writeCsvRow($handle, [
                                $row->title,
                                $row->category->label(),
                                $row->studentProfile?->user?->name ?? '-',
                                $row->studentProfile?->major?->code ?? '-',
                                $row->approval_status->label(),
                                $row->isTakenDown() ? 'Take Down: '.$row->taken_down_reason : 'Aktif',
                                $row->views_count,
                                $row->likes_count,
                            ]);
                        }
                    });
            } else {
                fputcsv($handle, ['NISN', 'Nama', 'Jurusan', 'Angkatan', 'Status', 'Status Karir', 'Instansi/Kampus', 'Jabatan/Prodi']);
                StudentProfile::with(['user', 'major'])
                    ->orderByDesc('cohort_year')
                    ->chunk(200, function ($rows) use ($handle): void {
                        foreach ($rows as $row) {
                            $this->writeCsvRow($handle, [
                                $row->user?->nisn ?? '-',
                                $row->user?->name ?? '-',
                                $row->major?->code ?? '-',
                                $row->cohort_year,
                                $row->lifecycle_status->label(),
                                $row->career_status->label(),
                                $row->current_company_or_campus ?? '-',
                                $row->current_role_or_major ?? '-',
                            ]);
                        }
                    });
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Neutralizes spreadsheet formula injection (CWE-1236) before writing a CSV row.
     *
     * @param  resource  $handle
     * @param  array<int, mixed>  $row
     */
    private function writeCsvRow($handle, array $row): void
    {
        $sanitized = array_map(static function (mixed $cell): string {
            $value = (string) ($cell ?? '');
            if ($value !== '-' && ! is_numeric($value) && preg_match('/^[=+\-@\t\r]/', $value) === 1) {
                return "'".$value;
            }

            return $value;
        }, $row);

        fputcsv($handle, $sanitized);
    }
}
