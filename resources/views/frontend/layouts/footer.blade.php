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
    :root {
        --primary-color: #ff6b6b;
        --primary-dark: #e55a5a;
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
      
        color: var(--text-primary);
        line-height: 1.6;
    }

    /* Hero Section */
    .contact-hero {
        /* background: linear-gradient(135deg, #764ba2 0%, #764ba2 100%); */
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
        background: var(--primary-color);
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
        bottom: 50px;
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

<style>
    

    /* Modern Footer Styles */
    .modern-footer {
        background: var(--bg-footer);
        margin-top: 60px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
        position: relative;
        overflow: hidden;
    }

    .modern-footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--secondary-color), var(--accent-color));
    }

    /* Newsletter Section */
    .newsletter-section {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        padding: 40px 0;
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
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 20"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grain)"/></svg>');
        opacity: 0.1;
    }

    .newsletter-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
        position: relative;
        z-index: 1;
    }

    .newsletter-content {
        text-align: center;
        margin-bottom: 32px;
    }

    .newsletter-title {
        font-size: 28px;
        font-weight: 700;
        color: white;
        margin-bottom: 8px;
    }

    .newsletter-subtitle {
        font-size: 16px;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 24px;
    }

    .newsletter-form {
        display: flex;
        max-width: 500px;
        margin: 0 auto;
        gap: 12px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 8px;
        border-radius: var(--border-radius-lg);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .newsletter-input {
        flex: 1;
        padding: 14px 16px;
        border: none;
        border-radius: var(--border-radius);
        background: rgba(255, 255, 255, 0.9);
        font-size: 14px;
        color: var(--text-primary);
        outline: none;
        transition: var(--transition);
    }

    .newsletter-input::placeholder {
        color: var(--text-secondary);
    }

    .newsletter-input:focus {
        background: white;
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.3);
    }

    .newsletter-btn {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
        padding: 12px 24px;
        border-radius: var(--border-radius);
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        white-space: nowrap;
    }

    .newsletter-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-1px);
    }

    /* Main Footer Content */
    .footer-main {
        padding: 50px 0;
        background: var(--bg-footer);
    }

    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .footer-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
        gap: 48px;
        margin-bottom: 48px;
    }

    /* Brand Section */
    .footer-brand {
        padding-right: 24px;
    }

    .footer-logo {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .logo-icon {
        width: 40px;
        height: 40px;
        background: var(--primary-color);
        border-radius: var(--border-radius);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 18px;
    }

    .logo-text {
        font-size: 24px;
        font-weight: 700;
        color: var(--text-white);
    }

    .footer-description {
        color: #fff;
        line-height: 1.6;
        margin-bottom: 24px;
        font-size: 14px;
    }

    .footer-contact {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .contact-item {
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--text-footer);
        font-size: 14px;
    }

    .contact-icon {
        width: 18px;
        color: #7355b0;
    }

    .social-links {
        display: flex;
        gap: 12px;
        margin-top: 20px;
    }

    .social-link {
        width: 40px;
        height: 40px;
        background: var(--bg-footer-light);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-footer);
        text-decoration: none;
        transition: var(--transition);
        font-size: 16px;
    }

    .social-link:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-2px);
    }

    /* Footer Columns */
    .footer-column h4 {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-white);
        margin-bottom: 20px;
        position: relative;
    }

    .footer-column h4::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 30px;
        height: 2px;
        background: var(--primary-color);
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 12px;
    }

    .footer-links a {
        color: #fff;
        text-decoration: none;
        font-size: 14px;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .footer-links a:hover {
        color: var(--primary-color);
        transform: translateX(4px);
    }

    .footer-links a::before {
        content: '›';
        opacity: 0;
        transition: var(--transition);
    }

    .footer-links a:hover::before {
        opacity: 1;
    }

    /* Help Center Button */
    .help-center-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--secondary-color);
        color: var(--text-primary);
        padding: 12px 20px;
        border-radius: var(--border-radius);
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: var(--transition);
        border: none;
        cursor: pointer;
    }

    .help-center-btn:hover {
        background: #3bb8b0;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    /* Footer Bottom */
    .footer-bottom {
        background: var(--bg-footer-light);
        padding: 24px 0;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .footer-bottom-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .copyright {
        color: var(--text-footer-secondary);
        font-size: 14px;
        margin: 0;
    }

    .payment-methods {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .payment-text {
        color: var(--text-footer-secondary);
        font-size: 14px;
        margin-right: 8px;
    }

    .payment-icons {
        display: flex;
        gap: 8px;
    }

    .payment-icon {
        height: 24px;
        width: auto;
        border-radius: 4px;
        background: white;
        padding: 2px 4px;
        transition: var(--transition);
    }

    .payment-icon:hover {
        transform: scale(1.1);
    }

    /* App Download Section */
    .app-download {
        margin-top: 24px;
    }

    .app-download h5 {
        color: var(--text-white);
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .app-store-links {
        display: flex;
        gap: 12px;
    }

    .app-store-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        background: var(--bg-footer-light);
        color: var(--text-footer);
        padding: 8px 16px;
        border-radius: var(--border-radius);
        text-decoration: none;
        transition: var(--transition);
        font-size: 12px;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .app-store-btn:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-1px);
    }

    .app-icon {
        font-size: 20px;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .footer-grid {
            grid-template-columns: 1fr 1fr 1fr;
            gap: 32px;
        }

        .footer-brand {
            grid-column: 1 / -1;
            padding-right: 0;
            margin-bottom: 32px;
        }

        .newsletter-form {
            flex-direction: column;
        }

        .newsletter-btn {
            align-self: center;
            min-width: 120px;
        }
    }

    @media (max-width: 768px) {
        .footer-grid {
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .footer-main {
            padding: 40px 0;
        }

        .newsletter-section {
            padding: 32px 0;
        }

        .newsletter-title {
            font-size: 24px;
        }

        .footer-bottom-content {
            flex-direction: column;
            text-align: center;
            gap: 16px;
        }

        .payment-methods {
            flex-direction: column;
            gap: 12px;
        }

        .app-store-links {
            flex-direction: column;
        }
    }

    @media (max-width: 480px) {
        .footer-grid {
            grid-template-columns: 1fr;
            gap: 32px;
        }

        .footer-container,
        .newsletter-container,
        .footer-bottom-content {
            padding: 0 16px;
        }

        .newsletter-form {
            padding: 6px;
        }

        .social-links {
            justify-content: center;
        }
    }

    /* Loading Animation */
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

    .footer-animate {
        animation: fadeInUp 0.6s ease-out;
    }

    /* Decorative Elements */
    .footer-decoration {
        position: absolute;
        top: 0;
        right: 0;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255, 107, 107, 0.1), transparent);
        border-radius: 50%;
        transform: translate(50%, -50%);
    }
</style>

<!-- Newsletter Section -->
<!-- <div class="newsletter-section">
    <div class="newsletter-container">
        <div class="newsletter-content">
            <h3 class="newsletter-title">Stay Updated</h3>
            <p class="newsletter-subtitle">Get the latest deals and offers delivered to your inbox</p>
        </div>
        <form class="newsletter-form">
            <input type="email" class="newsletter-input" placeholder="Enter your email address" required>
            <button type="submit" class="newsletter-btn">Subscribe</button>
        </form>
    </div>
</div> -->

<!-- Main Footer -->
<footer class="modern-footer footer-animate" style="background: linear-gradient(135deg, #0D3C36, #104D43, #0D3C36);">

    
    <div class="footer-main">
        <div class="footer-container">
            <div class="footer-grid">
                <!-- Brand Column -->
                <div class="footer-brand">
                    <!-- <div class="footer-logo">
                        <div class="logo-icon">R</div>
                        <span class="logo-text">Rental Guru</span>
                    </div> -->
                    <p class="footer-description">
                        Your trusted partner for furniture rental and purchase. We make quality furniture accessible and affordable for everyone, whether you're looking to rent or buy.
                    </p>
                    <div class="footer-contact">
                        <div class="contact-item">
                            <i class="fas fa-phone contact-icon"></i>
                            <span style="color:#fff;">{{@$footerInfo->phone}}</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope contact-icon"></i>
                            <span style="color:#fff;">{{@$footerInfo->email}}</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt contact-icon"></i>
                            <span style="color:#fff;">{{@$footerInfo->address}}</span>
                        </div>
                    </div>
                    <div class="social-links">
                        @if($footerSocials)
                            @foreach($footerSocials as $social)
                                <a href="{{ $social->url }}" class="social-link" target="_blank">
                                    <i class="{{ $social->icon }}"></i>
                                </a>
                            @endforeach
                        @else
                            <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                        @endif
                    </div>
                    <!-- <div class="app-download">
                        <h5>Download Our App</h5>
                        <div class="app-store-links">
                            <a href="#" class="app-store-btn">
                                <i class="fab fa-apple app-icon"></i>
                                <div>
                                    <div style="font-size: 10px;">Download on the</div>
                                    <div style="font-weight: 600;">App Store</div>
                                </div>
                            </a>
                            <a href="#" class="app-store-btn">
                                <i class="fab fa-google-play app-icon"></i>
                                <div>
                                    <div style="font-size: 10px;">Get it on</div>
                                    <div style="font-weight: 600;">Google Play</div>
                                </div>
                            </a>
                        </div>
                    </div> -->
                </div>

                <!-- Quick Links -->
                <div class="footer-column">
                    <h4 style="color:#fff;">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="{{url('/')}}" class="{{setActive(['home'])}}">Home</a></li>
                        <li><a href="{{route('about')}}" class="{{setActive(['about'])}}">About Us</a></li>
                        <li><a href="{{route('contact')}}" class="{{setActive(['contact'])}}">Contact Us</a></li>
                        <li><a href="#" class="">Buy Furniture</a></li>
                        <li><a href="#" class="">Rent Furniture</a></li>
                        <li><a href="#" class="">Our Benefits</a></li>
                        <li><a href="#" class="">Blog</a></li>
                    </ul>
                </div>

                <!-- Categories -->
                <div class="footer-column">
                    <h4 style="color:#fff;">Categories</h4>
                    <ul class="footer-links">
                        <li><a href="#">Living Room</a></li>
                        <li><a href="#">Bedroom</a></li>
                        <li><a href="#">Dining Room</a></li>
                        <li><a href="#">Office</a></li>
                        <li><a href="#">Kitchen</a></li>
                        <li><a href="#">Storage</a></li>
                        <li><a href="#">Decor</a></li>
                    </ul>
                </div>

                <!-- Policies -->
                <div class="footer-column">
                    <h4 style="color:#fff;">Policies</h4>
                    <ul class="footer-links">
                        <li><a href="{{route('privacy-policy')}}">Privacy Policy</a></li>
                        <li><a href="{{route('terms-and-conditions')}}">Terms & Conditions</a></li>
                        <li><a href="{{route('shipping')}}">Shipping Policy</a></li>
                        <li><a href="#">Cancellation & Return</a></li>
                        <li><a href="#">CSR Policy</a></li>
                        <li><a href="#">Rental Terms</a></li>
                        <li><a href="#">Referral Terms</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div class="footer-column">
                    <h4 style="color:#fff;">Support</h4>
                    <ul class="footer-links">
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Track Your Order</a></li>
                        <li><a href="#">Return & Refund</a></li>
                        <li><a href="#">Warranty</a></li>
                        <li><a href="#">Installation Guide</a></li>
                    </ul>
                    <div style="margin-top: 24px;">
                        <a href="{{route('contact')}}" class="help-center-btn" style="background-color:#7355b0;color:#fff;">
                            <i class="fas fa-headset"></i>
                            Help Center
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom" style="background: linear-gradient(135deg, #0D3C36, #104D43, #0D3C36);">
        <div class="footer-bottom-content">
            <p class="copyright" style="color:#fff;">
                © {{ date('Y') }} Rental Guru. All Rights Reserved.
            </p>
            <div class="payment-methods">
                <span class="payment-text" style="color:#fff;">We Accept:</span>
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
// Newsletter subscription
document.querySelector('.newsletter-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const email = this.querySelector('.newsletter-input').value;
    const button = this.querySelector('.newsletter-btn');
    
    if (email && validateEmail(email)) {
        // Show loading state
        const originalText = button.textContent;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subscribing...';
        button.disabled = true;
        
        // Simulate API call
        setTimeout(() => {
            button.innerHTML = '<i class="fas fa-check"></i> Subscribed!';
            button.style.background = 'var(--success-color)';
            this.querySelector('.newsletter-input').value = '';
            
            // Reset button after 3 seconds
            setTimeout(() => {
                button.innerHTML = originalText;
                button.style.background = '';
                button.disabled = false;
            }, 3000);
            
            showNotification('Successfully subscribed to newsletter!', 'success');
        }, 1500);
        
        // Here you would typically send to your Laravel backend
        /*
        fetch('/newsletter/subscribe', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ email: email })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Successfully subscribed!', 'success');
            }
        });
        */
    } else {
        showNotification('Please enter a valid email address.', 'error');
    }
});

function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function showNotification(message, type) {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.footer-notification');
    existingNotifications.forEach(n => n.remove());
    
    const colors = {
        success: 'var(--success-color)',
        error: '#ff7675',
        info: 'var(--accent-color)'
    };
    
    const icons = {
        success: 'fas fa-check-circle',
        error: 'fas fa-times-circle',
        info: 'fas fa-info-circle'
    };
    
    const notification = document.createElement('div');
    notification.className = 'footer-notification';
    notification.style.cssText = `
        position: fixed;
        top: 24px;
        right: 24px;
        background: white;
        border: 1px solid ${colors[type]};
        border-left: 4px solid ${colors[type]};
        border-radius: var(--border-radius);
        padding: 16px 20px;
        box-shadow: var(--shadow-lg);
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 12px;
        max-width: 400px;
        transform: translateX(450px);
        transition: transform 0.3s ease;
        font-weight: 500;
        color: var(--text-primary);
    `;
    
    notification.innerHTML = `
        <i class="${icons[type]}" style="color: ${colors[type]}; font-size: 16px;"></i>
        <span>${message}</span>
        <button onclick="this.parentElement.remove()" style="background: none; border: none; font-size: 16px; cursor: pointer; margin-left: auto; color: var(--text-light);">×</button>
    `;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.style.transform = 'translateX(450px)';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
}

// Animate footer elements on scroll
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
});

document.querySelectorAll('.footer-column, .footer-brand').forEach((element, index) => {
    element.style.opacity = '0';
    element.style.transform = 'translateY(30px)';
    element.style.transition = `all 0.6s ease ${index * 0.1}s`;
    observer.observe(element);
});

// Social media link tracking
document.querySelectorAll('.social-link').forEach(link => {
    link.addEventListener('click', function(e) {
        const platform = this.querySelector('i').className.split(' ')[1].replace('fa-', '');
        console.log(`Social media click: ${platform}`);
        // Here you could add analytics tracking
    });
});
</script>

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

