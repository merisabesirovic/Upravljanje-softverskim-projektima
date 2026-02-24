<!-- resources/views/bookings/create.blade.php -->
<h2>Book training with trainer</h2>

<form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
    @csrf
    <input type="hidden" name="trainer_id" value="{{ $trainerId }}">

    <label>Choose training:</label>
    <select name="training_id" id="trainingSelect" required>
        <option value="">Select Training</option>
        @foreach($trainings as $training)
            <option value="{{ $training->id }}" data-duration="{{ $training->duration }}">
                {{ $training->title }} ({{ $training->duration }} minutes)
            </option>
        @endforeach
    </select>

    <h3>Select a Date to See Available Time Slots</h3>
    
    <div style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 5px; margin: 20px 0;">
        @php
            $startDate = now();
            $endDate = now()->addDays(30);
            $currentDate = $startDate->copy();
        @endphp
        
        @while($currentDate <= $endDate)
            @php
                $dateStr = $currentDate->format('Y-m-d');
                $dayAvailability = $availability[$dateStr] ?? collect();
                $isAvailable = $dayAvailability->contains('type', 'available');
                $isUnavailable = $dayAvailability->contains('type', 'unavailable');
                $hasBookings = $dayAvailability->contains('type', 'booked');
            @endphp
            
            <div style="border: 1px solid #ccc; padding: 10px; text-align: center; 
                       background-color: {{ $isUnavailable ? '#f5f5f5' : ($isAvailable ? '#e8f5e8' : '#fff') }};
                       cursor: {{ !$isUnavailable ? 'pointer' : 'not-allowed' }};"
                 @if(!$isUnavailable) 
                 onclick="window.location='{{ route('bookings.day-slots', ['trainerId' => $trainerId, 'date' => $dateStr]) }}'" 
                 @endif>
                <div><strong>{{ $currentDate->format('M j') }}</strong></div>
                <div style="font-size: 12px;">
                    @if($isUnavailable)
                        ⏸️ Unavailable
                    @elseif($isAvailable)
                        ✅ Available
                    @else
                        ❓ Check Availability
                    @endif
                </div>
                @if($hasBookings)
                    <div style="font-size: 10px; color: #666;">Booked slots</div>
                @endif
            </div>
            
            @php $currentDate->addDay(); @endphp
        @endwhile
    </div>

    <!-- Hidden fields that will be set when user selects a time slot -->
    <input type="hidden" name="date" id="selectedDate">
    <input type="hidden" name="start_time" id="selectedTime">
</form>

<div id="timeSlotInfo" style="display: none; margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 5px;">
    <h4>Selected Time Slot</h4>
    <p>Date: <span id="displayDate"></span></p>
    <p>Time: <span id="displayTime"></span></p>
    <button type="submit" form="bookingForm">Confirm Booking</button>
    <button onclick="clearSelection()">Change Date/Time</button>
</div>

<script>
// Check if there are selected time slots in URL parameters
const urlParams = new URLSearchParams(window.location.search);
const selectedDate = urlParams.get('date');
const selectedTime = urlParams.get('time');

if (selectedDate && selectedTime) {
    document.getElementById('selectedDate').value = selectedDate;
    document.getElementById('selectedTime').value = selectedTime;
    document.getElementById('displayDate').textContent = selectedDate;
    document.getElementById('displayTime').textContent = selectedTime;
    document.getElementById('timeSlotInfo').style.display = 'block';
}

function clearSelection() {
    document.getElementById('selectedDate').value = '';
    document.getElementById('selectedTime').value = '';
    document.getElementById('timeSlotInfo').style.display = 'none';
    // Redirect back to date selection
    window.location.href = "{{ route('bookings.create', $trainerId) }}";
}
</script>