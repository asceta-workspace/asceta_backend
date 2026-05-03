<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with('author:id,first_name,last_name')
            ->where('status', 'published')
            ->orderBy('publish_date', 'desc')
            ->get()
            ->map(function ($item) {
                if ($item->content) {
                    $item->content = asset('storage/'.$item->content);
                }
                if ($item->image_url) {
                    $item->image_url = asset('storage/'.$item->image_url);
                }

                return $item;
            });

        return response()->json($news);
    }

    public function show($id)
    {
        $news = News::with('author:id,first_name,last_name')->find($id);

        if (! $news) {
            return response()->json(['message' => 'News not found'], 404);
        }

        if ($news->content) {
            $news->content = asset('storage/'.$news->content);
        }
        if ($news->image_url) {
            $news->image_url = asset('storage/'.$news->image_url);
        }

        return response()->json($news);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'status' => 'in:draft,published',
        ]);

        $news = News::create([
            'title' => $request->title,
            'content' => $request->content,
            'image_url' => $request->imageUrl ?? $request->image_url,
            'category' => $request->category,
            'status' => $request->status ?? 'draft',
            'publish_date' => ($request->status === 'published') ? now() : null,
            'author_id' => $request->user()->id,
        ]);

        return response()->json($news, 201);
    }

    public function update(Request $request, $id)
    {
        $news = News::find($id);

        if (! $news) {
            return response()->json(['message' => 'News not found'], 404);
        }

        if ($news->author_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'title' => 'string',
            'content' => 'string',
            'status' => 'in:draft,published',
        ]);

        $updateData = $request->only(['title', 'content', 'category', 'status', 'imageUrl', 'image_url']);
        if (isset($updateData['imageUrl'])) {
            $updateData['image_url'] = $updateData['imageUrl']; // Map JS camelCase to snake_case
            unset($updateData['imageUrl']);
        }

        if ($request->status === 'published' && $news->status !== 'published') {
            $updateData['publish_date'] = now();
        }

        $news->update($updateData);

        return response()->json($news);
    }

    public function destroy(Request $request, $id)
    {
        $news = News::find($id);

        if (! $news) {
            return response()->json(['message' => 'News not found'], 404);
        }

        if ($news->author_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $news->delete();

        return response()->json(['message' => 'News deleted successfully']);
    }
}
