<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;

class PageController extends Controller
{

    public function index()
    {
        $pages = Page::all();
        return response()->json($pages);
    }

    public function show($slug)
    {
        $page = Page::where('slug', $slug)->first();

        if (!$page) {
            // Try by ID if not found by slug (optional fallback)
            $page = Page::find($slug);
        }

        if (!$page) {
            return response()->json(['message' => 'Page not found'], 404);
        }

        return response()->json($page);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'slug' => 'required|string|unique:pages',
        ]);

        $page = Page::create($request->all());

        return response()->json($page, 201);
    }

    public function update(Request $request, $id)
    {
        $page = Page::find($id);

        if (!$page) {
            // Try by Slug
            $page = Page::where('slug', $id)->first();
        }

        if (!$page) {
            return response()->json(['message' => 'Page not found'], 404);
        }

        $page->update($request->all());

        return response()->json($page);
    }

    public function destroy($id)
    {
        $page = Page::find($id);

        if (!$page) {
            // Try by Slug
            $page = Page::where('slug', $id)->first();
        }

        if (!$page) {
            return response()->json(['message' => 'Page not found'], 404);
        }

        $page->delete();

        return response()->json(['message' => 'Page deleted successfully']);
    }
}
