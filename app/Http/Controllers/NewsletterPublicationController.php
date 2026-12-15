<?php

namespace App\Http\Controllers;

use App\Models\NewsletterPublication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsletterPublicationController extends Controller
{
    /**
     * Public list of published newsletters, newest first.
     */
    public function index()
    {
        $publications = NewsletterPublication::query()
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (NewsletterPublication $publication) => $this->present($publication));

        return response()->json($publications);
    }

    public function show(string $id)
    {
        $publication = NewsletterPublication::query()
            ->where('status', 'published')
            ->find($id);

        if (! $publication) {
            return response()->json(['message' => 'Newsletter not found'], 404);
        }

        return response()->json($this->present($publication));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:draft,published',
            'published_at' => 'nullable|date',
            'pdf' => 'nullable|file|mimes:pdf|max:20480',
            'image' => 'nullable|image|max:10240',
        ]);

        $validated['status'] ??= 'draft';

        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        if ($request->hasFile('pdf')) {
            $validated['pdf_path'] = $request->file('pdf')->store('newsletters/pdf', 'public');
        }

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('newsletters/images', 'public');
        }

        unset($validated['pdf'], $validated['image']);

        $publication = NewsletterPublication::create($validated);

        return response()->json($this->present($publication), 201);
    }

    public function update(Request $request, string $id)
    {
        $publication = NewsletterPublication::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:draft,published',
            'published_at' => 'nullable|date',
            'pdf' => 'nullable|file|mimes:pdf|max:20480',
            'image' => 'nullable|image|max:10240',
        ]);

        if (($validated['status'] ?? null) === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        if ($request->hasFile('pdf')) {
            if (filled($publication->pdf_path) && Storage::disk('public')->exists($publication->pdf_path)) {
                Storage::disk('public')->delete($publication->pdf_path);
            }
            $validated['pdf_path'] = $request->file('pdf')->store('newsletters/pdf', 'public');
        }

        if ($request->hasFile('image')) {
            if (filled($publication->image_path) && Storage::disk('public')->exists($publication->image_path)) {
                Storage::disk('public')->delete($publication->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('newsletters/images', 'public');
        }

        unset($validated['pdf'], $validated['image']);

        $publication->update($validated);

        return response()->json($this->present($publication->refresh()));
    }

    public function destroy(string $id)
    {
        $publication = NewsletterPublication::findOrFail($id);

        foreach ([$publication->pdf_path, $publication->image_path] as $path) {
            if (filled($path) && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $publication->delete();

        return response()->json(['message' => 'Newsletter deleted']);
    }

    /**
     * @return array<string, mixed>
     */
    private function present(NewsletterPublication $publication): array
    {
        return [
            'id' => $publication->id,
            'title' => $publication->title,
            'description' => $publication->description,
            'status' => $publication->status,
            'published_at' => $publication->published_at,
            'created_at' => $publication->created_at,
            'image_url' => filled($publication->image_path)
                ? asset('storage/' . $publication->image_path)
                : null,
            'pdf_url' => filled($publication->pdf_path)
                ? asset('storage/' . $publication->pdf_path)
                : null,
        ];
    }
}
