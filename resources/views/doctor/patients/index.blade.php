@extends('layouts.app')
@section('title', 'My Patients')
@section('page-title', 'My Patients')
@section('sidebar-links')
<a href="{{ route('doctor.dashboard') }}" class="sidebar-link"><i class="fas fa-th-large w-5"></i> Dashboard</a>
<a href="{{ route('doctor.patients') }}" class="sidebar-link active"><i class="fas fa-procedures w-5"></i> My Patients</a>
<a href="{{ route('doctor.visits') }}" class="sidebar-link"><i class="fas fa-calendar-check w-5"></i> Visit Requests</a>
@endsection
@section('content')
<div class="card">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <h3 class="text-lg font-bold text-gray-800">My Assigned Patients</h3>
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="input-field !w-48 text-sm">
            <button class="btn-primary text-sm !px-4 !py-2">Search</button>
        </form>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($patients as $patient)
        <div class="card !p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-sm font-bold text-blue-600">{{ substr($patient->patient_name, 0, 1) }}</div>
                <div><p class="font-semibold text-gray-800">{{ $patient->patient_name }}</p><p class="text-xs text-gray-400">{{ $patient->icu_room }}</p></div>
            </div>
            <p class="text-sm text-gray-500 mb-3">{{ Str::limit($patient->condition, 80) ?: 'No condition noted' }}</p>
            <div class="flex items-center justify-between">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $patient->status === 'critical' ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">{{ ucfirst($patient->status) }}</span>
                <span class="text-xs text-gray-400">{{ $patient->admission_date?->format('M d, Y') }}</span>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center text-gray-400 py-8">No patients assigned to you yet.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $patients->withQueryString()->links() }}</div>
</div>
@endsection
