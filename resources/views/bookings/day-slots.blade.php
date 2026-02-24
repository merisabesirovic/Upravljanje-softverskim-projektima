@php
    use Carbon\Carbon;
@endphp

<h2>Book Training on {{ $date->format('F j, Y') }}</h2>

<form action="{{ route('bookings.store') }}" method="POST">
    @csrf
    <input type="hidden" name="trainer_id" value="{{ $trainerId }}">
    <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">

    <label>Choose training:</label>
    <select name="training_id" id="trainingSelect" required>
        <option value="">Select Training</option>
        @foreach($trainings as $training)
            <option value="{{ $training->id }}" data-duration="{{ $training->duration }}">
                {{ $training->title }} ({{ $training->duration }} minutes)
            </option>
        @endforeach
    </select>

    <h3>Available Time Slots</h3>
    <div id="timeSlots">
        @php
            $timeSlots = [];
            // Generate time slots from available periods
            foreach ($dayAvailability->where('type', 'available') as $slot) {
                $start = Carbon::parse($slot->start_time);
                $end = Carbon::parse($slot->end_time);
                
                for ($time = $start; $time < $end; $time->addMinutes(30)) {
                    $timeSlots[] = $time->format('H:i');
                }
            }
            $timeSlots = array_unique($timeSlots);
            sort($timeSlots);
        @endphp

        @foreach($timeSlots as $slot)
            <label style="display: inline-block; margin: 5px;">
                <input type="radio" name="start_time" value="{{ $slot }}" required>
                {{ $slot }}
            </label>
        @endforeach
    </div>

    <button type="submit">Book Training</button>
</form>

<!-- Show existing bookings -->
@if($bookings->count() > 0)
<h3>Already Booked</h3>
@foreach($bookings as $booking)
    <div style="color: #666; font-size: 14px;">
        {{ Carbon\Carbon::parse($booking->date)->format('H:i') }} - 
        {{ Carbon\Carbon::parse($booking->date)->addMinutes($booking->training->duration)->format('H:i') }}: 
        {{ $booking->training->title }}
    </div>
@endforeach
@endif

<script>
document.getElementById('trainingSelect').addEventListener('change', function() {
    // You can add logic here to filter time slots based on training duration
});
</script>