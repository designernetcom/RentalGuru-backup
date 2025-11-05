@extends('frontend.layouts.master')

@section('title')
    {{$settings->site_name}} || Legal Agreement Services
@endsection

@section('content')
<style>
    :root {
        --primary-color: #ff6b6b;
        --primary-dark: #e55a5a;
        --secondary-color: #4ecdc4;
        --accent-color: #45b7d1;
        --success-color: #96ceb4;
        --warning-color: #feca57;
        --error-color: #ff7675;
        --legal-primary: #ff6b35;
        --legal-secondary: #ff6b35;
        
        --bg-primary: #ffffff;
        --bg-secondary: #f8f9fa;
        --bg-tertiary: #f1f3f4;
        --bg-gradient: linear-gradient(135deg, #ff6b35 0%, #ff6b35 100%);
        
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



    /* Header Styles */
    .page-container {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .rentomojo-header {
        background: var(--bg-primary);
        border-bottom: 1px solid var(--border-color);
        padding: 16px 0;
        position: sticky;
        top: 0;
        z-index: 100;
        box-shadow: var(--shadow-sm);
    }

    .header-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .logo-section {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* .logo {
        width: 40px;
        height: 40px;
        background: var(--legal-primary);
        border-radius: var(--border-radius);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 18px;
        text-decoration: none;
    }

    .logo-text {
        font-size: 24px;
        font-weight: 700;
        color: var(--text-primary);
        text-decoration: none;
    } */

    .search-section {
        flex: 1;
        max-width: 500px;
        position: relative;
    }

    .search-input {
        width: 100%;
        padding: 12px 16px 12px 48px;
        border: 2px solid var(--border-color);
        border-radius: var(--border-radius-lg);
        font-size: 16px;
        background: var(--bg-primary);
        transition: var(--transition);
    }

    .search-input:focus {
        outline: none;
        border-color: var(--legal-primary);
        box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.1);
    }

    .search-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
        font-size: 18px;
    }

    .location-section {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: var(--bg-tertiary);
        border-radius: var(--border-radius);
        color: var(--text-secondary);
        font-weight: 500;
        cursor: pointer;
        transition: var(--transition);
    }

    .location-section:hover {
        background: var(--border-color);
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .action-btn {
        padding: 8px 16px;
        background: transparent;
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
        color: var(--text-primary);
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .action-btn:hover {
        border-color: var(--legal-primary);
        color: var(--legal-primary);
    }

    .login-btn {
        background: var(--legal-primary);
        color: white;
        border-color: var(--legal-primary);
    }

    .login-btn:hover {
        background: var(--legal-secondary);
        color: white;
    }

    /* Navigation Breadcrumb */
    .breadcrumb-section {
        background: var(--bg-primary);
        border-bottom: 1px solid var(--border-color);
        padding: 12px 0;
    }

    .breadcrumb-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: var(--text-secondary);
    }

    .breadcrumb a {
        color: var(--text-secondary);
        text-decoration: none;
        transition: var(--transition);
    }

    .breadcrumb a:hover {
        color: var(--legal-primary);
    }

    .breadcrumb-separator {
        color: var(--text-light);
    }

    /* Main Content */
    .main-content {
        flex: 1;
        max-width: 1200px;
        margin: 0 auto;
        padding: 32px 24px;
        width: 100%;
    }

    .page-header {
        margin-bottom: 3px;
    }

    .page-title-section {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 8px;
    }

    .page-icon {
        width: 48px;
        height: 48px;
        background: var(--bg-gradient);
        border-radius: var(--border-radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
    }

    .page-title {
        font-size: 32px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    .page-subtitle {
        color: var(--text-secondary);
        font-size: 16px;
        margin-bottom: 24px;
        line-height: 1.5;
    }

    /* Filter Section - Rentomojo Style */
    .filter-bar {
        background: var(--bg-primary);
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius-lg);
        padding: 20px;
        margin-bottom: 24px;
        box-shadow: var(--shadow-sm);
    }

    .filter-row {
        display: flex;
        align-items: center;
        gap: 24px;
        flex-wrap: wrap;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 200px;
    }

    .filter-label {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 4px;
    }

    .filter-select {
        padding: 12px 16px;
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
        background: var(--bg-primary);
        font-size: 14px;
        color: var(--text-primary);
        cursor: pointer;
        transition: var(--transition);
    }

    .filter-select:focus {
        outline: none;
        border-color: var(--legal-primary);
        box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.1);
    }

    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 20px;
    }

    .checkbox-input {
        width: 18px;
        height: 18px;
        accent-color: var(--legal-primary);
    }

    .checkbox-label {
        font-size: 14px;
        color: var(--text-primary);
        cursor: pointer;
    }

    .reset-filters {
        background: var(--bg-tertiary);
        border: 1px solid var(--border-color);
        color: var(--text-secondary);
        padding: 10px 20px;
        border-radius: var(--border-radius);
        cursor: pointer;
        font-weight: 500;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 8px;
        margin-left: auto;
    }

    .reset-filters:hover {
        border-color: var(--legal-primary);
        color: var(--legal-primary);
    }

    /* Empty State - Rentomojo Style */
    .empty-state {
        background: var(--bg-primary);
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius-xl);
        padding: 64px 32px;
        text-align: center;
        margin: 40px 0;
        box-shadow: var(--shadow-sm);
    }

    .empty-state-icon {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, #e8e6ff, #d1ccff);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px;
        font-size: 48px;
        color: var(--legal-primary);
        position: relative;
        overflow: hidden;
    }

    .empty-state-icon::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
        100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }

    .empty-state-title {
        font-size: 24px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 12px;
    }

    .empty-state-message {
        font-size: 16px;
        color: var(--text-secondary);
        margin-bottom: 32px;
        line-height: 1.6;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }

    .notify-btn {
        background: #7355b0;
        color: white;
        border: none;
        padding: 16px 32px;
        border-radius: var(--border-radius-lg);
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .notify-btn:hover {
        background: var(--legal-secondary);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    /* Coming Soon Section */
    .coming-soon {
        margin-top: 48px;
    }

    .section-title {
        font-size: 24px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-subtitle {
        font-size: 16px;
        color: var(--text-secondary);
        margin-bottom: 32px;
    }

    .preview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 24px;
        opacity: 0.9;
        /* pointer-events: none; */
    }

    .service-card {
        background: var(--bg-primary);
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius-lg);
        overflow: hidden;
        transition: var(--transition);
        position: relative;
    }

    .service-card::before {
        content: 'Agreement';
        position: absolute;
        top: 16px;
        right: 16px;
        background: var(--legal-primary);
        color: white;
        padding: 4px 12px;
        border-radius: var(--border-radius);
        font-size: 12px;
        font-weight: 600;
        z-index: 2;
    }

    .service-image {
        height: 180px;
        background: linear-gradient(135deg, #e8e6ff, #d1ccff);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        color: var(--legal-primary);
        position: relative;
    }

    .service-info {
        padding: 20px;
    }

    .service-title {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .service-price {
        font-size: 20px;
        font-weight: 700;
        color: var(--legal-primary);
        margin-bottom: 12px;
    }

    .service-features {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 16px;
    }

    .feature-item {
        font-size: 14px;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .service-btn {
        width: 100%;
        padding: 12px;
        background: var(--bg-tertiary);
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
        color: var(--text-secondary);
        font-weight: 500;
        cursor: not-allowed;
        transition: var(--transition);
    }

    /* Legal Document Types */
    .document-type {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--bg-tertiary);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        color: var(--text-secondary);
        margin: 8px 0;
    }

    .priority-indicator {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        margin-top: 8px;
    }

    .priority-high { color: var(--error-color); }
    .priority-medium { color: var(--warning-color); }
    .priority-low { color: var(--success-color); }

    /* Help Widget */
    .help-widget {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 1000;
    }

    .help-button {
        background: var(--legal-primary);
        color: white;
        border: none;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        cursor: pointer;
        box-shadow: var(--shadow-lg);
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .help-button:hover {
        background: var(--legal-secondary);
        transform: scale(1.1);
        box-shadow: var(--shadow-xl);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .header-container {
            flex-direction: column;
            gap: 16px;
            padding: 0 16px;
        }

        .page-header{
            padding-top:40px;
        }

        .search-section {
            order: -1;
            max-width: 100%;
        }

        .location-section {
            display: none;
        }

        .main-content {
            padding: 24px 16px;
        }

        .filter-row {
            flex-direction: column;
            align-items: stretch;
            gap: 16px;
        }

        .filter-group {
            min-width: auto;
        }

        .reset-filters {
            margin-left: 0;
            align-self: flex-start;
        }

        .page-title {
            font-size: 28px;
        }

        .preview-grid {
            grid-template-columns: 1fr;
        }

        .empty-state {
            padding: 48px 24px;
        }

        .help-widget {
            bottom: 16px;
            right: 16px;
        }
    }

    /* Loading Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-in {
        animation: fadeInUp 0.6s ease-out;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: var(--bg-tertiary);
    }

    ::-webkit-scrollbar-thumb {
        background: var(--text-light);
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--text-secondary);
    }
</style>

<div class="page-container">
    <!-- Header -->
    <!-- <header class="rentomojo-header">
        <div class="header-container">
            <div class="logo-section">
                <a href="{{ route('home') }}" class="logo">⚖️</a>
                <a href="{{ route('home') }}" class="logo-text">LegalEase</a>
            </div>
            
            <div class="search-section">
                <div class="search-icon">🔍</div>
                <input type="text" class="search-input" placeholder="Search for legal documents, contracts, agreements...">
            </div>
            
            <div class="location-section">
                <span>📍</span>
                <span>Select Location</span>
                <span>▼</span>
            </div>
            
            <div class="header-actions">
                <a href="#" class="action-btn">
                    <span>❤️</span>
                    <span>Wishlist</span>
                </a>
                <a href="#" class="action-btn">
                    <span>📄</span>
                    <span>Documents</span>
                </a>
                <a href="#" class="action-btn login-btn">
                    <span>👤</span>
                    <span>Login</span>
                </a>
            </div>
        </div>
    </header> -->

    <!-- Breadcrumb -->


    <!-- Main Content -->
    <main class="main-content animate-in">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title-section">
                <!-- <div class="page-icon">⚖️</div> -->
                <h1 class="page-title">Legal Agreement Services</h1>
            </div>
        </div>

        <!-- Filter Section -->
        <!-- <div class="filter-bar">
            <div class="filter-row">
                <div class="filter-group">
                    <label class="filter-label">Document Type</label>
                    <select class="filter-select">
                        <option>All Documents</option>
                        <option>Rental Agreements</option>
                        <option>Employment Contracts</option>
                        <option>Business Agreements</option>
                        <option>Property Documents</option>
                        <option>Legal Notices</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">Service Type</label>
                    <select class="filter-select">
                        <option>All Services</option>
                        <option>Document Drafting</option>
                        <option>Legal Review</option>
                        <option>Consultation</option>
                        <option>Registration</option>
                        <option>Amendment</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">Price Range</label>
                    <select class="filter-select">
                        <option>All Prices</option>
                        <option>Under ₹1,000</option>
                        <option>₹1,000 - ₹5,000</option>
                        <option>₹5,000 - ₹15,000</option>
                        <option>₹15,000 - ₹30,000</option>
                        <option>Above ₹30,000</option>
                    </select>
                </div>

                <button class="reset-filters">
                    <span>🔄</span>
                    <span>Clear Filters</span>
                </button>
            </div>

            <div class="checkbox-group">
                <input type="checkbox" id="available" class="checkbox-input">
                <label for="available" class="checkbox-label">Show only available legal services</label>
            </div>
        </div> -->

        <!-- Empty State -->
        <div class="empty-state">
            <!-- <div class="empty-state-icon">📋</div> -->
            <h2 class="empty-state-title">Legal Agreement Services </h2>
            <!-- <p class="empty-state-message">
                We're working hard to bring professional legal document services to your area. 
                Get notified when we launch and be among the first to access expert legal assistance for all your agreement needs.
            </p> -->
            <button class="notify-btn" onclick="showNotifyModal()">
                <span>🔔</span>
                <span style="color:#fff;">Send Enquiry</span>
            </button>
        </div>

        <!-- Coming Soon Preview -->
        <div class="coming-soon">
            <h3 class="section-title">
                <span>⚖️</span>
                <span>Legal Agreement Services</span>
            </h3>
            <!-- <p class="section-subtitle">Preview of legal agreement services that will be available soon in your area</p> -->
            
            <div class="preview-grid">
                <div class="service-card">
                    <div class="service-image">🏠</div>
                    <div class="service-info">
                        <h4 class="service-title">1 BHK Rental Agreement </h4>
                        <div class="service-price">Starting ₹1,999/document</div>
                        <div class="document-type">
                            <span>📋</span>
                            <span>Legal Document</span>
                        </div>
                        <div class="service-features">
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Legally compliant drafting</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>State-specific clauses</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Expert legal review</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Digital & physical copies</span>
                            </div>
                        </div>
                  
                        
                    </div>
                     <button class="notify-btn" onclick="showNotifyModal()">
                <span>🔔</span>
                <span style="color:#fff;">Send Enquiry</span>
            </button>
                </div>

                 <div class="service-card">
                    <div class="service-image">🏠</div>
                    <div class="service-info">
                        <h4 class="service-title">2 BHK Rental Agreement </h4>
                        <div class="service-price">Starting ₹1,999/document</div>
                        <div class="document-type">
                            <span>📋</span>
                            <span>Legal Document</span>
                        </div>
                        <div class="service-features">
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Legally compliant drafting</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>State-specific clauses</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Expert legal review</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Digital & physical copies</span>
                            </div>
                        </div>
                        <!-- <div class="priority-indicator priority-high">
                            <span>🔴</span>
                            <span>High Priority Service</span>
                        </div> -->
                        
                    </div>
                     <button class="notify-btn"  onclick="showNotifyModal()">
                <span>🔔</span>
                <span style="color:#fff;">Send Enquiry</span>
            </button>
                </div>
                 <div class="service-card">
                    <div class="service-image">🏠</div>
                    <div class="service-info">
                        <h4 class="service-title">3 BHK Rental Agreement </h4>
                        <div class="service-price">Starting ₹1,999/document</div>
                        <div class="document-type">
                            <span>📋</span>
                            <span>Legal Document</span>
                        </div>
                        <div class="service-features">
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Legally compliant drafting</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>State-specific clauses</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Expert legal review</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Digital & physical copies</span>
                            </div>
                        </div>
                        <!-- <div class="priority-indicator priority-high">
                            <span>🔴</span>
                            <span>High Priority Service</span>
                        </div> -->
                       
                    </div>
                     <button class="notify-btn" onclick="showNotifyModal()">
                <span>🔔</span>
                <span style="color:#fff;">Send Enquiry</span>
            </button>
                </div>
                 <div class="service-card">
                    <div class="service-image">🏠</div>
                    <div class="service-info">
                        <h4 class="service-title">1 RK Rental Agreement </h4>
                        <div class="service-price">Starting ₹1,999/document</div>
                        <div class="document-type">
                            <span>📋</span>
                            <span>Legal Document</span>
                        </div>
                        <div class="service-features">
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Legally compliant drafting</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>State-specific clauses</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Expert legal review</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Digital & physical copies</span>
                            </div>
                        </div>
                    
                    </div>
                     <button class="notify-btn" onclick="showNotifyModal()">
                <span>🔔</span>
                <span
                 style="color:#fff;">Send Enquiry</span>
            </button>
                </div>
                <div class="service-card">
                    <div class="service-image">🏠</div>
                    <div class="service-info">
                        <h4 class="service-title">Shop Rental Agreement </h4>
                        <div class="service-price">Starting ₹1,999/document</div>
                        <div class="document-type">
                            <span>📋</span>
                            <span>Legal Document</span>
                        </div>
                        <div class="service-features">
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Legally compliant drafting</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>State-specific clauses</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Expert legal review</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Digital & physical copies</span>
                            </div>
                        </div>
                      
                       
                </div>
                 <button class="notify-btn" onclick="showNotifyModal()">
                <span>🔔</span>
                <span
                 style="color:#fff;">Send Enquiry</span>
            </button>
            </div>
        </div>
    </main>

    <!-- Help Widget -->
    <div class="help-widget">
        <button class="help-button" onclick="openHelpChat()">
            💬
        </button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.querySelector('.search-input');
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            handleSearch(this.value);
        }
    });

    // Filter functionality
    document.querySelectorAll('.filter-select').forEach(select => {
        select.addEventListener('change', function() {
            console.log(`Filter changed: ${this.value}`);
            applyFilters();
        });
    });

    // Reset filters
    document.querySelector('.reset-filters').addEventListener('click', function() {
        document.querySelectorAll('.filter-select').forEach(select => {
            select.selectedIndex = 0;
        });
        document.getElementById('available').checked = false;
        console.log('Filters reset');
        applyFilters();
    });

    // Availability checkbox
    document.getElementById('available').addEventListener('change', function() {
        applyFilters();
    });

    // Add animation to service cards
    const serviceCards = document.querySelectorAll('.service-card');
    serviceCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('animate-in');
    });

    // Enhanced service card hover effects
    serviceCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-4px) scale(1.02)';
            this.style.boxShadow = 'var(--shadow-lg)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
            this.style.boxShadow = 'var(--shadow-sm)';
        });
    });
    
    // Intersection Observer for animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    });
    
    document.querySelectorAll('.service-card, .empty-state').forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        element.style.transition = 'all 0.6s ease';
        observer.observe(element);
    });

    // Document type interactions
    document.querySelectorAll('.document-type').forEach(type => {
        type.addEventListener('click', function() {
            const docType = this.textContent.trim();
            showNotification(`Selected document type: ${docType}`, 'info');
        });
    });
});

function handleSearch(query) {
    if (query.trim()) {
        console.log(`Searching for: ${query}`);
        showNotification(`Searching for legal services: "${query}"...`, 'info');
        // Implement search logic here
        // You would typically send this to your Laravel backend
        /*
        fetch('/search/legal-services', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ query: query })
        })
        .then(response => response.json())
        .then(data => {
            // Handle search results
        });
        */
    }
}

function applyFilters() {
    // Get all filter values
    const filters = {
        documentType: document.querySelectorAll('.filter-select')[0].value,
        serviceType: document.querySelectorAll('.filter-select')[1].value,
        priceRange: document.querySelectorAll('.filter-select')[2].value,
        availableOnly: document.getElementById('available').checked
    };
    
    console.log('Applying filters:', filters);
    showNotification('Legal service filters applied successfully!', 'info');
    
    // Implement filter logic here
    // You would typically send this to your Laravel backend
    /*
    fetch('/filter/legal-services', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(filters)
    })
    .then(response => response.json())
    .then(data => {
        // Handle filtered results
        updateServiceGrid(data);
    });
    */
}

function showNotifyModal() {
    const modal = document.createElement('div');
    modal.innerHTML = `
        <div style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; align-items: center; justify-content: center; animation: fadeIn 0.3s ease;">
            <div style="background: white; padding: 32px; border-radius: 16px; max-width: 500px; width: 90%; text-align: center; box-shadow: 0 20px 40px rgba(0,0,0,0.15); animation: slideUp 0.3s ease;">
                <div style="font-size: 48px; margin-bottom: 16px;">⚖️</div>
                <h3 style="margin-bottom: 16px; color: var(--text-primary);">Get Notified About Legal Services</h3>
                <p style="color: var(--text-secondary); margin-bottom: 24px; line-height: 1.6;">Enter your details to get notified About professional legal agreement services . Be the first to access expert legal assistance!</p>
                <input type="email" id="notification-email" placeholder="Enter your email address" style="width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 12px; font-size: 14px;" aria-label="Email address">
                <input type="tel" id="notification-phone" placeholder="Enter your phone number" style="width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 12px; font-size: 14px;" aria-label="Phone number">
                <select id="notification-service-type" style="width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 16px; font-size: 14px;" aria-label="Service type">
                    <option value="">Select service type you're interested in</option>
                    <option value="1 BHK Rental Agreement">1 BHK Rental Agreement</option>
                    <option value="2 BHK Rental Agreement">2 BHK Rental Agreement</option>
                    <option value="3 BHK Rental Agreement">3 BHK Rental Agreement</option>
                    <option value="RK Rental Agreement"> RK Rental Agreement</option>
                    <option value="Shop Rental Agreement">Shop Rental Agreement</option>
                </select>
                <div style="margin-bottom: 20px;">
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; color: var(--text-secondary); margin-bottom: 8px;">
                        <input type="checkbox" id="sms-updates" style="accent-color: var(--legal-primary);" aria-label="Receive SMS updates">
                        Send SMS updates
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; color: var(--text-secondary); margin-bottom: 8px;">
                        <input type="checkbox" id="urgent-requests" style="accent-color: var(--legal-primary);" aria-label="Notify for urgent legal requests">
                        Notify for urgent legal requests
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; color: var(--text-secondary);">
                        <input type="checkbox" id="free-consultation" style="accent-color: var(--legal-primary);" aria-label="Request free initial consultation">
                        Request free initial consultation
                    </label>
                </div>
                <div style="display: flex; gap: 12px; justify-content: center;">
                    <button onclick="submitNotification()" style="background: var(--legal-primary); color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: var(--transition);" aria-label="Submit notification request">Notify Me</button>
                    <button onclick="closeModal()" style="background: var(--bg-tertiary); color: var(--text-secondary); border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: var(--transition);" aria-label="Cancel notification request">Cancel</button>
                </div>
            </div>
        </div>
    `;
    // Add styles for animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
    `;
    document.head.appendChild(style);
    document.body.appendChild(modal);
    window.currentModal = modal;
}

function closeModal() {
    if (window.currentModal) {
        window.currentModal.style.animation = 'fadeOut 0.3s ease';
        setTimeout(() => {
            if (window.currentModal && window.currentModal.parentElement) {
                window.currentModal.remove();
            }
            window.currentModal = null;
        }, 300);
    }
}

function submitNotification() {
    const email = document.getElementById('notification-email').value;
    const phone = document.getElementById('notification-phone').value;
    const serviceType = document.getElementById('notification-service-type').value;
    const smsUpdates = document.getElementById('sms-updates').checked;
    const urgentRequests = document.getElementById('urgent-requests').checked;
    const freeConsultation = document.getElementById('free-consultation').checked;

    if (email && validateEmail(email)) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        fetch('/legal-service-notification', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                email: email,
                phone: phone,
                serviceType: serviceType,
                smsUpdates: smsUpdates,
                urgentRequests: urgentRequests,
                freeConsultation: freeConsultation
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                showNotification('Successfully subscribed to legal service notifications!', 'success');
                closeModal();
            } else {
                showNotification('Something went wrong. Please try again.', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Network error. Please check your connection.', 'error');
        });
    } else {
        showNotification('Please enter a valid email address.', 'error');
    }
}

function validateEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed; bottom: 20px; right: 20px; padding: 16px; border-radius: 8px; color: white; 
        z-index: 10000; ${type === 'success' ? 'background: #28a745;' : 'background: #dc3545;'}
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    setTimeout(() => notification.remove(), 3000);
}

function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function openHelpChat() {
    showNotification('Opening legal services help chat...', 'info');
    // Here you would integrate with your chat system
    // For example: Intercom, Zendesk Chat, or custom chat
    /*
    if (window.Intercom) {
        window.Intercom('show');
    } else {
        // Fallback to custom chat or redirect to contact page
        window.open('/contact', '_blank');
    }
    */
}

function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification-toast');
    existingNotifications.forEach(n => n.remove());
    
    const colors = {
        success: 'var(--success-color)',
        error: 'var(--error-color)',
        info: 'var(--legal-primary)',
        warning: 'var(--warning-color)'
    };
    
    const icons = {
        success: '✔',
        error: '❌',
        info: 'ℹ️',
        warning: '⚠️'
    };
    
    const notification = document.createElement('div');
    notification.className = 'notification-toast';
    notification.style.cssText = `
        position: fixed;
        top: 24px;
        right: 24px;
        background: white;
        border: 1px solid var(--border-color);
        border-left: 4px solid ${colors[type]};
        border-radius: var(--border-radius-lg);
        padding: 16px 20px;
        box-shadow: var(--shadow-lg);
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 12px;
        max-width: 400px;
        transform: translateX(450px);
        transition: transform 0.3s ease;
        font-size: 14px;
        font-weight: 500;
        color: var(--text-primary);
    `;
    
    notification.innerHTML = `
        <span style="font-size: 16px;">${icons[type]}</span>
        <span>${message}</span>
        <button onclick="this.parentElement.remove()" style="background: none; border: none; font-size: 16px; cursor: pointer; margin-left: auto; color: var(--text-light); transition: var(--transition);">✕</button>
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

// Location selector functionality
document.querySelector('.location-section').addEventListener('click', function() {
    showNotification('Location selector coming soon!', 'info');
});

// Header actions
document.querySelectorAll('.action-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const action = this.textContent.trim().toLowerCase();
        
        if (action.includes('wishlist')) {
            showNotification('Wishlist feature coming soon!', 'info');
        } else if (action.includes('documents')) {
            showNotification('Document management coming soon!', 'info');
        } else if (action.includes('login')) {
            showNotification('Login functionality coming soon!', 'info');
            // Redirect to login page
            // window.location.href = '/login';
        }
    });
});

