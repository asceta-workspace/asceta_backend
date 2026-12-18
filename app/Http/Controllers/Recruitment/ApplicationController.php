<?php

namespace App\Http\Controllers\Recruitment;

use App\Http\Controllers\Controller;
use App\Mail\ApplicationReceivedEmail;
use App\Mail\RecruitmentApplicationReceivedEmail;
use App\Models\RecruitmentApplication;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ApplicationController extends Controller
{
    /**
     * Submit recruitment application
     * POST /api/recruitment/application/submit
     */
    public function submitApplication(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'surname' => 'required|string|max:100',
            'full_name' => 'required|string|max:100',
            'sex' => 'required|in:male,female',
            'marital_status' => 'required|in:single,married,divorced,widowed',
            'date_of_birth' => 'required|date',
            'phone_number' => 'required|string|max:20',
            'email' => 'required|email|max:100|unique:recruitment_applications,email',
            'state_of_origin' => 'required|string|max:100',
            'local_government_area' => 'required|string|max:100',
            'permanent_home_address' => 'required|string',
            'next_of_kin_name' => 'required|string|max:100',
            'next_of_kin_relationship' => 'required|string|max:50',
            'next_of_kin_phone' => 'required|string|max:20',
            'next_of_kin_address' => 'required|string',
            'staff_category' => 'required|in:academic,non_academic,ad_hoc',
            'position_applied' => 'required|string|max:150',
            'department_or_school' => 'nullable|string|max:150',
            'employment_type' => 'nullable|in:full_time,part_time,contract',
            'education_history' => 'nullable|array',
            'professional_certificates' => 'nullable|array',
            'work_experience' => 'nullable|array',
            'skills' => 'nullable|string',
            'publications' => 'nullable|string',
            'passport_photo' => 'nullable|image|max:2048',
            'cv' => 'nullable|mimes:pdf,doc,docx|max:5120',
            'credentials' => 'nullable|mimes:pdf,jpg,jpeg,png|max:10240',
            'id_document' => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($validator->fails()) {
            // Only a genuine uniqueness clash is a 409; a missing email is a 400.
            if ($this->hasDuplicateEmailError($validator)) {
                return response()->json([
                    'error' => 'Duplicate email',
                    'message' => 'An application with this email already exists.',
                ], 409);
            }

            return response()->json([
                'error' => 'Missing required fields',
                'message' => 'Please fill in all required fields.',
                'errors' => $validator->errors(),
            ], 400);
        }

        try {
            $data = $validator->validated();

            // Strip file inputs from mass-assignable data; store uploads below.
            unset($data['passport_photo'], $data['cv'], $data['credentials'], $data['id_document']);

            // Store uploads in their own folders
            $folders = [
                'passport_photo_path' => 'recruitment/passports',
                'cv_path' => 'recruitment/cvs',
                'credentials_path' => 'recruitment/credentials',
                'id_document_path' => 'recruitment/ids',
            ];
            if ($request->hasFile('passport_photo')) {
                $data['passport_photo_path'] = $request->file('passport_photo')->store($folders['passport_photo_path'], 'public');
            }
            if ($request->hasFile('cv')) {
                $data['cv_path'] = $request->file('cv')->store($folders['cv_path'], 'public');
            }
            if ($request->hasFile('credentials')) {
                $data['credentials_path'] = $request->file('credentials')->store($folders['credentials_path'], 'public');
            }
            if ($request->hasFile('id_document')) {
                $data['id_document_path'] = $request->file('id_document')->store($folders['id_document_path'], 'public');
            }

            $application = $this->createWithUniqueApplicationId($data, $data['staff_category']);

            return response()->json([
                'message' => 'Application submitted successfully',
                'application' => $application,
            ], 201);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'error' => 'Internal server error',
                'message' => 'An error occurred while submitting the application.',
            ], 500);
        }
    }

    /**
     * Whether the public recruitment portal is currently accepting applications.
     * GET /api/recruitment/status
     */
    public function status()
    {
        $open = Setting::boolean('recruitment_open', true);

        return response()->json([
            'open' => $open,
            'message' => $open
                ? null
                : (Setting::get('recruitment_closed_message') ?: 'Recruitment is currently closed.'),
        ]);
    }

    /**
     * Submit an application from the public recruitment portal.
     * POST /api/recruitment/apply
     *
     * The public form (asceta_frontend) uses its own field names and collects
     * a richer set of data than the admin form, so its payload is mapped onto
     * the recruitment_applications schema here.
     */
    public function submitPublicApplication(Request $request)
    {
        if (! Setting::boolean('recruitment_open', true)) {
            return response()->json([
                'error' => 'Recruitment closed',
                'message' => Setting::get('recruitment_closed_message') ?: 'Recruitment is currently closed.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'surname' => 'required|string|max:100',
            'firstName' => 'required|string|max:100',
            'otherNames' => 'nullable|string|max:100',
            'gender' => 'required|string|in:Male,Female,male,female',
            'maritalStatus' => 'nullable|string|in:Single,Married,Other,single,married,other',
            'dateOfBirth' => 'required|date',
            'phoneNumber' => 'required|string|max:20',
            'email' => 'required|email|max:100|unique:recruitment_applications,email',
            'stateOfOrigin' => 'required|string|max:100',
            'lga' => 'required|string|max:100',
            'residentialAddress' => 'required|string',
            'positionId' => 'nullable|string|max:100',
            'positionTitle' => 'required|string|max:150',
            'salaryScale' => 'nullable|string|max:50',
            'cadre' => 'nullable|string|max:50',
            'specialization' => 'nullable|string|max:150',
            'highestQualification' => 'nullable|string|max:150',
            'institutionAttended' => 'nullable|string|max:200',
            'graduationYear' => 'nullable|string|max:10',
            'educationQualification' => 'nullable|string|max:200',
            'nyscStatus' => 'nullable|string|max:30',
            'nyscCertificateNo' => 'nullable|string|max:100',
            'yearsOfExperience' => 'nullable|string|max:50',
            'professionalBodyDetails' => 'nullable|string',
            'publicationsSummary' => 'nullable|string',
            'passportPhoto' => 'nullable|image|max:2048',
            'cvDocument' => 'nullable|mimes:pdf,doc,docx|max:5120',
            'credentialsDocument' => 'nullable|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        if ($validator->fails()) {
            // Only a genuine uniqueness clash is a 409; a missing email is a 400.
            if ($this->hasDuplicateEmailError($validator)) {
                return response()->json([
                    'error' => 'Duplicate email',
                    'message' => 'An application with this email already exists.',
                ], 409);
            }

            return response()->json([
                'error' => 'Missing required fields',
                'message' => 'Please fill in all required fields.',
                'errors' => $validator->errors(),
            ], 400);
        }

        try {
            $input = $validator->validated();

            $staffCategory = $this->mapCadreToStaffCategory($input['cadre'] ?? null);

            $data = [
                'surname' => $input['surname'],
                'full_name' => trim(implode(' ', array_filter([
                    $input['firstName'] ?? null,
                    $input['otherNames'] ?? null,
                    $input['surname'] ?? null,
                ]))),
                'sex' => strtolower($input['gender']),
                'marital_status' => strtolower($input['maritalStatus'] ?? 'single'),
                'date_of_birth' => $input['dateOfBirth'],
                'phone_number' => $input['phoneNumber'],
                'email' => $input['email'],
                'state_of_origin' => $input['stateOfOrigin'],
                'local_government_area' => $input['lga'],
                'permanent_home_address' => $input['residentialAddress'],
                'staff_category' => $staffCategory,
                'position_applied' => $input['positionTitle'],
                'position_id' => $input['positionId'] ?? null,
                'salary_scale' => $input['salaryScale'] ?? null,
                'department_or_school' => $input['specialization'] ?? null,
                'nysc_status' => $input['nyscStatus'] ?? null,
                'nysc_certificate_no' => $input['nyscCertificateNo'] ?? null,
                'skills' => $input['professionalBodyDetails'] ?? null,
                'publications' => $input['publicationsSummary'] ?? null,
                'application_status' => 'submitted',
            ];

            // Fold the flat qualification fields into the JSON columns the
            // admin panel already renders.
            $education = array_filter([
                'institution' => $input['institutionAttended'] ?? null,
                'qualification' => trim(implode(' — ', array_filter([
                    $input['highestQualification'] ?? null,
                    $input['educationQualification'] ?? null,
                ]))),
                'year' => $input['graduationYear'] ?? null,
            ], fn ($value) => filled($value));

            if ($education !== []) {
                $data['education_history'] = [$education];
            }

            if (filled($input['yearsOfExperience'] ?? null)) {
                $data['work_experience'] = [[
                    'organisation' => null,
                    'role' => null,
                    'duration' => $input['yearsOfExperience'],
                    'responsibilities' => null,
                ]];
            }

            $folders = [
                'passport_photo_path' => 'recruitment/passports',
                'cv_path' => 'recruitment/cvs',
                'credentials_path' => 'recruitment/credentials',
            ];

            foreach ([
                'passportPhoto' => 'passport_photo_path',
                'cvDocument' => 'cv_path',
                'credentialsDocument' => 'credentials_path',
            ] as $field => $column) {
                if ($request->hasFile($field)) {
                    $data[$column] = $request->file($field)->store($folders[$column], 'public');
                }
            }

            $application = $this->createWithUniqueApplicationId($data, $staffCategory);

            try {
                Mail::to($application->email)->send(new RecruitmentApplicationReceivedEmail(
                    applicantName: $application->full_name,
                    applicationNumber: $application->application_id,
                    jobTitle: $application->position_applied,
                    department: $application->department_or_school ?? '-',
                    applicationDate: $application->created_at->format('F j, Y'),
                ));
                $application->forceFill(['confirmation_email_sent_at' => now()])->saveQuietly();
            } catch (\Throwable $e) {
                report($e);
            }

            return response()->json([
                'message' => 'Application submitted successfully',
                'referenceId' => $application->application_id,
                'application' => $application,
            ], 201);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'error' => 'Internal server error',
                'message' => 'An error occurred while submitting the application.',
            ], 500);
        }
    }

    /**
     * Distinguish "this email is already taken" from "email is missing/invalid".
     */
    private function hasDuplicateEmailError(\Illuminate\Contracts\Validation\Validator $validator): bool
    {
        foreach ($validator->errors()->get('email') as $message) {
            if (str_contains(strtolower($message), 'already been taken')) {
                return true;
            }
        }

        return false;
    }

    /**
     * The public form labels its cadres "academic" / "non-teaching".
     */
    private function mapCadreToStaffCategory(?string $cadre): string
    {
        return match (strtolower(trim((string) $cadre))) {
            'academic' => 'academic',
            'non-teaching', 'non_teaching', 'non_academic', 'non-academic' => 'non_academic',
            'ad_hoc', 'ad-hoc', 'adhoc' => 'ad_hoc',
            default => 'non_academic',
        };
    }

    /**
     * List applications (admin listing support)
     * GET /api/recruitment/application/all
     */
    public function getAllApplications(Request $request)
    {
        $query = RecruitmentApplication::query();

        if ($request->filled('status')) {
            $query->where('application_status', $request->input('status'));
        }
        if ($request->filled('staff_category')) {
            $query->where('staff_category', $request->input('staff_category'));
        }
        if ($request->filled('position_applied')) {
            $query->where('position_applied', 'like', '%' . $request->input('position_applied') . '%');
        }

        return response()->json($query->latest()->paginate(20));
    }

    /**
     * Delete an application (admin)
     * DELETE /api/recruitment/application/{id}
     */
    public function destroy($id)
    {
        $application = RecruitmentApplication::find($id);

        if (! $application) {
            return response()->json([
                'error' => 'Application not found',
                'message' => 'No application found with this ID.',
            ], 404);
        }

        $application->delete();

        return response()->json(['message' => 'Application deleted successfully']);
    }

    /**
     * Search application by email
     * GET /api/recruitment/application/search/{email}
     */
    public function searchApplicationByEmail($email)
    {
        if (! $email) {
            return response()->json([
                'error' => 'Missing email',
                'message' => 'Email is required.',
            ], 400);
        }

        $application = RecruitmentApplication::where('email', strtolower($email))->first();

        if (! $application) {
            return response()->json([
                'error' => 'Not found',
                'message' => 'No application found with this email.',
            ], 404);
        }

        return response()->json($application);
    }

    /**
     * Get single application
     * GET /api/recruitment/application/{id}
     */
    public function getApplicationById($id)
    {
        $application = RecruitmentApplication::find($id);

        if (! $application) {
            return response()->json([
                'error' => 'Application not found',
                'message' => 'No application found with this ID.',
            ], 404);
        }

        return response()->json($application);
    }

    /**
     * Update review status (admin)
     * PATCH /api/recruitment/application/{id}/status
     */
    public function updateApplicationStatus(Request $request, $id)
    {
        $status = $request->input('status');

        $allowed = array_keys(RecruitmentApplication::statusOptions());

        if (! $status || ! in_array($status, $allowed, true)) {
            return response()->json([
                'error' => 'Invalid status',
                'message' => 'Status must be one of: ' . implode(', ', $allowed),
            ], 400);
        }

        $application = RecruitmentApplication::find($id);

        if (! $application) {
            return response()->json([
                'error' => 'Application not found',
                'message' => 'No application found with this ID.',
            ], 404);
        }

        $application->application_status = $status;
        $application->admin_remarks = $request->input('admin_remarks', $application->admin_remarks);
        $application->reviewed_at = now();
        $application->save();

        return response()->json([
            'message' => 'Application status updated successfully',
            'application' => $application,
        ], 200);
    }

    /**
     * Generate unique application ID
     * Format: RECRUIT/{CATEGORY}/{YEAR}/00001
     */
    /**
     * Create the application, retrying with a fresh id if two submissions
     * picked the same sequence number at the same instant (unique-index race).
     */
    private function createWithUniqueApplicationId(array $data, string $staffCategory): RecruitmentApplication
    {
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $data['application_id'] = $this->generateApplicationId($staffCategory);

            try {
                return RecruitmentApplication::create($data);
            } catch (\Illuminate\Database\QueryException $e) {
                $isApplicationIdClash = ($e->errorInfo[1] ?? null) === 1062
                    && str_contains($e->getMessage(), 'application_id');

                if (! $isApplicationIdClash || $attempt === 5) {
                    throw $e;
                }

                usleep(100000 * $attempt);
            }
        }

        throw new \RuntimeException('Could not generate a unique application id');
    }

    private function generateApplicationId(string $staffCategory): string
    {
        $year = date('Y');
        $prefix = match ($staffCategory) {
            'academic' => 'ACAD',
            'non_academic' => 'NONACAD',
            'ad_hoc' => 'ADHOC',
            default => 'GEN',
        };
        $last = RecruitmentApplication::where('staff_category', $staffCategory)
            ->where('application_id', 'like', "RECRUIT/{$prefix}/{$year}/%")
            ->orderByDesc('application_id')
            ->value('application_id');

        $seq = $last ? (int) substr($last, strrpos($last, '/') + 1) : 0;
        $number = str_pad($seq + 1, 5, '0', STR_PAD_LEFT);

        return "RECRUIT/{$prefix}/{$year}/{$number}";
    }
}
