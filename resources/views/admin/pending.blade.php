@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/users.css') }}">
@endsection

@section('content')
<div class="users-container">
    <div class="users-header">
        <h1>Pending Trainer Requests</h1>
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

    @if($pendingTrainers->isEmpty())
        <div class="empty-state">
            <h3>No Pending Requests</h3>
            <p>All trainer requests have been processed.</p>
        </div>
    @else
        <table class="users-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Registered at</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pendingTrainers as $trainer)
                    <tr>
                        <td>{{ $trainer->name }}</td>
                        <td>{{ $trainer->email }}</td>
                        <td>{{ $trainer->created_at->format('d.m.Y H:i') }}</td>
                        <td>
                            <div class="action-buttons">
                                <form method="POST" action="{{ route('admin.approve', $trainer->id) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-success">Approve ✅</button>
                                </form>

                                <form method="POST" action="{{ route('admin.reject', $trainer->id) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to reject this trainer request?')">Reject ❌</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection