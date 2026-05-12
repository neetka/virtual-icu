@extends('layouts.app')
@section('title', 'Edit Patient')
@section('page-title', 'Edit Patient')
@section('sidebar-links')
<a href="{{ route('admin.dashboard') }}" class="sidebar-link"><i class="fas fa-th-large w-5"></i> Dashboard</a>
<a href="{{ route('admin.users') }}" class="sidebar-link"><i class="fas fa-users w-5"></i> Users</a>
<a href="{{ route('admin.patients.index') }}" class="sidebar-link active"><i class="fas fa-procedures w-5"></i> Patients</a>
<a href="{{ route('admin.visits') }}" class="sidebar-link"><i class="fas fa-calendar-check w-5"></i> Visit Requests</a>
@endsection
@section('content')
<div class="max-w-2xl">
    <div class="card">
        <h3 class="text-lg font-bold text-gray-800 mb-6">Edit: {{ $patient->patient_name }}</h3>
        <form method="POST" action="{{ route('admin.patients.update', $patient) }}">
            @csrf @method('PUT')
            <div class="space-y-4">
                <div><label class="block text-sm font-medium text-gray-600 mb-1.5">Patient Name</label><input type="text" name="patient_name" value="{{ old('patient_name', $patient->patient_name) }}" class="input-field" required></div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-600 mb-1.5">ICU Room</label><input type="text" name="icu_room" value="{{ old('icu_room', $patient->icu_room) }}" class="input-field" required></div>
                    <div><label class="block text-sm font-medium text-gray-600 mb-1.5">Status</label><select name="status" class="input-field"><option value="admitted" {{ $patient->status=='admitted'?'selected':'' }}>Admitted</option><option value="critical" {{ $patient->status=='critical'?'selected':'' }}>Critical</option><option value="discharged" {{ $patient->status=='discharged'?'selected':'' }}>Discharged</option></select></div>
                </div>
                <div><label class="block text-sm font-medium text-gray-600 mb-1.5">Condition</label><textarea name="condition" rows="3" class="input-field">{{ old('condition', $patient->condition) }}</textarea></div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-600 mb-1.5">Attending Doctor</label><select name="doctor_id" class="input-field" required><option value="">Select</option>@foreach($doctors as $doc)<option value="{{ $doc->id }}" {{ $patient->doctor_id==$doc->id?'selected':'' }}>{{ $doc->name }}</option>@endforeach</select></div>
                    <div><label class="block text-sm font-medium text-gray-600 mb-1.5">Family Member</label><select name="family_member_id" class="input-field"><option value="">None</option>@foreach($families as $fam)<option value="{{ $fam->id }}" {{ $patient->family_member_id==$fam->id?'selected':'' }}>{{ $fam->name }}</option>@endforeach</select></div>
                </div>
                <div><label class="block text-sm font-medium text-gray-600 mb-1.5">Admission Date</label><input type="date" name="admission_date" value="{{ old('admission_date', $patient->admission_date?->format('Y-m-d')) }}" class="input-field"></div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="submit" class="btn-primary">Update Patient</button>
                <a href="{{ route('admin.patients.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
