<?php

namespace App\Http\Controllers\Accadd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AccaddAuth;
use App\Models\User;

class AuthController extends Controller
{

    /**
     * Register a new ACCADD user
     * POST /api/accadd/auth/register
     */
    public function register(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
            'fullName' => ['required', 'string'],
        ]);

        // Check if user already exists
        $email = strtolower($request->email);
        $existingUser = AccaddAuth::where('email', $email)->first();

        if ($existingUser) {
            return response()->json([
                'message' => 'User already registered',
                'user' => [
                    'id' => $existingUser->id,
                    'email' => $existingUser->email,
                    'fullName' => $existingUser->full_name,
                    'isEmailVerified' => $existingUser->is_email_verified,
                    'createdAt' => $existingUser->created_at,
                ],
            ]);
        }

        // Try to link with main user if exists
        $mainUser = User::where('email', $email)->first();

        // Create new user
        $newUser = AccaddAuth::create([
            'email' => $email,
            'full_name' => $request->fullName,
            'is_email_verified' => true, // Assuming email is verified if they got here (or we verify later) - Node version set it to true (Supabase handles it)
            'user_id' => $mainUser ? $mainUser->id : null,
        ]);

        return response()->json([
            'message' => 'User registered successfully',
            'user' => [
                'id' => $newUser->id,
                'email' => $newUser->email,
                'fullName' => $newUser->full_name,
                'isEmailVerified' => $newUser->is_email_verified,
                'createdAt' => $newUser->created_at,
            ],
        ], 201);
    }

    /**
     * Get user auth status by email
     * GET /api/accadd/auth/status/:email
     */
    public function getAuthStatus($email)
    {
        if (!$email) {
            return response()->json([
                'error' => 'Missing required parameter',
                'message' => 'Email is required.',
            ], 400);
        }

        $user = AccaddAuth::where('email', strtolower($email))->first();

        if (!$user) {
            return response()->json([
                'error' => 'User not found',
                'message' => 'No user found with this email.',
            ], 404);
        }

        return response()->json([
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'fullName' => $user->full_name,
                'isEmailVerified' => $user->is_email_verified,
                'createdAt' => $user->created_at,
                'updatedAt' => $user->updated_at,
            ],
        ]);
    }
}
