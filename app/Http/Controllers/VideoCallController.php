<?php

namespace App\Http\Controllers;

use App\Models\VideoRoom;
use App\Models\VisitRequest;
use Illuminate\Http\Request;

class VideoCallController extends Controller
{
    public function join($roomName)
    {
        $room = VideoRoom::where('room_name', $roomName)->where('is_active', true)->firstOrFail();
        $user = auth()->user();

        // Verify user is authorized to join this room
        $authorized = false;
        if ($user->isAdmin()) {
            $authorized = true;
        } elseif ($user->id === $room->doctor_id) {
            $authorized = true;
        } elseif ($user->id === $room->family_id) {
            $authorized = true;
        }

        if (!$authorized) {
            abort(403, 'You are not authorized to join this meeting.');
        }

        return view('video.call', compact('room', 'user'));
    }

    public function endCall(VideoRoom $room)
    {
        $user = auth()->user();

        if (!$user->isAdmin() && $user->id !== $room->doctor_id) {
            abort(403);
        }

        $room->update(['is_active' => false]);

        if ($room->visit_request_id) {
            VisitRequest::where('id', $room->visit_request_id)->update(['status' => 'completed']);
        }

        return redirect()->route('dashboard')->with('success', 'Meeting ended successfully.');
    }
}
