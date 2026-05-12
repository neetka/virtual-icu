<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\VisitRequest;
use App\Models\VideoRoom;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function dashboard()
    {
        $doctor = auth()->user();

        $stats = [
            'my_patients' => Patient::where('doctor_id', $doctor->id)->count(),
            'pending_requests' => VisitRequest::whereHas('patient', function($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id);
            })->where('status', 'pending')->count(),
            'approved_visits' => VisitRequest::whereHas('patient', function($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id);
            })->where('status', 'approved')->count(),
            'completed_visits' => VisitRequest::whereHas('patient', function($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id);
            })->where('status', 'completed')->count(),
        ];

        $pendingRequests = VisitRequest::with(['familyMember', 'patient'])
            ->whereHas('patient', function($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id);
            })
            ->where('status', 'pending')
            ->latest()
            ->take(10)
            ->get();

        $upcomingVisits = VisitRequest::with(['familyMember', 'patient'])
            ->whereHas('patient', function($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id);
            })
            ->where('status', 'approved')
            ->where('visit_time', '>=', now())
            ->orderBy('visit_time')
            ->take(5)
            ->get();

        $myPatients = Patient::where('doctor_id', $doctor->id)->latest()->take(5)->get();

        return view('doctor.dashboard', compact('stats', 'pendingRequests', 'upcomingVisits', 'myPatients'));
    }

    public function patients(Request $request)
    {
        $query = Patient::where('doctor_id', auth()->id());

        if ($request->filled('search')) {
            $query->where('patient_name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('icu_room')) {
            $query->where('icu_room', $request->icu_room);
        }

        $patients = $query->latest()->paginate(15);
        return view('doctor.patients.index', compact('patients'));
    }

    public function visitRequests(Request $request)
    {
        $query = VisitRequest::with(['familyMember', 'patient'])
            ->whereHas('patient', function($q) {
                $q->where('doctor_id', auth()->id());
            });

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->latest()->paginate(15);
        return view('doctor.visits.index', compact('requests'));
    }

    public function approveVisit(VisitRequest $visitRequest)
    {
        // Verify this visit belongs to doctor's patient
        if ($visitRequest->patient->doctor_id !== auth()->id()) {
            abort(403);
        }

        $roomName = 'icu-visit-' . uniqid();
        $meetingLink = 'https://meet.jit.si/' . $roomName;

        $visitRequest->update([
            'status' => 'approved',
            'meeting_link' => $meetingLink,
            'approved_by' => auth()->id(),
        ]);

        VideoRoom::create([
            'room_name' => $roomName,
            'doctor_id' => auth()->id(),
            'family_id' => $visitRequest->family_member_id,
            'visit_request_id' => $visitRequest->id,
        ]);

        return back()->with('success', 'Visit request approved. Meeting room created.');
    }

    public function rejectVisit(Request $request, VisitRequest $visitRequest)
    {
        if ($visitRequest->patient->doctor_id !== auth()->id()) {
            abort(403);
        }

        $request->validate(['rejection_reason' => 'nullable|string|max:500']);

        $visitRequest->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'approved_by' => auth()->id(),
        ]);

        return back()->with('success', 'Visit request rejected.');
    }
}
