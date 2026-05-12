@extends('layouts.app')
@section('title', 'Manage Patients')
@section('page-title', 'Patient Management')
@section('sidebar-links')
<a href="{{ route('admin.dashboard') }}" class="sidebar-link"><i class="fas fa-th-large w-5"></i> Dashboard</a>
<a href="{{ route('admin.users') }}" class="sidebar-link"><i class="fas fa-users w-5"></i> Users</a>
<a href="{{ route('admin.patients.index') }}" class="sidebar-link active"><i class="fas fa-procedures w-5"></i> Patients</a>
<a href="{{ route('admin.visits') }}" class="sidebar-link"><i class="fas fa-calendar-check w-5"></i> Visit Requests</a>
@endsection
@section('content')
<div class="card">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <h3 class="text-lg font-bold text-gray-800">All Patients</h3>
        <div class="flex gap-2 flex-wrap">
            <form method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search patients..." class="input-field !w-44 text-sm">
                <select name="icu_room" class="input-field !w-32 text-sm"><option value="">All Rooms</option>@foreach($icuRooms as $room)<option value="{{ $room }}" {{ request('icu_room')==$room?'selected':'' }}>{{ $room }}</option>@endforeach</select>
                <button class="btn-primary text-sm !px-4 !py-2">Filter</button>
            </form>
            <a href="{{ route('admin.patients.create') }}" class="btn-primary text-sm !px-4 !py-2"><i class="fas fa-plus mr-1"></i> Add Patient</a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead><tr class="border-b border-gray-100"><th class="table-header">Patient</th><th class="table-header">ICU Room</th><th class="table-header">Condition</th><th class="table-header">Doctor</th><th class="table-header">Family</th><th class="table-header">Status</th><th class="table-header">Actions</th></tr></thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($patients as $patient)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="table-cell font-medium">{{ $patient->patient_name }}</td>
                    <td class="table-cell"><span class="inline-flex items-center px-2 py-0.5 bg-blue-50 text-blue-700 rounded text-xs font-medium">{{ $patient->icu_room }}</span></td>
                    <td class="table-cell text-gray-500 max-w-xs truncate">{{ $patient->condition ?: '—' }}</td>
                    <td class="table-cell">{{ $patient->doctor->name ?? '—' }}</td>
                    <td class="table-cell">{{ $patient->familyMember->name ?? '—' }}</td>
                    <td class="table-cell"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $patient->status === 'critical' ? 'bg-red-100 text-red-700' : ($patient->status === 'discharged' ? 'bg-gray-100 text-gray-600' : 'bg-emerald-100 text-emerald-700') }}">{{ ucfirst($patient->status) }}</span></td>
                    <td class="table-cell">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.patients.edit', $patient) }}" class="text-blue-600 hover:text-blue-700"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('admin.patients.delete', $patient) }}" onsubmit="return confirm('Delete this patient?')">@csrf @method('DELETE')<button class="text-red-500 hover:text-red-600"><i class="fas fa-trash"></i></button></form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="table-cell text-center text-gray-400">No patients found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $patients->withQueryString()->links() }}</div>
</div>
@endsection