// Smooth scroll for better UX
document.documentElement.style.scrollBehavior = 'smooth';

// Loading state simulation
window.addEventListener('load', function() {
    setTimeout(() => {
        document.querySelectorAll('.animate-in').forEach((element, index) => {
            element.style.animationDelay = `${index * 0.1}s`;
        });
    }, 100);
});

// Add fade out animation for modal
const fadeOutStyle = document.createElement('style');
fadeOutStyle.textContent = `
    @keyframes fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }
`;
document.head.appendChild(fadeOutStyle);

// Legal document template generator (ready for implementation)
function generateDocumentTemplate(type) {
    const templates = {
        'rental': {
            title: 'Rental Agreement Template',
            sections: ['Party Details', 'Property Description', 'Terms & Conditions', 'Payment Schedule']
        },
        'employment': {
            title: 'Employment Contract Template',
            sections: ['Employee Information', 'Job Description', 'Compensation', 'Terms of Employment']
        },
        'partnership': {
            title: 'Partnership Agreement Template',
            sections: ['Partner Details', 'Business Structure', 'Profit Sharing', 'Dissolution Terms']
        }
    };
    
    const template = templates[type];
    if (template) {
        showNotification(`Generated template: ${template.title}`, 'success');
        return template;
    }
    return null;
}

