<?php

namespace App\Http\Controllers\Accadd;

use App\Http\Controllers\Controller;
use App\Models\AccadApply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ApplicationController extends Controller
{
    /**
     * Submit ACCADD application
     * POST /api/accadd/application/submit
     */
    public function submitApplication(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'surname' => 'required|string',
            'fullName' => 'required|string',
            'sex' => 'required|string',
            'maritalStatus' => 'required|string',
            'dateOfBirth' => 'required|date',
            'phoneNumber' => 'required|string',
            'email' => 'required|email|unique:accad_applies,email',
            'stateOfOrigin' => 'required|string',
            'localGovernmentArea' => 'required|string',
            'permanentHomeAddress' => 'required|string',
            'nextOfKinName' => 'required|string',
            'nextOfKinRelationship' => 'required|string',
            'nextOfKinPhone' => 'required|string',
            'nextOfKinAddress' => 'required|string',
            'passportPhoto' => 'nullable|image|max:2048', // Allow image upload
            'course' => 'required|string',
            'subCourse' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            // Check if it's a duplicate email error specific message
            if ($validator->errors()->has('email')) {
                return response()->json([
                    'error' => 'Duplicate email',
                    'message' => 'An application with this email already exists. Please use "Continue Application" to update your existing application.',
                ], 409);
            }

            return response()->json([
                'error' => 'Missing required fields',
                'message' => 'Please fill in all required fields.',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $data = $request->all();

            if ($request->hasFile('passportPhoto')) {
                // Store file in public/uploads/accad
                $path = $request->file('passportPhoto')->store('uploads/accad', 'public');
                $data['passport_photo_url'] = '/storage/' . $path;
            }

            // Map frontend camelCase to database snake_case manually if needed, 
            // but since we updated the model to use snake_case attributes, we might need mapping.
            // Let's rely on Model's fillable and mapping.
            // The frontend sends camelCase. The model expects snake_case keys in create() usually? No, Elequent expects snake_case column names.
            // We need to map camelCase request inputs to snake_case column names.

            $accadApply = AccadApply::create([
                'surname' => $data['surname'],
                'full_name' => $data['fullName'],
                'sex' => $data['sex'],
                'marital_status' => $data['maritalStatus'],
                'date_of_birth' => $data['dateOfBirth'],
                'phone_number' => $data['phoneNumber'],
                'email' => $data['email'],
                'state_of_origin' => $data['stateOfOrigin'],
                'local_government_area' => $data['localGovernmentArea'],
                'permanent_home_address' => $data['permanentHomeAddress'],
                'next_of_kin_name' => $data['nextOfKinName'],
                'next_of_kin_relationship' => $data['nextOfKinRelationship'],
                'next_of_kin_phone' => $data['nextOfKinPhone'],
                'next_of_kin_address' => $data['nextOfKinAddress'],
                'passport_photo_url' => $data['passport_photo_url'] ?? null,
                'course' => $data['course'],
                'sub_course' => $data['subCourse'] ?? null,
                'application_id' => $this->generateApplicationId(),
            ]);

            return response()->json([
                'message' => 'Application submitted successfully',
                'application' => $this->formatApplication($accadApply),
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Internal server error',
                'message' => 'An error occurred while submitting the application.',
                'debug' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all applications (for admin)
     * GET /api/accadd/application/all
     */
    public function getAllApplications()
    {
        $applications = AccadApply::orderBy('created_at', 'desc')->get();
        $formattedApplications = $applications->map(function ($app) {
            return $this->formatApplication($app);
        });

        return response()->json([
            'count' => $applications->count(),
            'applications' => $formattedApplications,
        ], 200);
    }

    /**
     * Get single application by ID (for admin)
     * GET /api/accadd/application/:id
     */
    public function getApplicationById($id)
    {
        $application = AccadApply::find($id);

        if (!$application) {
            return response()->json([
                'error' => 'Application not found',
                'message' => 'No application found with this ID.',
            ], 404);
        }

        return response()->json(['application' => $this->formatApplication($application)], 200);
    }

    /**
     * Search application by email
     * GET /api/accadd/application/search/:email
     */
    public function searchApplicationByEmail($email)
    {
        if (!$email) {
            return response()->json([
                'error' => 'Missing email',
                'message' => 'Email is required.',
            ], 400);
        }

        $application = AccadApply::where('email', strtolower($email))->first();

        if (!$application) {
            return response()->json([
                'error' => 'Not found',
                'message' => 'No application found with this email.',
            ], 404);
        }

        if ($application->paid) {
            return response()->json([
                'completed' => true,
                'message' => 'Application is completed',
                'application' => $this->formatApplication($application),
            ], 200);
        }

        return response()->json([
            'completed' => false,
            'application' => $this->formatApplication($application),
        ], 200);
    }

    /**
     * Update existing application
     * PUT /api/accadd/application/:id
     */
    public function updateApplication(Request $request, $id)
    {
        $application = AccadApply::find($id);

        if (!$application) {
            return response()->json([
                'error' => 'Application not found',
                'message' => 'No application found with this ID.',
            ], 404);
        }

        if ($application->paid) {
            return response()->json([
                'error' => 'Cannot update',
                'message' => 'Cannot update a completed application.',
            ], 400);
        }

        $data = $request->all();

        // Map inputs
        $application->surname = $data['surname'] ?? $application->surname;
        $application->full_name = $data['fullName'] ?? $application->full_name;
        $application->sex = $data['sex'] ?? $application->sex;
        $application->marital_status = $data['maritalStatus'] ?? $application->marital_status;
        $application->date_of_birth = isset($data['dateOfBirth']) ? $data['dateOfBirth'] : $application->date_of_birth;
        $application->phone_number = $data['phoneNumber'] ?? $application->phone_number;
        $application->state_of_origin = $data['stateOfOrigin'] ?? $application->state_of_origin;
        $application->local_government_area = $data['localGovernmentArea'] ?? $application->local_government_area;
        $application->permanent_home_address = $data['permanentHomeAddress'] ?? $application->permanent_home_address;
        $application->next_of_kin_name = $data['nextOfKinName'] ?? $application->next_of_kin_name;
        $application->next_of_kin_relationship = $data['nextOfKinRelationship'] ?? $application->next_of_kin_relationship;
        $application->next_of_kin_phone = $data['nextOfKinPhone'] ?? $application->next_of_kin_phone;
        $application->next_of_kin_address = $data['nextOfKinAddress'] ?? $application->next_of_kin_address;
        $application->course = $data['course'] ?? $application->course;
        $application->sub_course = $data['subCourse'] ?? $application->sub_course;

        if ($request->hasFile('passportPhoto')) {
            // Delete old file if exists
            if ($application->passport_photo_url) {
                $oldPath = str_replace('/storage/', '', $application->passport_photo_url);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('passportPhoto')->store('uploads/accad', 'public');
            $application->passport_photo_url = '/storage/' . $path;
        }

        $application->save();

        return response()->json([
            'message' => 'Application updated successfully',
            'application' => $this->formatApplication($application),
        ], 200);
    }

    /**
     * Update application status (for admin)
     * PATCH /api/accadd/application/:id/status
     */
    public function updateApplicationStatus(Request $request, $id)
    {
        $status = $request->input('status');

        if (!$status || !in_array($status, ['pending', 'approved', 'rejected'])) {
            return response()->json([
                'error' => 'Invalid status',
                'message' => 'Status must be one of: pending, approved, rejected',
            ], 400);
        }

        $application = AccadApply::find($id);

        if (!$application) {
            return response()->json([
                'error' => 'Application not found',
                'message' => 'No application found with this ID.',
            ], 404);
        }

        $application->application_status = $status;
        $application->save();

        return response()->json([
            'message' => 'Application status updated successfully',
            'application' => $this->formatApplication($application),
        ], 200);
    }
    /**
     * Helper to format application data for frontend (camelCase)
     */
    private function formatApplication($application)
    {
        return [
            'id' => $application->id,
            'surname' => $application->surname,
            'fullName' => $application->full_name,
            'sex' => $application->sex,
            'maritalStatus' => $application->marital_status,
            'dateOfBirth' => $application->date_of_birth,
            'phoneNumber' => $application->phone_number,
            'email' => $application->email,
            'stateOfOrigin' => $application->state_of_origin,
            'localGovernmentArea' => $application->local_government_area,
            'permanentHomeAddress' => $application->permanent_home_address,
            'nextOfKinName' => $application->next_of_kin_name,
            'nextOfKinRelationship' => $application->next_of_kin_relationship,
            'nextOfKinPhone' => $application->next_of_kin_phone,
            'nextOfKinAddress' => $application->next_of_kin_address,
            'passportPhotoUrl' => $application->passport_photo_url,
            'course' => $application->course,
            'subCourse' => $application->sub_course,
            'applicationId' => $application->application_id,
            'applicationStatus' => $application->application_status,
            'paid' => $application->paid,
            'paidAt' => $application->paid_at,
            'createdAt' => $application->created_at,
            'updatedAt' => $application->updated_at,
        ];
    }

    /**
     * Generate unique application ID
     * Format: ACCADD/YEAR/00001
     */
    private function generateApplicationId()
    {
        $year = date('Y');
        // Count applications for current year
        $count = AccadApply::whereYear('created_at', $year)->count();
        $number = str_pad($count + 1, 5, '0', STR_PAD_LEFT);

        return "ACCADD/{$year}/{$number}";
    }
}
