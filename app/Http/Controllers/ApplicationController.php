<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Event;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ApplicationController extends Controller
{

    public function enroll(Request $request)
    {
        $request->validate(['event_id' => 'required|exists:events,id']);
        $exists = Application::where('user_id', 2)
                             ->where('event_id', $request->event_id)
                             ->exists();
        if ($exists) return response()->json(['message' => 'Already applied!'], 400);

        $app = Application::create([
            'user_id' => 2,
            'event_id' => $request->event_id,
            'status' => 'pending'
        ]);

        return response()->json(['message' => 'Request sent', 'data' => $app]);
    }


    public function getEventRequests($eventId)
    {
        $requests = Application::with('user:id,name,email')
                    ->where('event_id', $eventId)
                    ->get();

        return response()->json($requests);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:accepted,rejected']);
        $application = Application::findOrFail($id);
        $event = Event::findOrFail($application->event_id);
        if ($request->status === 'accepted') {
            if ($event->enrolled >= $event->capacity) {
                return response()->json(['message' => 'Event is full!'], 400);
            }
            $application->enrolled_at = Carbon::now();
            $event->increment('enrolled');
        }

        $application->update(['status' => $request->status]);
        return response()->json(['message' => 'User ' . $request->status]);
    }
}
