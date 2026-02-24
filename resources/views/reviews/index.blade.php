@extends('layouts.app')

@section('title', 'My Reviews - FitPro')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/reviews.css') }}">
@endsection

@section('content')
<div class="container">
    <h2>
    @if(isset($user) && $user->id !== Auth::id())
        Reviews for {{ $user->name }} 🧍‍♂️
    @else
        Your Reviews 📝
    @endif
</h2>


    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Statistics Section -->
    @if (!$reviews->isEmpty())
    <div class="reviews-stats">
        <div class="stats-grid">
            <div class="stat-item">
                <span class="stat-number">{{ $reviews->count() }}</span>
                <div class="stat-label">Total Reviews</div>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ number_format($reviews->avg('rating'), 1) }}</span>
                <div class="stat-label">Average Rating</div>
                <div class="rating-stars">
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= floor($reviews->avg('rating')))
                            ⭐
                        @elseif ($i - 0.5 <= $reviews->avg('rating'))
                            ⭐
                        @else
                            ☆
                        @endif
                    @endfor
                </div>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $reviews->max('rating') }}/5</span>
                <div class="stat-label">Highest Rating</div>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $reviews->where('rating', 5)->count() }}</span>
                <div class="stat-label">5-Star Reviews</div>
            </div>
        </div>
    </div>
    @endif

    @if ($reviews->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📝</div>
            <p>No reviews yet.</p>
            <p style="font-size: 1rem; opacity: 0.7;">Your reviews will appear here once clients start rating your services.</p>
        </div>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Reviewer</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reviews as $review)
                    <tr>
                        <td>
                            <strong>{{ $review->reviewer->name }}</strong>
                        </td>
                        <td class="rating-cell rating-{{ $review->rating }} {{ $review->rating >= 4 ? 'high-rating' : '' }}">
                            {{ $review->rating }}/5 
                            <span style="color: #f39c12;">
                                @for ($i = 0; $i < $review->rating; $i++)
                                    ⭐
                                @endfor
                                @for ($i = $review->rating; $i < 5; $i++)
                                    ☆
                                @endfor
                            </span>
                        </td>
                        <td>{{ Str::limit($review->comment, 100) }}</td>
                <td class="actions-cell">
                    @if (Auth::id() === $review->reviewer_id || Auth::user()->hasRole('admin'))
                        <a href="{{ route('reviews.edit', $review->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this review?')">Delete</button>
                        </form>
                    @elseif(Auth::user()->hasRole('trainer'))
                        <a href="{{ route('reviews.create', $review->booking_id) }}" class="btn btn-sm btn-success">Leave Review</a>
                    @else
                        <span style="color: #7f8c8d; font-style: italic;">Read only</span>
                    @endif
                </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection