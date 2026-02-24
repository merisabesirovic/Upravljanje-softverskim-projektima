<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Training;
use App\Models\Booking;
use App\Models\Availability;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())->with('training', 'trainer')->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create($trainerId)
    {
        $trainings = Training::where('trainer_id', $trainerId)->get();
        
        // Get trainer's availability for the next 30 days
        $startDate = now();
        $endDate = now()->addDays(30);
        $availability = Availability::where('trainer_id', $trainerId)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->get()
            ->groupBy('date');

        return view('bookings.create', compact('trainerId', 'trainings', 'availability'));
    }
public function availability()
{
    $trainerId = Auth::id();
    $startDate = now();
    $endDate = now()->addDays(30);
    
    // Get trainer's training
    $training = Training::where('trainer_id', $trainerId)->first();
    
    // Get days with their status
    $days = [];
    $currentDate = $startDate->copy();
    
    while ($currentDate <= $endDate) {
        $dateStr = $currentDate->format('Y-m-d');
        
        // Check if day has any available slots
        $hasAvailableSlots = Availability::where('trainer_id', $trainerId)
            ->where('date', $dateStr)
            ->where('is_available', true)
            ->where('is_booked', false)
            ->exists();
            
        // Check if day is marked as unavailable
        $isUnavailable = Availability::where('trainer_id', $trainerId)
            ->where('date', $dateStr)
            ->where('is_available', false)
            ->exists();
            
        $days[$dateStr] = [
            'date' => $currentDate->copy(),
            'has_slots' => $hasAvailableSlots,
            'is_unavailable' => $isUnavailable,
            'slots' => Availability::where('trainer_id', $trainerId)
                ->where('date', $dateStr)
                ->where('is_available', true)
                ->get()
        ];
        
        $currentDate->addDay();
    }

    return view('bookings.availability', compact('days', 'training'));
}

     public function manageDay($date)
    {
        $trainerId = Auth::id();
        $date = Carbon::parse($date);
        
        // Get existing slots for this day
        $slots = Availability::where('trainer_id', $trainerId)
            ->where('date', $date->format('Y-m-d'))
            ->orderBy('start_time')
            ->get();

        // Get bookings for this day with user and training info
        $bookings = Booking::where('trainer_id', $trainerId)
            ->whereDate('date', $date->format('Y-m-d'))
            ->with(['user', 'training'])
            ->orderBy('date')
            ->get();

        return view('bookings.manage-day', compact('date', 'slots', 'bookings'));
    }

    public function addSlot(Request $request){
    $request->validate([
        'date' => 'required|date',
        'start_time' => 'required|date_format:H:i',
        'end_time' => 'required|date_format:H:i|after:start_time'
    ]);
    $slotDateTime = Carbon::parse($request->date . ' ' . $request->start_time);
    $now = Carbon::now();

    if ($slotDateTime->isPast()) {
        return back()->withErrors(['start_time' => 'Cannot create time slots in the past. Please choose a future time.']);
    }

    // Check if end time is after start time
    if ($request->start_time >= $request->end_time) {
        return back()->withErrors(['end_time' => 'End time must be after start time.']);
    }

    $overlapping = Availability::where('trainer_id', Auth::id())
    ->where('date', $request->date)
    ->where('start_time', '<', $request->end_time)  
    ->where('end_time', '>', $request->start_time)  
    ->exists();

    if ($overlapping) {
        return back()->withErrors(['error' => 'This time slot overlaps with an existing slot. Please choose a different time.']);
    }

    try {
        Availability::create([
            'trainer_id' => Auth::id(),
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'is_available' => true,
            'is_booked' => false
        ]);

        return back()->with('success', 'Time slot added successfully!');
        
    } catch (\Exception $e) {
        return back()->withErrors(['error' => 'Failed to add time slot. Please try again.']);
    }
}
    public function markDayUnavailable(Request $request)
    {
        $request->validate([
            'date' => 'required|date'
        ]);

        // Remove all existing slots for this day
        Availability::where('trainer_id', Auth::id())
            ->where('date', $request->date)
            ->delete();

        Availability::create([
            'trainer_id' => Auth::id(),
            'date' => $request->date,
            'start_time' => '00:00:00',
            'end_time' => '23:59:59',
            'is_available' => false,
            'is_booked' => false
        ]);

        return back()->with('success', 'Day marked as unavailable!');
    }

    public function clearDay(Request $request)
    {
        $request->validate([
            'date' => 'required|date'
        ]);

        // Remove all slots for this day
        Availability::where('trainer_id', Auth::id())
            ->where('date', $request->date)
            ->delete();

        return back()->with('success', 'All slots cleared for this day!');
    }

    public function deleteSlot($id)
    {
        $slot = Availability::findOrFail($id);
        
        if ($slot->trainer_id != Auth::id()) {
            abort(403);
        }

        $slot->delete();

        return back()->with('success', 'Time slot deleted!');
    }

    // User views available slots for a day
    public function viewDaySlots($trainerId, $date)
{
    $trainings = Training::where('trainer_id', $trainerId)->get();
    $date = Carbon::parse($date);
    
    // Get available slots for this day
    $slots = Availability::where('trainer_id', $trainerId)
        ->where('date', $date->format('Y-m-d'))
        ->where('is_available', true)
        ->where('is_booked', false)
        ->orderBy('start_time')
        ->get();

    // Get the first training (or you can modify this logic)
    $training = $trainings->first();
    
$trainingId = $training->id;
$trainingTitle = $training->title;
$trainerName = $training->trainer->name;
$trainingDuration = $training->duration;
$trainingPrice = $training->price;

return view('bookings.view-slots', compact(
    'trainerId', 
    'date', 
    'trainings',
    'slots',
    'trainingId',
    'trainingTitle',
    'trainerName',
    'trainingDuration',
    'trainingPrice'
));

}

