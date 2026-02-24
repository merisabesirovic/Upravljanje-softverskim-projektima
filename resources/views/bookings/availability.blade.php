@extends('layouts.app')

@section('title', 'Trainer Dashboard - FitPro')

@section('styles')
<style>
/* === DASHBOARD LAYOUT === */
.dashboard-container {
    display: flex;
    min-height: 100vh;
    background: #f4f6f8;
    font-family: 'Poppins', sans-serif;
}

/* Sidebar */
.dashboard-sidebar {
    width: 220px;
    background: #2c3e50;
    color: white;
    padding: 2rem 1rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.dashboard-sidebar h2 {
    font-size: 1.5rem;
    margin-bottom: 2rem;
    text-align: center;
}

.dashboard-sidebar a {
    color: white;
    padding: 0.75rem 1rem;
    border-radius: 8px;
    font-weight: 500;
    transition: background 0.3s;
    text-decoration: none;
}

.dashboard-sidebar a:hover {
    background: #34495e;
}

/* Main content */
.dashboard-main {
    flex: 1;
    padding: 2rem;
}

/* Greeting */
.dashboard-main h1 {
    font-size: 2rem;
    margin-bottom: 1rem;
}

/* Calendar */
.availability-calendar {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 10px;
    margin-top: 2rem;
}

.calendar-day {
    border-radius: 10px;
    padding: 15px;
    text-align: center;
    cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s;
    font-size: 0.95rem;
    min-height: 80px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.calendar-day:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.calendar-day.unavailable {
    background: #ecf0f1;
    color: #7f8c8d;
}

.calendar-day.has-slots {
    background: #dff0d8;
    color: #2c662d;
}

.calendar-day.no-slots {
    background: #fff;
    color: #333;
}

/* Day date & status */
.day-date {
    font-weight: 600;
    margin-bottom: 5px;
}

.day-status {
    font-size: 0.8rem;
}

/* Responsive */
@media(max-width: 768px) {
    .dashboard-container {
        flex-direction: column;
    }
    .dashboard-sidebar {
        width: 100%;
        flex-direction: row;
        overflow-x: auto;
    }
    .dashboard-sidebar a {
        flex: 1;
        text-align: center;
    }
    .availability-calendar {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>
@endsection

@section('content')
<div class="dashboard-container">
    {{-- Sidebar --}}
    <div class="dashboard-sidebar">
        <h2>Dashboard</h2>
        <a href="{{ route('trainings.edit', $training->id) }}">Update My Training</a>
        <a href="{{ route('reviews.index') }}">Reviews</a>
        <a href="{{ route('password.change') }}">Profile</a>
        <a href="{{ route('bookings.pending') }}">Pending bookings</a>
    </div>

    {{-- Main Content --}}
    <div class="dashboard-main">
        <h1>Hi, {{ auth()->user()->name }} 👋</h1>
        <p>Manage your trainings, availability, and reviews from here.</p>

        <h2 style="margin-top: 2rem;">My Availability Calendar</h2>
        <div class="availability-calendar">
            @foreach($days as $dateStr => $day)
                @php
                    $statusClass = $day['is_unavailable'] ? 'unavailable' : ($day['has_slots'] ? 'has-slots' : 'no-slots');
                @endphp
                <div class="calendar-day {{ $statusClass }}" 
                     onclick="window.location='{{ route('availability.manage', $dateStr) }}'">
                    <div class="day-date">{{ $day['date']->format('M j') }}</div>
                    <div class="day-status">
                        @if($day['is_unavailable'])
                            ⏸️ Unavailable
                        @elseif($day['has_slots'])
                            ✅ {{ $day['slots']->count() }} slot(s)
                        @else
                            ➕ Add Slots
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
