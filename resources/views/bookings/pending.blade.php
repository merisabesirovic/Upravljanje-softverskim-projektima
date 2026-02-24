@extends('layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/trainer-bookings.css') }}">
@endsection
@section('content')
<div class="trainer-bookings-container">
    <h2 class="page-title">📅 My Bookings</h2>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if($bookings->isEmpty())
        <p class="no-bookings">No bookings found.</p>
    @else
        <div class="bookings-table-container">
            <table class="bookings-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Training</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $b)
                        <tr>
                            <td>
                                <a href="{{ route('trainer.user.reviews', $b->user->id) }}" class="user-link">
                                    {{ $b->user->name }}
                                </a>
                            </td>
                            <td>{{ $b->training->title }}</td>
                            <td>{{ \Carbon\Carbon::parse($b->date)->format('M j, Y - H:i') }}</td>
                            <td>
                                <span class="status {{ $b->status }}">
                                    {{ ucfirst($b->status) }}
                                </span>
                            </td>
                            <td class="actions">
                                @if($b->status === 'pending')
                                    <form method="POST" action="{{ route('bookings.approve', $b->id) }}">
                                        @csrf
                                        <button type="submit" class="btn approve">Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('bookings.reject', $b->id) }}">
                                        @csrf
                                        <button type="submit" class="btn reject">Reject</button>
                                    </form>
                                @elseif($b->status === 'approved')
                                    <form method="POST" action="{{ route('bookings.complete', $b->id) }}">
                                        @csrf
                                        <button type="submit" class="btn complete">Mark as Completed</button>
                                    </form>
                                @elseif($b->status === 'completed')
                                    ✅ <span class="status completed">Completed</span>
                                @elseif($b->status === 'rejected')
                                    ❌ <span class="status rejected">Rejected</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
    <div class="back-link">
        <a href="{{ route('availability') }}" class="btn primary">⬅ Back to Calendar</a>
    </div>
</div>
@endsection
