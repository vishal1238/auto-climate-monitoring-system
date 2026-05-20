@extends('layouts.main')
@section('title', 'Profile')
@section('page-title', 'Profile Settings')

@section('content')
    <div class="glass-card p-3 p-lg-4 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="avatar-dot" style="width: 58px; height: 58px; font-size: 1.25rem;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h4 class="mb-1 fw-bold">My Profile</h4>
                <p class="text-muted mb-0">Manage your account information and security settings.</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-6">
            @include('profile.partials.update-profile-information-form')
        </div>
        <div class="col-xl-6">
            @include('profile.partials.update-password-form')
        </div>
        <div class="col-12">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
@endsection
