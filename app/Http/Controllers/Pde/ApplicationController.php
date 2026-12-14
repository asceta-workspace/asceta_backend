<?php

namespace App\Http\Controllers\Pde;

use App\Http\Controllers\Controller;
use App\Mail\ApplicationReceivedEmail;
use App\Models\PdeApplication;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ApplicationController extends Controller
{
    /**
     * Whether the PDE portal is accepting applications.
     * GET /api/pde/status
     */
    public function status()
    {
        return response()->json([
            'open' => Setting::boolean('pde_open', true),
            'message' => Setting::get(
                'pde_closed_message',
                'Applications for the Professional Diploma in Education programme are currently closed. Please check back later.'
            ),
            'deadline' => Setting::get('pde_deadline', 'First week of November 2026'),
        ]);
    }

    /**
     * Submit a PDE application from the public portal.
     * POST /api/pde/apply
     */
    public function submit(Request $request)
    {
        if (! Setting::boolean('pde_open', true)) {
            return response()->json([
                'error' => 'Applications closed',
                'message' => Setting::get(
                    'pde_closed_message',
                    'Applications for the Professional Diploma in Education programme are currently closed.'
                ),
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'surname' => 'required|string|max:100',
            'first_name' => 'required|string|max:100',
            'other_names' => 'nullable|string|max:100',
            'sex' => 'required|in:male,female',
            'date_of_birth' => 'required|date|before:today',
            'phone_number' => 'required|string|max:20',
            'email' => 'required|email|max:100|unique:pde_applications,email',
            'marital_status' => 'nullable|string|max:20',
            'state_of_origin' => 'required|string|max:100',
            'local_government_area' => 'required|string|max:100',
            'contact_address' => 'required|string',
            'next_of_kin_name' => 'nullable|string|max:100',
            'next_of_kin_relationship' => 'nullable|string|max:50',
            'next_of_kin_phone' => 'nullable|string|max:20',
            'highest_qualification' => 'required|in:hnd,bachelor,master,doctorate,other',
            'qualification_other' => 'nullable|string|max:150',
            'course_of_study' => 'required|string|max:150',
            'institution_attended' => 'required|string|max:200',
            'year_of_graduation' => 'required|string|max:10',
            'nysc_status' => 'nullable|string|max:30',
            'applicant_category' => 'required|in:non_education_graduate,serving_teacher,career_change,technical_vocational,other',
            'study_mode' => 'required|in:physical,online,blended',
            'study_centre' => 'nullable|string|max:150',
            'employer' => 'nullable|string|max:200',
            'teaching_subject_area' => 'nullable|string|max:150',
            'passport_photo' => 'nullable|image|max:2048',
            'degree_certificate' => 'nullable|mimes:pdf,jpg,jpeg,png|max:10240',
            'transcript' => 'nullable|mimes:pdf,jpg,jpeg,png|max:10240',
            'lga_identification' => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($validator->fails()) {
            if ($this->hasDuplicateEmailError($validator)) {
                return response()->json([
                    'error' => 'Duplicate email',
                    'message' => 'An application with this email already exists.',
                ], 409);
            }

            return response()->json([
                'error' => 'Missing required fields',
                'message' => 'Please check the form and try again.',
                'errors' => $validator->errors(),
            ], 400);
        }

        $data = $validator->validated();

        $data['application_id'] = PdeApplication::nextApplicationId();
        $data['application_status'] = 'submitted';

        $uploads = [
            'passport_photo' => ['passport_photo_path', 'pde/passports'],
            'degree_certificate' => ['degree_certificate_path', 'pde/certificates'],
            'transcript' => ['transcript_path', 'pde/transcripts'],
            'lga_identification' => ['lga_identification_path', 'pde/ids'],
        ];

        foreach ($uploads as $field => [$column, $directory]) {
            if ($request->hasFile($field)) {
                $data[$column] = $request->file($field)->store($directory, 'public');
            }

            unset($data[$field]);
        }

        $application = PdeApplication::create($data);

        try {
            Mail::to($application->email)->send(new ApplicationReceivedEmail(
                fullName: $application->full_name,
                applicationId: $application->application_id,
            ));
            $application->forceFill(['confirmation_email_sent_at' => now()])->saveQuietly();
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->json([
            'message' => 'Application submitted successfully',
            'referenceId' => $application->application_id,
            'application' => [
                'id' => $application->id,
                'application_id' => $application->application_id,
                'full_name' => $application->full_name,
                'email' => $application->email,
                'application_status' => $application->application_status,
                'submitted_at' => $application->created_at,
            ],
        ], 201);
    }

    /**
     * Look up an application by email.
     * GET /api/pde/application/search/{email}
     */
    public function searchByEmail(string $email)
    {
        $application = PdeApplication::where('email', $email)->first();

        if (! $application) {
            return response()->json([
                'error' => 'Application not found',
                'message' => 'No application found with this email address.',
            ], 404);
        }

        return response()->json($this->present($application));
    }

    /**
     * Look up an application by its reference.
     * GET /api/pde/application/{id}
     */
    public function show(string $id)
    {
        $application = PdeApplication::where('application_id', $id)
            ->orWhere('id', $id)
            ->first();

        if (! $application) {
            return response()->json([
                'error' => 'Application not found',
                'message' => 'No application found with this reference.',
            ], 404);
        }

        return response()->json($this->present($application));
    }

    /**
     * Update an application's review status.
     * PATCH /api/pde/application/{id}/status
     */
    public function updateStatus(Request $request, string $id)
    {
        $status = $request->input('status');
        $allowed = array_keys(PdeApplication::statusOptions());

        if (! $status || ! in_array($status, $allowed, true)) {
            return response()->json([
                'error' => 'Invalid status',
                'message' => 'Status must be one of: ' . implode(', ', $allowed),
            ], 400);
        }

        $application = PdeApplication::where('application_id', $id)
            ->orWhere('id', $id)
            ->first();

        if (! $application) {
            return response()->json([
                'error' => 'Application not found',
                'message' => 'No application found with this reference.',
            ], 404);
        }

        $application->application_status = $status;
        $application->admin_remarks = $request->input('admin_remarks', $application->admin_remarks);
        $application->reviewed_at = now();
        $application->save();

        return response()->json([
            'message' => 'Application status updated successfully',
            'application' => $this->present($application),
        ]);
    }

    private function present(PdeApplication $application): array
    {
        return [
            'id' => $application->id,
            'application_id' => $application->application_id,
            'full_name' => $application->full_name,
            'email' => $application->email,
            'phone_number' => $application->phone_number,
            'highest_qualification' => $application->highest_qualification,
            'course_of_study' => $application->course_of_study,
            'institution_attended' => $application->institution_attended,
            'applicant_category' => $application->applicant_category,
            'study_mode' => $application->study_mode,
            'application_status' => $application->application_status,
            'admin_remarks' => $application->admin_remarks,
            'reviewed_at' => $application->reviewed_at,
            'submitted_at' => $application->created_at,
            'documents' => [
                'passport_photo' => $application->passport_photo_path
                    ? Storage::disk('public')->url($application->passport_photo_path)
                    : null,
                'degree_certificate' => $application->degree_certificate_path
                    ? Storage::disk('public')->url($application->degree_certificate_path)
                    : null,
                'transcript' => $application->transcript_path
                    ? Storage::disk('public')->url($application->transcript_path)
                    : null,
                'lga_identification' => $application->lga_identification_path
                    ? Storage::disk('public')->url($application->lga_identification_path)
                    : null,
            ],
        ];
    }

    private function hasDuplicateEmailError(\Illuminate\Contracts\Validation\Validator $validator): bool
    {
        foreach ($validator->errors()->get('email') as $message) {
            if (str_contains(strtolower($message), 'already been taken')) {
                return true;
            }
        }

        return false;
    }
}
