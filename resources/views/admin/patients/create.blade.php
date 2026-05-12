@extends('layouts.app')
@section('title', 'Add Patient')
@section('page-title', 'Add New Patient')
@section('sidebar-links')
<a href="{{ route('admin.dashboard') }}" class="sidebar-link"><i class="fas fa-th-large w-5"></i> Dashboard</a>
<a href="{{ route('admin.users') }}" class="sidebar-link"><i class="fas fa-users w-5"></i> Users</a>
<a href="{{ route('admin.patients.index') }}" class="sidebar-link active"><i class="fas fa-procedures w-5"></i> Patients</a>
<a href="{{ route('admin.visits') }}" class="sidebar-link"><i class="fas fa-calendar-check w-5"></i> Visit Requests</a>
@endsection
@section('content')
<div class="max-w-2xl">
    <div class="card">
        <h3 class="text-lg font-bold text-gray-800 mb-6">Patient Information</h3>
        <form method="POST" action="{{ route('admin.patients.store') }}">
            @csrf
            <div class="space-y-4">
                <div><label class="block text-sm font-medium text-gray-600 mb-1.5">Patient Name</label><input type="text" name="patient_name" value="{{ old('patient_name') }}" class="input-field" required><x-input-error :messages="$errors->get('patient_name')" class="mt-1" /></div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-600 mb-1.5">ICU Room</label><input type="text" name="icu_room" value="{{ old('icu_room') }}" class="input-field" placeholder="ICU-101" required></div>
                    <div><label class="block text-sm font-medium text-gray-600 mb-1.5">Status</label><select name="status" class="input-field"><option value="admitted">Admitted</option><option value="critical">Critical</option><option value="discharged">Discharged</option></select></div>
                </div>
                <div><label class="block text-sm font-medium text-gray-600 mb-1.5">Condition</label><textarea name="condition" rows="3" class="input-field">{{ old('condition') }}</textarea></div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-600 mb-1.5">Attending Doctor</label><select name="doctor_id" class="input-field" required><option value="">Select Doctor</option>@foreach($doctors as $doc)<option value="{{ $doc->id }}">{{ $doc->name }}</option>@endforeach</select></div>
                    <div><label class="block text-sm font-medium text-gray-600 mb-1.5">Family Member</label><select name="family_member_id" class="input-field"><option value="">Select Family Member</option>@foreach($families as $fam)<option value="{{ $fam->id }}">{{ $fam->name }}</option>@endforeach</select></div>
                </div>
                <div><label class="block text-sm font-medium text-gray-600 mb-1.5">Admission Date</label><input type="date" name="admission_date" value="{{ old('admission_date', date('Y-m-d')) }}" class="input-field"></div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="submit" class="btn-primary">Add Patient</button>
                <a href="{{ route('admin.patients.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
