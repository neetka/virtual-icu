@extends('layouts.app')
@section('title', 'Visit Requests')
@section('page-title', 'Visit Requests')
@section('sidebar-links')
<a href="{{ route('doctor.dashboard') }}" class="sidebar-link"><i class="fas fa-th-large w-5"></i> Dashboard</a>
<a href="{{ route('doctor.patients') }}" class="sidebar-link"><i class="fas fa-procedures w-5"></i> My Patients</a>
<a href="{{ route('doctor.visits') }}" class="sidebar-link active"><i class="fas fa-calendar-check w-5"></i> Visit Requests</a>
@endsection
@section('content')
<div class="card">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <h3 class="text-lg font-bold text-gray-800">Visit Requests for My Patients</h3>
        <form method="GET" class="flex gap-2">
            <select name="status" class="input-field !w-32 text-sm"><option value="">All Status</option><option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option><option value="approved" {{ request('status')=='approved'?'selected':'' }}>Approved</option><option value="rejected" {{ request('status')=='rejected'?'selected':'' }}>Rejected</option><option value="completed" {{ request('status')=='completed'?'selected':'' }}>Completed</option></select>
            <button class="btn-primary text-sm !px-4 !py-2">Filter</button>
        </form>
    </div>
    <div class="space-y-4">
        @forelse($requests as $req)
        <div class="p-5 bg-gray-50 rounded-xl border border-gray-100">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-2">
                <div>
                    <p class="font-semibold text-gray-800">{{ $req->familyMember->name ?? 'N/A' }} → {{ $req->patient->patient_name ?? 'N/A' }}</p>
                    <p class="text-sm text-gray-400"><i class="fas fa-clock mr-1"></i>{{ $req->visit_time->format('M d, Y • g:i A') }} <span class="mx-2">•</span> {{ $req->patient->icu_room ?? '' }}</p>
                </div>
                <span class="badge-{{ $req->status }}">{{ ucfirst($req->status) }}</span>
            </div>
            @if($req->notes)<p class="text-sm text-gray-500 italic mb-3">"{{ $req->notes }}"</p>@endif
            @if($req->status === 'pending')
            <div class="flex gap-2">
                <form method="POST" action="{{ route('doctor.visits.approve', $req) }}">@csrf<button class="btn-success text-xs"><i class="fas fa-check mr-1"></i>Approve</button></form>
                <form method="POST" action="{{ route('doctor.visits.reject', $req) }}">@csrf<button class="btn-danger text-xs"><i class="fas fa-times mr-1"></i>Reject</button></form>
            </div>
            @elseif($req->status === 'approved' && $req->meeting_link)
            <a href="{{ route('video.join', basename($req->meeting_link)) }}" class="btn-primary text-xs !px-4 !py-2"><i class="fas fa-video mr-1"></i>Join Meeting</a>
            @endif
        </div>
        @empty
        <p class="text-center text-gray-400 py-8">No visit requests found.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $requests->withQueryString()->links() }}</div>
</div>
@endsection
