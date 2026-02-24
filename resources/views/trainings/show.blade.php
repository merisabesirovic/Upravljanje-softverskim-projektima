<!-- resources/views/trainings/show.blade.php -->
@extends('layouts.app')

@section('title', $training->title . ' - FitPro')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/training-details.css') }}">
@endsection

@section('content')
<div class="training-details-container">
    <!-- Back Button -->
    <div class="back-section">
        <a href="{{ route('trainings.index') }}" class="back-btn">
            ← Back to Trainings
        </a>
    </div>

    <!-- Training Details Card -->
    <div class="training-details-card">
        <div class="training-header">
            <div class="trainer-info">
                <div class="trainer-avatar-large">
                    {{ substr($training->trainer->name, 0, 1) }}
                </div>
                <div class="trainer-details">
                    <h1 class="training-title">{{ $training->title }}</h1>
                    <p class="trainer-name">by {{ $training->trainer->name }}</p>
                    <div class="training-meta">
                        <span class="meta-badge">
                            <span class="meta-icon">⏱️</span>
                            {{ $training->duration }} h
                        </span>
                        <span class="meta-badge">
                            <span class="meta-icon">👥</span>
                            Max {{ $training->max_clients }} clients
                        </span>
                    </div>
                </div>
            </div>
            <div class="price-section">
                <div class="price-tag-large {{ $training->price <= 50 ? 'budget' : ($training->price >= 100 ? 'premium' : 'standard') }}">
                    ${{ $training->price }}
                </div>
               @auth
                    @if(auth()->user()->hasRole('user') && auth()->id() != $training->trainer_id)
                    <a href="{{ route('trainings.book', $training->id) }}" class="btn-book">
                        Book This Training
                    </a>
                    @endif
                @endauth
            </div>
        </div>

        <div class="training-content">
            <div class="description-section">
                <h3>About This Training</h3>
                <p class="training-description">{{ $training->description }}</p>
            </div>

            <div class="details-grid">
                <div class="detail-item">
                    <span class="detail-label">Trainer</span>
                    <span class="detail-value">{{ $training->trainer->name }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Duration</span>
                    <span class="detail-value">{{ $training->duration }} h</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Max Participants</span>
                    <span class="detail-value">{{ $training->max_clients }} people</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Price</span>
                    <span class="detail-value">${{ $training->price }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="reviews-section">
        <div class="reviews-header">
            <h2>Reviews & Ratings</h2>
            @if($reviews->isNotEmpty())
            <div class="overall-rating">
                <div class="rating-score">
                    {{ number_format($reviews->avg('rating'), 1) }}/5
                </div>
                <div class="rating-stars-large">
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
                <div class="rating-count">Based on {{ $reviews->count() }} reviews</div>
            </div>
            @endif
        </div>

        @if($reviews->isEmpty())
        <div class="empty-reviews">
            <div class="empty-icon">⭐</div>
            <h3>No Reviews Yet</h3>
            <p>Be the first to review this training!</p>
        </div>
        @else
        <div class="reviews-grid">
            @foreach($reviews as $review)
            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer-info">
                        <div class="reviewer-avatar">
                            {{ substr($review->reviewer->name, 0, 1) }}
                        </div>
                        <div class="reviewer-details">
                            <h4 class="reviewer-name">{{ $review->reviewer->name }}</h4>
                            <div class="review-date">
                                {{ $review->created_at->format('M j, Y') }}
                            </div>
                        </div>
                    </div>
                    <div class="review-rating">
                        <span class="stars">
                            @for ($i = 0; $i < $review->rating; $i++)
                                ⭐
                            @endfor
                            @for ($i = $review->rating; $i < 5; $i++)
                                ☆
                            @endfor
                        </span>
                        <span class="rating-number">{{ $review->rating }}/5</span>
                    </div>
                </div>
                <div class="review-content">
                    <p class="review-comment">{{ $review->comment }}</p>
                </div>
                @if(Auth::id() === $review->reviewer_id || Auth::user()->hasRole('admin'))
                <div class="review-actions">
                    <a href="{{ route('reviews.edit', $review->id) }}" class="btn-edit-small">Edit</a>
                    <form action="{{ route('reviews.destroy', $review->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete-small" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </div>
                @endif
            </div>
            @endforeach
        </div>

        <!-- Reviews Pagination -->
        @if($reviews->hasPages())
        <div class="pagination">
            {{ $reviews->links() }}
        </div>
        @endif
        @endif
    </div>
</div>
@endsection