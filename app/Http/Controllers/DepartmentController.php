<?php

namespace App\Http\Controllers;

use App\Models\Department;

class DepartmentController extends Controller
{
    public function show(string $slug)
    {
        $department = Department::with('college:id,name,slug')
            ->where('slug', $slug)
            ->first();

        if (! $department) {
            return response()->json(['message' => 'Department not found'], 404);
        }

        if ($department->photo) {
            $department->photo = asset('storage/'.$department->photo);
        }

        if ($department->hod_photo) {
            $department->hod_photo = asset('storage/'.$department->hod_photo);
        }

        return response()->json($department);
    }
}
