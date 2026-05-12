@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')
@section('page-subtitle', 'Overview of the Virtual ICU platform')

@section('sidebar-links')
<a href="{{ route('admin.dashboard') }}" class="sidebar-link active"><i class="fas fa-th-large w-5"></i> Dashboard</a>
<a href="{{ route('admin.users') }}" class="sidebar-link"><i class="fas fa-users w-5"></i> Users</a>
<a href="{{ route('admin.patients.index') }}" class="sidebar-link"><i class="fas fa-procedures w-5"></i> Patients</a>
<a href="{{ route('admin.visits') }}" class="sidebar-link"><i class="fas fa-calendar-check w-5"></i> Visit Requests</a>
@endsection

@section('content')
<!-- Stats -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-sm text-gray-400 font-medium">Total Patients</p><p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_patients'] }}</p></div><div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center"><i class="fas fa-procedures text-blue-600"></i></div></div></div>
    <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-sm text-gray-400 font-medium">Active Doctors</p><p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_doctors'] }}</p></div><div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center"><i class="fas fa-user-md text-emerald-600"></i></div></div></div>
    <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-sm text-gray-400 font-medium">Family Members</p><p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_families'] }}</p></div><div class="w-12 h-12 bg-purple-100 rounded-2xl flex items-center justify-center"><i class="fas fa-users text-purple-600"></i></div></div></div>
    <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-sm text-gray-400 font-medium">Pending Requests</p><p class="text-3xl font-bold text-amber-600 mt-1">{{ $stats['pending_requests'] }}</p></div><div class="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center"><i class="fas fa-clock text-amber-600"></i></div></div></div>
    <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-sm text-gray-400 font-medium">Approved Visits</p><p class="text-3xl font-bold text-emerald-600 mt-1">{{ $stats['approved_visits'] }}</p></div><div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center"><i class="fas fa-check-circle text-emerald-600"></i></div></div></div>
    <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-sm text-gray-400 font-medium">Completed Visits</p><p class="text-3xl font-bold text-blue-600 mt-1">{{ $stats['completed_visits'] }}</p></div><div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center"><i class="fas fa-flag-checkered text-blue-600"></i></div></div></div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <!-- Recent Requests -->
    <div class="card">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-800">Recent Visit Requests</h3>
            <a href="{{ route('admin.visits') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">View All →</a>
        </div>
        <div class="space-y-3">
            @forelse($recentRequests as $req)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-blue-100 rounded-full flex items-center justify-center text-xs font-bold text-blue-600">{{ substr($req->familyMember->name ?? 'N', 0, 1) }}</div>
                    <div>
                        <p class="text-sm font-medium text-gray-700">{{ $req->familyMember->name ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-400">Patient: {{ $req->patient->patient_name ?? 'N/A' }} • {{ $req->visit_time->format('M d, g:i A') }}</p>
                    </div>
                </div>
                <span class="badge-{{ $req->status }}">{{ ucfirst($req->status) }}</span>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-4">No visit requests yet.</p>
            @endforelse
        </div>
    </div>

    <!-- Recent Patients -->
    <div class="card">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-800">Recent Patients</h3>
            <a href="{{ route('admin.patients.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">View All →</a>
        </div>
        <div class="space-y-3">
            @forelse($recentPatients as $patient)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-emerald-100 rounded-full flex items-center justify-center text-xs font-bold text-emerald-600">{{ substr($patient->patient_name, 0, 1) }}</div>
                    <div>
                        <p class="text-sm font-medium text-gray-700">{{ $patient->patient_name }}</p>
                        <p class="text-xs text-gray-400">{{ $patient->icu_room }} • Dr. {{ $patient->doctor->name ?? 'Unassigned' }}</p>
                    </div>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $patient->status === 'critical' ? 'bg-red-100 text-red-700' : ($patient->status === 'discharged' ? 'bg-gray-100 text-gray-600' : 'bg-emerald-100 text-emerald-700') }}">{{ ucfirst($patient->status) }}</span>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-4">No patients yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
