@extends('layouts.app')

@section('title', 'My Bookings - FitPro')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/bookings.css') }}">
@endsection

@section('content')
<div class="bookings-container">
    <!-- Header Section -->
    <div class="bookings-header">
        <h1>My Bookings </h1>
        <p>Manage and track all your training sessions</p>
    </div>

    <!-- Back Button -->
    <a href="{{ route('trainings.index') }}" class="back-link">
        ← Back to Trainings
    </a>

    <!-- Statistics Section -->
    @if(!$bookings->isEmpty())
    <div class="bookings-stats">
        <div class="stat-card">
            <div class="stat-number">{{ $bookings->count() }}</div>
            <div class="stat-label">Total Bookings</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $bookings->where('status', 'approved')->count() }}</div>
            <div class="stat-label">Approved</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $bookings->where('status', 'pending')->count() }}</div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $bookings->where('status', 'completed')->count() }}</div>
            <div class="stat-label">Completed</div>
        </div>
    </div>
    @endif

    @if($bookings->isEmpty())
    <!-- Empty State -->
    <div class="empty-bookings">
        <div class="empty-icon">📅</div>
        <h3>No Bookings Yet</h3>
        <p>You haven't booked any training sessions yet. Start your fitness journey today!</p>
        <a href="{{ route('trainings.index') }}" class="explore-btn">
            Explore Available Trainings
        </a>
    </div>
    @else
    <!-- Bookings Table -->
    <div class="bookings-table-container">
        <table class="bookings-table">
            <thead>
                <tr>
                    <th>Trainer</th>
                    <th>Training</th>
                    <th>Date & Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                <tr>
                    <td>
                        <div class="trainer-info">
                            <div class="trainer-avatar">
                                {{ substr($booking->trainer->name, 0, 1) }}
                            </div>
                            <div class="info-details">
                                <span class="info-name">{{ $booking->trainer->name }}</span>
                                <span class="info-meta">Trainer</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="training-info">
                            <div class="training-icon">💪</div>
                            <div class="info-details">
                                <span class="info-name">{{ $booking->training->title }}</span>
                                <span class="info-meta">{{ $booking->training->duration }}h • ${{ $booking->training->price }}</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="booking-date">
                            {{ \Carbon\Carbon::parse($booking->date)->format('M j, Y') }}
                        </div>
                        <div class="date-time">
                            {{ \Carbon\Carbon::parse($booking->date)->format('g:i A') }}
                        </div>
                    </td>
                    <td>
                        @if($booking->status === 'pending')
                            <span class="status-badge status-pending">Pending</span>
                        @elseif($booking->status === 'approved')
                            <span class="status-badge status-approved">Approved</span>
                        @elseif($booking->status === 'rejected')
                            <span class="status-badge status-rejected">Rejected</span>
                        @elseif($booking->status === 'completed')
                            <span class="status-badge status-completed">Completed</span>
                        @endif
                    </td>
                    <td>
                        <div class="booking-actions">
                            @if($booking->status === 'pending')
                                <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn btn-cancel" onclick="return confirm('Are you sure you want to cancel this booking?')">
                                        ❌ Cancel
                                    </button>
                                </form>
                            @endif
                            
                            @if($booking->status === 'completed')
                                <a href="{{ route('reviews.create', $booking->id) }}" class="action-btn btn-review">
                                    ⭐ Review
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @endif
</div>
@endsection