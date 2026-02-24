@extends('layouts.app')

@section('title', 'Contact Us - FitPro')
@section('styles')
<link rel="stylesheet" href="{{ asset('css/static-pages.css') }}">
@endsection

@section('content')
<div class="static-container">
    <div class="static-header">
        <h1>Contact FitPro</h1>
        <p>We're here to help! Get in touch with us for any questions or support.</p>
    </div>

    <div class="content-section">
        <h2>How to Reach Us</h2>
        <div class="contact-info">
            <div class="contact-item">
                <span class="contact-icon">📧</span>
                <h3>Email Us</h3>
                <p>besiroviccm@gmail.com</p>
            </div>
            <div class="contact-item">
                <span class="contact-icon">📞</span>
                <h3>Call Us</h3>
                <p>+1 (555) 123-4567</p>
            </div>
            <div class="contact-item">
                <span class="contact-icon">🏢</span>
                <h3>Visit Us</h3>
                <p>123 Fitness Street<br>Novi Pazar, SC 12345</p>
            </div>
            <div class="contact-item">
                <span class="contact-icon">🕒</span>
                <h3>Business Hours</h3>
                <p>Mon - Fri: 9AM - 6PM<br>Sat: 10AM - 4PM</p>
            </div>
        </div>
    </div>

    <div class="content-section">
        <h2>Frequently Asked Questions</h2>
        <div class="feature-grid">
            <div class="feature-card">
                <h3>How do I become a trainer?</h3>
                <p>Apply through our platform and our team will review your credentials within 48 hours.</p>
            </div>
            <div class="feature-card">
                <h3>Can I cancel a booking?</h3>
                <p>Yes, you can cancel bookings before trainer accepts it.</p>
            </div>
            <div class="feature-card">
                <h3>Are the trainers certified?</h3>
                <p>All our trainers are verified and certified professionals.</p>
            </div>
            <div class="feature-card">
                <h3>Do you offer refunds?</h3>
                <p>Refunds are handled on a case-by-case basis. Contact support for assistance.</p>
            </div>
        </div>
    </div>
</div>

@endsection