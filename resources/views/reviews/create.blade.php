@extends('layouts.app')

@section('title', 'Leave a Review - FitPro')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/review-create.css') }}">
@endsection

@section('content')
<div class="review-container">
    <h2>Leave a Review 📝</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reviews.store', $booking->id) }}" method="POST" class="review-form">
        @csrf
        <div class="form-group">
            <label for="rating">Rating (1–5)</label>
            <input type="number" name="rating" id="rating" min="1" max="5" required>
        </div>

        <div class="form-group">
            <label for="comment">Comment</label>
            <textarea name="comment" id="comment" rows="4" placeholder="Write your feedback..."></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success">Submit Review</button>
        </div>
    </form>
</div>
@endsection
