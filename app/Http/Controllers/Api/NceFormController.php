<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NceForm;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class NceFormController extends Controller
{

    public function submit(Request $request)
    {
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
            'course_choice' => 'required|string',
            'exam_type' => 'required|string|in:waec,neco',
            'passport_photo' => 'nullable|file|image|max:5120', // Default nullable, adjusted below
            'result_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];

        // Check if updating or creating to enforce file uploads
        $existingApp = NceForm::where('email', $request->email)->first();
        if (!$existingApp) {
            // New application: files are required
            $rules['passport_photo'] = 'required|file|image|max:5120';
            $rules['result_file'] = 'required|file|mimes:pdf,jpg,jpeg,png|max:5120';
        }

        $validated = $request->validate($rules);

        // Find existing application by email or create new
        $application = NceForm::where('email', $request->email)->first();

        if ($application) {
            // Update existing
            $application->fill($request->except(['passport_photo', 'result_file']));
        } else {
            // Create new
            $application = new NceForm($request->except(['passport_photo', 'result_file']));
        }

        // Handle Passport Upload
        if ($request->hasFile('passport_photo')) {
            $passportPath = $request->file('passport_photo')->store('uploads/nce/passport', 'public');
            $application->passport_photo_path = $passportPath;
        }

        // Handle Result Upload
        if ($request->hasFile('result_file')) {
            $resultPath = $request->file('result_file')->store('uploads/nce/docs', 'public');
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
        $application = NceForm::where('email', $email)->first();

        if (!$application) {
            return response()->json(['message' => 'Application not found'], 404);
        }

        return response()->json([
            'message' => 'Application found',
            'application' => $application,
            'completed' => $application->paid, // Assuming 'paid' marks completion for now, or check generic logic
        ], 200);
    }
}
