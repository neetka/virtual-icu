@extends('layouts.app')
@section('title', 'Doctor Dashboard')
@section('page-title', 'Doctor Dashboard')
@section('page-subtitle', 'Manage your patients and visit requests')

@section('sidebar-links')
<a href="{{ route('doctor.dashboard') }}" class="sidebar-link active"><i class="fas fa-th-large w-5"></i> Dashboard</a>
<a href="{{ route('doctor.patients') }}" class="sidebar-link"><i class="fas fa-procedures w-5"></i> My Patients</a>
<a href="{{ route('doctor.visits') }}" class="sidebar-link"><i class="fas fa-calendar-check w-5"></i> Visit Requests</a>
@endsection

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-sm text-gray-400 font-medium">My Patients</p><p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['my_patients'] }}</p></div><div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center"><i class="fas fa-procedures text-blue-600"></i></div></div></div>
    <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-sm text-gray-400 font-medium">Pending Requests</p><p class="text-3xl font-bold text-amber-600 mt-1">{{ $stats['pending_requests'] }}</p></div><div class="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center"><i class="fas fa-clock text-amber-600"></i></div></div></div>
    <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-sm text-gray-400 font-medium">Approved Visits</p><p class="text-3xl font-bold text-emerald-600 mt-1">{{ $stats['approved_visits'] }}</p></div><div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center"><i class="fas fa-check-circle text-emerald-600"></i></div></div></div>
    <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-sm text-gray-400 font-medium">Completed</p><p class="text-3xl font-bold text-blue-600 mt-1">{{ $stats['completed_visits'] }}</p></div><div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center"><i class="fas fa-flag-checkered text-blue-600"></i></div></div></div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <!-- Pending Requests -->
    <div class="card">
        <h3 class="text-lg font-bold text-gray-800 mb-6">Pending Visit Requests</h3>
        <div class="space-y-3">
            @forelse($pendingRequests as $req)
            <div class="p-4 bg-gray-50 rounded-xl">
                <div class="flex items-center justify-between mb-3">
                    <div><p class="text-sm font-medium text-gray-700">{{ $req->familyMember->name ?? 'N/A' }}</p><p class="text-xs text-gray-400">Patient: {{ $req->patient->patient_name ?? 'N/A' }} • {{ $req->visit_time->format('M d, g:i A') }}</p></div>
                    <span class="badge-pending">Pending</span>
                </div>
                @if($req->notes)<p class="text-xs text-gray-500 mb-3 italic">"{{ $req->notes }}"</p>@endif
                <div class="flex gap-2">
                    <form method="POST" action="{{ route('doctor.visits.approve', $req) }}">@csrf<button class="btn-success text-xs !px-3 !py-1.5"><i class="fas fa-check mr-1"></i> Approve</button></form>
                    <form method="POST" action="{{ route('doctor.visits.reject', $req) }}">@csrf<button class="btn-danger text-xs !px-3 !py-1.5"><i class="fas fa-times mr-1"></i> Reject</button></form>
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-4">No pending requests.</p>
            @endforelse
        </div>
    </div>

    <!-- Upcoming Visits -->
    <div class="card">
        <h3 class="text-lg font-bold text-gray-800 mb-6">Upcoming Visits</h3>
        <div class="space-y-3">
            @forelse($upcomingVisits as $visit)
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                <div>
                    <p class="text-sm font-medium text-gray-700">{{ $visit->patient->patient_name }}</p>
                    <p class="text-xs text-gray-400">Family: {{ $visit->familyMember->name ?? 'N/A' }} • {{ $visit->visit_time->format('M d, g:i A') }}</p>
                </div>
                @if($visit->meeting_link)
                <a href="{{ route('video.join', basename($visit->meeting_link)) }}" class="btn-primary text-xs !px-3 !py-1.5"><i class="fas fa-video mr-1"></i> Join</a>
                @endif
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-4">No upcoming visits.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
