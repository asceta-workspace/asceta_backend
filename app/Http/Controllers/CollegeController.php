<?php

namespace App\Http\Controllers;

use App\Models\College;
use Illuminate\Support\Facades\Cache;

class CollegeController extends Controller
{
    public function index()
    {
        $colleges = Cache::remember('colleges.list', 3600, fn () => College::query()
            ->select('id', 'name', 'slug')
            ->orderBy('name')
            ->get());

        return response()->json($colleges);
    }

    public function show(string $slug)
    {
        $college = College::with('departments:id,college_id,name,slug')
            ->where('slug', $slug)
            ->first();

        if (! $college) {
            return response()->json(['message' => 'College not found'], 404);
        }

        if ($college->photo) {
            $college->photo = asset('storage/'.$college->photo);
        }

        if ($college->dean_photo) {
            $college->dean_photo = asset('storage/'.$college->dean_photo);
        }

        return response()->json($college);
    }
}
