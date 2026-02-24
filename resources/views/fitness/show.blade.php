@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/fitness.css') }}">
@endsection

@section('content')
<div class="fitness-container">
    @if(!$profile)
        <div class="empty-state">
            <p>You don't have a fitness profile yet.</p>
            <a href="{{ route('fitness.create') }}" class="btn btn-create">Create Your Fitness Profile</a>
        </div>
    @else
        <!-- New Achievement Banner (Hidden by default) -->
        <div class="new-achievement-banner" id="newAchievementBanner">
            <span>🎉 New Achievement Unlocked! 🎉</span>
            <span id="achievementTitle"></span>
        </div>

        <div class="fitness-header">
            <h2>Your Fitness Profile 🏋️</h2>
        </div>

        <div class="profile-section">
            <div class="profile-info">
                <div class="profile-item">
                    <strong>Height:</strong>
                    <p>{{ $profile->height }} cm</p>
                </div>
                <div class="profile-item">
                    <strong>Weight:</strong>
                    <p>{{ $profile->weight }} kg</p>
                </div>
                <div class="profile-item">
                    <strong>BMI:</strong>
                    <p>{{ number_format($profile->bmi, 1) }}</p>
                </div>
                <div class="profile-item">
                    <strong>Recommended Daily Calories:</strong>
                    <p>{{ $profile->calorie_intake }} kcal</p>
                </div>
                <div class="profile-item">
                    <strong>Goal:</strong>
                    <p>
                        @if($profile->goal === 'gain') 🎯 Gain Weight
                        @elseif($profile->goal === 'lose') ⚡ Lose Weight
                        @else 🛡️ Maintain Weight
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <div class="progress-section" id="progressFormSection">
            <h3>Enter New Progress Data</h3>
            <!-- Progress Animation Bar -->
            <div class="progress-animation-bar" id="progressAnimationBar"></div>
            <form method="POST" action="{{ route('progress.store') }}" class="fitness-form" id="progressForm">
                @csrf
                <div class="form-group">
                    <label for="weight">New Weight (kg):</label>
                    <input type="number" name="weight" step="0.1" required id="weightInput">
                </div>
                <button type="submit" class="btn" id="submitProgress">Add Entry 📊</button>
            </form>
        </div>

        <div class="progress-section">
            <h3>Your Progress Journey</h3>
            @if($entries->isEmpty())
                <div class="empty-state">
                    <p>You haven't entered any progress data yet.</p>
                </div>
            @else
                <table class="progress-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Weight (kg)</th>
                            <th>BMI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($entries as $entry)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($entry->logged_at)->format('M d, Y') }}</td>
                            <td>{{ $entry->weight }}</td>
                            <td>{{ number_format($entry->bmi, 1) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="achievements-section" id="achievementsSection">
            <h3>🏅 Your Epic Achievements</h3>
            @if(auth()->user()->achievements->isEmpty())
                <div class="empty-state">
                    <p>No achievements yet — keep tracking your progress! 🔥</p>
                </div>
            @else
                @foreach(auth()->user()->achievements as $achievement)
                    <div class="achievement celebrate" id="achievement-{{ $achievement->id }}">
                        <strong>{{ '⭐' }} {{ $achievement->title }}</strong>
                        <small>{{ $achievement->description ?? 'Awesome job reaching this milestone!' }}</small>
                    </div>
                @endforeach
            @endif
        </div>

        <!-- Scroll to Achievements Button -->
        <button class="scroll-to-achievements" id="scrollToAchievements">
            🏆 View Achievements
        </button>
    @endif
</div>

<!-- Enhanced JavaScript for Animations and Scrolling -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const progressForm = document.getElementById('progressForm');
    const progressFormSection = document.getElementById('progressFormSection');
    const achievementsSection = document.getElementById('achievementsSection');
    const scrollToAchievementsBtn = document.getElementById('scrollToAchievements');
    const progressAnimationBar = document.getElementById('progressAnimationBar');
    const newAchievementBanner = document.getElementById('newAchievementBanner');
    const achievementTitle = document.getElementById('achievementTitle');

    // Check if we have a new achievement from URL parameter
    const urlParams = new URLSearchParams(window.location.search);
    const newAchievement = urlParams.get('new_achievement');
    
    if (newAchievement) {
        showNewAchievement(newAchievement);
    }

    // Scroll to achievements button
    scrollToAchievementsBtn.addEventListener('click', function() {
        smoothScrollTo(achievementsSection);
        highlightAchievements();
    });

    // Enhanced form submission with animations
    progressForm.addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitProgress');
        const weightInput = document.getElementById('weightInput');
        
        // Validate input
        if (!weightInput.value) {
            e.preventDefault();
            weightInput.style.borderColor = '#ff6b6b';
            weightInput.focus();
            return;
        }

        // Show loading animation
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Adding... ⏳';
        progressAnimationBar.classList.add('animate');
        
        // Add celebration effect to form
        progressFormSection.classList.add('progress-added');
        
        // Remove animation classes after completion
        setTimeout(() => {
            progressFormSection.classList.remove('progress-added');
        }, 1500);
    });

    // Auto-scroll to achievements if new achievement unlocked
    function showNewAchievement(achievementName) {
        // Show banner
        achievementTitle.textContent = achievementName;
        newAchievementBanner.classList.add('show');
        
        // Create confetti
        createConfetti();
        
        // Scroll to achievements after a delay
        setTimeout(() => {
            smoothScrollTo(achievementsSection);
            highlightAchievements();
        }, 1000);
        
        // Hide banner after 5 seconds
        setTimeout(() => {
            newAchievementBanner.classList.remove('show');
        }, 5000);
    }

    function smoothScrollTo(element) {
        element.scrollIntoView({ 
            behavior: 'smooth',
            block: 'start'
        });
    }

    function highlightAchievements() {
        const achievements = document.querySelectorAll('.achievement');
        achievements.forEach((achievement, index) => {
            setTimeout(() => {
                achievement.classList.add('achievement-highlight');
                
                // Remove highlight after animation
                setTimeout(() => {
                    achievement.classList.remove('achievement-highlight');
                }, 2000);
            }, index * 300);
        });
    }

    function createConfetti() {
        const colors = ['#ff6b6b', '#ffd93d', '#6bcf7f', '#667eea', '#764ba2'];
        const emojis = ['🎉', '✨', '⭐', '🎯', '💪', '🔥', '🏆'];
        
        for (let i = 0; i < 50; i++) {
            setTimeout(() => {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + 'vw';
                confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.fontSize = Math.random() * 20 + 10 + 'px';
                
                // Use emoji sometimes
                if (Math.random() > 0.7) {
                    confetti.textContent = emojis[Math.floor(Math.random() * emojis.length)];
                    confetti.style.background = 'transparent';
                }
                
                confetti.style.animation = `confettiFall ${Math.random() * 3 + 2}s linear forwards`;
                document.body.appendChild(confetti);
                
                // Remove confetti after animation
                setTimeout(() => {
                    confetti.remove();
                }, 5000);
            }, i * 100);
        }
    }

    // Add hover effects to achievements
    const achievements = document.querySelectorAll('.achievement');
    achievements.forEach((achievement, index) => {
        achievement.style.animationDelay = `${index * 0.1}s`;
        
        achievement.addEventListener('mouseenter', function() {
            createParticles(this);
        });
    });

    function createParticles(element) {
        const particles = ['⭐', '✨', '🎯', '💪', '🔥', '🏆'];
        const rect = element.getBoundingClientRect();
        
        for (let i = 0; i < 6; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.textContent = particles[Math.floor(Math.random() * particles.length)];
            particle.style.left = Math.random() * rect.width + 'px';
            particle.style.top = Math.random() * rect.height + 'px';
            particle.style.animationDelay = Math.random() * 2 + 's';
            
            element.appendChild(particle);
            
            setTimeout(() => {
                particle.remove();
            }, 3000);
        }
    }

    // Show/hide scroll button based on scroll position
    window.addEventListener('scroll', function() {
        const scrollPosition = window.scrollY;
        const achievementsPosition = achievementsSection.offsetTop;
        
        if (scrollPosition < achievementsPosition - 200) {
            scrollToAchievementsBtn.style.display = 'flex';
        } else {
            scrollToAchievementsBtn.style.display = 'none';
        }
    });
});
</script>

<!-- Add some confetti styles -->
<style>
.confetti {
    position: fixed;
    pointer-events: none;
    z-index: 999;
}
</style>
@endsection