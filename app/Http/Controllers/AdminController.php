<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use App\Models\VisitRequest;
use App\Models\VideoRoom;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_patients' => Patient::count(),
            'total_doctors' => User::where('role', 'doctor')->count(),
            'total_families' => User::where('role', 'family')->count(),
            'pending_requests' => VisitRequest::where('status', 'pending')->count(),
            'approved_visits' => VisitRequest::where('status', 'approved')->count(),
            'completed_visits' => VisitRequest::where('status', 'completed')->count(),
        ];

        $recentRequests = VisitRequest::with(['familyMember', 'patient'])
            ->latest()
            ->take(10)
            ->get();

        $recentPatients = Patient::with('doctor')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentRequests', 'recentPatients'));
    }

    // User Management
    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,doctor,family',
        ]);

        $user->update($request->only('name', 'email', 'role'));
        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }

    // Visit Request Management
    public function visitRequests(Request $request)
    {
        $query = VisitRequest::with(['familyMember', 'patient', 'patient.doctor']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('patient', function($q) use ($search) {
                $q->where('patient_name', 'like', "%{$search}%");
            })->orWhereHas('familyMember', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $requests = $query->latest()->paginate(15);
        return view('admin.visits.index', compact('requests'));
    }

    public function approveVisit(VisitRequest $visitRequest)
    {
        $roomName = 'icu-visit-' . uniqid();
        $meetingLink = 'https://meet.jit.si/' . $roomName;

        $visitRequest->update([
            'status' => 'approved',
            'meeting_link' => $meetingLink,
            'approved_by' => auth()->id(),
        ]);

        VideoRoom::create([
            'room_name' => $roomName,
            'doctor_id' => $visitRequest->patient->doctor_id,
            'family_id' => $visitRequest->family_member_id,
            'visit_request_id' => $visitRequest->id,
        ]);

        return back()->with('success', 'Visit request approved. Meeting room created.');
    }

    public function rejectVisit(Request $request, VisitRequest $visitRequest)
    {
        $request->validate(['rejection_reason' => 'nullable|string|max:500']);

        $visitRequest->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'approved_by' => auth()->id(),
        ]);

        return back()->with('success', 'Visit request rejected.');
    }
}
