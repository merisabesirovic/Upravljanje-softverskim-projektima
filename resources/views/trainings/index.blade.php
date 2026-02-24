<!-- resources/views/trainings/index.blade.php -->
@extends('layouts.app')

@section('title', 'Find Trainings - FitPro')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/trainings.css') }}">
@endsection

@section('content')
<div class="trainings-container">
    <!-- Sidebar -->
    <div class="trainings-sidebar">
        <h2>Dashboard</h2>
        <div class="sidebar-links">
            @if(auth()->user()->hasRole('user'))
            <a href="{{ route('trainings.index') }}" class="sidebar-link active">
                <span class="icon">💪</span>
                Find Trainings
            </a>
            @endif
            <a href="{{ route('bookings.index') }}" class="sidebar-link">
                <span class="icon">📅</span>
                My Bookings
            </a>
            <a href="{{ route('reviews.index') }}" class="sidebar-link">
                <span class="icon">⭐</span>
                My Reviews
            </a>
            <a href="{{ route('password.change') }}" class="sidebar-link">
                <span class="icon">👤</span>
                Profile
            </a>
            @if(auth()->user()->hasRole('trainer'))
            <a href="{{ route('trainings.create') }}" class="sidebar-link create-training">
                <span class="icon">➕</span>
                Create Training
            </a>
            @endif
             <!-- Fitness Profile Link -->
            @if(auth()->user()->has_fitness_profile && auth()->user()->hasRole('user'))
                <a href="{{ route('fitness.show') }}" class="sidebar-link">
                    <span class="icon">🏋️</span>
                    My Fitness Profile
                </a>
            @elseif(auth()->user()->hasRole('user'))
                <a href="{{ route('fitness.create') }}" class="sidebar-link">
                    <span class="icon">➕</span>
                    Create Fitness Profile
                </a>
            @endif
        </div>
    </div>

    <!-- Main Content -->
    <div class="trainings-main">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h1>Welcome, {{ auth()->user()->name }}! 👋</h1>
            <p>Discover amazing fitness trainings tailored for you</p>
        </div>

        <!-- Search and Sort Section -->
        <div class="search-sort-section">
            <!-- Combined Search and Sort Form -->
            <form action="{{ route('trainings.index') }}" method="GET" class="search-sort-form">
                <div class="form-row">
                    <!-- Search Bar -->
                    <div class="search-form-group">
                        <div class="search-input-group">
                            <span class="search-icon">🔍</span>
                            <input type="text" name="search" placeholder="Search trainings by title or trainer..." 
                                   value="{{ request('search') }}" class="search-input">
                        </div>
                    </div>

                    <!-- Sort Dropdown -->
                    <div class="sort-form-group">
                        <label for="sort" class="sort-label">Sort by:</label>
                        <select name="sort" id="sort" class="sort-dropdown">
                            <option value="">Newest First</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>
                                Price: Low to High
                            </option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                                Price: High to Low
                            </option>
                        </select>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="search-btn">Apply</button>
                </div>
            </form>
        </div>

        <!-- Active Filters -->
        @if(request('search') || request('sort'))
        <div class="active-filters">
            @if(request('search'))
            <span class="filter-tag">
                Search: "{{ request('search') }}"
                <a href="{{ route('trainings.index', ['sort' => request('sort')]) }}" class="filter-remove">×</a>
            </span>
            @endif
            
            @if(request('sort'))
            <span class="filter-tag">
                @if(request('sort') == 'price_asc')
                    Sorted by: Cheapest First
                @elseif(request('sort') == 'price_desc')
                    Sorted by: Most Expensive First
                @endif
                <a href="{{ route('trainings.index', ['search' => request('search')]) }}" class="filter-remove">×</a>
            </span>
            @endif
            
            @if(request('search') || request('sort'))
            <a href="{{ route('trainings.index') }}" class="clear-all">Clear all</a>
            @endif
        </div>
        @endif

        <!-- Training Cards Grid -->
        <div class="trainings-grid">
            @foreach($trainings as $training)
            <div class="training-card" onclick="window.location='{{ route('trainings.show', $training->id) }}'">
                <div class="card-header">
                    <div class="trainer-info">
                        <div class="trainer-avatar">{{ substr($training->trainer->name, 0, 1) }}</div>
                        <div class="trainer-details">
                            <h3 class="trainer-name">{{ $training->trainer->name }}</h3>
                            <span class="training-category">Fitness Training</span>
                        </div>
                    </div>
                    <div class="price-tag {{ $training->price <= 50 ? 'budget' : ($training->price >= 100 ? 'premium' : 'standard') }}">
                        ${{ $training->price }}
                    </div>
                </div>

                <div class="card-body">
                    <h2 class="training-title">{{ $training->title }}</h2>
                    <p class="training-description">
                        {{ Str::limit($training->description, 120) }}
                    </p>
                </div>

                <div class="card-footer">
                    <div class="training-meta">
                        <div class="meta-item">
                            <span class="meta-icon">⏱️</span>
                            <span>{{ $training->duration }}h</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-icon">👥</span>
                            <span>Max {{ $training->max_clients }}</span>
                        </div>
                    </div>
                    <div class="card-actions">
                        <a href="{{ route('trainings.show', $training->id) }}" class="btn-view">View Details</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Empty State -->
        @if($trainings->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">💪</div>
            <h3>No trainings found</h3>
            <p>Try adjusting your search criteria or check back later for new trainings.</p>
            @if(auth()->user()->hasRole('trainer'))
            <a href="{{ route('trainings.create') }}" class="btn-create">Create Your First Training</a>
            @endif
        </div>
        @endif

        <!-- Pagination -->
        @if($trainings->hasPages())
        <div class="pagination">
            {{ $trainings->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

<script>
// Auto-submit when sort changes (optional)
document.getElementById('sort').addEventListener('change', function() {
    this.form.submit();
});
</script>
@endsection