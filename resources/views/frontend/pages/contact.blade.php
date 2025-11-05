@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || Contact Us
@endsection

@section('content')
<style>
    :root {
        --primary-color: #7355b0;
        --primary-dark: #7355b0;
        --secondary-color: #4ecdc4;
        --accent-color: #45b7d1;
        --success-color: #96ceb4;
        --warning-color: #feca57;
        --error-color: #ff7675;
        
        --bg-primary: #ffffff;
        --bg-secondary: #f8f9fa;
        --bg-tertiary: #f1f3f4;
        --bg-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --bg-hero: linear-gradient(135deg, #ff6b6b 0%, #4ecdc4 100%);
        
        --text-primary: #2c3e50;
        --text-secondary: #7f8c8d;
        --text-light: #bdc3c7;
        --text-white: #ffffff;
        
        --border-color: #e9ecef;
        --border-light: #f8f9fa;
        --shadow-sm: 0 2px 4px rgba(0,0,0,0.05);
        --shadow-md: 0 4px 12px rgba(0,0,0,0.1);
        --shadow-lg: 0 8px 24px rgba(0,0,0,0.12);
        --shadow-xl: 0 12px 32px rgba(0,0,0,0.15);
        
        --border-radius: 8px;
        --border-radius-lg: 12px;
        --border-radius-xl: 16px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
        background: #fff !important;
        color: var(--text-primary);
        line-height: 1.6;
    }

    /* Hero Section */
    .contact-hero {
        background: linear-gradient(135deg, #7355b0 0%, #7355b0 100%);
        padding: 80px 0 120px;
        position: relative;
        overflow: hidden;
    }

    .contact-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 20"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grain)"/></svg>');
        opacity: 0.3;
    }

    .hero-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
        position: relative;
        z-index: 1;
    }

    .hero-content {
        text-align: center;
        color: white;
    }

    .hero-title {
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 16px;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        color:#fff;
    }

    .hero-subtitle {
        font-size: 20px;
        font-weight: 400;
        opacity: 0.95;
        margin-bottom: 32px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
        color:#fff;
    }

    .hero-stats {
        display: flex;
        justify-content: center;
        gap: 48px;
        margin-top: 48px;
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: 36px;
        font-weight: 800;
        display: block;
        margin-bottom: 4px;
    }

    .stat-label {
        font-size: 14px;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Main Content */
    .contact-main {
        margin-top: -60px;
        position: relative;
        z-index: 2;
        padding-bottom: 80px;
    }

    .contact-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 48px;
        margin-bottom: 60px;
    }

    /* Contact Info Cards */
    .contact-info {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .contact-card {
        background: var(--bg-primary);
        border-radius: var(--border-radius-xl);
        padding: 32px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-color);
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }

    .contact-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--primary-color);
        transform: scaleX(0);
        transition: var(--transition);
    }

    .contact-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-xl);
    }

    .contact-card:hover::before {
        transform: scaleX(1);
    }

    .contact-card-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
        margin-bottom: 20px;
    }

    .contact-card h4 {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
        text-transform: capitalize;
    }

    .contact-card a {
        color: var(--text-secondary);
        text-decoration: none;
        font-size: 16px;
        transition: var(--transition);
        display: block;
        margin-bottom: 4px;
    }

    .contact-card a:hover {
        color: var(--primary-color);
    }

    .contact-card-description {
        color: var(--text-light);
        font-size: 14px;
        margin-top: 12px;
    }

    /* Contact Form */
    .contact-form-container {
        background: var(--bg-primary);
        border-radius: var(--border-radius-xl);
        padding: 40px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-color);
        position: relative;
        overflow: hidden;
    }

    .contact-form-container::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, var(--primary-color), transparent);
        border-radius: 0 0 0 100%;
        opacity: 0.1;
    }

    .form-title {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .form-subtitle {
        color: var(--text-secondary);
        margin-bottom: 32px;
        font-size: 16px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    .form-group {
        position: relative;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-input {
        width: 100%;
        padding: 16px 20px;
        border: 2px solid var(--border-color);
        border-radius: var(--border-radius-lg);
        font-size: 16px;
        background: var(--bg-secondary);
        transition: var(--transition);
        color: var(--text-primary);
    }

    .form-input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(255, 107, 107, 0.1);
        background: var(--bg-primary);
    }

    .form-input::placeholder {
        color: var(--text-light);
    }

    .form-textarea {
        min-height: 120px;
        resize: vertical;
    }

    .form-submit {
        background: #7355b0;
        color: white;
        border: none;
        padding: 18px 36px;
        border-radius: var(--border-radius-lg);
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 24px;
    }

    .form-submit:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .form-submit:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }

    .loading-spinner {
        width: 20px;
        height: 20px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Map Section */
    .map-section {
        background: var(--bg-primary);
        border-radius: var(--border-radius-xl);
        overflow: hidden;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-color);
        position: relative;
    }

    .map-header {
        padding: 24px 32px;
        background: var(--bg-secondary);
        border-bottom: 1px solid var(--border-color);
    }

    .map-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    .map-iframe {
        width: 100%;
        height: 400px;
        border: none;
        filter: grayscale(0.3);
        transition: var(--transition);
    }

    .map-iframe:hover {
        filter: grayscale(0);
    }

    /* FAQ Section */
    .faq-section {
        margin-top: 80px;
        background: var(--bg-primary);
        border-radius: var(--border-radius-xl);
        padding: 48px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-color);
    }

    .faq-title {
        font-size: 32px;
        font-weight: 700;
        text-align: center;
        margin-bottom: 48px;
        color: var(--text-primary);
    }

    .faq-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 32px;
    }

    .faq-item {
        background: var(--bg-secondary);
        border-radius: var(--border-radius);
        padding: 24px;
        border: 1px solid var(--border-color);
        transition: var(--transition);
    }

    .faq-item:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .faq-question {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 12px;
    }

    .faq-answer {
        color: var(--text-secondary);
        line-height: 1.6;
    }

    /* Contact Popup Modal */
    .contact-popup-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(8px);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: var(--transition);
        padding: 20px;
    }

    .contact-popup-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .contact-popup {
        background: var(--bg-primary);
        border-radius: var(--border-radius-xl);
        max-width: 600px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: var(--shadow-xl);
        transform: scale(0.9) translateY(20px);
        transition: var(--transition);
        position: relative;
    }

    .contact-popup-overlay.active .contact-popup {
        transform: scale(1) translateY(0);
    }

    .popup-header {
        background: var(--bg-hero);
        color: white;
        padding: 32px;
        text-align: center;
        position: relative;
    }

    .popup-close {
        position: absolute;
        top: 20px;
        right: 20px;
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 20px;
        transition: var(--transition);
        backdrop-filter: blur(10px);
    }

    .popup-close:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: rotate(90deg);
    }

    .popup-title {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .popup-subtitle {
        opacity: 0.9;
    }

    .popup-content {
        padding: 32px;
    }

    .popup-tabs {
        display: flex;
        margin-bottom: 32px;
        background: var(--bg-secondary);
        border-radius: var(--border-radius);
        padding: 4px;
    }

    .popup-tab {
        flex: 1;
        background: transparent;
        border: none;
        padding: 12px 16px;
        border-radius: var(--border-radius);
        cursor: pointer;
        font-weight: 600;
        color: var(--text-secondary);
        transition: var(--transition);
    }

    .popup-tab.active {
        background: var(--primary-color);
        color: white;
    }

    .popup-tab-content {
        display: none;
    }

    .popup-tab-content.active {
        display: block;
    }

    .popup-contact-info {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .popup-contact-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px;
        background: var(--bg-secondary);
        border-radius: var(--border-radius);
        transition: var(--transition);
    }

    .popup-contact-item:hover {
        background: var(--bg-tertiary);
    }

    .popup-contact-icon {
        width: 40px;
        height: 40px;
        background: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 16px;
    }

    /* Floating Contact Button */
    .floating-contact-btn {
        position: fixed;
        bottom: 24px;
        right: 24px;
        width: 60px;
        height: 60px;
        background: var(--primary-color);
        border-radius: 50%;
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
        box-shadow: var(--shadow-lg);
        transition: var(--transition);
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .floating-contact-btn:hover {
        background: var(--primary-dark);
        transform: scale(1.1);
        box-shadow: var(--shadow-xl);
    }

    .floating-contact-btn::before {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: var(--primary-color);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
            opacity: 1;
        }
        100% {
            transform: scale(1.4);
            opacity: 0;
        }
    }

    /* Success/Error Messages */
    .notification {
        position: fixed;
        top: 24px;
        right: 24px;
        background: var(--bg-primary);
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius-lg);
        padding: 16px 20px;
        box-shadow: var(--shadow-lg);
        z-index: 10000;
        display: flex;
        align-items: center;
        gap: 12px;
        max-width: 400px;
        transform: translateX(450px);
        transition: transform 0.3s ease;
        font-weight: 500;
    }

    .notification.success {
        border-left: 4px solid var(--success-color);
    }

    .notification.error {
        border-left: 4px solid var(--error-color);
    }

    .notification.show {
        transform: translateX(0);
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .contact-grid {
            grid-template-columns: 1fr;
            gap: 32px;
        }

        .faq-grid {
            grid-template-columns: 1fr;
        }

        .hero-stats {
            gap: 32px;
        }
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 36px;
        }

        .hero-subtitle {
            font-size: 18px;
        }

        .hero-stats {
            flex-direction: column;
            gap: 24px;
        }

        .contact-main {
            margin-top: -40px;
        }

        .contact-container {
            padding: 0 16px;
        }

        .contact-card,
        .contact-form-container,
        .faq-section {
            padding: 24px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .popup-content {
            padding: 24px;
        }

        .floating-contact-btn {
            bottom: 16px;
            right: 16px;
            width: 50px;
            height: 50px;
            font-size: 20px;
        }
    }

    /* Animation Classes */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-in {
        animation: fadeInUp 0.6s ease-out;
    }

    .stagger-1 { animation-delay: 0.1s; }
    .stagger-2 { animation-delay: 0.2s; }
    .stagger-3 { animation-delay: 0.3s; }
