@extends('layouts.app')
@section('title', 'Visit Requests')
@section('page-title', 'Visit Requests')
@section('sidebar-links')
<a href="{{ route('admin.dashboard') }}" class="sidebar-link"><i class="fas fa-th-large w-5"></i> Dashboard</a>
<a href="{{ route('admin.users') }}" class="sidebar-link"><i class="fas fa-users w-5"></i> Users</a>
<a href="{{ route('admin.patients.index') }}" class="sidebar-link"><i class="fas fa-procedures w-5"></i> Patients</a>
<a href="{{ route('admin.visits') }}" class="sidebar-link active"><i class="fas fa-calendar-check w-5"></i> Visit Requests</a>
@endsection
@section('content')
<div class="card">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <h3 class="text-lg font-bold text-gray-800">All Visit Requests</h3>
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="input-field !w-44 text-sm">
            <select name="status" class="input-field !w-32 text-sm"><option value="">All Status</option><option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option><option value="approved" {{ request('status')=='approved'?'selected':'' }}>Approved</option><option value="rejected" {{ request('status')=='rejected'?'selected':'' }}>Rejected</option><option value="completed" {{ request('status')=='completed'?'selected':'' }}>Completed</option></select>
            <button class="btn-primary text-sm !px-4 !py-2">Filter</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead><tr class="border-b border-gray-100"><th class="table-header">Family Member</th><th class="table-header">Patient</th><th class="table-header">Visit Time</th><th class="table-header">Status</th><th class="table-header">Notes</th><th class="table-header">Actions</th></tr></thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($requests as $req)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="table-cell font-medium">{{ $req->familyMember->name ?? 'N/A' }}</td>
                    <td class="table-cell">{{ $req->patient->patient_name ?? 'N/A' }}</td>
                    <td class="table-cell">{{ $req->visit_time->format('M d, Y g:i A') }}</td>
                    <td class="table-cell"><span class="badge-{{ $req->status }}">{{ ucfirst($req->status) }}</span></td>
                    <td class="table-cell text-gray-500 max-w-xs truncate">{{ $req->notes ?: '—' }}</td>
                    <td class="table-cell">
                        @if($req->status === 'pending')
                        <div class="flex gap-2">
                            <form method="POST" action="{{ route('admin.visits.approve', $req) }}">@csrf<button class="btn-success text-xs !px-3 !py-1"><i class="fas fa-check mr-1"></i>Approve</button></form>
                            <form method="POST" action="{{ route('admin.visits.reject', $req) }}">@csrf<button class="btn-danger text-xs !px-3 !py-1"><i class="fas fa-times mr-1"></i>Reject</button></form>
                        </div>
                        @elseif($req->status === 'approved' && $req->meeting_link)
                        <a href="{{ route('video.join', basename($req->meeting_link)) }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium"><i class="fas fa-video mr-1"></i>Join</a>
                        @else
                        <span class="text-gray-400 text-sm">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="table-cell text-center text-gray-400">No visit requests found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $requests->withQueryString()->links() }}</div>
</div>
@endsection
