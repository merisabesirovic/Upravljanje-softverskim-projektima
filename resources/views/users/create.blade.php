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
        <h1>Create New User</h1>
    </div>

    @if($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="user-form-container">
        <form method="POST" action="{{ route('users.store') }}" class="user-form">
            @csrf
            @can('users-create')
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required/>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required/>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required/>
            </div>

            <div class="form-group">
                <label for="roles">Roles</label>
                <select name="roles" id="roles" required>
                    <option value="" disabled selected>Select a role</option>
                    @foreach ($roles as $role)
                    <option value="{{ $role->name }}" {{ old('roles') == $role->name ? 'selected' : '' }}>
                        {{ ucfirst($role->name) }}
                    </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">Create User</button>
            @else
            <div class="alert alert-warning">
                You don't have permission to create users.
            </div>
            @endcan
        </form>
    </div>
</div>
@endsection