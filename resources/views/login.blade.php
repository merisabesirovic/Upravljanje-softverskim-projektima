@extends('layouts.app')

@section('title', 'Login - FitPro')
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection
@section('content')

<form class="form" method='POST' action="{{ route('login.attempt') }}">
    @csrf
    
    <!-- Display Error Messages -->
    @if($errors->any())
        <div class="alert alert-error">
            <ul class="error-list">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}"/>
    <input type="password" name="password" placeholder="Password"/>
    <button type="submit">submit</button>
</form>
@endsection