@extends('layouts.app')
@section('title', 'My Patients')
@section('page-title', 'My Patients')
@section('sidebar-links')
<a href="{{ route('family.dashboard') }}" class="sidebar-link"><i class="fas fa-th-large w-5"></i> Dashboard</a>
<a href="{{ route('family.patients') }}" class="sidebar-link active"><i class="fas fa-procedures w-5"></i> My Patients</a>
<a href="{{ route('family.request-visit') }}" class="sidebar-link"><i class="fas fa-plus-circle w-5"></i> Request Visit</a>
<a href="{{ route('family.visits') }}" class="sidebar-link"><i class="fas fa-calendar-check w-5"></i> My Visits</a>
@endsection
@section('content')
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($patients as $patient)
    <div class="card">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-lg font-bold text-blue-600">{{ substr($patient->patient_name, 0, 1) }}</div>
            <div><p class="font-bold text-gray-800">{{ $patient->patient_name }}</p><p class="text-xs text-gray-400">{{ $patient->icu_room }}</p></div>
        </div>
        <div class="space-y-2 mb-4">
            <div class="flex items-center text-sm"><span class="text-gray-400 w-24">Condition:</span><span class="text-gray-700">{{ Str::limit($patient->condition, 60) ?: '—' }}</span></div>
            <div class="flex items-center text-sm"><span class="text-gray-400 w-24">Doctor:</span><span class="text-gray-700">{{ $patient->doctor->name ?? '—' }}</span></div>
            <div class="flex items-center text-sm"><span class="text-gray-400 w-24">Admitted:</span><span class="text-gray-700">{{ $patient->admission_date?->format('M d, Y') ?? '—' }}</span></div>
            <div class="flex items-center text-sm"><span class="text-gray-400 w-24">Status:</span><span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $patient->status === 'critical' ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">{{ ucfirst($patient->status) }}</span></div>
        </div>
        <a href="{{ route('family.request-visit') }}" class="btn-primary w-full justify-center text-sm !py-2.5"><i class="fas fa-video mr-2"></i>Request Visit</a>
    </div>
    @empty
    <div class="col-span-full text-center py-12"><div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4"><i class="fas fa-procedures text-gray-300 text-2xl"></i></div><p class="text-gray-400">No patients linked to your account yet.</p><p class="text-sm text-gray-400 mt-1">An administrator will link you to your patient.</p></div>
    @endforelse
</div>
@endsection
