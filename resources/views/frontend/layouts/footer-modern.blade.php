@php
    $footerInfo = Cache::rememberForever('footer_info', function(){
            return \App\Models\FooterInfo::first();
    });
    $footerSocials = Cache::rememberForever('footer_socials', function(){
        return \App\Models\FooterSocial::where('status', 1)->get();
    });
    $footerGridTwoLinks = Cache::rememberForever('footer_grid_two', function(){
        return \App\Models\FooterGridTwo::where('status', 1)->get();
    });
    $footerTitle = \App\Models\FooterTitle::first();
    $footerGridThreeLinks =Cache::rememberForever('footer_grid_three', function(){
        return \App\Models\FooterGridThree::where('status', 1)->get();
    });
@endphp

<style>
    /* Modern Professional Footer Design */
    :root {
        --footer-primary:linear-gradient(135deg, #0c422fff 0%, #063e2a 100%);
        --footer-secondary: #2a2f42;
        --footer-accent: #ff6b35;
        --footer-accent-dark: #e55a2b;
        --footer-text: #e2e8f0;
        --footer-text-muted: #94a3b8;
        --footer-border: #334155;
        --footer-hover: #3730a3;
        --footer-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --footer-gradient-alt: linear-gradient(135deg, #ff6b35 0%, #f093fb 100%);
        --footer-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        --footer-shadow-lg: 0 20px 60px rgba(0, 0, 0, 0.4);
        --footer-radius: 8px;
        --footer-radius-lg: 16px;
        --footer-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --footer-animate-duration: 0.6s;
    }

    /* Base Footer Styles */
    .ultra-modern-footer {
        background: var(--footer-primary);
        position: relative;
        overflow: hidden;
        /* margin-top: 5rem; */
        
    }

    .ultra-modern-footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--footer-accent), transparent);
    }

    .ultra-modern-footer::after {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255, 107, 53, 0.1) 0%, transparent 70%);
        border-radius: 50%;
        animation: floating 6s ease-in-out infinite;
    }

    @keyframes floating {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }

    /* Newsletter Section */
    .newsletter-section {
        background: var(--footer-gradient);
        padding: 4rem 0;
        position: relative;
        overflow: hidden;
    }

    .newsletter-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="80" r="1" fill="rgba(255,255,255,0.05)"/><circle cx="40" cy="60" r="0.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grain)"/></svg>');
        opacity: 0.6;
    }

    .newsletter-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
        position: relative;
        z-index: 2;
    }

    .newsletter-content {
        text-align: center;
        margin-bottom: 2.5rem;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUp var(--footer-animate-duration) ease 0.2s forwards;
    }

    .newsletter-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: white;
        margin-bottom: 1rem;
        background: linear-gradient(45deg, #ffffff, #f8fafc);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .newsletter-subtitle {
        font-size: 1.125rem;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 0;
        font-weight: 400;
        line-height: 1.6;
    }

    .newsletter-form-wrapper {
        max-width: 600px;
        margin: 0 auto;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUp var(--footer-animate-duration) ease 0.4s forwards;
    }

    .newsletter-form {
        display: flex;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: var(--footer-radius-lg);
        padding: 0.5rem;
        gap: 0.5rem;
        box-shadow: var(--footer-shadow);
        transition: var(--footer-transition);
    }

    .newsletter-form:hover {
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-2px);
        box-shadow: var(--footer-shadow-lg);
    }

    .newsletter-input {
        flex: 1;
        background: rgba(255, 255, 255, 0.9);
        border: none;
        border-radius: var(--footer-radius);
        padding: 1rem 1.25rem;
        font-size: 1rem;
        color: var(--footer-primary);
        outline: none;
        transition: var(--footer-transition);
        font-weight: 500;
    }

    .newsletter-input::placeholder {
        color: #64748b;
    }

    .newsletter-input:focus {
        background: white;
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.3);
        transform: scale(1.02);
    }

    .newsletter-btn {
        background: var(--footer-accent);
        color: white;
        border: none;
        border-radius: var(--footer-radius);
        padding: 1rem 2rem;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        transition: var(--footer-transition);
        white-space: nowrap;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
        overflow: hidden;
    }

    .newsletter-btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        background: rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        transition: all 0.3s ease;
    }

    .newsletter-btn:hover {
        background: var(--footer-accent-dark);
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 10px 25px rgba(255, 107, 53, 0.4);
    }

    .newsletter-btn:active::before {
        width: 300px;
        height: 300px;
    }

    /* Main Footer Content */
    .footer-main {
        background: var(--footer-primary);
        /* padding: 5rem 0 3rem; */
        position: relative;
    }

    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }

    .footer-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
        gap: 3rem;
        margin-bottom: 3rem;
    }

    /* Company Info Section */
    .footer-company {
        padding-right: 2rem;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUp var(--footer-animate-duration) ease 0.1s forwards;
    }

    .footer-logo {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .footer-logo img {
        height: 45px;
        width: auto;
        margin-right: 1rem;
    }

    .footer-logo-text {
        font-size: 1.75rem;
        font-weight: 800;
        background: var(--footer-gradient-alt);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .footer-description {
        color:#fff !important;
        line-height: 1.7;
        margin-bottom: 2rem;
        font-size: 1rem;
        font-weight: 400;
    }

    .footer-contact-info {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .contact-info-item {
        display: flex;
        align-items: center;
        gap: 1rem;
         color:#fff !important;
        font-size: 0.95rem;
        transition: var(--footer-transition);
        padding: 0.5rem 0;
        border-radius: var(--footer-radius);
    }

    .contact-info-item:hover {
        color: var(--footer-accent);
        background: rgba(255, 107, 53, 0.05);
        transform: translateX(8px);
        padding-left: 0.75rem;
    }

    .contact-info-icon {
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: transparent !important;
        border-radius: 50%;
        color:#fff !important;
        font-size: 0.875rem;
        flex-shrink: 0;
    }

    /* Social Media Links */
    .footer-social {
        margin-top: 1.5rem;
    }

    .footer-social h5 {
         color:#fff !important;
        font-weight: 600;
        margin-bottom: 1rem;
        font-size: 1rem;
    }

    .social-media-links {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .social-link {
        width: 50px;
        height: 50px;
        background: var(--footer-secondary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
         color:#fff !important;
        text-decoration: none;
        font-size: 1.125rem;
        transition: var(--footer-transition);
        position: relative;
        overflow: hidden;
    }

    .social-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: var(--footer-accent);
        transition: left 0.3s ease;
        border-radius: 50%;
    }

    .social-link:hover {
        color: white;
        transform: translateY(-3px) scale(1.1);
        box-shadow: 0 8px 25px rgba(255, 107, 53, 0.3);
    }

    .social-link:hover::before {
        left: 0;
    }

    .social-link i {
        position: relative;
        z-index: 2;
    }

    /* Footer Columns */
    .footer-column {
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUp var(--footer-animate-duration) ease forwards;
    }

    .footer-column:nth-child(2) { animation-delay: 0.2s; }
    .footer-column:nth-child(3) { animation-delay: 0.3s; }
    .footer-column:nth-child(4) { animation-delay: 0.4s; }
    .footer-column:nth-child(5) { animation-delay: 0.5s; }

    .footer-column-title {
         color:#fff !important;
        font-weight: 700;
        font-size: 1.125rem;
        margin-bottom: 1.5rem;
        position: relative;
        padding-bottom: 0.5rem;
    }

    .footer-column-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 40px;
        height: 2px;
        background: var(--footer-accent);
        border-radius: 2px;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .footer-link {
         color:#fff !important;
        text-decoration: none;
        font-size: 0.95rem;
        font-weight: 400;
        transition: var(--footer-transition);
        padding: 0.375rem 0;
        border-radius: var(--footer-radius);
        position: relative;
        padding-left: 1rem;
    }

    .footer-link::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 4px;
        background: var(--footer-accent);
        border-radius: 50%;
        opacity: 0;
        transition: var(--footer-transition);
    }

    .footer-link:hover {
        color: var(--footer-accent);
        padding-left: 1.5rem;
        background: rgba(255, 107, 53, 0.05);
    }

    .footer-link:hover::before {
        opacity: 1;
        transform: translateY(-50%) scale(1.5);
    }

    /* Help Center Button */
    .help-center-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        background: var(--footer-accent);
        color: white;
        text-decoration: none;
        padding: 0.875rem 1.5rem;
        border-radius: var(--footer-radius-lg);
        font-weight: 600;
        font-size: 0.95rem;
        transition: var(--footer-transition);
        margin-top: 1.5rem;
        box-shadow: 0 4px 15px rgba(255, 107, 53, 0.2);
    }

    .help-center-btn:hover {
        background: var(--footer-accent-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 107, 53, 0.3);
        color: white;
    }

    /* Footer Bottom Section */
    .footer-bottom {
        background: var(--footer-secondary);
        border-top: 1px solid var(--footer-border);
        padding: 2rem 0;
        position: relative;
    }

    .footer-bottom-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .footer-copyright {
         color:#fff !important;
        font-size: 0.9rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .footer-legal-links {
        display: flex;
        gap: 2rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .footer-legal-link {
         color:#fff !important;
        text-decoration: none;
        font-size: 0.9rem;
        transition: var(--footer-transition);
        position: relative;
    }

    .footer-legal-link::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 1px;
        background: var(--footer-accent);
        transition: width 0.3s ease;
    }

    .footer-legal-link:hover {
        color: var(--footer-accent);
    }

    .footer-legal-link:hover::after {
        width: 100%;
    }

    /* Payment Methods */
    .payment-methods {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .payment-text {
         color:#fff !important;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .payment-icons {
        display: flex;
        gap: 0.75rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .payment-icon {
        height: 32px;
        width: auto;
        background: white;
        border-radius: var(--footer-radius);
        padding: 0.25rem 0.5rem;
        transition: var(--footer-transition);
        filter: grayscale(100%) brightness(0.8);
    }

    .payment-icon:hover {
        filter: grayscale(0%) brightness(1);
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 4px 15px rgba(255, 255, 255, 0.1);
    }

    /* Back to Top Button */
    .back-to-top {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        width: 55px;
        height: 55px;
        background: var(--footer-accent);
        color: white;
        border: none;
        border-radius: 50%;
        font-size: 1.25rem;
        cursor: pointer;
        transition: var(--footer-transition);
        opacity: 0;
        visibility: hidden;
        z-index: 1000;
        box-shadow: var(--footer-shadow);
    }

    .back-to-top.show {
        opacity: 1;
        visibility: visible;
    }

    .back-to-top:hover {
        background: var(--footer-accent-dark);
        transform: translateY(-3px) scale(1.1);
        box-shadow: var(--footer-shadow-lg);
    }

    /* Animations */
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

    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .footer-grid {
            grid-template-columns: 1fr 1fr 1fr;
            gap: 2rem;
        }

        .footer-company {
            grid-column: 1 / -1;
            padding-right: 0;
            margin-bottom: 2rem;
        }

        .newsletter-title {
            font-size: 2rem;
        }
    }

    @media (max-width: 768px) {
        .footer-grid {
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .newsletter-section {
            padding: 3rem 0;
        }

        .newsletter-title {
            font-size: 1.75rem;
        }

        .newsletter-form {
            flex-direction: column;
            gap: 1rem;
        }

        .newsletter-btn {
            padding: 1rem 1.5rem;
        }

        .footer-main {
            padding: 3rem 0 2rem;
        }

        .footer-bottom-content {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }

        .footer-legal-links {
            justify-content: center;
        }

        .payment-methods {
            justify-content: center;
        }

        .back-to-top {
            bottom: 1.5rem;
            right: 1.5rem;
            width: 50px;
            height: 50px;
            font-size: 1.1rem;
        }
    }

    @media (max-width: 480px) {
        .footer-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .newsletter-container,
        .footer-container,
        .footer-bottom-content {
            padding: 0 1rem;
        }

        .newsletter-title {
            font-size: 1.5rem;
        }

        .newsletter-subtitle {
            font-size: 1rem;
        }

        .footer-legal-links {
            flex-direction: column;
            gap: 1rem;
        }

        .social-media-links {
            justify-content: center;
        }

        .payment-icons {
            justify-content: center;
        }
    }

    /* Dark Mode Support */
    @media (prefers-color-scheme: dark) {
        :root {
            --footer-primary: #0f172a;
            --footer-secondary: #1e293b;
        }
    }

    /* Reduced Motion Support */
    @media (prefers-reduced-motion: reduce) {
        * {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }

    /* High Contrast Support */
    @media (prefers-contrast: high) {
        .footer-link:hover {
            background: rgba(255, 107, 53, 0.2);
        }
        
        .contact-info-item:hover {
            background: rgba(255, 107, 53, 0.2);
        }
    }
</style>

<!-- Newsletter Section -->


<!-- Main Footer -->
<footer class="ultra-modern-footer">
    <div class="footer-main">
        <div class="footer-container">
            <div class="footer-grid">
                <!-- Company Info -->
                <div class="footer-company">
                   
         
                    
                    <div class="footer-contact-info">
                        @if($footerInfo)
                            <div class="contact-info-item">
                                <div class="contact-info-icon">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <span style="color:#fff;">{{ $footerInfo->phone }}</span>
                            </div>
                            
                            <div class="contact-info-item">
                                <div class="contact-info-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <span style="color:#fff;">{{ $footerInfo->email }}</span>
                            </div>
                            
                            <div class="contact-info-item">
                                <div class="contact-info-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <span style="color:#fff;">{{ $footerInfo->address }}</span>
                            </div>
                        @endif
                    </div>
                    
                    <div class="footer-social">
                        <h5>Connect With Us</h5>
                        <div class="social-media-links">
                            @if($footerSocials && $footerSocials->count() > 0)
                                @foreach($footerSocials as $social)
                                    <a href="{{ $social->url }}" class="social-link" target="_blank" rel="noopener noreferrer">
                                        <i class="{{ $social->icon }}"></i>
                                    </a>
                                @endforeach
                            @else
                                <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="footer-column">
                    <h4 class="footer-column-title">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}" class="footer-link">Home</a></li>
                        <li><a href="{{ route('about') }}" class="footer-link">About Us</a></li>
                        <li><a href="{{ route('contact') }}" class="footer-link">Contact Us</a></li>
                        <li><a href="#" class="footer-link">Buy Furniture</a></li>
                        <li><a href="#" class="footer-link">Rent Furniture</a></li>
                        <li><a href="#" class="footer-link">Our Services</a></li>
                        <li><a href="#" class="footer-link">Blog</a></li>
                    </ul>
                </div>
                
                <!-- Categories -->
                <div class="footer-column">
                    <h4 class="footer-column-title">Categories</h4>
                    <ul class="footer-links">
                        <li><a href="#" class="footer-link">Living Room</a></li>
                        <li><a href="#" class="footer-link">Bedroom</a></li>
                        <li><a href="#" class="footer-link">Dining Room</a></li>
                        <li><a href="#" class="footer-link">Office Furniture</a></li>
                        <li><a href="#" class="footer-link">Kitchen</a></li>
                        <li><a href="#" class="footer-link">Storage Solutions</a></li>
                        <li><a href="#" class="footer-link">Home Decor</a></li>
                    </ul>
                </div>
                
                <!-- Policies -->
                <div class="footer-column">
                    <h4 class="footer-column-title">Policies</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('terms-and-conditions') }}" class="footer-link">Privacy Policy</a></li>
                        <li><a href="{{ route('terms-and-conditions') }}" class="footer-link">Terms & Conditions</a></li>
                        <li><a href="#" class="footer-link">Shipping Policy</a></li>
                        <li><a href="#" class="footer-link">Return & Refund</a></li>
                        <li><a href="#" class="footer-link">CSR Policy</a></li>
                        <li><a href="#" class="footer-link">Rental Agreement</a></li>
                        <li><a href="#" class="footer-link">Referral Program</a></li>
                    </ul>
                </div>
                
                <!-- Customer Support -->
                <div class="footer-column">
                    <h4 class="footer-column-title">Support</h4>
                    <ul class="footer-links">
                        <li><a href="#" class="footer-link">Help Center</a></li>
                        <li><a href="#" class="footer-link">Track Your Order</a></li>
                        <li><a href="#" class="footer-link">Size Guide</a></li>
                        <li><a href="#" class="footer-link">Warranty Info</a></li>
                        <li><a href="#" class="footer-link">Installation</a></li>
                        <li><a href="#" class="footer-link">Bulk Orders</a></li>
                    </ul>
                    
                    <a href="{{ route('contact') }}" class="help-center-btn">
                        <i class="fas fa-headset"></i>
                        24/7 Support
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="footer-bottom-content">
            <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 2rem;">
                <p class="footer-copyright">
                    <i class="fas fa-copyright"></i>
                    {{ date('Y') }} {{ config( 'Rental Guru') }}. All rights reserved.
                </p>
                
                <div class="footer-legal-links">
                    <a href="{{ route('terms-and-conditions') }}" class="footer-legal-link">Terms of Service</a>
                    <a href="{{ route('terms-and-conditions') }}" class="footer-legal-link">Privacy Policy</a>
                    <a href="#" class="footer-legal-link">Cookie Policy</a>
                </div>
            </div>
            
            <div class="payment-methods">
                <span class="payment-text">Secure Payments:</span>
                <div class="payment-icons">
                    <img src="{{ asset('frontend/assets/images/payment/payment-1.png') }}" alt="Visa" class="payment-icon">
                    <img src="{{ asset('frontend/assets/images/payment/payment-2.png') }}" alt="Mastercard" class="payment-icon">
                    <img src="{{ asset('frontend/assets/images/payment/payment-3.png') }}" alt="PayPal" class="payment-icon">
                    <img src="{{ asset('frontend/assets/images/payment/payment-4.png') }}" alt="American Express" class="payment-icon">
                    <img src="{{ asset('frontend/assets/images/payment/payment-5.png') }}" alt="Google Pay" class="payment-icon">
                    <img src="{{ asset('frontend/assets/images/payment/payment-6.png') }}" alt="Apple Pay" class="payment-icon">
                </div>
            </div>
        </div>
    </div>
</footer>
 <!-- toolbar-bottom -->
      <div class="tf-toolbar-bottom">
        <div class="toolbar-item">
          <a href="{{url('/')}}">
            <div class="toolbar-icon">
              <span class="icon icon-squaresfour"></span>
            </div>
            <div class="toolbar-label">Shop</div>
          </a>
        </div>
        <div class="toolbar-item">
          <a
            href="{{route('products.rent')}}"
           
          >
            <div class="toolbar-icon">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="24"
                height="24"
                fill="#000000"
                viewBox="0 0 256 256"
              >
                <path
                  d="M224,128a8,8,0,0,1-8,8H40a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128ZM40,72H216a8,8,0,0,0,0-16H40a8,8,0,0,0,0,16ZM216,184H40a8,8,0,0,0,0,16H216a8,8,0,0,0,0-16Z"
                ></path>
              </svg>
            </div>
            <div class="toolbar-label">Rent</div>
          </a>
        </div>
        <div class="toolbar-item">
          <a href="#search" data-bs-toggle="modal">
            <div class="toolbar-icon">
              <span class="icon icon-search"></span>
            </div>
            <div class="toolbar-label">Search</div>
          </a>
        </div>
        <div class="toolbar-item">
          <a href="{{route('user.wishlist.index')}}">
            <div class="toolbar-icon">
              <span class="icon icon-heart"></span>
               @if (auth()->check())
                            {{\App\Models\Wishlist::where('user_id', auth()->user()->id)->count()}}
                            @else
                            0
                            @endif
            </div>
            <div class="toolbar-label">Wishlist</div>
          </a>
        </div>
        {{-- <div class="toolbar-item">
          <a href="" data-bs-toggle="modal">
            <div class="toolbar-icon">
              <span id="cart-count" class="icon icon-cart" style="color: #fff;font-size:22px;">{{Cart::content()->count()}}</span>
            </div>
            <div class="toolbar-label">Cart</div>
          </a>
        </div> --}}
          <div class="wsus__mini_cart">
        <h4>shopping cart <span class="wsus_close_mini_cart"><i class="far fa-times"></i></span></h4>
        <ul class="mini_cart_wrapper">
            @foreach (Cart::content() as $sidebarProduct)
                <li id="mini_cart_{{$sidebarProduct->rowId}}">
                    <div class="wsus__cart_img">
                        <a href="#"><img src="{{asset($sidebarProduct->options->image)}}" alt="product" class="img-fluid w-100"></a>
                        <a class="wsis__del_icon remove_sidebar_product" data-id="{{$sidebarProduct->rowId}}" href="#" ><i class="fas fa-minus-circle"></i></a>
                    </div>
                    <div class="wsus__cart_text">
                        <a class="wsus__cart_title" href="{{route('product-detail', $sidebarProduct->options->slug)}}">{{$sidebarProduct->name}}</a>
                        <p>
                            {{$settings->currency_icon}}{{$sidebarProduct->price}}
                        </p>
                        <small>Variants total: {{$settings->currency_icon}}{{$sidebarProduct->options->variants_total}}</small>
                        <br>
                        <small>Qty: {{$sidebarProduct->qty}}</small>
                    </div>
                </li>
            @endforeach
            @if (Cart::content()->count() === 0)
                <li class="text-center">Cart Is Empty!</li>
            @endif
        </ul>
        <div class="mini_cart_actions {{Cart::content()->count() === 0 ? 'd-none': ''}}">
            <h5>sub total <span id="mini_cart_subtotal">{{$settings->currency_icon}}{{getCartTotal()}}</span></h5>
            <div class="wsus__minicart_btn_area">
                <a class="common_btn" href="{{route('cart-details')}}">view cart</a>
                <a class="common_btn" href="{{route('user.checkout')}}">checkout</a>
            </div>
        </div>
    </div>
      </div>
      <!-- /toolbar-bottom -->
    </div>

    <!-- mobile menu -->
    <div class="offcanvas offcanvas-start canvas-mb" id="mobileMenu">
      <span
        class="icon-close icon-close-popup"
        data-bs-dismiss="offcanvas"
        aria-label="Close"
      ></span>
      <div class="mb-canvas-content">
        <div class="mb-body">
          <ul class="nav-ul-mb" id="wrapper-menu-navigation">
            <li class="nav-mb-item active">
              <a
                href="{{url('/')}}"
                class="collapsed mb-menu-link"
                
              >
                <span>Home</span>
                
              </a>
        
            </li>
            <li class="nav-mb-item">
              <a
                href="{{route('products.buy')}}"
                class="collapsed mb-menu-link"
               
              >
                <span>Buy</span>
                
              </a>
       
            </li>
            <li class="nav-mb-item">
              <a
                href="{{route('products.rent')}}"
                class="collapsed mb-menu-link"
                
       
              >
                <span>Rent</span>
            
              </a>
          
            </li>
              <li class="nav-mb-item">
              <a
                href="{{route('packages.index')}}"
                class="collapsed mb-menu-link"
                
       
              >
                <span>Packages</span>
            
              </a>
          
            </li>
             <li class="nav-mb-item">
              <a
                href="{{route('aggreement.index')}}"
                class="collapsed mb-menu-link"
                
       
              >
                <span>Agreement</span>
            
              </a>
          
            </li>
              <li class="nav-mb-item">
              <a
                href="{{route('carpenter.rent')}}"
                class="collapsed mb-menu-link"
                
       
              >
                <span>Carpentor</span>
            
              </a>
          
            </li>
             <li class="nav-mb-item">
              <a
                href="{{route('bikes.index')}}"
                class="collapsed mb-menu-link"
                
       
              >
                <span>Bikes</span>
            
              </a>
          
            </li>
     
          </ul>
          <div class="mb-other-content">
            <div class="group-icon">
         
     
            </div>
    <div class="col-xl-3 col-sm-7 col-md-6 col-lg-3">
                <div class="wsus__footer_content">
              
                    <a class="action" href="callto:{{@$footerInfo->phone}}"><i class="fas fa-phone-alt"></i>{{@$footerInfo->phone}}</a>
                    <a class="action" href="mailto:{{@$footerInfo->email}}"><i class="far fa-envelope"></i>{{@$footerInfo->email}}</a>
                    <p><i class="fal fa-map-marker-alt"></i> {{@$footerInfo->address}}</p>
                    <ul class="wsus__footer_social">
                        @foreach ($footerSocials as $link)
                        <li><a class="behance" href="{{$link->url}}"><i class="{{$link->icon}}"></i></a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
          </div>
        </div>

      </div>
    </div>
    <!-- /mobile menu -->

    <!-- Categories -->
    <div
      class="offcanvas offcanvas-start canvas-filter canvas-categories"
      id="#"
    >
      <div class="canvas-wrapper">
        <div class="canvas-header">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="24"
            height="24"
            fill="#000000"
            viewBox="0 0 256 256"
          >
            <path
              d="M224,128a8,8,0,0,1-8,8H40a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128ZM40,72H216a8,8,0,0,0,0-16H40a8,8,0,0,0,0,16ZM216,184H40a8,8,0,0,0,0,16H216a8,8,0,0,0,0-16Z"
            ></path>
          </svg>
          <h5>Categories</h5>
          <span
            class="icon-close icon-close-popup"
            data-bs-dismiss="offcanvas"
            aria-label="Close"
          ></span>
        </div>
        <div class="canvas-body">
          <div class="wd-facet-categories">
            <div
              role="dialog"
              class="facet-title collapsed"
              data-bs-target="#forChair"
              data-bs-toggle="collapse"
              aria-expanded="true"
              aria-controls="forChair"
            >
              <img class="avt" src="images/shop/product-1.jpg" alt="avt" />
              <span class="title">Chair</span>
              <span class="icon icon-down"></span>
            </div>
           
          </div>
 
        </div>
      </div>
    </div>
    <!-- /Categories -->

    <!-- search -->
    <div class="modal fade modal-search" id="search">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="d-flex justify-content-between align-items-center">
            <h5>Search Product Here</h5>
            <span
              class="icon-close icon-close-popup"
              data-bs-dismiss="modal"
            ></span>
          </div>
                 <form  class="form-search" action="{{route('products.index')}}" style="border-radius: 10px">
                      <fieldset class="text">   <input type="text" placeholder="Search..." name="search"  tabindex="0"  aria-required="true" value="{{request()->search}}"> </fieldset>
                        <button type="submit"><svg
                class="icon"
                width="20"
                height="20"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M11 19C15.4183 19 19 15.4183 19 11C19 6.58172 15.4183 3 11 3C6.58172 3 3 6.58172 3 11C3 15.4183 6.58172 19 11 19Z"
                  stroke="#181818"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                ></path>
                <path
                  d="M21.35 21.0004L17 16.6504"
                  stroke="#181818"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                ></path>
              </svg></button>
                    </form>
       
  
          <div>
            
   
          </div>
          <!-- Load Item -->
          <!-- <div class="wd-load view-more-button text-center">
            <button class="tf-loading btn-loadmore tf-btn btn-reset">
              <span class="text text-btn text-btn-uppercase"></span>
            </button>
          </div> -->
        </div>
      </div>
    </div>
    <!-- /search -->

    <!-- shoppingCart -->
    <div class="modal fullRight fade modal-shopping-cart" id="shoppingCart">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="tf-minicart-recommendations">
            <h6 class="title">You May Also Like</h6>
            <div class="wrap-recommendations">
              <div class="list-cart">
                <div class="list-cart-item">
                  <div class="image">
                    <img
                      class="lazyload"
                      data-src="images/shop/popup-slidebar-item-1.jpg"
                      src="images/shop/popup-slidebar-item-1.jpg"
                      alt=""
                    />
                  </div>
                  <div class="content">
                    <div class="name">
                      <a
                        class="link text-line-clamp-1"
                        href="product-detail.html"
                        >Ergonomic Chair Pro</a
                      >
                    </div>
                    <div class="cart-item-bot">
                      <div class="text-button price">₹59.99</div>
                      <a class="link text-button" href="#">Add to cart</a>
                    </div>
                  </div>
                </div>
                <div class="list-cart-item">
                  <div class="image">
                    <img
                      class="lazyload"
                      data-src="images/shop/popup-slidebar-item-2.jpg"
                      src="images/shop/popup-slidebar-item-2.jpg"
                      alt=""
                    />
                  </div>
                  <div class="content">
                    <div class="name">
                      <a
                        class="link text-line-clamp-1"
                        href="product-detail.html"
                        >Double Standing Desk</a
                      >
                    </div>
                    <div class="cart-item-bot">
                      <div class="text-button price">₹59.99</div>
                      <a class="link text-button" href="#">Add to cart</a>
                    </div>
                  </div>
                </div>
                <div class="list-cart-item">
                  <div class="image">
                    <img
                      class="lazyload"
                      data-src="images/shop/popup-slidebar-item-3.jpg"
                      src="images/shop/popup-slidebar-item-3.jpg"
                      alt=""
                    />
                  </div>
                  <div class="content">
                    <div class="name">
                      <a
                        class="link text-line-clamp-1"
                        href="product-detail.html"
                        >Duo Standing Desk</a
                      >
                    </div>
                    <div class="cart-item-bot">
                      <div class="text-button price">₹59.99</div>
                      <a class="link text-button" href="#">Add to cart</a>
                    </div>
                  </div>
                </div>
                <div class="list-cart-item">
                  <div class="image">
                    <img
                      class="lazyload"
                      data-src="images/shop/popup-slidebar-item-4.jpg"
                      src="images/shop/popup-slidebar-item-4.jpg"
                      alt=""
                    />
                  </div>
                  <div class="content">
                    <div class="name">
                      <a
                        class="link text-line-clamp-1"
                        href="product-detail.html"
                        >Alumina Lamp</a
                      >
                    </div>
                    <div class="cart-item-bot">
                      <div class="text-button price">₹59.99</div>
                      <a class="link text-button" href="#">Add to cart</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="d-flex flex-column flex-grow-1 h-100">
            <div class="header">
              <h5 class="title">Shopping Cart</h5>
              <span
                class="icon-close icon-close-popup"
                data-bs-dismiss="modal"
              ></span>
            </div>
            <div class="wrap">
              <div class="tf-mini-cart-threshold">
                <div class="tf-progress-bar">
                  <div class="value" style="width: 0%" data-progress="75">
                    <i class="icon icon-shipping"></i>
                  </div>
                </div>
                <div class="text-caption-1">
                  Congratulations! You've got free shipping!
                </div>
              </div>
              <div class="tf-mini-cart-wrap">
                <div class="tf-mini-cart-main">
                  <div class="tf-mini-cart-sroll">
                    <div class="tf-mini-cart-items">
                      <div class="tf-mini-cart-item file-delete">
                        <div class="tf-mini-cart-image">
                          <img
                            class="lazyload"
                            data-src="images/shop/popup-cart-item-1.jpg"
                            src="images/shop/popup-cart-item-1.jpg"
                            alt=""
                          />
                        </div>
                        <div class="tf-mini-cart-info flex-grow-1">
                          <div class="content">
                            <div class="left">
                              <div class="text-title">
                                <a
                                  href="product-detail.html"
                                  class="link line-clamp-1"
                                  >Open Box - Adjustable...</a
                                >
                              </div>
                              <div class="text-secondary-2">Gray, Size C</div>
                              <div class="wg-quantity">
                                <span class="btn-quantity btn-decrease">-</span>
                                <input
                                  type="text"
                                  class="quantity-product"
                                  name="number"
                                  value="1"
                                />
                                <span class="btn-quantity btn-increase">+</span>
                              </div>
                            </div>
                            <div class="right">
                              <div class="text-button tf-btn-remove remove">
                                Remove
                              </div>
                              <div class="text-button">1 X ₹60.00</div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tf-mini-cart-item file-delete">
                        <div class="tf-mini-cart-image">
                          <img
                            class="lazyload"
                            data-src="images/shop/popup-cart-item-2.jpg"
                            src="images/shop/popup-cart-item-2.jpg"
                            alt=""
                          />
                        </div>
                        <div class="tf-mini-cart-info flex-grow-1">
                          <div class="content">
                            <div class="left">
                              <div class="text-title">
                                <a
                                  href="product-detail.html"
                                  class="link line-clamp-1"
                                  >Ergonomic Chair Pro</a
                                >
                              </div>
                              <div class="text-secondary-2">Gray, Size C</div>
                              <div class="wg-quantity">
                                <span class="btn-quantity btn-decrease">-</span>
                                <input
                                  type="text"
                                  class="quantity-product"
                                  name="number"
                                  value="1"
                                />
                                <span class="btn-quantity btn-increase">+</span>
                              </div>
                            </div>
                            <div class="right">
                              <div class="text-button tf-btn-remove remove">
                                Remove
                              </div>
                              <div class="text-button">1 X ₹60.00</div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tf-mini-cart-item file-delete">
                        <div class="tf-mini-cart-image">
                          <img
                            class="lazyload"
                            data-src="images/shop/popup-cart-item-3.jpg"
                            src="images/shop/popup-cart-item-3.jpg"
                            alt=""
                          />
                        </div>
                        <div class="tf-mini-cart-info flex-grow-1">
                          <div class="content">
                            <div class="left">
                              <div class="text-title">
                                <a
                                  href="product-detail.html"
                                  class="link line-clamp-1"
                                  >Double Standing Desk</a
                                >
                              </div>
                              <div class="text-secondary-2">Gray, Size C</div>
                              <div class="wg-quantity">
                                <span class="btn-quantity btn-decrease">-</span>
                                <input
                                  type="text"
                                  class="quantity-product"
                                  name="number"
                                  value="1"
                                />
                                <span class="btn-quantity btn-increase">+</span>
                              </div>
                            </div>
                            <div class="right">
                              <div class="text-button tf-btn-remove remove">
                                Remove
                              </div>
                              <div class="text-button">1 X ₹60.00</div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tf-mini-cart-item file-delete">
                        <div class="tf-mini-cart-image">
                          <img
                            class="lazyload"
                            data-src="images/shop/popup-cart-item-4.jpg"
                            src="images/shop/popup-cart-item-4.jpg"
                            alt=""
                          />
                        </div>
                        <div class="tf-mini-cart-info flex-grow-1">
                          <div class="content">
                            <div class="left">
                              <div class="text-title">
                                <a
                                  href="product-detail.html"
                                  class="link line-clamp-1"
                                  >Wireless Charging Dock</a
                                >
                              </div>
                              <div class="text-secondary-2">Gray, Size C</div>
                              <div class="wg-quantity">
                                <span class="btn-quantity btn-decrease">-</span>
                                <input
                                  type="text"
                                  class="quantity-product"
                                  name="number"
                                  value="1"
                                />
                                <span class="btn-quantity btn-increase">+</span>
                              </div>
                            </div>
                            <div class="right">
                              <div class="text-button tf-btn-remove remove">
                                Remove
                              </div>
                              <div class="text-button">1 X ₹60.00</div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tf-mini-cart-item file-delete">
                        <div class="tf-mini-cart-image">
                          <img
                            class="lazyload"
                            data-src="images/shop/popup-cart-item-5.jpg"
                            src="images/shop/popup-cart-item-5.jpg"
                            alt=""
                          />
                        </div>
                        <div class="tf-mini-cart-info flex-grow-1">
                          <div class="content">
                            <div class="left">
                              <div class="text-title">
                                <a
                                  href="product-detail.html"
                                  class="link line-clamp-1"
                                  >Ergonomic Headrest</a
                                >
                              </div>
                              <div class="text-secondary-2">Gray, Size C</div>
                              <div class="wg-quantity">
                                <span class="btn-quantity btn-decrease">-</span>
                                <input
                                  type="text"
                                  class="quantity-product"
                                  name="number"
                                  value="1"
                                />
                                <span class="btn-quantity btn-increase">+</span>
                              </div>
                            </div>
                            <div class="right">
                              <div class="text-button tf-btn-remove remove">
                                Remove
                              </div>
                              <div class="text-button">1 X ₹60.00</div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="tf-mini-cart-bottom">
                  <div class="tf-mini-cart-tool">
                    <div class="tf-mini-cart-tool-btn btn-add-note">
                      <svg
                        width="21"
                        height="20"
                        viewBox="0 0 21 20"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <g clip-path="url(#clip0_6133_36620)">
                          <path
                            d="M10 3.33325H4.16667C3.72464 3.33325 3.30072 3.50885 2.98816 3.82141C2.67559 4.13397 2.5 4.55789 2.5 4.99992V16.6666C2.5 17.1086 2.67559 17.5325 2.98816 17.8451C3.30072 18.1577 3.72464 18.3333 4.16667 18.3333H15.8333C16.2754 18.3333 16.6993 18.1577 17.0118 17.8451C17.3244 17.5325 17.5 17.1086 17.5 16.6666V10.8333"
                            stroke="#181818"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                          />
                          <path
                            d="M16.25 2.0832C16.5815 1.75168 17.0312 1.56543 17.5 1.56543C17.9688 1.56543 18.4185 1.75168 18.75 2.0832C19.0815 2.41472 19.2678 2.86436 19.2678 3.3332C19.2678 3.80204 19.0815 4.25168 18.75 4.5832L10.8333 12.4999L7.5 13.3332L8.33333 9.99986L16.25 2.0832Z"
                            stroke="#181818"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                          />
                        </g>
                        <defs>
                          <clipPath id="clip0_6133_36620">
                            <rect
                              width="20"
                              height="20"
                              fill="white"
                              transform="translate(0.833008)"
                            />
                          </clipPath>
                        </defs>
                      </svg>
                      <div class="text-caption-1">Note</div>
                    </div>
                    <div class="tf-mini-cart-tool-btn btn-estimate-shipping">
                      <svg
                        width="20"
                        height="20"
                        viewBox="0 0 20 20"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M13.333 2.5H0.833008V13.3333H13.333V2.5Z"
                          stroke="#181818"
                          stroke-width="1.5"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                        />
                        <path
                          d="M13.333 6.66675H16.6663L19.1663 9.16675V13.3334H13.333V6.66675Z"
                          stroke="#181818"
                          stroke-width="1.5"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                        />
                        <path
                          d="M4.58333 17.4999C5.73393 17.4999 6.66667 16.5672 6.66667 15.4166C6.66667 14.266 5.73393 13.3333 4.58333 13.3333C3.43274 13.3333 2.5 14.266 2.5 15.4166C2.5 16.5672 3.43274 17.4999 4.58333 17.4999Z"
                          stroke="#181818"
                          stroke-width="1.5"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                        />
                        <path
                          d="M15.4163 17.4999C16.5669 17.4999 17.4997 16.5672 17.4997 15.4166C17.4997 14.266 16.5669 13.3333 15.4163 13.3333C14.2657 13.3333 13.333 14.266 13.333 15.4166C13.333 16.5672 14.2657 17.4999 15.4163 17.4999Z"
                          stroke="#181818"
                          stroke-width="1.5"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                        />
                      </svg>
                      <div class="text-caption-1">Shipping</div>
                    </div>
                    <div class="tf-mini-cart-tool-btn btn-add-coupon">
                      <svg
                        width="21"
                        height="20"
                        viewBox="0 0 21 20"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M17.3247 11.1751L11.3497 17.1501C11.1949 17.305 11.0111 17.428 10.8087 17.5118C10.6064 17.5957 10.3895 17.6389 10.1705 17.6389C9.95148 17.6389 9.7346 17.5957 9.53227 17.5118C9.32994 17.428 9.14613 17.305 8.99134 17.1501L1.83301 10.0001V1.66675H10.1663L17.3247 8.82508C17.6351 9.13735 17.8093 9.55977 17.8093 10.0001C17.8093 10.4404 17.6351 10.8628 17.3247 11.1751V11.1751Z"
                          stroke="#181818"
                          stroke-width="1.5"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                        />
                        <path
                          d="M5.99902 5.83325H6.00902"
                          stroke="#181818"
                          stroke-width="1.5"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                        />
                      </svg>
                      <div class="text-caption-1">Coupon</div>
                    </div>
                  </div>
                  <div class="tf-mini-cart-bottom-wrap">
                    <div class="tf-cart-totals-discounts">
                      <h5>Subtotal</h5>
                      <h5 class="tf-totals-total-value">₹186,99</h5>
                    </div>
                    <div class="tf-cart-checkbox">
                      <div class="tf-checkbox-wrapp">
                        <input
                          class=""
                          type="checkbox"
                          id="CartDrawer-Form_agree"
                          name="agree_checkbox"
                        />
                        <div>
                          <i class="icon-check"></i>
                        </div>
                      </div>
                      <label for="CartDrawer-Form_agree">
                        I agree with
                        <a
                          href="term-of-use.html"
                          class="link"
                          title="Terms of Service"
                          >Terms & Conditions</a
                        >
                      </label>
                    </div>
                    <div class="tf-mini-cart-view-checkout">
                      <a
                        href="shopping-cart.html"
                        class="tf-btn w-100 btn-white has-border"
                        >View cart</a
                      >
                      <a href="checkout.html" class="tf-btn w-100 btn-onsurface"
                        >Check Out</a
                      >
                    </div>
                    <div class="text-center">
                      <a class="link btn-line" href="shop-default.html"
                        >Or continue shopping</a
                      >
                    </div>
                  </div>
                </div>
                <div class="tf-mini-cart-tool-openable add-note">
                  <div class="tf-mini-cart-tool-content">
                    <label for="Cart-note" class="tf-mini-cart-tool-text">
                      <span class="icon">
                        <svg
                          width="20"
                          height="20"
                          viewBox="0 0 20 20"
                          fill="none"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <g clip-path="url(#clip0_6766_32777)">
                            <path
                              d="M9.16699 3.33325H3.33366C2.89163 3.33325 2.46771 3.50885 2.15515 3.82141C1.84259 4.13397 1.66699 4.55789 1.66699 4.99992V16.6666C1.66699 17.1086 1.84259 17.5325 2.15515 17.8451C2.46771 18.1577 2.89163 18.3333 3.33366 18.3333H15.0003C15.4424 18.3333 15.8663 18.1577 16.1788 17.8451C16.4914 17.5325 16.667 17.1086 16.667 16.6666V10.8333"
                              stroke="#181818"
                              stroke-width="1.5"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                            />
                            <path
                              d="M15.417 2.0832C15.7485 1.75168 16.1981 1.56543 16.667 1.56543C17.1358 1.56543 17.5855 1.75168 17.917 2.0832C18.2485 2.41472 18.4348 2.86436 18.4348 3.3332C18.4348 3.80204 18.2485 4.25168 17.917 4.5832L10.0003 12.4999L6.66699 13.3332L7.50033 9.99986L15.417 2.0832Z"
                              stroke="#181818"
                              stroke-width="1.5"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                            />
                          </g>
                          <defs>
                            <clipPath>
                              <rect width="20" height="20" fill="white" />
                            </clipPath>
                          </defs>
                        </svg>
                      </span>
                      <span class="text-title">Note</span>
                    </label>
                    <form class="form-add-note tf-mini-cart-tool-wrap">
                      <fieldset class="d-flex">
                        <textarea
                          name="note"
                          id="Cart-note"
                          placeholder="Add special instructions for your order..."
                        ></textarea>
                      </fieldset>
                      <div class="tf-cart-tool-btns">
                        <button
                          type="submit"
                          class="tf-btn btn-onsurface w-full"
                        >
                          Save
                        </button>
                        <div
                          class="text-center link w-full text-btn-uppercase tf-mini-cart-tool-close"
                        >
                          Cancel
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
                <div class="tf-mini-cart-tool-openable estimate-shipping">
                  <div class="tf-mini-cart-tool-content">
                    <label class="tf-mini-cart-tool-text">
                      <span class="icon">
                        <svg
                          width="20"
                          height="20"
                          viewBox="0 0 20 20"
                          fill="none"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <g clip-path="url(#clip0_6766_32777)">
                            <path
                              d="M9.16699 3.33325H3.33366C2.89163 3.33325 2.46771 3.50885 2.15515 3.82141C1.84259 4.13397 1.66699 4.55789 1.66699 4.99992V16.6666C1.66699 17.1086 1.84259 17.5325 2.15515 17.8451C2.46771 18.1577 2.89163 18.3333 3.33366 18.3333H15.0003C15.4424 18.3333 15.8663 18.1577 16.1788 17.8451C16.4914 17.5325 16.667 17.1086 16.667 16.6666V10.8333"
                              stroke="#181818"
                              stroke-width="1.5"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                            />
                            <path
                              d="M15.417 2.0832C15.7485 1.75168 16.1981 1.56543 16.667 1.56543C17.1358 1.56543 17.5855 1.75168 17.917 2.0832C18.2485 2.41472 18.4348 2.86436 18.4348 3.3332C18.4348 3.80204 18.2485 4.25168 17.917 4.5832L10.0003 12.4999L6.66699 13.3332L7.50033 9.99986L15.417 2.0832Z"
                              stroke="#181818"
                              stroke-width="1.5"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                            />
                          </g>
                          <defs>
                            <clipPath>
                              <rect width="20" height="20" fill="white" />
                            </clipPath>
                          </defs>
                        </svg>
                      </span>
                      <span class="text-title">Estimate shipping rates</span>
                    </label>
                    <form
                      class="form-estimate-shipping tf-mini-cart-tool-wrap"
                      id="form-estimate-shipping"
                    >
                      <div class="mb_12">
                        <div class="text-caption-1 text-secondary mb_8">
                          Country
                        </div>
                        <div class="tf-select">
                          <select
                            class="text-title"
                            id="shipping-country-form"
                            name="address[country]"
                            data-default=""
                          >
                            <option
                              value="Australia"
                              data-provinces='[["Australian Capital Territory","Australian Capital Territory"],["New South Wales","New South Wales"],["Northern Territory","Northern Territory"],["Queensland","Queensland"],["South Australia","South Australia"],["Tasmania","Tasmania"],["Victoria","Victoria"],["Western Australia","Western Australia"]]'
                            >
                              Australia
                            </option>
                            <option value="Austria" data-provinces="[]">
                              Austria
                            </option>
                            <option value="Belgium" data-provinces="[]">
                              Belgium
                            </option>
                            <option
                              value="Canada"
                              data-provinces='[["Ontario","Ontario"],["Quebec","Quebec"]]'
                            >
                              Canada
                            </option>
                            <option value="Czech Republic" data-provinces="[]">
                              Czechia
                            </option>
                            <option value="Denmark" data-provinces="[]">
                              Denmark
                            </option>
                            <option value="Finland" data-provinces="[]">
                              Finland
                            </option>
                            <option value="France" data-provinces="[]">
                              France
                            </option>
                            <option value="Germany" data-provinces="[]">
                              Germany
                            </option>
                            <option
                              selected
                              value="United States"
                              data-provinces='[["Alabama","Alabama"],["California","California"],["Florida","Florida"]]'
                            >
                              United States
                            </option>
                            <option
                              value="United Kingdom"
                              data-provinces='[["England","England"],["Scotland","Scotland"],["Wales","Wales"],["Northern Ireland","Northern Ireland"]]'
                            >
                              United Kingdom
                            </option>
                            <option value="India" data-provinces="[]">
                              India
                            </option>
                            <option value="Japan" data-provinces="[]">
                              Japan
                            </option>
                            <option value="Mexico" data-provinces="[]">
                              Mexico
                            </option>
                            <option value="South Korea" data-provinces="[]">
                              South Korea
                            </option>
                            <option value="Spain" data-provinces="[]">
                              Spain
                            </option>
                            <option value="Italy" data-provinces="[]">
                              Italy
                            </option>
                            <option
                              value="Vietnam"
                              data-provinces='[["Ha Noi","Ha Noi"],["Da Nang","Da Nang"],["Ho Chi Minh","Ho Chi Minh"]]'
                            >
                              Vietnam
                            </option>
                          </select>
                        </div>
                      </div>
                      <div class="mb_12">
                        <div class="text-caption-1 text-secondary mb_8">
                          State/Province
                        </div>
                        <div class="tf-select">
                          <select
                            class="text-title"
                            name="address[province]"
                            id="shipping-province-form"
                            data-default=""
                          ></select>
                        </div>
                      </div>
                      <fieldset class="mb_12">
                        <div class="text-caption-1 text-secondary mb_8">
                          Postal/Zip Code
                        </div>
                        <input
                          type="text"
                          placeholder="100000"
                          data-opend-focus
                          id="zipcode"
                          name="address[zip]"
                          value=""
                        />
                      </fieldset>
                      <div
                        id="zipcode-message"
                        class="error mb_12"
                        style="display: none"
                      >
                        We found one shipping rate available for undefined.
                      </div>
                      <div
                        id="zipcode-success"
                        class="success mb_12"
                        style="display: none"
                      >
                        <p>
                          We found one shipping rate available for your address:
                        </p>
                        <p class="standard">
                          Standard at
                          <span class="standard-price">₹
8.00</span> USD
                        </p>
                      </div>
                      <div class="tf-cart-tool-btns">
                        <button
                          type="submit"
                          class="tf-btn btn-onsurface w-full w-100"
                        >
                          Calculator
                        </button>
                        <div
                          class="text-center w-100 link tf-mini-cart-tool-close"
                        >
                          Cancel
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
                <div class="tf-mini-cart-tool-openable add-coupon">
                  <div class="tf-mini-cart-tool-content">
                    <label class="tf-mini-cart-tool-text">
                      <span class="icon">
                        <svg
                          width="20"
                          height="20"
                          viewBox="0 0 20 20"
                          fill="none"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <g clip-path="url(#clip0_6766_32777)">
                            <path
                              d="M9.16699 3.33325H3.33366C2.89163 3.33325 2.46771 3.50885 2.15515 3.82141C1.84259 4.13397 1.66699 4.55789 1.66699 4.99992V16.6666C1.66699 17.1086 1.84259 17.5325 2.15515 17.8451C2.46771 18.1577 2.89163 18.3333 3.33366 18.3333H15.0003C15.4424 18.3333 15.8663 18.1577 16.1788 17.8451C16.4914 17.5325 16.667 17.1086 16.667 16.6666V10.8333"
                              stroke="#181818"
                              stroke-width="1.5"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                            />
                            <path
                              d="M15.417 2.0832C15.7485 1.75168 16.1981 1.56543 16.667 1.56543C17.1358 1.56543 17.5855 1.75168 17.917 2.0832C18.2485 2.41472 18.4348 2.86436 18.4348 3.3332C18.4348 3.80204 18.2485 4.25168 17.917 4.5832L10.0003 12.4999L6.66699 13.3332L7.50033 9.99986L15.417 2.0832Z"
                              stroke="#181818"
                              stroke-width="1.5"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                            />
                          </g>
                          <defs>
                            <clipPath>
                              <rect width="20" height="20" fill="white" />
                            </clipPath>
                          </defs>
                        </svg>
                      </span>
                      <span class="text-title">Add A Coupon Code</span>
                    </label>
                    <form class="form-add-coupon tf-mini-cart-tool-wrap">
                      <fieldset class="">
                        <div class="text-caption-1 text-secondary mb_8">
                          Enter Code
                        </div>
                        <input
                          class=""
                          type="text"
                          placeholder="Discount code"
                          name="text"
                          tabindex="2"
                          value=""
                          aria-required="true"
                          required=""
                        />
                      </fieldset>
                      <div class="tf-cart-tool-btns">
                        <button
                          type="submit"
                          class="tf-btn btn-onsurface w-full w-100"
                        >
                          Save
                        </button>
                        <div
                          class="text-center w-100 link tf-mini-cart-tool-close"
                        >
                          Cancel
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- /shoppingCart -->
         <!-- shoppingCart -->
    <div class="modal fullRight fade modal-shopping-cart" id="shoppingCart1">
      <div class="modal-dialog">
        <div class="modal-content">
          <!-- <div class="tf-minicart-recommendations">
            <h6 class="title">Select Delivery Location</h6>
            <div class="wrap-recommendations">
              <div class="list-cart">
                <div class="list-cart-item">
                  <div class="image">
                    <img
                      class="lazyload"
                      data-src="images/shop/popup-slidebar-item-1.jpg"
                      src="images/shop/popup-slidebar-item-1.jpg"
                      alt=""
                    />
                  </div>
                  <div class="content">
                    <div class="name">
                      <a
                        class="link text-line-clamp-1"
                        href="product-detail.html"
                        >Ergonomic Chair Pro</a
                      >
                    </div>
                    <div class="cart-item-bot">
                      <div class="text-button price">$59.99</div>
                      <a class="link text-button" href="#">Add to cart</a>
                    </div>
                  </div>
                </div>
                <div class="list-cart-item">
                  <div class="image">
                    <img
                      class="lazyload"
                      data-src="images/shop/popup-slidebar-item-2.jpg"
                      src="images/shop/popup-slidebar-item-2.jpg"
                      alt=""
                    />
                  </div>
                  <div class="content">
                    <div class="name">
                      <a
                        class="link text-line-clamp-1"
                        href="product-detail.html"
                        >Double Standing Desk</a
                      >
                    </div>
                    <div class="cart-item-bot">
                      <div class="text-button price">$59.99</div>
                      <a class="link text-button" href="#">Add to cart</a>
                    </div>
                  </div>
                </div>
                <div class="list-cart-item">
                  <div class="image">
                    <img
                      class="lazyload"
                      data-src="images/shop/popup-slidebar-item-3.jpg"
                      src="images/shop/popup-slidebar-item-3.jpg"
                      alt=""
                    />
                  </div>
                  <div class="content">
                    <div class="name">
                      <a
                        class="link text-line-clamp-1"
                        href="product-detail.html"
                        >Duo Standing Desk</a
                      >
                    </div>
                    <div class="cart-item-bot">
                      <div class="text-button price">$59.99</div>
                      <a class="link text-button" href="#">Add to cart</a>
                    </div>
                  </div>
                </div>
                <div class="list-cart-item">
                  <div class="image">
                    <img
                      class="lazyload"
                      data-src="images/shop/popup-slidebar-item-4.jpg"
                      src="images/shop/popup-slidebar-item-4.jpg"
                      alt=""
                    />
                  </div>
                  <div class="content">
                    <div class="name">
                      <a
                        class="link text-line-clamp-1"
                        href="product-detail.html"
                        >Alumina Lamp</a
                      >
                    </div>
                    <div class="cart-item-bot">
                      <div class="text-button price">$59.99</div>
                      <a class="link text-button" href="#">Add to cart</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div> -->
          <div class="d-flex flex-column flex-grow-1 h-100">
            <div class="header">
              <h5 class="title">Select Delivery Location</h5>
              <span
                class="icon-close icon-close-popup"
                data-bs-dismiss="modal"
              ></span>
            </div>
            <div class="wrap">
              <div class="tf-mini-cart-threshold">
               <div>
                <input class="form-control" placeholder=" Enter Your Pincode" style="font: inherit;
    letter-spacing: inherit;
    color: currentcolor;
    border: 0px;
    box-sizing: content-box;
    background: #fff;
    height: 1.4375em;
    margin: 0px;
    -webkit-tap-highlight-color: transparent;
    display: block;
    border-radius: 10px;
    min-width: 0px;
    width: 100%;
    animation-name: mui-auto-fill-cancel;
    animation-duration: 10ms;
    padding: 16.5px 0px 16.5px 14px;"/>
               </div>
                <div class="text-caption-1 pt-20">                 
Currently selected pincode : {{ isset($address) && !empty($address->zip) ? $address->zip : '411001' }}
                </div>
              </div>
              <div class="tf-mini-cart-wrap">
                <div class="tf-mini-cart-main">
                  <div class="tf-mini-cart-sroll">
                    <div class="tf-mini-cart-items">
                      <div class="tf-mini-cart-item file-delete">
                        <div class="tf-mini-cart-image">
                          <img
                            class="lazyload"
                            data-src="{{ asset('frontend/assets/images/icon/pune-city-image.avif') }}"
                            src="{{ asset('frontend/assets/images/icon/pune-city-image.avif') }}"
                            alt=""
                          />
                        </div>
                        <div class="tf-mini-cart-info flex-grow-1">
                          <div class="content">
                            <div class="">
                              <div class="text-title">
                                <a
                                  href=""
                                  class="link line-clamp-1"
                                  >Pune</a
                                >
                              </div>
                          
                            </div>
                 
                          </div>
                        </div>
               
            
                      </div>
              
                    </div>
                  </div>
                </div>
                <!-- <div class="tf-mini-cart-bottom">
                  <div class="tf-mini-cart-tool">
                  
                    <div class="tf-mini-cart-tool-btn btn-estimate-shipping">
                      <svg
                        width="20"
                        height="20"
                        viewBox="0 0 20 20"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M13.333 2.5H0.833008V13.3333H13.333V2.5Z"
                          stroke="#181818"
                          stroke-width="1.5"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                        />
                        <path
                          d="M13.333 6.66675H16.6663L19.1663 9.16675V13.3334H13.333V6.66675Z"
                          stroke="#181818"
                          stroke-width="1.5"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                        />
                        <path
                          d="M4.58333 17.4999C5.73393 17.4999 6.66667 16.5672 6.66667 15.4166C6.66667 14.266 5.73393 13.3333 4.58333 13.3333C3.43274 13.3333 2.5 14.266 2.5 15.4166C2.5 16.5672 3.43274 17.4999 4.58333 17.4999Z"
                          stroke="#181818"
                          stroke-width="1.5"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                        />
                        <path
                          d="M15.4163 17.4999C16.5669 17.4999 17.4997 16.5672 17.4997 15.4166C17.4997 14.266 16.5669 13.3333 15.4163 13.3333C14.2657 13.3333 13.333 14.266 13.333 15.4166C13.333 16.5672 14.2657 17.4999 15.4163 17.4999Z"
                          stroke="#181818"
                          stroke-width="1.5"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                        />
                      </svg>
                      <div class="text-caption-1">Shipping</div>
                    </div>
               
                  </div>
                
                </div> -->
                <div class="tf-mini-cart-tool-openable add-note">
                  <div class="tf-mini-cart-tool-content">
                    <label for="Cart-note" class="tf-mini-cart-tool-text">
                      <span class="icon">
                        <svg
                          width="20"
                          height="20"
                          viewBox="0 0 20 20"
                          fill="none"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <g clip-path="url(#clip0_6766_32777)">
                            <path
                              d="M9.16699 3.33325H3.33366C2.89163 3.33325 2.46771 3.50885 2.15515 3.82141C1.84259 4.13397 1.66699 4.55789 1.66699 4.99992V16.6666C1.66699 17.1086 1.84259 17.5325 2.15515 17.8451C2.46771 18.1577 2.89163 18.3333 3.33366 18.3333H15.0003C15.4424 18.3333 15.8663 18.1577 16.1788 17.8451C16.4914 17.5325 16.667 17.1086 16.667 16.6666V10.8333"
                              stroke="#181818"
                              stroke-width="1.5"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                            />
                            <path
                              d="M15.417 2.0832C15.7485 1.75168 16.1981 1.56543 16.667 1.56543C17.1358 1.56543 17.5855 1.75168 17.917 2.0832C18.2485 2.41472 18.4348 2.86436 18.4348 3.3332C18.4348 3.80204 18.2485 4.25168 17.917 4.5832L10.0003 12.4999L6.66699 13.3332L7.50033 9.99986L15.417 2.0832Z"
                              stroke="#181818"
                              stroke-width="1.5"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                            />
                          </g>
                          <defs>
                            <clipPath>
                              <rect width="20" height="20" fill="white" />
                            </clipPath>
                          </defs>
                        </svg>
                      </span>
                      <span class="text-title">Note</span>
                    </label>
                    <form class="form-add-note tf-mini-cart-tool-wrap">
                      <fieldset class="d-flex">
                        <textarea
                          name="note"
                          id="Cart-note"
                          placeholder="Add special instructions for your order..."
                        ></textarea>
                      </fieldset>
                      <div class="tf-cart-tool-btns">
                        <button
                          type="submit"
                          class="tf-btn btn-onsurface w-full"
                        >
                          Save
                        </button>
                        <div
                          class="text-center link w-full text-btn-uppercase tf-mini-cart-tool-close"
                        >
                          Cancel
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
                <div class="tf-mini-cart-tool-openable estimate-shipping">
                  <div class="tf-mini-cart-tool-content">
                    <label class="tf-mini-cart-tool-text">
                      <span class="icon">
                        <svg
                          width="20"
                          height="20"
                          viewBox="0 0 20 20"
                          fill="none"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <g clip-path="url(#clip0_6766_32777)">
                            <path
                              d="M9.16699 3.33325H3.33366C2.89163 3.33325 2.46771 3.50885 2.15515 3.82141C1.84259 4.13397 1.66699 4.55789 1.66699 4.99992V16.6666C1.66699 17.1086 1.84259 17.5325 2.15515 17.8451C2.46771 18.1577 2.89163 18.3333 3.33366 18.3333H15.0003C15.4424 18.3333 15.8663 18.1577 16.1788 17.8451C16.4914 17.5325 16.667 17.1086 16.667 16.6666V10.8333"
                              stroke="#181818"
                              stroke-width="1.5"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                            />
                            <path
                              d="M15.417 2.0832C15.7485 1.75168 16.1981 1.56543 16.667 1.56543C17.1358 1.56543 17.5855 1.75168 17.917 2.0832C18.2485 2.41472 18.4348 2.86436 18.4348 3.3332C18.4348 3.80204 18.2485 4.25168 17.917 4.5832L10.0003 12.4999L6.66699 13.3332L7.50033 9.99986L15.417 2.0832Z"
                              stroke="#181818"
                              stroke-width="1.5"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                            />
                          </g>
                          <defs>
                            <clipPath>
                              <rect width="20" height="20" fill="white" />
                            </clipPath>
                          </defs>
                        </svg>
                      </span>
                      <span class="text-title">Estimate shipping rates</span>
                    </label>
                    <form
                      class="form-estimate-shipping tf-mini-cart-tool-wrap"
                      id="form-estimate-shipping"
                    >
                      <div class="mb_12">
                        <div class="text-caption-1 text-secondary mb_8">
                          Country
                        </div>
                        <div class="tf-select">
                          <select
                            class="text-title"
                            id="shipping-country-form"
                            name="address[country]"
                            data-default=""
                          >
                            <option
                              value="Australia"
                              data-provinces='[["Australian Capital Territory","Australian Capital Territory"],["New South Wales","New South Wales"],["Northern Territory","Northern Territory"],["Queensland","Queensland"],["South Australia","South Australia"],["Tasmania","Tasmania"],["Victoria","Victoria"],["Western Australia","Western Australia"]]'
                            >
                              Australia
                            </option>
                            <option value="Austria" data-provinces="[]">
                              Austria
                            </option>
                            <option value="Belgium" data-provinces="[]">
                              Belgium
                            </option>
                            <option
                              value="Canada"
                              data-provinces='[["Ontario","Ontario"],["Quebec","Quebec"]]'
                            >
                              Canada
                            </option>
                            <option value="Czech Republic" data-provinces="[]">
                              Czechia
                            </option>
                            <option value="Denmark" data-provinces="[]">
                              Denmark
                            </option>
                            <option value="Finland" data-provinces="[]">
                              Finland
                            </option>
                            <option value="France" data-provinces="[]">
                              France
                            </option>
                            <option value="Germany" data-provinces="[]">
                              Germany
                            </option>
                            <option
                              selected
                              value="United States"
                              data-provinces='[["Alabama","Alabama"],["California","California"],["Florida","Florida"]]'
                            >
                              United States
                            </option>
                            <option
                              value="United Kingdom"
                              data-provinces='[["England","England"],["Scotland","Scotland"],["Wales","Wales"],["Northern Ireland","Northern Ireland"]]'
                            >
                              United Kingdom
                            </option>
                            <option value="India" data-provinces="[]">
                              India
                            </option>
                            <option value="Japan" data-provinces="[]">
                              Japan
                            </option>
                            <option value="Mexico" data-provinces="[]">
                              Mexico
                            </option>
                            <option value="South Korea" data-provinces="[]">
                              South Korea
                            </option>
                            <option value="Spain" data-provinces="[]">
                              Spain
                            </option>
                            <option value="Italy" data-provinces="[]">
                              Italy
                            </option>
                            <option
                              value="Vietnam"
                              data-provinces='[["Ha Noi","Ha Noi"],["Da Nang","Da Nang"],["Ho Chi Minh","Ho Chi Minh"]]'
                            >
                              Vietnam
                            </option>
                          </select>
                        </div>
                      </div>
                      <div class="mb_12">
                        <div class="text-caption-1 text-secondary mb_8">
                          State/Province
                        </div>
                        <div class="tf-select">
                          <select
                            class="text-title"
                            name="address[province]"
                            id="shipping-province-form"
                            data-default=""
                          ></select>
                        </div>
                      </div>
                      <fieldset class="mb_12">
                        <div class="text-caption-1 text-secondary mb_8">
                          Postal/Zip Code
                        </div>
                        <input
                          type="text"
                          placeholder="100000"
                          data-opend-focus
                          id="zipcode"
                          name="address[zip]"
                          value=""
                        />
                      </fieldset>
                      <div
                        id="zipcode-message"
                        class="error mb_12"
                        style="display: none"
                      >
                        We found one shipping rate available for undefined.
                      </div>
                      <div
                        id="zipcode-success"
                        class="success mb_12"
                        style="display: none"
                      >
                        <p>
                          We found one shipping rate available for your address:
                        </p>
                        <p class="standard">
                          Standard at
                          <span class="standard-price">₹
8.00</span> USD
                        </p>
                      </div>
                      <div class="tf-cart-tool-btns">
                        <!-- <button
                          type="submit"
                          class="tf-btn btn-onsurface w-full w-100"
                        >
                          Calculator
                        </button> -->
                        <div
                          class="text-center w-100 link tf-mini-cart-tool-close"
                        >
                          Cancel
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
                <div class="tf-mini-cart-tool-openable add-coupon">
                  <div class="tf-mini-cart-tool-content">
                    <label class="tf-mini-cart-tool-text">
                      <span class="icon">
                        <svg
                          width="20"
                          height="20"
                          viewBox="0 0 20 20"
                          fill="none"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <g clip-path="url(#clip0_6766_32777)">
                            <path
                              d="M9.16699 3.33325H3.33366C2.89163 3.33325 2.46771 3.50885 2.15515 3.82141C1.84259 4.13397 1.66699 4.55789 1.66699 4.99992V16.6666C1.66699 17.1086 1.84259 17.5325 2.15515 17.8451C2.46771 18.1577 2.89163 18.3333 3.33366 18.3333H15.0003C15.4424 18.3333 15.8663 18.1577 16.1788 17.8451C16.4914 17.5325 16.667 17.1086 16.667 16.6666V10.8333"
                              stroke="#181818"
                              stroke-width="1.5"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                            />
                            <path
                              d="M15.417 2.0832C15.7485 1.75168 16.1981 1.56543 16.667 1.56543C17.1358 1.56543 17.5855 1.75168 17.917 2.0832C18.2485 2.41472 18.4348 2.86436 18.4348 3.3332C18.4348 3.80204 18.2485 4.25168 17.917 4.5832L10.0003 12.4999L6.66699 13.3332L7.50033 9.99986L15.417 2.0832Z"
                              stroke="#181818"
                              stroke-width="1.5"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                            />
                          </g>
                          <defs>
                            <clipPath>
                              <rect width="20" height="20" fill="white" />
                            </clipPath>
                          </defs>
                        </svg>
                      </span>
                      <span class="text-title">Add A Coupon Code</span>
                    </label>
                    <form class="form-add-coupon tf-mini-cart-tool-wrap">
                      <fieldset class="">
                        <div class="text-caption-1 text-secondary mb_8">
                          Enter Code
                        </div>
                        <input
                          class=""
                          type="text"
                          placeholder="Discount code"
                          name="text"
                          tabindex="2"
                          value=""
                          aria-required="true"
                          required=""
                        />
                      </fieldset>
                      <div class="tf-cart-tool-btns">
                        <button
                          type="submit"
                          class="tf-btn btn-onsurface w-full w-100"
                        >
                          Save
                        </button>
                        <div
                          class="text-center w-100 link tf-mini-cart-tool-close"
                        >
                          Cancel
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
<!-- Back to Top Button -->
<button class="back-to-top" id="backToTop" title="Back to top">
    <i class="fas fa-chevron-up"></i>
</button>

<script>
$(document).ready(function() {
    // CSRF Token Setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Newsletter Subscription
    $('#newsletter-form').on('submit', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const email = form.find('input[name="email"]').val();
        const button = form.find('.newsletter-btn');
        const originalText = button.html();

        if (!email || !isValidEmail(email)) {
            showNotification('Please enter a valid email address', 'error');
            return;
        }

        button.html('<i class="fas fa-spinner fa-spin"></i> Subscribing...').prop('disabled', true);

        // Simulate newsletter subscription (replace with actual endpoint)
        setTimeout(() => {
            button.html('<i class="fas fa-check"></i> Subscribed!');
            button.css('background', '#10b981');
            form.find('input[name="email"]').val('');
            showNotification('Successfully subscribed to our newsletter!', 'success');
            
            setTimeout(() => {
                button.html(originalText).prop('disabled', false);
                button.css('background', '');
            }, 3000);
        }, 1500);
    });

    // Back to Top Button
    const backToTop = $('#backToTop');
    
    $(window).scroll(function() {
        if ($(window).scrollTop() > 300) {
            backToTop.addClass('show');
        } else {
            backToTop.removeClass('show');
        }
    });

    backToTop.on('click', function(e) {
        e.preventDefault();
        $('html, body').animate({
            scrollTop: 0
        }, 800, 'easeInOutQuart');
    });

    // Smooth scrolling for footer links
    $('a[href^="#"]').on('click', function(e) {
        const target = $(this.getAttribute('href'));
        if (target.length) {
            e.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 100
            }, 800);
        }
    });

    // Enhanced link interactions
    $('.footer-link, .social-link').on('mouseenter', function() {
        $(this).addClass('animate-pulse');
    }).on('mouseleave', function() {
        $(this).removeClass('animate-pulse');
    });

    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animationPlayState = 'running';
            }
        });
    }, observerOptions);

    // Observe footer elements
    document.querySelectorAll('.footer-company, .footer-column').forEach(el => {
        observer.observe(el);
    });

    // Email validation function
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Notification function
    function showNotification(message, type = 'info') {
        // Create notification element
        const notification = $(`
            <div class="notification notification-${type}" style="
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6'};
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 8px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.2);
                z-index: 10000;
                opacity: 0;
                transform: translateX(100%);
                transition: all 0.3s ease;
                max-width: 350px;
                word-wrap: break-word;
            ">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                    <span>${message}</span>
                    <button onclick="$(this).closest('.notification').remove()" style="background: none; border: none; color: white; font-size: 1.2rem; cursor: pointer; margin-left: auto;">&times;</button>
                </div>
            </div>
        `);

        $('body').append(notification);

        // Animate in
        setTimeout(() => {
            notification.css({
                opacity: 1,
                transform: 'translateX(0)'
            });
        }, 100);

        // Auto remove
        setTimeout(() => {
            notification.css({
                opacity: 0,
                transform: 'translateX(100%)'
            });
            setTimeout(() => notification.remove(), 300);
        }, 5000);
    }
});

