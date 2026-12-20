<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PdeApplication extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'application_id',
        'surname',
        'first_name',
        'other_names',
        'sex',
        'date_of_birth',
        'phone_number',
        'email',
        'marital_status',
        'state_of_origin',
        'local_government_area',
        'contact_address',
        'next_of_kin_name',
        'next_of_kin_relationship',
        'next_of_kin_phone',
        'highest_qualification',
        'qualification_other',
        'course_of_study',
        'institution_attended',
        'year_of_graduation',
        'nysc_status',
        'applicant_category',
        'study_mode',
        'study_centre',
        'employer',
        'teaching_subject_area',
        'passport_photo_path',
        'degree_certificate_path',
        'transcript_path',
        'lga_identification_path',
        'application_status',
        'payment_id',
        'paid',
        'paid_at',
        'confirmation_email_sent_at',
        'admin_remarks',
        'reviewed_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'reviewed_at' => 'datetime',
        'paid' => 'boolean',
        'paid_at' => 'datetime',
        'confirmation_email_sent_at' => 'datetime',
    ];

    public function getFullNameAttribute(): string
    {
        return trim(implode(' ', array_filter([
            $this->surname,
            $this->first_name,
            $this->other_names,
        ])));
    }

    public static function statusOptions(): array
    {
        return [
            'submitted' => 'Submitted',
            'pending' => 'Pending',
            'under_review' => 'Under Review',
            'shortlisted' => 'Shortlisted',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
        ];
    }

    public static function statusColor(string $state): string
    {
        return match ($state) {
            'submitted' => 'gray',
            'pending' => 'warning',
            'under_review' => 'info',
            'shortlisted' => 'primary',
            'approved' => 'success',
            'rejected' => 'danger',
            default => 'gray',
        };
    }

    public static function qualificationOptions(): array
    {
        return [
            'hnd' => 'HND',
            'bachelor' => "Bachelor's Degree",
            'master' => "Master's Degree",
            'doctorate' => 'Doctorate',
            'other' => 'Other',
        ];
    }

    public static function applicantCategoryOptions(): array
    {
        return [
            'non_education_graduate' => 'Non-Education Graduate',
            'serving_teacher' => 'Serving Teacher',
            'career_change' => 'Career Change Professional',
            'technical_vocational' => 'Technical / Vocational Teacher',
            'other' => 'Other',
        ];
    }

    public static function studyModeOptions(): array
    {
        return [
            'physical' => 'Physical Classes',
            'online' => 'Online Learning',
            'blended' => 'Blended Learning',
        ];
    }

    /**
     * Generate the next sequential application reference, e.g. PDE/2026/00001.
     */
    public static function nextApplicationId(): string
    {
        $prefix = 'PDE/' . date('Y') . '/';

        $max = static::query()
            ->where('application_id', 'like', $prefix . '%')
            ->pluck('application_id')
            ->map(fn (string $id): int => (int) substr($id, strlen($prefix)))
            ->max() ?? 0;

        return $prefix . str_pad((string) ($max + 1), 5, '0', STR_PAD_LEFT);
    }
}
