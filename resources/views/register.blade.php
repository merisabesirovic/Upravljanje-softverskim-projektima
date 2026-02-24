@extends('layouts.app')

@section('title', 'Register - FitPro')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection

@section('content')
    <form class="form" method="POST" action="{{ route('register.store') }}" id="registerForm">
        @csrf
        
        <!-- Display Success Message -->
        @if(session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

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

        <label>Name</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}" required/>
        <div class="error-message" id="nameError"></div>

        <label>Email</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}" required/>
        <div class="error-message" id="emailError"></div>

        <label>Password</label>
        <input type="password" name="password" id="password" required/>
        <div class="error-message" id="passwordError"></div>

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" id="confirmPassword" required/>
        <div class="error-message" id="confirmPasswordError"></div>

        <label>Roles</label>
        <select name="roles" id="roles" required>
            @foreach ($roles as $role)
                <option value="{{ $role->name }}">{{ $role->name }}</option>
            @endforeach
        </select>
        <div class="error-message" id="rolesError"></div>

        <button type="submit" id="submitButton">Submit</button>
    </form>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('registerForm');
        const submitButton = document.getElementById('submitButton');
        
        // Form submission
        form.addEventListener('submit', function(e) {
            // Simple validation
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const roles = document.getElementById('roles').value;

            let isValid = true;

            // Clear previous errors
            document.querySelectorAll('.error-message').forEach(el => {
                el.textContent = '';
                el.style.display = 'none';
            });

            // Name validation
            if (!name) {
                showError('nameError', 'Name is required');
                isValid = false;
            }

            // Email validation
            if (!email) {
                showError('emailError', 'Email is required');
                isValid = false;
            } else if (!isValidEmail(email)) {
                showError('emailError', 'Please enter a valid email');
                isValid = false;
            }

            // Password validation
            if (!password) {
                showError('passwordError', 'Password is required');
                isValid = false;
            } else if (password.length < 8) {
                showError('passwordError', 'Password must be at least 8 characters');
                isValid = false;
            }

            // Confirm password validation
            if (!confirmPassword) {
                showError('confirmPasswordError', 'Please confirm your password');
                isValid = false;
            } else if (password !== confirmPassword) {
                showError('confirmPasswordError', 'Passwords do not match');
                isValid = false;
            }

            // Roles validation
            if (!roles) {
                showError('rolesError', 'Please select a role');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            } else {
                // Show loading state
                submitButton.disabled = true;
                submitButton.textContent = 'Submitting...';
            }
        });

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function showError(elementId, message) {
            const errorElement = document.getElementById(elementId);
            if (errorElement) {
                errorElement.textContent = message;
                errorElement.style.display = 'block';
            }
        }
    });
    </script>

    <style>
    .error-message {
        color: #e74c3c;
        font-size: 0.875rem;
        margin-top: 5px;
        margin-bottom: 10px;
        display: none;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 4px solid #155724;
    }

    .alert-error {
        background: #f8d7da;
        color: #721c24;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 4px solid #721c24;
    }

    .error-list {
        margin: 0;
        padding-left: 20px;
    }
    </style>
@endsection