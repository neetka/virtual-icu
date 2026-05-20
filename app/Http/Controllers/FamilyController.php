<?php

namespace App\Http\Controllers;

use App\Mail\VisitRequestSubmitted;
use App\Models\Patient;
use App\Models\VisitRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class FamilyController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        $stats = [
            'linked_patients' => Patient::where('family_member_id', $user->id)->count(),
            'pending_requests' => VisitRequest::where('family_member_id', $user->id)->where('status', 'pending')->count(),
            'approved_visits' => VisitRequest::where('family_member_id', $user->id)->where('status', 'approved')->count(),
            'completed_visits' => VisitRequest::where('family_member_id', $user->id)->where('status', 'completed')->count(),
        ];

        $linkedPatients = Patient::with('doctor')
            ->where('family_member_id', $user->id)
            ->get();

        $myRequests = VisitRequest::with(['patient', 'patient.doctor'])
            ->where('family_member_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        $upcomingVisits = VisitRequest::with(['patient'])
            ->where('family_member_id', $user->id)
            ->where('status', 'approved')
            ->where('visit_time', '>=', now())
            ->orderBy('visit_time')
            ->take(5)
            ->get();

        return view('family.dashboard', compact('stats', 'linkedPatients', 'myRequests', 'upcomingVisits'));
    }

    public function patients()
    {
        $patients = Patient::with('doctor')
            ->where('family_member_id', auth()->id())
            ->get();

        return view('family.patients', compact('patients'));
    }

    public function requestVisit()
    {
        $patients = Patient::where('family_member_id', auth()->id())->get();
        return view('family.request-visit', compact('patients'));
    }

    public function storeVisitRequest(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'visit_time' => 'required|date|after:now',
            'notes' => 'nullable|string|max:500',
        ]);

        // Verify patient belongs to this family member
        $patient = Patient::where('id', $request->patient_id)
            ->where('family_member_id', auth()->id())
            ->firstOrFail();

        $visitRequest = VisitRequest::create([
            'family_member_id' => auth()->id(),
            'patient_id' => $request->patient_id,
            'visit_time' => $request->visit_time,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        if ($patient->doctor && $patient->doctor->email) {
            Mail::to($patient->doctor->email)->send(new VisitRequestSubmitted($visitRequest));
        }

        return redirect()->route('family.dashboard')->with('success', 'Visit request submitted successfully. Your doctor has been notified.');
    }

    public function myVisits(Request $request)
    {
        $query = VisitRequest::with(['patient', 'patient.doctor'])
            ->where('family_member_id', auth()->id());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $visits = $query->latest()->paginate(15);
        return view('family.visits', compact('visits'));
    }
}
