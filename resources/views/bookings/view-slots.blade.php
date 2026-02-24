<!-- resources/views/bookings/view-slots.blade.php -->
@extends('layouts.app')

@section('title', 'Available Time Slots - FitPro')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/time-slots.css') }}">
@endsection

@section('content')
<div class="time-slots-container">
    <!-- Back Navigation -->
    <div class="back-navigation">
        <a href="{{ route('trainings.book', $trainingId) }}" class="back-btn">
            ← Back to Calendar
        </a>
        <a href="{{ route('trainings.show', $trainingId) }}" class="back-to-training">
            Back to Training
        </a>
    </div>

    <!-- Header Section -->
    <div class="slots-header">
        <h1>Available Time Slots</h1>
        <div class="date-info">
            <span class="date-icon">📅</span>
            <span class="date-text">{{ $date->format('l, F j, Y') }}</span>
        </div>
        <p>Choose your preferred time slot for the training session</p>
    </div>

    @if($slots->count() > 0)
    <!-- Available Slots Section -->
    <div class="slots-section">
        <form action="{{ route('bookings.slot.book') }}" method="POST" class="booking-form">
            @csrf
            <input type="hidden" name="trainer_id" value="{{ $trainerId }}">
            <input type="hidden" name="training_id" value="{{ $trainingId }}">
            <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">

            <div class="slots-grid">
                @foreach($slots as $slot)
                <label class="slot-card">
                    <input type="radio" name="slot_id" value="{{ $slot->id }}" required class="slot-radio">
                    <div class="slot-content">
                        <div class="slot-time">
                            <span class="time-icon">🕒</span>
                            <span class="time-range">
                                {{ \Carbon\Carbon::parse($slot->start_time)->format('g:i A') }} - 
                                {{ \Carbon\Carbon::parse($slot->end_time)->format('g:i A') }}
                            </span>
                        </div>
                        <div class="slot-duration">
                            {{ \Carbon\Carbon::parse($slot->start_time)->diffInMinutes(\Carbon\Carbon::parse($slot->end_time)) }} minutes
                        </div>
                        <div class="slot-indicator">
                            <div class="radio-circle"></div>
                            <span class="select-text">Select</span>
                        </div>
                    </div>
                </label>
                @endforeach
            </div>

            <div class="form-actions">
                <button type="submit" class="book-btn">
                    <span class="btn-icon">✅</span>
                    Confirm Booking
                </button>
            </div>
        </form>
    </div>
    @else
    <!-- No Slots Available -->
    <div class="no-slots-section">
        <div class="empty-state">
            <div class="empty-icon">🕒</div>
            <h3>No Available Time Slots</h3>
            <p>There are no available time slots for this date. Please choose another date.</p>
            <div class="empty-actions">
                <a href="{{ route('trainings.book', $trainingId) }}" class="btn-primary">
                    Choose Another Date
                </a>
                <a href="{{ route('trainings.show', $trainingId) }}" class="btn-secondary">
                    Back to Training
                </a>
            </div>
        </div>
    </div>
    @endif

    <!-- Training Info Footer -->
    <div class="training-info-footer">
        <h4>Training Information</h4>
        <div class="training-details">
            <div class="detail-item">
                <span class="detail-label">Training:</span>
                <span class="detail-value">{{ $trainingTitle }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Trainer:</span>
                <span class="detail-value">{{ $trainerName }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Duration:</span>
                <span class="detail-value">{{ $trainingDuration }} minutes</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Price:</span>
                <span class="detail-value">${{ $trainingPrice }}</span>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const slotCards = document.querySelectorAll('.slot-card');
    
    slotCards.forEach(card => {
        card.addEventListener('click', function() {
            // Remove active class from all cards
            slotCards.forEach(c => c.classList.remove('active'));
            // Add active class to clicked card
            this.classList.add('active');
            // Check the radio button
            this.querySelector('.slot-radio').checked = true;
        });
    });

    // Handle radio button change
    const radioButtons = document.querySelectorAll('.slot-radio');
    radioButtons.forEach(radio => {
        radio.addEventListener('change', function() {
            slotCards.forEach(card => card.classList.remove('active'));
            if (this.checked) {
                this.closest('.slot-card').classList.add('active');
            }
        });
    });
});
</script>
@endsection