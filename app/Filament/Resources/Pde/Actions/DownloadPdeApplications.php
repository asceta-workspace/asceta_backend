<?php

namespace App\Filament\Resources\Pde\Actions;

use App\Models\PdeApplication;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadPdeApplications
{
    /**
     * Column definitions shared by the single-record and bulk exports.
     *
     * @return array<string, callable(PdeApplication): mixed>
     */
    public static function columns(): array
    {
        return [
            'Application ID' => fn (PdeApplication $r) => $r->application_id,
            'Surname' => fn (PdeApplication $r) => $r->surname,
            'First Name' => fn (PdeApplication $r) => $r->first_name,
            'Other Names' => fn (PdeApplication $r) => $r->other_names,
            'Full Name' => fn (PdeApplication $r) => $r->full_name,
            'Sex' => fn (PdeApplication $r) => $r->sex,
            'Date of Birth' => fn (PdeApplication $r) => optional($r->date_of_birth)->format('Y-m-d'),
            'Marital Status' => fn (PdeApplication $r) => $r->marital_status,
            'Phone Number' => fn (PdeApplication $r) => $r->phone_number,
            'Email' => fn (PdeApplication $r) => $r->email,
            'State of Origin' => fn (PdeApplication $r) => $r->state_of_origin,
            'LGA' => fn (PdeApplication $r) => $r->local_government_area,
            'Contact Address' => fn (PdeApplication $r) => $r->contact_address,
            'Next of Kin' => fn (PdeApplication $r) => $r->next_of_kin_name,
            'Next of Kin Relationship' => fn (PdeApplication $r) => $r->next_of_kin_relationship,
            'Next of Kin Phone' => fn (PdeApplication $r) => $r->next_of_kin_phone,
            'Highest Qualification' => fn (PdeApplication $r) => PdeApplication::qualificationOptions()[$r->highest_qualification] ?? $r->highest_qualification,
            'Other Qualification' => fn (PdeApplication $r) => $r->qualification_other,
            'Course of Study' => fn (PdeApplication $r) => $r->course_of_study,
            'Institution Attended' => fn (PdeApplication $r) => $r->institution_attended,
            'Year of Graduation' => fn (PdeApplication $r) => $r->year_of_graduation,
            'NYSC Status' => fn (PdeApplication $r) => $r->nysc_status,
            'Applicant Category' => fn (PdeApplication $r) => PdeApplication::applicantCategoryOptions()[$r->applicant_category] ?? $r->applicant_category,
            'Study Mode' => fn (PdeApplication $r) => PdeApplication::studyModeOptions()[$r->study_mode] ?? $r->study_mode,
            'Study Centre' => fn (PdeApplication $r) => $r->study_centre,
            'Employer' => fn (PdeApplication $r) => $r->employer,
            'Teaching Subject Area' => fn (PdeApplication $r) => $r->teaching_subject_area,
            'Passport Photo' => fn (PdeApplication $r) => $r->passport_photo_path,
            'Degree Certificate' => fn (PdeApplication $r) => $r->degree_certificate_path,
            'Transcript' => fn (PdeApplication $r) => $r->transcript_path,
            'LGA Identification' => fn (PdeApplication $r) => $r->lga_identification_path,
            'Status' => fn (PdeApplication $r) => $r->application_status,
            'Admin Remarks' => fn (PdeApplication $r) => $r->admin_remarks,
            'Reviewed At' => fn (PdeApplication $r) => optional($r->reviewed_at)->format('Y-m-d H:i'),
            'Submitted At' => fn (PdeApplication $r) => optional($r->created_at)->format('Y-m-d H:i'),
        ];
    }

    /**
     * @param iterable<PdeApplication> $records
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

    public static function single(PdeApplication $record): StreamedResponse
    {
        return static::csv(
            [$record],
            'pde-application-' . str_replace('/', '-', $record->application_id) . '.csv'
        );
    }
}
