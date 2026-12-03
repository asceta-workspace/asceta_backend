<?php

namespace App\Http\Controllers;

use App\Models\Sug;
use Illuminate\Http\Request;

class SugController extends Controller
{
    public function index()
    {
        $members = Sug::active()->get()->map(function ($member) {
            if ($member->image_url) {
                $member->image_url = asset('storage/' . $member->image_url);
            }

            return $member;
        });

        return response()->json($members);
    }

    public function show($id)
    {
        $member = Sug::find($id);

        if (! $member) {
            return response()->json(['message' => 'SUG member not found'], 404);
        }

        if ($member->image_url) {
            $member->image_url = asset('storage/' . $member->image_url);
        }

        return response()->json($member);
    }
}
