@extends('layouts.app')

@section('title', 'Reviews - FitPro')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/users.css') }}">
@endsection

@section('content')
  <div class="admin-main-content">
        <div class="users-container">
            <div class="users-header">
                <h1>All Reviews</h1>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if($reviews->isEmpty())
                <div class="empty-state">
                    <h3>No Reviews Found</h3>
                    <p>There are no reviews in the system yet.</p>
                </div>
            @else
                <table class="users-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Reviewer</th>
                            <th>Reviewed User</th>
                            <th>Rating</th>
                            <th>Comment</th>
                            <th>Booking ID</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reviews as $review)
                            <tr>
                                <td>{{ $review->id }}</td>
                                <td>{{ $review->reviewer->name }}</td>
                                <td>{{ $review->reviewed->name }}</td>
                                <td>
                                    <div class="rating-stars">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $review->rating)
                                                ⭐
                                            @else
                                                ☆
                                            @endif
                                        @endfor
                                        ({{ $review->rating }}/5)
                                    </div>
                                </td>
                                <td>{{ $review->comment ?: 'No comment' }}</td>
                                <td>{{ $review->booking_id }}</td>
                                <td>{{ $review->created_at->format('d.m.Y H:i') }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this review?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>

<style>
.rating-stars {
    display: flex;
    align-items: center;
    gap: 2px;
    font-size: 14px;
}
</style>
@endsection