public function destroy($id)
{
    $booking = Booking::findOrFail($id);
    
    // Check if the current user owns this booking or is the trainer
    if ($booking->user_id != Auth::id() && $booking->trainer_id != Auth::id()) {
        abort(403, 'Unauthorized action.');
    }

    // Find the associated time slot
    $slot = Availability::where('booking_id', $booking->id)
        ->orWhere(function($query) use ($booking) {
            $query->where('trainer_id', $booking->trainer_id)
                  ->where('date', Carbon::parse($booking->date)->format('Y-m-d'))
                  ->where('start_time', Carbon::parse($booking->date)->format('H:i:s'));
        })
        ->first();

    // If slot exists, mark it as available again
    if ($slot) {
        $slot->update([
            'is_booked' => false,
            'booking_id' => null,
            'is_available' => true,
        ]);
    }

    // Delete the booking
    $booking->delete();

    // Determine redirect based on user role
    if (Auth::id() === $booking->trainer_id) {
        return redirect()->route('bookings.pending')
            ->with('success', 'Booking cancelled successfully!');
    }

    return redirect()->route('bookings.index')
        ->with('success', 'Booking cancelled successfully!');
}
    public function bookSlot(Request $request)
    {
        $request->validate([
            'trainer_id' => 'required',
            'training_id' => 'required',
            'slot_id' => 'required'
        ]);

        $slot = Availability::findOrFail($request->slot_id);
        
        if ($slot->is_booked || !$slot->is_available) {
            return back()->withErrors(['error' => 'This time slot is no longer available.']);
        }

        // Create booking
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'trainer_id' => $request->trainer_id,
            'training_id' => $request->training_id,
            'date' => $slot->date . ' ' . $slot->start_time,
            'status' => 'pending'
        ]);

        // Mark slot as booked
        $slot->update([
            'is_booked' => true,
            'booking_id' => $booking->id
        ]);

        return redirect()->route('bookings.index')->with('success', 'Training session booked! Waiting for trainer approval.');
    }

    public function approveBooking($id)
    {
        $booking = Booking::findOrFail($id);
        
        // Check if booking belongs to current trainer
        if ($booking->trainer_id != Auth::id()) {
            abort(403);
        }

        $booking->update(['status' => 'approved']);
        
        
        return back()->with('success', 'Booking approved!');
    }


    public function rejectBooking($id)
{
    $booking = Booking::findOrFail($id);
    
    // Check if booking belongs to current trainer
    if ($booking->trainer_id != Auth::id()) {
        abort(403);
    }

    $slot = Availability::where('booking_id', $booking->id)
        ->orWhere(function($query) use ($booking) {
            $query->where('trainer_id', $booking->trainer_id)
                  ->where('date', Carbon::parse($booking->date)->format('Y-m-d'))
                  ->where('start_time', Carbon::parse($booking->date)->format('H:i:s'));
        })
        ->first();

    if ($slot) {
        $slot->update([
            'is_booked' => false,
            'booking_id' => null,
            'is_available' => true, // Make sure it's available again
        ]);
    }

    $booking->update(['status' => 'rejected']);
    
    return back()->with('success', 'Booking rejected. Time slot is now available again.');
}


    public function dayTimeSlots($trainerId, $date)
    {
        $trainings = Training::where('trainer_id', $trainerId)->get();
        $date = Carbon::parse($date);
        
        // Get availability for this specific day
        $dayAvailability = Availability::where('trainer_id', $trainerId)
            ->where('date', $date->format('Y-m-d'))
            ->orderBy('start_time')
            ->get();

        // Get existing bookings for this day
        $bookings = Booking::where('trainer_id', $trainerId)
            ->whereDate('date', $date->format('Y-m-d'))
            ->whereIn('status', ['approved', 'pending'])
            ->with('training')
            ->get();

        return view('bookings.day-slots', compact('trainerId', 'date', 'trainings', 'dayAvailability', 'bookings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'trainer_id' => 'required',
            'training_id' => 'required',
            'date' => 'required|date',
            'start_time' => 'required'
        ]);

        $training = Training::findOrFail($request->training_id);
        $startDateTime = Carbon::parse($request->date . ' ' . $request->start_time);
        $endDateTime = $startDateTime->copy()->addMinutes($training->duration);

        // Check if trainer is available at this time
        $isAvailable = Availability::where('trainer_id', $request->trainer_id)
            ->where('date', $startDateTime->format('Y-m-d'))
            ->where('start_time', '<=', $startDateTime->format('H:i:s'))
            ->where('end_time', '>=', $endDateTime->format('H:i:s'))
            ->where('type', 'available')
            ->exists();

        if (!$isAvailable) {
            return back()->withErrors(['start_time' => 'Trainer is not available at this time.']);
        }

        // Check for overlapping bookings
        $overlappingBooking = Booking::where('trainer_id', $request->trainer_id)
            ->where('date', '>=', $startDateTime)
            ->where('date', '<', $endDateTime)
            ->whereIn('status', ['approved', 'pending'])
            ->exists();

        if ($overlappingBooking) {
            return back()->withErrors(['start_time' => 'This time slot is already booked.']);
        }

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'trainer_id' => $request->trainer_id,
            'training_id' => $request->training_id,
            'date' => $startDateTime,
            'status' => 'pending'
        ]);

        return redirect()->route('bookings.index')->with('success', 'Training requested!');
    }


    public function pendingBookings()
{
    $trainerId = Auth::id();

    // Get all pending bookings for this trainer
    $bookings = Booking::where('trainer_id', $trainerId)
        ->where('status', 'pending')
        ->with(['user', 'training'])
        ->orderBy('date', 'asc')
        ->get();

    return view('bookings.pending', compact('bookings'));
}

