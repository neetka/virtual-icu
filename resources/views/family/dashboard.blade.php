@extends('layouts.app')
@section('title', 'Family Dashboard')
@section('page-title', 'Family Dashboard')
@section('page-subtitle', 'Stay connected with your loved ones')

@section('sidebar-links')
<a href="{{ route('family.dashboard') }}" class="sidebar-link active"><i class="fas fa-th-large w-5"></i> Dashboard</a>
<a href="{{ route('family.patients') }}" class="sidebar-link"><i class="fas fa-procedures w-5"></i> My Patients</a>
<a href="{{ route('family.request-visit') }}" class="sidebar-link"><i class="fas fa-plus-circle w-5"></i> Request Visit</a>
<a href="{{ route('family.visits') }}" class="sidebar-link"><i class="fas fa-calendar-check w-5"></i> My Visits</a>
@endsection

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-sm text-gray-400 font-medium">Linked Patients</p><p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['linked_patients'] }}</p></div><div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center"><i class="fas fa-procedures text-blue-600"></i></div></div></div>
    <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-sm text-gray-400 font-medium">Pending Requests</p><p class="text-3xl font-bold text-amber-600 mt-1">{{ $stats['pending_requests'] }}</p></div><div class="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center"><i class="fas fa-clock text-amber-600"></i></div></div></div>
    <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-sm text-gray-400 font-medium">Approved Visits</p><p class="text-3xl font-bold text-emerald-600 mt-1">{{ $stats['approved_visits'] }}</p></div><div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center"><i class="fas fa-check-circle text-emerald-600"></i></div></div></div>
    <div class="stat-card"><div class="flex items-center justify-between"><div><p class="text-sm text-gray-400 font-medium">Completed</p><p class="text-3xl font-bold text-blue-600 mt-1">{{ $stats['completed_visits'] }}</p></div><div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center"><i class="fas fa-flag-checkered text-blue-600"></i></div></div></div>
</div>

<!-- Upcoming Visits -->
@if($upcomingVisits->count() > 0)
<div class="card mb-6">
    <h3 class="text-lg font-bold text-gray-800 mb-4"><i class="fas fa-video text-blue-500 mr-2"></i>Upcoming Visits</h3>
    <div class="grid sm:grid-cols-2 gap-4">
        @foreach($upcomingVisits as $visit)
        <div class="p-4 bg-blue-50 rounded-xl border border-blue-100">
            <p class="font-semibold text-gray-800">{{ $visit->patient->patient_name }}</p>
            <p class="text-sm text-gray-500 mt-1"><i class="fas fa-clock mr-1"></i>{{ $visit->visit_time->format('M d, Y • g:i A') }}</p>
            @if($visit->meeting_link)
            <a href="{{ route('video.join', basename($visit->meeting_link)) }}" class="btn-primary text-xs !px-4 !py-2 mt-3"><i class="fas fa-video mr-1"></i> Join Meeting</a>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endif

<div class="grid lg:grid-cols-2 gap-6">
    <!-- Linked Patients -->
    <div class="card">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-800">My Patients</h3>
            <a href="{{ route('family.patients') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">View All →</a>
        </div>
        <div class="space-y-3">
            @forelse($linkedPatients as $patient)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-blue-100 rounded-full flex items-center justify-center text-xs font-bold text-blue-600">{{ substr($patient->patient_name, 0, 1) }}</div>
                    <div><p class="text-sm font-medium text-gray-700">{{ $patient->patient_name }}</p><p class="text-xs text-gray-400">{{ $patient->icu_room }} • Dr. {{ $patient->doctor->name ?? 'N/A' }}</p></div>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $patient->status === 'critical' ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">{{ ucfirst($patient->status) }}</span>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-4">No linked patients yet.</p>
            @endforelse
        </div>
    </div>

    <!-- Recent Requests -->
    <div class="card">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-800">Recent Requests</h3>
            <a href="{{ route('family.request-visit') }}" class="btn-primary text-xs !px-3 !py-1.5"><i class="fas fa-plus mr-1"></i> New Request</a>
        </div>
        <div class="space-y-3">
            @forelse($myRequests as $req)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                <div><p class="text-sm font-medium text-gray-700">{{ $req->patient->patient_name ?? 'N/A' }}</p><p class="text-xs text-gray-400">{{ $req->visit_time->format('M d, g:i A') }}</p></div>
                <span class="badge-{{ $req->status }}">{{ ucfirst($req->status) }}</span>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-4">No requests yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
