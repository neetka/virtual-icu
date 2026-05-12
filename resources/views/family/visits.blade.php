@extends('layouts.app')
@section('title', 'My Visits')
@section('page-title', 'My Visits')
@section('sidebar-links')
<a href="{{ route('family.dashboard') }}" class="sidebar-link"><i class="fas fa-th-large w-5"></i> Dashboard</a>
<a href="{{ route('family.patients') }}" class="sidebar-link"><i class="fas fa-procedures w-5"></i> My Patients</a>
<a href="{{ route('family.request-visit') }}" class="sidebar-link"><i class="fas fa-plus-circle w-5"></i> Request Visit</a>
<a href="{{ route('family.visits') }}" class="sidebar-link active"><i class="fas fa-calendar-check w-5"></i> My Visits</a>
@endsection
@section('content')
<div class="card">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <h3 class="text-lg font-bold text-gray-800">Visit History</h3>
        <div class="flex gap-2">
            <form method="GET" class="flex gap-2">
                <select name="status" class="input-field !w-32 text-sm"><option value="">All</option><option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option><option value="approved" {{ request('status')=='approved'?'selected':'' }}>Approved</option><option value="rejected" {{ request('status')=='rejected'?'selected':'' }}>Rejected</option><option value="completed" {{ request('status')=='completed'?'selected':'' }}>Completed</option></select>
                <button class="btn-primary text-sm !px-4 !py-2">Filter</button>
            </form>
            <a href="{{ route('family.request-visit') }}" class="btn-primary text-sm !px-4 !py-2"><i class="fas fa-plus mr-1"></i>New</a>
        </div>
    </div>
    <div class="space-y-4">
        @forelse($visits as $visit)
        <div class="p-5 bg-gray-50 rounded-xl border border-gray-100">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <div>
                    <p class="font-semibold text-gray-800">{{ $visit->patient->patient_name ?? 'N/A' }}</p>
                    <p class="text-sm text-gray-400 mt-1"><i class="fas fa-clock mr-1"></i>{{ $visit->visit_time->format('M d, Y • g:i A') }}</p>
                    @if($visit->notes)<p class="text-sm text-gray-500 mt-2 italic">"{{ $visit->notes }}"</p>@endif
                    @if($visit->rejection_reason)<p class="text-sm text-red-500 mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $visit->rejection_reason }}</p>@endif
                </div>
                <div class="flex items-center gap-3">
                    <span class="badge-{{ $visit->status }}">{{ ucfirst($visit->status) }}</span>
                    @if($visit->status === 'approved' && $visit->meeting_link)
                    <a href="{{ route('video.join', basename($visit->meeting_link)) }}" class="btn-primary text-xs !px-4 !py-2"><i class="fas fa-video mr-1"></i>Join</a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-8 text-gray-400">No visits found. <a href="{{ route('family.request-visit') }}" class="text-blue-600 font-medium">Request one now →</a></div>
        @endforelse
    </div>
    <div class="mt-6">{{ $visits->withQueryString()->links() }}</div>
</div>
@endsection
