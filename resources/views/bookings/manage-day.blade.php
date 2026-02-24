@extends('layouts.app')

@section('title', 'Manage Availability')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/manage-day.css') }}">
@endsection

@section('content')
<div class="availability-container">
    <h2>Manage Availability for {{ $date->format('F j, Y') }}</h2>

    {{-- ✅ Success Message --}}
    @if(session('success'))
        <div class="alert success">✅ {{ session('success') }}</div>
    @endif

    {{-- ❌ Error Messages --}}
    @if($errors->any())
        <div class="alert error">
            <strong>Error:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">❌ {{ session('error') }}</div>
    @endif

    {{-- ⚙️ Quick Actions --}}
    <div class="quick-actions">
        <form action="{{ route('availability.day.unavailable') }}" method="POST">
            @csrf
            <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">
            <button type="submit" class="btn secondary">Mark Day Unavailable</button>
        </form>

        <form action="{{ route('availability.day.clear') }}" method="POST">
            @csrf
            <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">
            <button type="submit" class="btn warning">Clear All Slots</button>
        </form>
    </div>

    {{-- 🕒 Add Slot --}}
    <div class="add-slot">
        <h3>Add Time Slot</h3>
        <form action="{{ route('availability.slot.add') }}" method="POST">
            @csrf
            <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">

            <div class="form-group">
                <label>Start Time:</label>
                <input type="time" name="start_time" required>
            </div>

            <div class="form-group">
                <label>End Time:</label>
                <input type="time" name="end_time" required>
            </div>

            <button type="submit" class="btn primary">Add Available Slot</button>
        </form>
    </div>

    {{-- 🗓️ Time Slots --}}
    <h3>Time Slots</h3>
    @if($slots->count() > 0)
        @foreach($slots as $slot)
    <div class="slot-card {{ $slot->is_booked ? 'booked' : ($slot->is_available ? 'available' : 'unavailable') }}">
        @if($slot->start_time === '00:00:00' && $slot->end_time === '23:59:59' && !$slot->is_available)
            <strong>Unavailable</strong>
        @else
            <strong>{{ $slot->start_time }} - {{ $slot->end_time }}</strong>

            @if($slot->is_booked)
                @php
                    $booking = $bookings->where('id', $slot->booking_id)->first();
                @endphp
                @if($booking)
                    <div class="booking-info">
                        <strong>Booked by:</strong> {{ $booking->user->name }}<br>
                        <strong>Training:</strong> {{ $booking->training->title }}<br>
                        <strong>Status:</strong>
                        <span class="status {{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
                    </div>
                @endif
            @else
                <span class="available-text">(Available)</span>
                <form action="{{ route('availability.slot.delete', $slot->id) }}" method="POST" class="inline-form">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn danger small" onclick="return confirm('Are you sure you want to delete this slot?')">
                        Delete
                    </button>
                </form>
            @endif
        @endif
    </div>
@endforeach

    @else
        <p class="no-data">No time slots added for this day.</p>
    @endif

    {{-- 📘 Bookings --}}
    @if($bookings->count() > 0)
        <h3>Bookings Management</h3>
        @foreach($bookings as $booking)
            <div class="booking-card">
                <div class="booking-details">
                    <div>
                        <strong>{{ $booking->training->title }}</strong><br>
                        <strong>Client:</strong> {{ $booking->user->name }}<br>
                        <strong>Time:</strong> {{ \Carbon\Carbon::parse($booking->date)->format('H:i') }}<br>
                        <strong>Status:</strong>
                        <span class="status {{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
                    </div>

                    <div class="action">
                        @if($booking->status === 'pending')
                            <form action="{{ route('bookings.approve', $booking->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn success small">✅ Accept</button>
                            </form>
                            <form action="{{ route('bookings.reject', $booking->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn danger small">❌ Reject</button>
                            </form>
                        @elseif($booking->status === 'approved')
                            @php
                                $bookingTime = \Carbon\Carbon::parse($booking->date);
                                $canComplete = $bookingTime->isPast();
                            @endphp
                            <form action="{{ route('bookings.complete', $booking->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn info small" {{ $canComplete ? '' : 'disabled' }}>
                                    ✅ Complete
                                </button>
                            </form>
                        @elseif($booking->status === 'completed')
                            <span class="status completed">✅ Completed</span>
                        @elseif($booking->status === 'rejected')
                            <span class="status rejected">❌ Rejected</span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <p class="no-data">No bookings for this day.</p>
    @endif

    <div class="back-link">
        <a href="{{ route('availability') }}" class="btn primary">⬅ Back to Calendar</a>
    </div>
</div>
@endsection
