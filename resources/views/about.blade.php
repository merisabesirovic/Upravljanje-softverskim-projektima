@extends('layouts.app')

@section('title', 'About Us - FitPro')
@section('styles')
<link rel="stylesheet" href="{{ asset('css/static-pages.css') }}">
@endsection

@section('content')
<div class="static-container">
    <div class="static-header">
        <h1>About FitPro</h1>
        <p>Your journey to fitness starts here. We connect you with the best trainers to achieve your goals.</p>
    </div>

    <div class="content-section">
        <h2>Our Mission</h2>
        <p>At FitPro, we believe that everyone deserves access to quality fitness training. Our platform bridges the gap between certified fitness professionals and individuals seeking personalized training experiences.</p>
        <p>Whether you're looking to lose weight, build muscle, improve your athletic performance, or simply maintain a healthy lifestyle, FitPro provides the tools and community to help you succeed.</p>
    </div>

    <div class="content-section">
        <h2>What We Offer</h2>
        <div class="feature-grid">
            <div class="feature-card">
                <span class="feature-icon">💪</span>
                <h3>Expert Trainers</h3>
                <p>Connect with certified fitness professionals who are passionate about helping you achieve your goals.</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">📅</span>
                <h3>Flexible Scheduling</h3>
                <p>Book sessions that fit your busy lifestyle with our easy-to-use scheduling system.</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">🎯</span>
                <h3>Personalized Plans</h3>
                <p>Get customized workout and nutrition plans tailored to your specific needs and objectives.</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">⭐</span>
                <h3>Verified Reviews</h3>
                <p>Read genuine feedback from other clients to make informed decisions about your training.</p>
            </div>
        </div>
    </div>

    <div class="content-section">
        <h2>Our Story</h2>
        <p>Founded in 2024, FitPro emerged from a simple observation: finding the right fitness trainer shouldn't be complicated. Our team of fitness enthusiasts and technology experts came together to create a platform that makes personal training accessible, transparent, and effective.</p>
        <p>Today, we're proud to serve thousands of users and trainers across the country, helping transform lives one workout at a time.</p>
    </div>

    <div class="content-section">
        <h2>Meet Our Team</h2>
        <div class="team-grid">
            <div class="team-member">
                <div class="team-avatar">JD</div>
                <h3>John Doe</h3>
                <div class="team-role">CEO & Founder</div>
                <p>Fitness industry veteran with 10+ years of experience</p>
            </div>
            <div class="team-member">
                <div class="team-avatar">AS</div>
                <h3>Anna Smith</h3>
                <div class="team-role">Head of Training</div>
                <p>Certified personal trainer and nutrition specialist</p>
            </div>
            <div class="team-member">
                <div class="team-avatar">MJ</div>
                <h3>Mike Johnson</h3>
                <div class="team-role">Tech Lead</div>
                <p>Ensuring our platform runs smoothly for everyone</p>
            </div>
        </div>
    </div>
</div>
@endsection