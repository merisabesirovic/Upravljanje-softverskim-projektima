@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/users.css') }}">
@endsection

@section('content')
<div class="admin-container">
    <!-- Admin Sidebar -->
    <div class="admin-sidebar">
        <h2>Admin Panel</h2>
        <div class="sidebar-links">
            <a href="{{ route('users.index') }}" class="sidebar-link active">
                <span class="icon">👥</span>
                Manage Users
            </a>
            <a href="{{ route('admin.pending') }}" class="sidebar-link">
                <span class="icon">⏳</span>
                Pending Trainers
            </a>
            <a href="{{ route('password.change') }}" class="sidebar-link">
                <span class="icon">🔒</span>
                Change Password
            </a>
            <a href="{{ route('reviews.all') }}" class="sidebar-link active">
                <span class="icon">⭐</span>
                All Reviews
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="admin-main-content">
        <div class="users-container">
            <div class="users-header">
                <h1>Users Management</h1>
                <div class="users-actions">
                    <a href="{{ route('users.create') }}" class="btn btn-success">
                        <span>➕</span> Create User
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($users->isEmpty())
                <div class="empty-state">
                    <h3>No Users Found</h3>
                    <p>Get started by creating your first user.</p>
                    <a href="{{ route('users.create') }}" class="btn btn-primary">Create User</a>
                </div>
            @else
                <table class="users-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('users.show', $user->id) }}" class="btn btn-secondary">Show</a>
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">Edit</a>
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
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
/* Admin Layout Styles */
.admin-container {
    display: flex;
    min-height: calc(100vh - 80px);
    background: #f8f9fa;
}

.admin-sidebar {
    width: 280px;
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
    color: white;
    padding: 30px 20px;
    box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
}

.admin-sidebar h2 {
    color: white;
    margin-bottom: 30px;
    font-size: 1.5rem;
    text-align: center;
    border-bottom: 2px solid #3498db;
    padding-bottom: 15px;
}

.sidebar-links {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.sidebar-link {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    color: #bdc3c7;
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.3s ease;
    font-weight: 500;
}

.sidebar-link:hover {
    background: rgba(52, 152, 219, 0.2);
    color: white;
    transform: translateX(5px);
}

.sidebar-link.active {
    background: linear-gradient(135deg, #3498db, #2980b9);
    color: white;
    box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
}

.sidebar-link .icon {
    margin-right: 12px;
    font-size: 1.2rem;
    width: 20px;
    text-align: center;
}

.admin-main-content {
    flex: 1;
    padding: 30px;
    overflow-x: auto;
}

/* Responsive Design */
@media (max-width: 768px) {
    .admin-container {
        flex-direction: column;
    }
    
    .admin-sidebar {
        width: 100%;
        padding: 20px;
    }
    
    .sidebar-links {
        flex-direction: row;
        overflow-x: auto;
        gap: 10px;
    }
    
    .sidebar-link {
        white-space: nowrap;
        flex-shrink: 0;
    }
    
    .admin-main-content {
        padding: 20px;
    }
}
</style>
@endsection