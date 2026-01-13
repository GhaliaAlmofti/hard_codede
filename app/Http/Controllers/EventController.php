<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $hardcodedUserId = 1;
        $events = Event::where('owner_id', $hardcodedUserId)->paginate(10);
        return response()->json($events);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'start_at' => 'required|datetime format:Y-m-d H:i:s',
            'location' => 'required|string',
            'capacity' => 'required|integer|min:1',
        ]);

        $validated['owner_id'] = 1;
        $validated['status'] = 'live'; // in the resouce my it dynmic

        $event = Event::create($validated);

        return response()->json([
            'message' => 'Event created successfully',
            'data' => $event
        ], 201);
    }


    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|string',
            'location' => 'sometimes|string',
            'capacity' => 'sometimes|integer',
            'status' => 'sometimes|in:draft,live,past'
        ]);

        $event->update($validated);

        return response()->json([
            'message' => 'Event updated successfully',
            'data' => $event
        ]);
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        $event->delete();

        return response()->json(['message' => 'Event deleted successfully']);
    }
}
