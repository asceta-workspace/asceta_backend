<?php

namespace App\Http\Controllers;

use App\Models\AcademicSchool;
use Illuminate\Http\Request;

class AcademicSchoolController extends Controller
{
    public function index()
    {
        $schools = AcademicSchool::active()->get()->map(function ($school) {
            if ($school->image_url) {
                $school->image_url = asset('storage/' . $school->image_url);
            }
            return $school;
        });

        return response()->json($schools);
    }

    public function show($id)
    {
        $school = AcademicSchool::find($id);
        if (!$school) {
            return response()->json(['message' => 'School not found'], 404);
        }
        if ($school->image_url) {
            $school->image_url = asset('storage/' . $school->image_url);
        }
        return response()->json($school);
    }
}