// Add CSS for animations
const additionalStyles = document.createElement('style');
additionalStyles.textContent = `
    .animate-pulse {
        animation: pulse 1s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.02); }
    }
    
    .notification {
        font-family: -apple-system, BlinkMacSystemFont, 'Inter', 'Segoe UI', 'Roboto', sans-serif;
        font-weight: 500;
        font-size: 0.9rem;
    }
`;
document.head.appendChild(additionalStyles);
</script>



<script>
function updateDeliveryInfo(select) {
  const [city, zip] = select.value.split('|');
  const deliveryInfo = document.querySelector('#delivery-info .delivery-output');
  deliveryInfo.innerHTML = `Delivery To<br>${zip}`;
}
</script>
  
    <!-- /size-guide -->
 <script>
    let slideIndex = 1;
    showSlides(slideIndex);

    function plusSlides(n) {
      showSlides(slideIndex += n);
    }

    function currentSlide(n) {
      showSlides(slideIndex = n);
    }

    function showSlides(n) {
      let i;
      let slides = document.getElementsByClassName("mySlides");
      let dots = document.getElementsByClassName("dot");

      if (!slides.length) {
        console.error("No slides found!");
        return;
      }

      if (n > slides.length) { slideIndex = 1; }
      if (n < 1) { slideIndex = slides.length; }

      for (i = 0; i < slides.length; i++) {
        slides[i].classList.remove("active");
        slides[i].style.transform = slideIndex > i + 1 ? "translateX(-100%)" : "translateX(100%)";
        slides[i].style.opacity = "0";
      }

      for (i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(" active", "");
      }

      if (slides[slideIndex - 1]) {
        slides[slideIndex - 1].classList.add("active");
        slides[slideIndex - 1].style.transform = "translateX(0)";
        slides[slideIndex - 1].style.opacity = "1";
        dots[slideIndex - 1].className += " active";
      } else {
        console.error("Slide at index " + (slideIndex - 1) + " not found!");
      }
    }
  </script>
    <!-- Javascript -->
    <script type="text/javascript" src="{{asset('frontend/assets/js/bootstrap.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/jquery.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/swiper-bundle.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/carousel.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/bootstrap-select.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/lazysize.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/bootstrap-select.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/wow.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/multiple-modal.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/parallax.min.js')}}"></script>
    <script
      type="text/javascript"
      src="js/simpleParallaxVanilla.umd.js"
    ></script>
    <script type="text/javascript" src="js/main.js"></script>
  </body>
</html>