</style>

<!-- Hero Section -->
    <div class="custom-breadcrumb" style="background: white; padding: 1rem 0; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" style="color: #667eea; text-decoration: none; font-weight: 500;"><i class="fas fa-home"></i> Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact</li>
                </ol>
            </nav>
        </div>
    </div>

<!-- Main Contact Section -->
<section class="contact-main" style="padding-top:100px;">
    <div class="contact-container">
        <div class="contact-grid">
            <!-- Contact Information -->
            <div class="contact-info">
                @if ($settings->contact_email)
                <div class="contact-card animate-in stagger-1">
                    <div class="contact-card-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h4>Email Address</h4>
                    <a href="mailto:{{$settings->contact_email}}">{{$settings->contact_email}}</a>
                   
                </div>
                @endif

                @if ($settings->contact_phone)
                <div class="contact-card animate-in stagger-2">
                    <div class="contact-card-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h4>Phone Number</h4>
                    <a href="tel:{{$settings->contact_phone}}">{{$settings->contact_phone}}</a>
                    
                </div>
                @endif

                @if ($settings->contact_address)
                <div class="contact-card animate-in stagger-3">
                    <div class="contact-card-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h4>Office Address</h4>
                    <a href="javascript:;">{{$settings->contact_address}}</a>
                   
                </div>
                @endif

                <!-- Additional Contact Options -->
                <!-- <div class="contact-card animate-in stagger-3">
                    <div class="contact-card-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h4>Live Chat</h4>
                    <a href="javascript:;" onclick="openContactPopup()">Start Live Chat</a>
                    <p class="contact-card-description">Get instant answers to your questions through our live chat support.</p>
                </div> -->
            </div>

            <!-- Contact Form -->
            <div class="contact-form-container animate-in">
                <h2 class="form-title">Send Us a Message</h2>
                <p class="form-subtitle">Fill out the form below and we'll get back to you within 24 hours.</p>
                
                <form id="contact-form">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Your Name *</label>
                            <input type="text" class="form-input" placeholder="Enter your full name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email" class="form-input" placeholder="Enter your email" name="email" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subject *</label>
                        <input type="text" class="form-input" placeholder="What is this regarding?" name="subject" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Message *</label>
                        <textarea class="form-input form-textarea" placeholder="Tell us how we can help you..." name="message" required></textarea>
                    </div>
                    <button type="submit" class="form-submit" id="form-submit" style="background-color:#7355b0;">
                        <i class="fas fa-paper-plane"></i>
                        Send Message
                    </button>
                </form>
            </div>
        </div>

        <!-- Map Section -->
        @if($settings->map)
        <div class="map-section animate-in">
            <div class="map-header">
                <h3 class="map-title">Find Us Here</h3>
            </div>
            <iframe
                src="{{$settings->map}}"
                class="map-iframe"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
        @endif

        <!-- FAQ Section -->
        <div class="faq-section animate-in">
            <h2 class="faq-title">Frequently Asked Questions</h2>
            <div class="faq-grid">
                <div class="faq-item">
                    <h4 class="faq-question">What are your business hours?</h4>
                    <p class="faq-answer">We're open Monday to Saturday from 9:00 AM to 7:00 PM, and Sunday from 10:00 AM to 6:00 PM. Our customer support is available 24/7 online.</p>
                </div>
                <div class="faq-item">
                    <h4 class="faq-question">Do you offer delivery services?</h4>
                    <p class="faq-answer">Yes, we provide free delivery within the city limits and paid delivery to surrounding areas. Delivery times vary based on your location.</p>
                </div>
                <div class="faq-item">
                    <h4 class="faq-question">Can I visit your showroom?</h4>
                    <p class="faq-answer">Absolutely! We encourage customers to visit our showroom to see and feel our furniture before making a decision. No appointment necessary.</p>
                </div>
                <div class="faq-item">
                    <h4 class="faq-question">What is your return policy?</h4>
                    <p class="faq-answer">We offer a 30-day return policy for purchases and flexible rental terms. Items must be in original condition for returns.</p>
                </div>
            </div>
        </div>
    </div>
