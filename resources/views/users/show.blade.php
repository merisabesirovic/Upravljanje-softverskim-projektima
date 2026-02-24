@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/users.css') }}">
@endsection

@section('content')
<div class="users-container">
    <div class="back-nav">
        <a href="{{ route('users.index') }}" class="btn btn-secondary">← Back to Users</a>
    </div>

    <div class="users-header">
        <h1>User Details</h1>
        <div class="users-actions">
            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">Edit User</a>
            <a href="{{ route('users.index') }}" class="btn btn-primary">All Users</a>
        </div>
    </div>

    <div class="user-details">
        <div class="detail-grid">
            <div class="detail-item">
                <strong>Name</strong>
                <p>{{ $user->name }}</p>
            </div>
            <div class="detail-item">
                <strong>Email</strong>
                <p>{{ $user->email }}</p>
            </div>
            <div class="detail-item">
                <strong>Password</strong>
                <p>••••••••</p>
            </div>
            <div class="detail-item">
                <strong>Roles</strong>
                <p>
                    @foreach($user->getRoleNames() as $role)
                        <span class="role-badge">{{ $role }}</span>
                    @endforeach
                </p>
            </div>
        </div>
    </div>
</div>
@endsection