<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class AdmissionFormController extends Controller
{
    /**
     * Whether the public admission portal is accepting applications.
     * GET /api/admission/status
     */
    public function status()
    {
        $open = Setting::boolean('admission_open', true);

        return response()->json([
            'open' => $open,
            'message' => $open
                ? null
                : (Setting::get('admission_closed_message') ?: 'Admission applications are currently closed.'),
        ]);
    }

    public function submit(Request $request)
    {
        if (! Setting::boolean('admission_open', true)) {
            return response()->json([
                'error' => 'Admission closed',
                'message' => Setting::get('admission_closed_message') ?: 'Admission applications are currently closed.',
            ], 403);
        }

        // Base rules
        $rules = [
            'surname' => 'required|string',
            'full_name' => 'required|string',
            'sex' => 'required|string',
            'marital_status' => 'required|string',
            'date_of_birth' => 'required|date',
            'phone_number' => 'required|string',
            'email' => 'required|email',
            'state_of_origin' => 'required|string',
            'local_government_area' => 'required|string',
            'permanent_home_address' => 'required|string',
            'next_of_kin_name' => 'required|string',
            'next_of_kin_relationship' => 'required|string',
            'next_of_kin_phone' => 'required|string',
            'next_of_kin_address' => 'required|string',
            'college' => 'required|string',
            'department' => 'required|string',
            'exam_type' => 'required|string', // waec, neco, jamb etc
            'jamb_regno' => 'nullable|string',
            'passport_photo' => 'nullable|file|image|max:5120',
            'result_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];

        // Check if updating or creating to enforce file uploads
        $existingApp = \App\Models\AdmissionForm::where('email', $request->email)->first();
        if (!$existingApp) {
            // New application: files are required
            $rules['passport_photo'] = 'required|file|image|max:5120';
            $rules['result_file'] = 'required|file|mimes:pdf,jpg,jpeg,png|max:5120';
        }

        $validated = $request->validate($rules);

        // Find existing application by email or create new
        $application = $existingApp;

        if ($application) {
            // Update existing
            $application->fill($request->except(['passport_photo', 'result_file']));
        } else {
            // Create new
            $data = $request->except(['passport_photo', 'result_file']);
            $data['application_id'] = $this->generateApplicationId();
            $application = new \App\Models\AdmissionForm($data);
        }

        // Handle Passport Upload
        if ($request->hasFile('passport_photo')) {
            $passportPath = $request->file('passport_photo')->store('uploads/admission/passport', 'public');
            $application->passport_photo_path = $passportPath;
        }

        // Handle Result Upload
        if ($request->hasFile('result_file')) {
            $resultPath = $request->file('result_file')->store('uploads/admission/docs', 'public');
            $application->result_file_path = $resultPath;
        }

        $application->save();

        return response()->json([
            'message' => 'Application submitted successfully',
            'application' => $application,
        ], 200);
    }

    public function searchByEmail($email)
    {
        $application = \App\Models\AdmissionForm::where('email', $email)->first();

        if (!$application) {
            return response()->json(['message' => 'Application not found'], 404);
        }

        return response()->json([
            'message' => 'Application found',
            'application' => $application,
            'completed' => $application->paid,
        ], 200);
    }

    private function generateApplicationId()
    {
        $year = date('Y');
        $count = \App\Models\AdmissionForm::whereYear('created_at', $year)->count();
        $number = str_pad($count + 1, 5, '0', STR_PAD_LEFT);
        return "ASCETA/{$year}/{$number}";
    }
}
