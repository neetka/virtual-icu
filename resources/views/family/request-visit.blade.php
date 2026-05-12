@extends('layouts.app')
@section('title', 'Request Visit')
@section('page-title', 'Request Virtual Visit')
@section('sidebar-links')
<a href="{{ route('family.dashboard') }}" class="sidebar-link"><i class="fas fa-th-large w-5"></i> Dashboard</a>
<a href="{{ route('family.patients') }}" class="sidebar-link"><i class="fas fa-procedures w-5"></i> My Patients</a>
<a href="{{ route('family.request-visit') }}" class="sidebar-link active"><i class="fas fa-plus-circle w-5"></i> Request Visit</a>
<a href="{{ route('family.visits') }}" class="sidebar-link"><i class="fas fa-calendar-check w-5"></i> My Visits</a>
@endsection
@section('content')
<div class="max-w-2xl">
    <div class="card">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center"><i class="fas fa-video text-blue-600 text-xl"></i></div>
            <div><h3 class="text-lg font-bold text-gray-800">Schedule a Virtual Visit</h3><p class="text-sm text-gray-400">Select your patient and preferred time</p></div>
        </div>
        @if($patients->isEmpty())
        <div class="text-center py-8"><p class="text-gray-400">No patients are linked to your account.</p><p class="text-sm text-gray-400 mt-1">Please contact an administrator.</p></div>
        @else
        <form method="POST" action="{{ route('family.store-visit') }}">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1.5">Select Patient</label>
                    <select name="patient_id" class="input-field" required>
                        <option value="">Choose a patient</option>
                        @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id')==$patient->id?'selected':'' }}>{{ $patient->patient_name }} ({{ $patient->icu_room }})</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('patient_id')" class="mt-1" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1.5">Preferred Visit Time</label>
                    <input type="datetime-local" name="visit_time" value="{{ old('visit_time') }}" class="input-field" required min="{{ now()->addHour()->format('Y-m-d\TH:i') }}">
                    <x-input-error :messages="$errors->get('visit_time')" class="mt-1" />
                    <p class="text-xs text-gray-400 mt-1">Must be at least 1 hour from now</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1.5">Notes for the Doctor (Optional)</label>
                    <textarea name="notes" rows="3" class="input-field" placeholder="Any special message or request...">{{ old('notes') }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn-primary w-full justify-center mt-6"><i class="fas fa-paper-plane mr-2"></i>Submit Visit Request</button>
        </form>
        @endif
    </div>
</div>
@endsection
