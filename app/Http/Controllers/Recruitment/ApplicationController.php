<?php

namespace App\Http\Controllers\Recruitment;

use App\Http\Controllers\Controller;
use App\Models\RecruitmentApplication;
use Illuminate\Http\Request;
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
            if ($validator->errors()->has('email')) {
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

            $data['application_id'] = $this->generateApplicationId($data['staff_category']);

            $application = RecruitmentApplication::create($data);

            return response()->json([
                'message' => 'Application submitted successfully',
                'application' => $application,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Internal server error',
                'message' => 'An error occurred while submitting the application.',
            ], 500);
        }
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

        if (! $status || ! in_array($status, ['pending', 'shortlisted', 'approved', 'rejected'])) {
            return response()->json([
                'error' => 'Invalid status',
                'message' => 'Status must be one of: pending, shortlisted, approved, rejected',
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
    private function generateApplicationId(string $staffCategory): string
    {
        $year = date('Y');
        $prefix = match ($staffCategory) {
            'academic' => 'ACAD',
            'non_academic' => 'NONACAD',
            'ad_hoc' => 'ADHOC',
            default => 'GEN',
        };
        $count = RecruitmentApplication::where('staff_category', $staffCategory)
            ->whereYear('created_at', $year)
            ->count();
        $number = str_pad($count + 1, 5, '0', STR_PAD_LEFT);

        return "RECRUIT/{$prefix}/{$year}/{$number}";
    }
}