</section>




<!-- Contact Popup Modal -->
<div class="contact-popup-overlay" id="contactPopup">
    <div class="contact-popup">
        <div class="popup-header">
            <button class="popup-close" onclick="closeContactPopup()">&times;</button>
            <h3 class="popup-title">How can we help?</h3>
            <p class="popup-subtitle">Choose your preferred way to contact us</p>
        </div>
        <div class="popup-content">
            <div class="popup-tabs">
                <button class="popup-tab active" onclick="switchTab('contact-info')">Contact Info</button>
                <button class="popup-tab" onclick="switchTab('quick-form')">Quick Message</button>
            </div>
            
            <!-- Contact Info Tab -->
            <div class="popup-tab-content active" id="contact-info">
                <div class="popup-contact-info">
                    @if ($settings->contact_phone)
                    <div class="popup-contact-item">
                        <div class="popup-contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h4 style="margin: 0 0 4px 0; font-size: 16px;">Call Us Now</h4>
                            <a href="tel:{{$settings->contact_phone}}" style="color: var(--text-secondary); text-decoration: none;">{{$settings->contact_phone}}</a>
                        </div>
                    </div>
                    @endif
                    
                    @if ($settings->contact_email)
                    <div class="popup-contact-item">
                        <div class="popup-contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h4 style="margin: 0 0 4px 0; font-size: 16px;">Send Email</h4>
                            <a href="mailto:{{$settings->contact_email}}" style="color: var(--text-secondary); text-decoration: none;">{{$settings->contact_email}}</a>
                        </div>
                    </div>
                    @endif
                    
                    <div class="popup-contact-item">
                        <div class="popup-contact-icon">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <div>
                            <h4 style="margin: 0 0 4px 0; font-size: 16px;">WhatsApp</h4>
                            <a href="https://wa.me/{{str_replace(['+', '-', ' '], '', $settings->contact_phone ?? '1234567890')}}" style="color: var(--text-secondary); text-decoration: none;" target="_blank">Send WhatsApp Message</a>
                        </div>
                    </div>
                    
                    <div class="popup-contact-item">
                        <div class="popup-contact-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div>
                            <h4 style="margin: 0 0 4px 0; font-size: 16px;">Live Chat</h4>
                            <span style="color: var(--text-secondary);">Available 24/7 for instant support</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Form Tab -->
            <div class="popup-tab-content" id="quick-form">
                <form id="popup-contact-form">
                    @csrf
                    <div style="margin-bottom: 20px;">
                        <label class="form-label">Your Name *</label>
                        <input type="text" class="form-input" placeholder="Enter your name" name="name" required>
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label class="form-label">Email *</label>
                        <input type="email" class="form-input" placeholder="Enter your email" name="email" required>
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label class="form-label">Subject *</label>
                        <select class="form-input" name="subject" required>
                            <option value="">Select a topic</option>
                            <option value="General Inquiry">General Inquiry</option>
                            <option value="Rental Information">Rental Information</option>
                            <option value="Purchase Information">Purchase Information</option>
                            <option value="Delivery & Installation">Delivery & Installation</option>
                            <option value="Returns & Exchanges">Returns & Exchanges</option>
                            <option value="Technical Support">Technical Support</option>
                            <option value="Feedback">Feedback</option>
                        </select>
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label class="form-label">Message *</label>
                        <textarea class="form-input" style="min-height: 100px;" placeholder="How can we help you?" name="message" required></textarea>
                    </div>
                    <button type="submit" class="form-submit" id="popup-form-submit" style="width: 100%; justify-content: center; margin-top: 0;">
                        <i class="fas fa-paper-plane"></i>
                        Send Quick Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function(){
    // Animate elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    document.querySelectorAll('.animate-in').forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(30px)';
        element.style.transition = `all 0.6s ease ${index * 0.1}s`;
        observer.observe(element);
    });

    // CSRF Token Setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Main Contact Form Handler
    $('#contact-form').on('submit', function(e){
        e.preventDefault();
        let data = $(this).serialize();
        
        $.ajax({
            method: 'POST',
            url: "{{route('handle-contact-form')}}",
            data: data,
            beforeSend: function(){
                $('#form-submit').html('<span class="loading-spinner"></span> Sending...');
                $('#form-submit').attr('disabled', true);
            },
            success: function(response){
                if(response.status == 'success'){
                    showNotification(response.message, 'success');
                    $('#contact-form')[0].reset();
                    
                    // Add success animation
                    $('#form-submit').html('<i class="fas fa-check"></i> Message Sent!');
                    $('#form-submit').css('background', 'var(--success-color)');
                    
                    setTimeout(() => {
                        $('#form-submit').html('<i class="fas fa-paper-plane"></i> Send Message');
                        $('#form-submit').css('background', 'var(--primary-color)');
                        $('#form-submit').attr('disabled', false);
                    }, 3000);
                }
            },
            error: function(xhr){
                let errors = xhr.responseJSON?.errors || {};
                
                if (Object.keys(errors).length > 0) {
                    $.each(errors, function(key, value){
                        showNotification(value[0] || value, 'error');
                    });
                } else {
                    showNotification(xhr.responseJSON?.message || 'An error occurred. Please try again.', 'error');
                }
                
                $('#form-submit').html('<i class="fas fa-paper-plane"></i> Send Message');
                $('#form-submit').attr('disabled', false);
            }
        });
    });

    // Popup Contact Form Handler
    $('#popup-contact-form').on('submit', function(e){
        e.preventDefault();
        let data = $(this).serialize();
        
        $.ajax({
            method: 'POST',
            url: "{{route('handle-contact-form')}}",
            data: data,
            beforeSend: function(){
                $('#popup-form-submit').html('<span class="loading-spinner"></span> Sending...');
                $('#popup-form-submit').attr('disabled', true);
            },
            success: function(response){
                if(response.status == 'success'){
                    showNotification(response.message, 'success');
                    $('#popup-contact-form')[0].reset();
                    
                    // Success animation
                    $('#popup-form-submit').html('<i class="fas fa-check"></i> Sent Successfully!');
                    $('#popup-form-submit').css('background', 'var(--success-color)');
                    
                    setTimeout(() => {
                        closeContactPopup();
                        $('#popup-form-submit').html('<i class="fas fa-paper-plane"></i> Send Quick Message');
                        $('#popup-form-submit').css('background', 'var(--primary-color)');
                        $('#popup-form-submit').attr('disabled', false);
                    }, 2000);
                }
            },
            error: function(xhr){
                let errors = xhr.responseJSON?.errors || {};
                
                if (Object.keys(errors).length > 0) {
                    $.each(errors, function(key, value){
                        showNotification(value[0] || value, 'error');
                    });
                } else {
                    showNotification(xhr.responseJSON?.message || 'An error occurred. Please try again.', 'error');
                }
                
                $('#popup-form-submit').html('<i class="fas fa-paper-plane"></i> Send Quick Message');
                $('#popup-form-submit').attr('disabled', false);
            }
        });
    });
});

