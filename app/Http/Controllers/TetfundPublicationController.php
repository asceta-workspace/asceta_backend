<?php

namespace App\Http\Controllers;

use App\Models\TetfundPublication;

class TetfundPublicationController extends Controller
{
    /**
     * Public list of published TETFund uploads, newest first.
     */
    public function index()
    {
        $publications = TetfundPublication::query()
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (TetfundPublication $publication) => $this->present($publication));

        return response()->json($publications);
    }

    public function show(string $id)
    {
        $publication = TetfundPublication::query()
            ->where('status', 'published')
            ->find($id);

        if (! $publication) {
            return response()->json(['message' => 'TETFund upload not found'], 404);
        }

        return response()->json($this->present($publication));
    }

    /**
     * @return array<string, mixed>
     */
    private function present(TetfundPublication $publication): array
    {
        return [
            'id' => $publication->id,
            'title' => $publication->title,
            'bio' => $publication->bio,
            'published_at' => $publication->published_at,
            'created_at' => $publication->created_at,
            'pdf_url' => filled($publication->pdf_path)
                ? asset('storage/' . $publication->pdf_path)
                : null,
        ];
    }
}
