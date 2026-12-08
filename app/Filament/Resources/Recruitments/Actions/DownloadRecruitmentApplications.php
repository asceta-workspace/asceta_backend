<?php

namespace App\Filament\Resources\Recruitments\Actions;

use App\Models\RecruitmentApplication;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadRecruitmentApplications
{
    /**
     * Column definitions shared by the single-record and bulk exports.
     *
     * @return array<string, callable(RecruitmentApplication): mixed>
     */
    public static function columns(): array
    {
        return [
            'Application ID' => fn (RecruitmentApplication $r) => $r->application_id,
            'Surname' => fn (RecruitmentApplication $r) => $r->surname,
            'Full Name' => fn (RecruitmentApplication $r) => $r->full_name,
            'Sex' => fn (RecruitmentApplication $r) => $r->sex,
            'Marital Status' => fn (RecruitmentApplication $r) => $r->marital_status,
            'Date of Birth' => fn (RecruitmentApplication $r) => optional($r->date_of_birth)->format('Y-m-d'),
            'Phone Number' => fn (RecruitmentApplication $r) => $r->phone_number,
            'Email' => fn (RecruitmentApplication $r) => $r->email,
            'State of Origin' => fn (RecruitmentApplication $r) => $r->state_of_origin,
            'LGA' => fn (RecruitmentApplication $r) => $r->local_government_area,
            'Home Address' => fn (RecruitmentApplication $r) => $r->permanent_home_address,
            'Next of Kin' => fn (RecruitmentApplication $r) => $r->next_of_kin_name,
            'Next of Kin Relationship' => fn (RecruitmentApplication $r) => $r->next_of_kin_relationship,
            'Next of Kin Phone' => fn (RecruitmentApplication $r) => $r->next_of_kin_phone,
            'Next of Kin Address' => fn (RecruitmentApplication $r) => $r->next_of_kin_address,
            'Staff Category' => fn (RecruitmentApplication $r) => $r->staff_category,
            'Position Applied' => fn (RecruitmentApplication $r) => $r->position_applied,
            'Department / School' => fn (RecruitmentApplication $r) => $r->department_or_school,
            'Employment Type' => fn (RecruitmentApplication $r) => $r->employment_type,
            'Education History' => fn (RecruitmentApplication $r) => self::flatten($r->education_history),
            'Professional Certificates' => fn (RecruitmentApplication $r) => self::flatten($r->professional_certificates),
            'Work Experience' => fn (RecruitmentApplication $r) => self::flatten($r->work_experience),
            'Skills' => fn (RecruitmentApplication $r) => $r->skills,
            'Publications' => fn (RecruitmentApplication $r) => $r->publications,
            'Passport Photo' => fn (RecruitmentApplication $r) => $r->passport_photo_path,
            'CV' => fn (RecruitmentApplication $r) => $r->cv_path,
            'Credentials' => fn (RecruitmentApplication $r) => $r->credentials_path,
            'ID Document' => fn (RecruitmentApplication $r) => $r->id_document_path,
            'Status' => fn (RecruitmentApplication $r) => $r->application_status,
            'Admin Remarks' => fn (RecruitmentApplication $r) => $r->admin_remarks,
            'Reviewed At' => fn (RecruitmentApplication $r) => optional($r->reviewed_at)->format('Y-m-d H:i'),
            'Submitted At' => fn (RecruitmentApplication $r) => optional($r->created_at)->format('Y-m-d H:i'),
        ];
    }

    /**
     * @param  iterable<RecruitmentApplication>  $records
     */
    public static function csv(iterable $records, string $filename): StreamedResponse
    {
        $columns = static::columns();

        return response()->streamDownload(function () use ($records, $columns): void {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM so Excel opens the file with the correct encoding.
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, array_keys($columns), ',', '"', '');

            foreach ($records as $record) {
                $row = [];

                foreach ($columns as $resolver) {
                    $row[] = $resolver($record);
                }

                fputcsv($handle, $row, ',', '"', '');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public static function single(RecruitmentApplication $record): StreamedResponse
    {
        return static::csv(
            [$record],
            'recruitment-application-' . $record->application_id . '.csv'
        );
    }

    /**
     * Turn a JSON column (education, certificates, experience) into a readable cell.
     */
    protected static function flatten(mixed $value): string
    {
        if (blank($value)) {
            return '';
        }

        if (is_string($value)) {
            return $value;
        }

        if (! is_array($value)) {
            return (string) $value;
        }

        $lines = [];

        foreach ($value as $entry) {
            if (is_array($entry)) {
                $parts = array_filter($entry, fn ($part) => filled($part));
                $lines[] = implode(' | ', array_map(
                    fn ($part) => is_array($part) ? json_encode($part) : (string) $part,
                    $parts
                ));

                continue;
            }

            $lines[] = (string) $entry;
        }

        return implode(' ;; ', $lines);
    }
}
