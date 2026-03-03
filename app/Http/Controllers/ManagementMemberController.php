<?php

namespace App\Http\Controllers;

use App\Models\ManagementMember;
use Illuminate\Http\Request;

class ManagementMemberController extends Controller
{
    public function index()
    {
        $members = ManagementMember::active()->get()->map(function ($member) {
            if ($member->image_url) {
                $member->image_url = asset('storage/' . $member->image_url);
            }
            return $member;
        });

        return response()->json($members);
    }

    public function show($id)
    {
        $member = ManagementMember::find($id);
        if (!$member) {
            return response()->json(['message' => 'Member not found'], 404);
        }
        if ($member->image_url) {
            $member->image_url = asset('storage/' . $member->image_url);
        }
        return response()->json($member);
    }
}
