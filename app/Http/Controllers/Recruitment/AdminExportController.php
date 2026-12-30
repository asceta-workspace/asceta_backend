<?php

namespace App\Http\Controllers\Recruitment;

use App\Filament\Resources\Recruitments\Actions\DownloadRecruitmentApplications;
use App\Models\RecruitmentApplication;
use Illuminate\Http\Request;

/**
 * Admin-only CSV exports for recruitment applications.
 *
 * Served as a plain authenticated GET (not a Livewire action) so a full
 * export of every applicant is written to a temp file first and sent with a
 * Content-Length, instead of streaming row-by-row through the proxy and
 * timing out halfway.
 */
class AdminExportController
{
    public function downloadAll(Request $request)
    {
        return $this->export($request, null, 'recruitment-applications-all');
    }

    public function downloadRejected(Request $request)
    {
        return $this->export($request, 'rejected', 'recruitment-applications-rejected');
    }

    protected function export(Request $request, ?string $status, string $filenamePrefix)
    {
        // Filament admin only: the panel authenticates against the same user table.
        if (! $request->user()) {
            return redirect('/admin/login');
        }

        abort_unless($request->user()->hasAnyRole(['super_admin', 'admin']), 403);

        $filename = $filenamePrefix . '-' . now()->format('Y-m-d-His') . '.csv';
        $path = tempnam(sys_get_temp_dir(), 'recruit-csv-');

        $handle = fopen($path, 'w');
        fwrite($handle, "\xEF\xBB\xBF");

        $columns = DownloadRecruitmentApplications::columns();
        fputcsv($handle, array_keys($columns), ',', '"', '');

        RecruitmentApplication::query()
            ->when($status, fn ($query) => $query->where('application_status', $status))
            ->latest('created_at')
            ->cursor()
            ->each(function (RecruitmentApplication $record) use ($handle, $columns): void {
                $row = [];
                foreach ($columns as $resolver) {
                    $row[] = $resolver($record);
                }
                fputcsv($handle, $row, ',', '"', '');
            });

        fclose($handle);

        return response()
            ->download($path, $filename, ['Content-Type' => 'text/csv; charset=UTF-8'])
            ->deleteFileAfterSend(true);
    }
}
