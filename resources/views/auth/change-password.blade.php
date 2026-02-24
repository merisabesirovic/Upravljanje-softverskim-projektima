@extends('layouts.app')

@section('title', 'Profile - FitPro')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2>Change your password</h2>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form class="form" method="POST" action="{{ route('password.update') }}">
                @csrf

                    <label for="current_password" class="form-label">Current Password</label>
                    <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                           id="current_password" name="current_password" required>
                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <label for="new_password" class="form-label">New Password</label>
                    <input type="password" class="form-control @error('new_password') is-invalid @enderror" 
                           id="new_password" name="new_password" required minlength="8">
                    @error('new_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <label for="new_password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" 
                           id="new_password_confirmation" name="new_password_confirmation" required>

                <button type="submit" class="btn btn-primary">Change Password</button>
                <a href="{{ url('/') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
