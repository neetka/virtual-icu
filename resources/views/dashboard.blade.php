{{-- This view is not used - users are redirected to role-specific dashboards --}}
@php
    $user = auth()->user();
    $route = match($user->role) {
        'admin' => 'admin.dashboard',
        'doctor' => 'doctor.dashboard',
        default => 'family.dashboard',
    };
    header('Location: ' . route($route));
    exit;
@endphp