// Legal compliance checker (ready for implementation)
function checkLegalCompliance(documentType, state) {
    const complianceRules = {
        'rental-agreement': {
            'maharashtra': ['Rent Control Act compliance', 'Security deposit limits', 'Registration requirements'],
            'delhi': ['Delhi Rent Act provisions', 'Tenant rights protection', 'Mandatory clauses']
        }
    };
    
    const rules = complianceRules[documentType]?.[state.toLowerCase()];
    if (rules) {
        showNotification(`Compliance check completed for ${documentType}`, 'info');
        return rules;
    }
    return [];
}
</script>

<!-- Additional Styles for Enhanced Animations -->
<style>
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes slideUp {
        from { 
            opacity: 0; 
            transform: translateY(30px); 
        }
        to { 
            opacity: 1; 
            transform: translateY(0); 
        }
    }
    
    @keyframes bounceIn {
        0% {
            opacity: 0;
            transform: scale(0.3);
        }
        50% {
            opacity: 1;
            transform: scale(1.05);
        }
        70% {
            transform: scale(0.9);
        }
        100% {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    .service-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .help-button {
        animation: bounceIn 0.6s ease-out 2s;
    }
    
    /* Hover effects for interactive elements */
    .filter-select:hover,
    .search-input:hover {
        border-color: var(--legal-primary);
    }
    
    .checkbox-input:checked {
        accent-color: var(--legal-primary);
    }
    
    /* Enhanced empty state animation */
    .empty-state-icon {
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-10px);
        }
    }
    
    /* Legal scale animation */
    @keyframes legalScale {
        0%, 100% {
            transform: rotate(-5deg);
        }
        50% {
            transform: rotate(5deg);
        }
    }
    
    .page-icon {
        animation: legalScale 4s ease-in-out infinite;
    }
    
    /* Priority indicator animations */
    .priority-high {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.7;
        }
    }
    
    /* Mobile enhancements */
    @media (max-width: 480px) {
        .notification-toast {
            right: 16px !important;
            left: 16px !important;
            max-width: none !important;
            transform: translateY(-100px) !important;
        }
        
        .notification-toast.show {
            transform: translateY(0) !important;
        }
        
        .help-widget {
            bottom: 80px !important;
        }
        
        .empty-state {
            padding: 32px 16px !important;
        }
        
        .empty-state-icon {
            width: 80px !important;
            height: 80px !important;
            font-size: 32px !important;
        }
        
        .document-type {
            font-size: 10px !important;
        }
    }
    
    /* Print styles */
    @media print {
        .help-widget,
        .filter-bar,
        .header-actions,
        .breadcrumb-section {
            display: none !important;
        }
        
        .coming-soon {
            page-break-before: always;
        }
    }
    
    /* High contrast mode support */
    @media (prefers-contrast: high) {
        :root {
            --border-color: #000000;
            --text-secondary: #000000;
        }
    }
    
    /* Reduced motion support */
    @media (prefers-reduced-motion: reduce) {
        * {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
        
        .empty-state-icon,
        .page-icon,
        .priority-high {
            animation: none;
        }
    }
</style>

@endsection