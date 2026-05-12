@extends('layouts.app')
@section('title', 'Edit User')
@section('page-title', 'Edit User')
@section('sidebar-links')
<a href="{{ route('admin.dashboard') }}" class="sidebar-link"><i class="fas fa-th-large w-5"></i> Dashboard</a>
<a href="{{ route('admin.users') }}" class="sidebar-link active"><i class="fas fa-users w-5"></i> Users</a>
<a href="{{ route('admin.patients.index') }}" class="sidebar-link"><i class="fas fa-procedures w-5"></i> Patients</a>
<a href="{{ route('admin.visits') }}" class="sidebar-link"><i class="fas fa-calendar-check w-5"></i> Visit Requests</a>
@endsection
@section('content')
<div class="max-w-2xl">
    <div class="card">
        <h3 class="text-lg font-bold text-gray-800 mb-6">Edit User: {{ $user->name }}</h3>
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf @method('PUT')
            <div class="space-y-4">
                <div><label class="block text-sm font-medium text-gray-600 mb-1.5">Name</label><input type="text" name="name" value="{{ old('name', $user->name) }}" class="input-field" required><x-input-error :messages="$errors->get('name')" class="mt-1" /></div>
                <div><label class="block text-sm font-medium text-gray-600 mb-1.5">Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" class="input-field" required><x-input-error :messages="$errors->get('email')" class="mt-1" /></div>
                <div><label class="block text-sm font-medium text-gray-600 mb-1.5">Role</label><select name="role" class="input-field"><option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option><option value="doctor" {{ $user->role=='doctor'?'selected':'' }}>Doctor</option><option value="family" {{ $user->role=='family'?'selected':'' }}>Family</option></select></div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="submit" class="btn-primary">Update User</button>
                <a href="{{ route('admin.users') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
