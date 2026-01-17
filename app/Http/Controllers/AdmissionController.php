<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdmissionController extends Controller
{

    public function applyForAdmission(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'min:6'],
            'firstName' => ['required', 'string', 'max:255'],
            'lastName' => ['required', 'string', 'max:255'],
            'examType' => ['required', 'in:jamb,waec'],
            'jambRegNo' => ['required_if:examType,jamb'],
            'waecRegNo' => ['required_if:examType,waec'],
            'waecExamDate' => ['required_if:examType,waec', 'date'],
        ]);

        $user = User::create([
            'first_name' => $request->firstName,
            'last_name' => $request->lastName,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student',
            'jamb_reg_no' => ($request->examType === 'jamb') ? $request->jambRegNo : null,
            'waec_reg_no' => ($request->examType === 'waec') ? $request->waecRegNo : null,
            'waec_exam_date' => ($request->examType === 'waec') ? $request->waecExamDate : null,
            'is_active' => true,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Admission application submitted successfully',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'firstName' => $user->first_name,
                'lastName' => $user->last_name,
                'role' => $user->role,
            ],
        ], 201);
    }
}
