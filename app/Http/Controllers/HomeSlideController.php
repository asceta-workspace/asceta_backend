<?php

namespace App\Http\Controllers;

use App\Models\HomeSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeSlideController extends Controller
{
    /**
     * Public list of active homepage slides, in display order.
     */
    public function index()
    {
        $slides = HomeSlide::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (HomeSlide $slide) => [
                'id' => $slide->id,
                'image_url' => asset('storage/' . $slide->image_path),
                'sort_order' => $slide->sort_order,
            ]);

        return response()->json($slides);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|image|max:10240',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $path = $request->file('image')->store('slides', 'public');

        $slide = HomeSlide::create([
            'image_path' => $path,
            'sort_order' => $validated['sort_order'] ?? ((int) HomeSlide::query()->max('sort_order') + 1),
            'is_active' => true,
        ]);

        return response()->json([
            'id' => $slide->id,
            'image_url' => asset('storage/' . $slide->image_path),
            'sort_order' => $slide->sort_order,
        ], 201);
    }

    public function destroy(string $id)
    {
        $slide = HomeSlide::findOrFail($id);

        if (filled($slide->image_path) && Storage::disk('public')->exists($slide->image_path)) {
            Storage::disk('public')->delete($slide->image_path);
        }

        $slide->delete();

        return response()->json(['message' => 'Slide deleted']);
    }
}
