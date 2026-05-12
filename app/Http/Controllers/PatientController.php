<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::with(['doctor', 'familyMember']);

        if ($request->filled('search')) {
            $query->where('patient_name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('icu_room')) {
            $query->where('icu_room', $request->icu_room);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $patients = $query->latest()->paginate(15);
        $doctors = User::where('role', 'doctor')->get();
        $families = User::where('role', 'family')->get();
        $icuRooms = Patient::distinct()->pluck('icu_room');

        return view('admin.patients.index', compact('patients', 'doctors', 'families', 'icuRooms'));
    }

    public function create()
    {
        $doctors = User::where('role', 'doctor')->get();
        $families = User::where('role', 'family')->get();
        return view('admin.patients.create', compact('doctors', 'families'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_name' => 'required|string|max:255',
            'icu_room' => 'required|string|max:50',
            'condition' => 'nullable|string',
            'status' => 'required|in:admitted,discharged,critical',
            'doctor_id' => 'required|exists:users,id',
            'family_member_id' => 'nullable|exists:users,id',
            'admission_date' => 'nullable|date',
        ]);

        Patient::create($request->all());
        return redirect()->route('admin.patients.index')->with('success', 'Patient added successfully.');
    }

    public function edit(Patient $patient)
    {
        $doctors = User::where('role', 'doctor')->get();
        $families = User::where('role', 'family')->get();
        return view('admin.patients.edit', compact('patient', 'doctors', 'families'));
    }

    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'patient_name' => 'required|string|max:255',
            'icu_room' => 'required|string|max:50',
            'condition' => 'nullable|string',
            'status' => 'required|in:admitted,discharged,critical',
            'doctor_id' => 'required|exists:users,id',
            'family_member_id' => 'nullable|exists:users,id',
            'admission_date' => 'nullable|date',
        ]);

        $patient->update($request->all());
        return redirect()->route('admin.patients.index')->with('success', 'Patient updated successfully.');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('admin.patients.index')->with('success', 'Patient deleted successfully.');
    }
}
