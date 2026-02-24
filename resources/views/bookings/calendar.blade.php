<!-- resources/views/bookings/calendar.blade.php -->
@extends('layouts.app')

@section('title', 'Book ' . $training->title . ' - FitPro')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/booking-calendar.css') }}">
@endsection

@section('content')
<div class="booking-calendar-container">
    <!-- Back Button -->
    <div class="back-section">
        <a href="{{ route('trainings.show', $training->id) }}" class="back-btn">
            ← Back to Training Details
        </a>
    </div>

    <!-- Training Info Header -->
    <div class="training-header-card">
        <div class="training-info">
            <div class="trainer-avatar">
                {{ substr($training->trainer->name, 0, 1) }}
            </div>
            <div class="training-details">
                <h1>Book: {{ $training->title }}</h1>
                <p class="trainer-name">with {{ $training->trainer->name }}</p>
                <div class="training-meta">
                    <span class="meta-badge">
                        <span class="meta-icon">⏱️</span>
                        {{ $training->duration }} minutes
                    </span>
                    <span class="meta-badge">
                        <span class="meta-icon">💰</span>
                        ${{ $training->price }}
                    </span>
                    <span class="meta-badge">
                        <span class="meta-icon">👥</span>
                        Max {{ $training->max_clients }}
                    </span>
                </div>
            </div>
        </div>
        <div class="booking-steps">
            <div class="step active">1. Pick a Date</div>
            <div class="step">2. Choose Time Slot</div>
            <div class="step">3. Confirm Booking</div>
        </div>
    </div>

    <!-- Calendar Section -->
    <div class="calendar-section">
        <div class="calendar-header">
            <h2>Select a Date</h2>
            <p>Choose an available date for your training session</p>
        </div>

        <!-- Month Navigation -->
        <div class="month-navigation">
            <div class="current-month">
                {{ now()->format('F Y') }} - {{ now()->addDays(30)->format('F Y') }}
            </div>
            <div class="month-info">
                Next 30 days availability
            </div>
        </div>

        <!-- Week Days Header -->
        <div class="week-days">
            <div class="week-day">Sun</div>
            <div class="week-day">Mon</div>
            <div class="week-day">Tue</div>
            <div class="week-day">Wed</div>
            <div class="week-day">Thu</div>
            <div class="week-day">Fri</div>
            <div class="week-day">Sat</div>
        </div>

        <!-- Calendar Grid -->
        <div class="calendar-grid">
            @php
                $startDate = now();
                $endDate = now()->addDays(30);
                $currentDate = $startDate->copy();
                $firstDayOfWeek = $startDate->copy()->startOfMonth()->dayOfWeek;
            @endphp
            
            <!-- Empty cells for days before the start date -->
            @for($i = 0; $i < $startDate->dayOfWeek; $i++)
                <div class="calendar-day empty"></div>
            @endfor

            <!-- Calendar Days -->
            @while($currentDate <= $endDate)
                @php
                    $dateStr = $currentDate->format('Y-m-d');
                    $day = $days[$dateStr] ?? null;
                    $isToday = $currentDate->isToday();
                    $isPast = $currentDate->isPast();
                    
                    if ($day) {
                        $statusClass = $day['is_unavailable'] ? 'unavailable' : 
                                     ($day['has_slots'] ? 'available' : 'no-slots');
                    } else {
                        $statusClass = 'no-slots';
                    }
                    
                    // Disable past days and unavailable days
                    $isClickable = !$isPast && $day && !$day['is_unavailable'] && $day['has_slots'];
                @endphp

                <div class="calendar-day {{ $statusClass }} {{ $isToday ? 'today' : '' }} {{ $isPast ? 'past' : '' }}"
                     @if($isClickable)
                     onclick="window.location='{{ route('bookings.view-slots', ['trainerId' => $training->trainer_id, 'date' => $dateStr]) }}'"
                     @endif>
                    <div class="day-number {{ $isToday ? 'today-number' : '' }}">
                        {{ $currentDate->format('j') }}
                    </div>
                    <div class="day-status">
                        @if($isPast)
                            ❌
                        @elseif($day && $day['is_unavailable'])
                            ⏸️
                        @elseif($day && $day['has_slots'])
                            ✅ {{ $day['slots_count'] }} slots
                        @else
                            ❓
                        @endif
                    </div>
                    @if($isToday)
                    <div class="today-label">Today</div>
                    @endif
                </div>
                
                @php $currentDate->addDay(); @endphp
            @endwhile
        </div>

        <!-- Calendar Legend -->
        <div class="calendar-legend">
            <div class="legend-item">
                <div class="legend-color available"></div>
                <span>Available</span>
            </div>
            <div class="legend-item">
                <div class="legend-color unavailable"></div>
                <span>Unavailable</span>
            </div>
            <div class="legend-item">
                <div class="legend-color no-slots"></div>
                <span>No Slots</span>
            </div>
            <div class="legend-item">
                <div class="legend-color past"></div>
                <span>Past Date</span>
            </div>
            <div class="legend-item">
                <div class="legend-color today"></div>
                <span>Today</span>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <h3>Can't find a suitable date?</h3>
        <p>Contact the trainer to discuss custom scheduling options.</p>
        <div class="action-buttons">
            <a href="{{ route('trainings.show', $training->id) }}" class="btn-secondary">
                Back to Training
            </a>
            <a href="{{ route('trainings.index') }}" class="btn-outline">
                Browse Other Trainings
            </a>
        </div>
    </div>
</div>
@endsection