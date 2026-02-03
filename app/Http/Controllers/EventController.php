<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{

    public function index()
    {
        $events = Event::with('createdBy:id,first_name,last_name')
            ->orderBy('event_date', 'asc')
            ->get()
            ->map(function ($event) {
                if ($event->image_url) {
                    $event->image_url = asset('storage/' . $event->image_url);
                }
                return $event;
            });
        return response()->json($events);
    }

    public function show($id)
    {
        $event = Event::with('createdBy:id,first_name,last_name')->find($id);

        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        if ($event->image_url) {
            $event->image_url = asset('storage/' . $event->image_url);
        }

        return response()->json($event);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'eventDate' => 'required|date',
        ]);

        $event = Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->eventDate,
            'location' => $request->location,
            'image_url' => $request->imageUrl ?? $request->image_url,
            'created_by_id' => $request->user()->id,
        ]);

        if ($event->image_url) {
            $event->image_url = asset('storage/' . $event->image_url);
        }

        return response()->json($event, 201);
    }

    public function update(Request $request, $id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        if ($event->created_by_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $updateData = $request->only(['title', 'description', 'location', 'imageUrl', 'image_url']);
        if (isset($updateData['imageUrl'])) {
            $updateData['image_url'] = $updateData['imageUrl'];
            unset($updateData['imageUrl']);
        }

        if ($request->has('eventDate')) {
            $updateData['event_date'] = $request->eventDate;
        }

        $event->update($updateData);

        if ($event->image_url) {
            $event->image_url = asset('storage/' . $event->image_url);
        }

        return response()->json($event);
    }

    public function destroy(Request $request, $id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        if ($event->created_by_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $event->delete();

        return response()->json(['message' => 'Event deleted successfully']);
    }
}
