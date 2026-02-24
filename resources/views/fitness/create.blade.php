@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/fitness.css') }}">
@endsection

@section('content')
<div class="fitness-container">
    <div class="fitness-header">
        <h2>Create Your Fitness Profile</h2>
    </div>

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

    <!-- Display Success Message -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('fitness.store') }}" class="fitness-form" id="fitnessForm">
        @csrf

        <div class="form-group">
            <label for="height">Height (cm):</label>
            <input type="number" name="height" id="height" step="0.1" min="50" max="250" required>
            <div class="error-message" id="heightError"></div>
        </div>

        <div class="form-group">
            <label for="weight">Weight (kg):</label>
            <input type="number" name="weight" id="weight" step="0.1" min="20" max="300" required>
            <div class="error-message" id="weightError"></div>
        </div>

        <div class="form-group">
            <label for="age">Age:</label>
            <input type="number" name="age" id="age" min="12" max="120" required>
            <div class="error-message" id="ageError"></div>
        </div>

        <div class="form-group">
            <label for="gender">Gender:</label>
            <select name="gender" id="gender" required>
                <option value="male">Male</option>
                <option value="female">Female</option>
            </select>
            <div class="error-message" id="genderError"></div>
        </div>

        <div class="form-group">
            <label for="goal">Goal:</label>
            <select name="goal" id="goal" required>
                <option value="gain">Gain Weight</option>
                <option value="lose">Lose Weight</option>
                <option value="maintain">Maintain Weight</option>
            </select>
            <div class="error-message" id="goalError"></div>
        </div>

        <button type="submit" class="btn btn-create" id="submitButton">Save Profile</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('fitnessForm');
    const submitButton = document.getElementById('submitButton');
    
    form.addEventListener('submit', function(e) {
        const height = document.getElementById('height').value;
        const weight = document.getElementById('weight').value;
        const age = document.getElementById('age').value;
        const gender = document.getElementById('gender').value;
        const goal = document.getElementById('goal').value;

        let isValid = true;

        // Clear previous errors
        document.querySelectorAll('.error-message').forEach(el => {
            el.textContent = '';
        });

        // Height validation
        if (!height || height < 50 || height > 250) {
            document.getElementById('heightError').textContent = 'Please enter a valid height (50-250 cm)';
            isValid = false;
        }

        // Weight validation
        if (!weight || weight < 20 || weight > 300) {
            document.getElementById('weightError').textContent = 'Please enter a valid weight (20-300 kg)';
            isValid = false;
        }

        // Age validation
        if (!age || age < 12 || age > 120) {
            document.getElementById('ageError').textContent = 'Please enter a valid age (12-120 years)';
            isValid = false;
        }

        // Gender validation
        if (!gender) {
            document.getElementById('genderError').textContent = 'Please select your gender';
            isValid = false;
        }

        // Goal validation
        if (!goal) {
            document.getElementById('goalError').textContent = 'Please select your goal';
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
        } else {
            // Show loading state
            submitButton.disabled = true;
            submitButton.textContent = 'Saving...';
        }
    });
});
</script>

<style>
.error-message {
    color: #e74c3c;
    font-size: 0.875rem;
    margin-top: 5px;
    display: block;
}

.alert {
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: 600;
    border-left: 4px solid;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border-color: #155724;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border-color: #721c24;
}

.error-list {
    margin: 0;
    padding-left: 20px;
}
</style>
@endsection