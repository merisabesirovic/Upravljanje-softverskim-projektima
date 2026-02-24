@extends('layouts.app')

@section('title', 'FitPro - Transform Your Fitness Journey')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endsection

@section('content')
    <section class="hero">
        <div class="hero-content">
            <h1>Transform Your Fitness Journey</h1>
            <p>Join thousands who’ve reached their goals with personalized training and expert guidance.</p>
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-hero">Go to Dashboard</a>
            @else
                <a href="{{ route('register.form') }}" class="btn-hero">Start Your Journey Today</a>
            @endauth
        </div>
    </section>

    <section class="features">
        <h2 class="section-title">Why Choose FitPro?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">💪</div>
                <h3>Personalized Training</h3>
                <p>Custom plans tailored to your fitness level and goals.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">👨‍🏫</div>
                <h3>Expert Trainers</h3>
                <p>Get guidance from certified professionals at every step.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📈</div>
                <h3>Progress Tracking</h3>
                <p>Visualize your success with built-in analytics tools.</p>
            </div>
        </div>
    </section>

    <section class="cta">
        <h2>Ready to Start Your Fitness Journey?</h2>
        <p>Join today and get your first month absolutely free!</p>
        @auth
            <a href="{{ url('/dashboard') }}" class="btn-cta">Continue Training</a>
        @else
            <a href="{{ route('register.form') }}" class="btn-cta">Get Started Free</a>
        @endauth
    </section>
@endsection
