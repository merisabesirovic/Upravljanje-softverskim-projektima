<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::where('reviewed_id', Auth::id())->with('reviewer')->get();
        return view('reviews.index', compact('reviews'));
    }
public function allReviews(){
    $reviews = Review::all();
    return view("reviews.all-reviews", compact('reviews'));
}

    public function create($bookingId)
    {
        $booking = Booking::findOrFail($bookingId);

        if ($booking->status !== 'completed') {
            return redirect()->back()->withErrors('You can only review completed trainings.');
        }

    

        return view('reviews.create', compact('booking'));
    }

    public function store(Request $request, $bookingId)
    {
        $booking = Booking::findOrFail($bookingId);

        if ($booking->status !== 'completed') {
            return redirect()->back()->withErrors('You can only review completed trainings.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $reviewerId = Auth::id();
        $reviewedId = $booking->user_id == $reviewerId
            ? $booking->trainer_id
            : $booking->user_id;

        $existingReview = Review::where('reviewer_id', $reviewerId)
            ->where('reviewed_id', $reviewedId)
            ->where('booking_id', $bookingId)
            ->first();

        if ($existingReview) {
            return back()->withErrors('You have already reviewed this training.');
        }

        Review::create([
            'reviewer_id' => $reviewerId,
            'reviewed_id' => $reviewedId,
            'booking_id' => $bookingId,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('reviews.index')->with('success', 'Review submitted successfully.');
    }

    public function edit($id)
    {
        $review = Review::findOrFail($id);
        $user = Auth::user();

        if ($review->reviewer_id !== $user->id && !$user->hasRole('admin')) {
            abort(403, 'You are not allowed to edit this review.');
        }

        return view('reviews.edit', compact('review'));
    }

    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        $user = Auth::user();

        if ($review->reviewer_id !== $user->id && !$user->hasRole('admin')) {
            abort(403, 'You are not allowed to update this review.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $review->update([
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('reviews.index')->with('success', 'Review updated successfully.');
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $user = Auth::user();

        if ($review->reviewer_id === $user->id || $user->hasRole('admin')) {
            $review->delete();
            return redirect()->back()->with('success', 'Review deleted successfully.');
        }

        abort(403, 'You are not allowed to delete this review.');
    }
    public function showUserReviews($userId)
{
    $user = \App\Models\User::findOrFail($userId);

    
    $reviews = \App\Models\Review::where('reviewed_id', $userId)->get();

    return view('reviews.index', compact('reviews', 'user'));
}

}
