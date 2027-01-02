<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecruitmentApplication extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'application_id',
        'surname',
        'full_name',
        'sex',
        'marital_status',
        'date_of_birth',
        'phone_number',
        'email',
        'state_of_origin',
        'local_government_area',
        'permanent_home_address',
        'next_of_kin_name',
        'next_of_kin_relationship',
        'next_of_kin_phone',
        'next_of_kin_address',
        'staff_category',
        'position_applied',
        'position_id',
        'salary_scale',
        'department_or_school',
        'employment_type',
        'nysc_status',
        'nysc_certificate_no',
        'education_history',
        'professional_certificates',
        'work_experience',
        'skills',
        'publications',
        'passport_photo_path',
        'cv_path',
        'credentials_path',
        'id_document_path',
        'application_status',
        'confirmation_email_sent_at',
        'cbt_invitation_sent_at',
        'admin_remarks',
        'reviewed_at',
    ];

    /**
     * Every status an application can be moved through, in workflow order.
     *
     * @return array<string, string>
     */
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

    protected $casts = [
        'date_of_birth' => 'date',
        'education_history' => 'array',
        'professional_certificates' => 'array',
        'work_experience' => 'array',
        'reviewed_at' => 'datetime',
        'confirmation_email_sent_at' => 'datetime',
        'cbt_invitation_sent_at' => 'datetime',
    ];
}