public function showBookingCalendar($trainingId)
{
    $training = Training::with('trainer')->findOrFail($trainingId);
    $trainerId = $training->trainer_id;
    
    // Get availability for the next 30 days
    $startDate = now();
    $endDate = now()->addDays(30);
    
    $days = [];
    $currentDate = $startDate->copy();
    
    while ($currentDate <= $endDate) {
        $dateStr = $currentDate->format('Y-m-d');
        
        // Check if day has any available slots
        $hasAvailableSlots = Availability::where('trainer_id', $trainerId)
            ->where('date', $dateStr)
            ->where('is_available', true)
            ->where('is_booked', false)
            ->exists();
            
        // Check if day is marked as unavailable
        $isUnavailable = Availability::where('trainer_id', $trainerId)
            ->where('date', $dateStr)
            ->where('is_available', false)
            ->exists();
            
        $days[$dateStr] = [
            'date' => $currentDate->copy(),
            'has_slots' => $hasAvailableSlots,
            'is_unavailable' => $isUnavailable,
            'slots_count' => Availability::where('trainer_id', $trainerId)
                ->where('date', $dateStr)
                ->where('is_available', true)
                ->where('is_booked', false)
                ->count()
        ];
        
        $currentDate->addDay();
    }

    return view('bookings.calendar', compact('training', 'days'));
}

    
    public function addTimeSlot(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'type' => 'required|in:available,unavailable'
        ]);

        Availability::create([
            'trainer_id' => Auth::id(),
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'type' => $request->type
        ]);

        return back()->with('success', 'Time slot added.');
    }

    public function setDayUnavailable(Request $request)
    {
        $request->validate([
            'date' => 'required|date'
        ]);

        Availability::where('trainer_id', Auth::id())
            ->where('date', $request->date)
            ->delete();

        Availability::create([
            'trainer_id' => Auth::id(),
            'date' => $request->date,
            'start_time' => '07:00:00',
            'end_time' => '22:00:00',
            'type' => 'unavailable'
        ]);

        return back()->with('success', 'Day marked as unavailable.');
    }
    public function completeBooking($id)
    {
        $booking = Booking::findOrFail($id);
        
        // Check if booking belongs to current trainer
        if ($booking->trainer_id != Auth::id()) {
            abort(403);
        }

        // Check if booking is approved
        if ($booking->status !== 'approved') {
            return back()->withErrors(['error' => 'Only approved bookings can be completed.']);
        }

        // Check if booking time has passed
        $bookingDateTime = Carbon::parse($booking->date);
        if ($bookingDateTime->isFuture()) {
            return back()->withErrors(['error' => 'Cannot complete booking before the scheduled time.']);
        }

        $booking->update(['status' => 'completed']);
        
        return back()->with('success', 'Booking marked as completed!');
    }


    
}