// Contact Popup Functions
function openContactPopup() {
    document.getElementById('contactPopup').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeContactPopup() {
    document.getElementById('contactPopup').classList.remove('active');
    document.body.style.overflow = '';
}

// Tab Switching
function switchTab(tabId) {
    // Remove active class from all tabs and content
    document.querySelectorAll('.popup-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    document.querySelectorAll('.popup-tab-content').forEach(content => {
        content.classList.remove('active');
    });
    
    // Add active class to clicked tab and corresponding content
    event.target.classList.add('active');
    document.getElementById(tabId).classList.add('active');
}

// Close popup when clicking outside
document.getElementById('contactPopup').addEventListener('click', function(e) {
    if (e.target === this) {
        closeContactPopup();
    }
});

// Close popup with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeContactPopup();
    }
});

// Enhanced Notification System
function showNotification(message, type) {
    // Remove existing notifications
    document.querySelectorAll('.notification').forEach(n => n.remove());
    
    const icons = {
        success: 'fas fa-check-circle',
        error: 'fas fa-exclamation-circle',
        info: 'fas fa-info-circle',
        warning: 'fas fa-exclamation-triangle'
    };
    
    const colors = {
        success: 'var(--success-color)',
        error: 'var(--error-color)',
        info: 'var(--accent-color)',
        warning: 'var(--warning-color)'
    };
    
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <i class="${icons[type]}" style="color: ${colors[type]}; font-size: 16px;"></i>
        <span>${message}</span>
        <button onclick="this.parentElement.remove()" style="
            background: none;
            border: none;
            font-size: 16px;
            cursor: pointer;
            margin-left: auto;
            color: var(--text-light);
            padding: 0;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        ">×</button>
    `;
    
    document.body.appendChild(notification);
    
    // Show notification
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 300);
    }, 5000);
}

// FAQ Toggle Animation
document.querySelectorAll('.faq-item').forEach(item => {
    item.addEventListener('click', function() {
        this.style.transform = 'scale(0.98)';
        setTimeout(() => {
            this.style.transform = 'translateY(-2px)';
        }, 150);
    });
});

// Floating button pulse animation
let pulseInterval = setInterval(() => {
    const btn = document.querySelector('.floating-contact-btn');
    if (btn) {
        btn.style.transform = 'scale(1.1)';
        setTimeout(() => {
            btn.style.transform = 'scale(1)';
        }, 200);
    }
}, 5000);

// Form field focus animations
document.querySelectorAll('.form-input').forEach(input => {
    input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'translateY(-2px)';
    });
    
    input.addEventListener('blur', function() {
        this.parentElement.style.transform = 'translateY(0)';
    });
});

// Map interaction
document.querySelector('.map-iframe')?.addEventListener('mouseenter', function() {
    this.style.transform = 'scale(1.02)';
});

document.querySelector('.map-iframe')?.addEventListener('mouseleave', function() {
    this.style.transform = 'scale(1)';
});

// Auto-show popup after page load (optional)
setTimeout(() => {
    // Uncomment to auto-show popup after 10 seconds
    // openContactPopup();
}, 10000);

// Track contact interactions
function trackContactInteraction(method, details = {}) {
    console.log(`Contact interaction: ${method}`, details);
    
    // Here you could send analytics data to your backend
    /*
    fetch('/api/track-contact', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            method: method,
            details: details,
            timestamp: new Date().toISOString(),
            page: window.location.pathname
        })
    });
    */
}

// Track popup interactions
document.querySelectorAll('.popup-contact-item a').forEach(link => {
    link.addEventListener('click', function() {
        const method = this.href.includes('tel:') ? 'phone' : 
                     this.href.includes('mailto:') ? 'email' : 
                     this.href.includes('wa.me') ? 'whatsapp' : 'other';
        trackContactInteraction(method, { 
            target: this.href,
            source: 'popup'
        });
    });
});

// Page load performance tracking
window.addEventListener('load', function() {
    const loadTime = performance.now();
    console.log(`Contact page loaded in ${Math.round(loadTime)}ms`);
});
</script>
@endpush