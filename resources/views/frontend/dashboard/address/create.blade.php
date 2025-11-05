
@extends('frontend.layouts.master')

@section('title')
{{ $settings->site_name }} || Create Address
@endsection

@section('content')
<style>
    * {
        box-sizing: border-box;
    }
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    #wsus__breadcrumb {
        background: transparent;
        padding: 20px 0;
    }
    .wsus_breadcrumb_overlay {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 15px 25px;
        border: 1px solid rgba(255,255,255,0.2);
    }
    #wsus__breadcrumb h4 {
        color: white;
        font-size: 24px;
        font-weight: 600;
        margin: 0;
        text-transform: capitalize;
    }
    #wsus__breadcrumb ul {
        display: flex;
        align-items: center;
        gap: 10px;
        list-style: none;
        padding: 0;
        margin: 10px 0 0 0;
    }
    #wsus__breadcrumb ul li {
        color: rgba(255,255,255,0.8);
        font-size: 14px;
    }
    #wsus__breadcrumb ul li a {
        color: rgba(255,255,255,0.9);
        text-decoration: none;
        transition: all 0.3s ease;
    }
    #wsus__breadcrumb ul li a:hover {
        color: #ffd700;
    }
    #wsus__breadcrumb ul li::after {
        content: '>';
        margin-left: 10px;
        color: rgba(255,255,255,0.5);
    }
    #wsus__breadcrumb ul li:last-child::after {
        display: none;
    }
    #wsus__dashboard {
        padding: 40px 0 80px;
        background: transparent;
    }
    .dashboard_content {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
        position: relative;
    }
    .dashboard-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 30px 40px;
        color: white;
        position: relative;
        overflow: hidden;
    }
    .dashboard-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        animation: pulse 4s infinite;
    }
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.7; }
        50% { transform: scale(1.1); opacity: 0.3; }
    }
    .dashboard-header h3 {
        font-size: 32px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 15px;
        position: relative;
        z-index: 2;
    }
    .form-description {
        margin-top: 15px;
        opacity: 0.9;
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .wsus__dashboard_add {
        padding: 40px;
    }
    /* Form Steps Indicator */
    .form-steps {
        display: flex;
        justify-content: center;
        margin-bottom: 40px;
        position: relative;
    }
    .form-steps::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 2px;
        background: #e9ecef;
        transform: translateY(-50%);
        z-index: 1;
    }
    .form-step {
        background: white;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: #6c757d;
        border: 3px solid #e9ecef;
        position: relative;
        z-index: 2;
        transition: all 0.3s ease;
    }
    .form-step.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: #667eea;
        transform: scale(1.1);
    }
    .form-step.completed {
        background: #28a745;
        color: white;
        border-color: #28a745;
    }
    /* Modern Form Styling */
    .form-section {
        margin-bottom: 35px;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.6s ease;
    }
    .form-section.show {
        opacity: 1;
        transform: translateY(0);
    }
    .section-title {
        color: #2c3e50;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f1f3f4;
    }
    .section-title i {
        color: #667eea;
        font-size: 18px;
        background: rgba(102, 126, 234, 0.1);
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .wsus__add_address_single {
        margin-bottom: 25px;
        position: relative;
    }
    .wsus__add_address_single label {
        color: #2c3e50;
        font-weight: 600;
        font-size: 14px;
        text-transform: capitalize;
        margin-bottom: 8px;
        display: block;
        transition: color 0.3s ease;
    }
    .wsus__add_address_single label b {
        color: #e74c3c;
        font-weight: 700;
    }
    .wsus__add_address_single input,
    .wsus__add_address_single select {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 16px;
        background: #f8f9fa;
        transition: all 0.3s ease;
        color: #2c3e50;
        font-weight: 500;
    }
    .wsus__add_address_single input:focus,
    .wsus__add_address_single select:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        transform: translateY(-1px);
    }
    .wsus__add_address_single input::placeholder {
        color: #adb5bd;
        font-weight: 400;
    }
    .wsus__add_address_single.focused label {
        color: #667eea;
    }
    /* Field Icons */
    .field-with-icon {
        position: relative;
    }
    .field-with-icon i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #667eea;
        z-index: 2;
    }
    .field-with-icon input {
        padding-left: 45px;
    }
    /* Select Dropdown Styling */
    .wsus__topbar_select {
        position: relative;
    }
    .wsus__topbar_select select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 16px center;
        background-repeat: no-repeat;
        background-size: 16px;
        padding-right: 50px;
    }
    /* Address Type Selection */
    .address-type-selection {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 15px;
        margin-bottom: 25px;
    }
    .address-type-option {
        position: relative;
    }
    .address-type-option input[type="radio"] {
        display: none;
    }
    .address-type-option label {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 20px 15px;
        border: 2px solid #e9ecef;
        border-radius: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #f8f9fa;
        text-align: center;
        font-weight: 600;
        color: #6c757d;
        margin-bottom: 0;
    }
    .address-type-option input[type="radio"]:checked + label {
        border-color: #667eea;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        color: #667eea;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
    }
    .address-type-option label i {
        font-size: 24px;
        margin-bottom: 8px;
    }
    /* Form Validation */
    .form-group.error input,
    .form-group.error select {
        border-color: #e74c3c;
        background: #fdf2f2;
    }
    .form-group.success input,
    .form-group.success select {
        border-color: #27ae60;
        background: #f0fff4;
    }
    .error-message {
        color: #e74c3c;
        font-size: 12px;
        margin-top: 5px;
        display: none;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .form-group.error .error-message {
        display: flex;
    }
    .success-message {
        color: #27ae60;
        font-size: 12px;
        margin-top: 5px;
        display: none;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .form-group.success .success-message {
        display: flex;
    }
    /* Progress Bar */
    .form-progress {
        background: #f8f9fa;
        height: 8px;
        border-radius: 4px;
        margin-bottom: 30px;
        overflow: hidden;
        position: relative;
    }
    .form-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        border-radius: 4px;
        transition: width 0.5s ease;
        width: 0%;
    }
    .progress-text {
        text-align: center;
        font-size: 14px;
        color: #6c757d;
        margin-top: 10px;
        font-weight: 500;
    }
    /* Address Preview Card */
    .address-preview-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: 2px dashed #dee2e6;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
        opacity: 0;
        transform: translateY(10px);
        transition: all 0.5s ease;
    }
    .address-preview-card.show {
        opacity: 1;
        transform: translateY(0);
    }
    .preview-title {
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 18px;
    }
    .preview-content {
        color: #6c757d;
        line-height: 1.6;
        font-size: 15px;
    }
    .preview-content strong {
        color: #2c3e50;
        display: block;
        margin-bottom: 5px;
    }
    /* Action Buttons */
    .form-actions {
        display: flex;
        gap: 15px;
        justify-content: space-between;
        padding-top: 30px;
        border-top: 2px solid #f1f3f4;
        margin-top: 40px;
        align-items: center;
    }
    .action-buttons {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }
    .common_btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 15px 35px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        min-width: 160px;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    .common_btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        color: white;
        text-decoration: none;
    }
    .common_btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
    .btn-secondary {
        background: white;
        color: #667eea;
        border: 2px solid #667eea;
    }
    .btn-secondary:hover {
        background: #667eea;
        color: white;
    }
    /* Loading State */
    .btn-loading {
        position: relative;
        color: transparent !important;
    }
    .btn-loading::after {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        top: 50%;
        left: 50%;
        margin-left: -10px;
        margin-top: -10px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 0.8s linear infinite;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    /* Quick Fill Section */
    .quick-fill-section {
        background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 30px;
        border: 1px solid #e1f5fe;
    }
    .quick-fill-title {
        color: #1976D2;
        font-weight: 700;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .quick-fill-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .quick-fill-btn {
        background: white;
        color: #1976D2;
        border: 1px solid #2196F3;
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        position: relative;
        overflow: hidden;
    }
    .quick-fill-btn:hover {
        background: #2196F3;
        color: white;
        text-decoration: none;
    }
    /* Auto-save Indicator */
    .auto-save-indicator {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: #28a745;
        color: white;
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.3s ease;
        z-index: 1000;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .auto-save-indicator.show {
        opacity: 1;
        transform: translateY(0);
    }
    /* Character Counter */
    .char-counter {
        font-size: 11px;
        color: #adb5bd;
        text-align: right;
        margin-top: 5px;
    }
    .char-counter.warning {
        color: #ffc107;
    }
    .char-counter.danger {
        color: #dc3545;
    }
    /* Dark Mode */
    .dark-mode {
        background: linear-gradient(135deg, #2c3e50 0%, #4a5568 100%);
    }
    .dark-mode .dashboard_content,
    .dark-mode .address-form-container,
    .dark-mode .address-preview-card,
    .dark-mode .quick-fill-section {
        background: #2d3748;
        color: #e2e8f0;
        border-color: #4a5568;
    }
    .dark-mode .wsus_breadcrumb_overlay {
        background: rgba(0,0,0,0.5);
        border-color: #4a5568;
    }
    .dark-mode .wsus__add_address_single input,
    .dark-mode .wsus__add_address_single select {
        background: #4a5568;
        color: #e2e8f0;
        border-color: #718096;
    }
    .dark-mode .wsus__add_address_single input:focus,
    .dark-mode .wsus__add_address_single select:focus {
        background: #2d3748;
        border-color: #667eea;
    }
    .dark-mode .section-title,
    .dark-mode .preview-title,
    .dark-mode .wsus__add_address_single label {
        color: #e2e8f0;
    }
    .dark-mode .address-type-option label {
        background: #4a5568;
        color: #e2e8f0;
        border-color: #718096;
    }
    .dark-mode .address-type-option input[type="radio"]:checked + label {
        border-color: #667eea;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.2) 0%, rgba(118, 75, 162, 0.2) 100%);
        color: #e2e8f0;
    }
    .dark-mode .quick-fill-section {
        background: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
        border-color: #718096;
    }
    .dark-mode .quick-fill-btn {
        background: #4a5568;
        color: #e2e8f0;
        border-color: #718096;
    }
    .dark-mode .quick-fill-btn:hover {
        background: #667eea;
        color: white;
    }
    .dark-mode .form-progress {
        background: #4a5568;
    }
    .dark-mode .form-step {
        background: #4a5568;
        color: #e2e8f0;
        border-color: #718096;
    }
    .dark-mode .form-step.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: #667eea;
        color: white;
    }
    .dark-mode .form-step.completed {
        background: #28a745;
        border-color: #28a745;
        color: white;
    }
    .dark-mode-toggle {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #667eea;
        color: white;
        border: none;
        font-size: 20px;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
        z-index: 1000;
    }
    .dark-mode-toggle:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    }
    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .dashboard-header {
            padding: 25px 20px;
        }
        .wsus__dashboard_add {
            padding: 20px;
        }
        .form-actions {
            flex-direction: column;
            gap: 10px;
        }
        .action-buttons {
            flex-direction: column;
            width: 100%;
        }
        .common_btn,
        .btn-secondary {
            width: 100%;
        }
        .form-steps {
            flex-direction: column;
            gap: 15px;
            align-items: center;
        }
        .form-steps::before {
            display: none;
        }
        .address-type-selection {
            grid-template-columns: 1fr;
        }
        .quick-fill-buttons {
            flex-direction: column;
        }
        .quick-fill-btn {
            width: 100%;
            text-align: center;
        }
    }
    /* Print styles */
    @media print {
        .dashboard_content,
        .address-form-container,
        .quick-fill-section {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }
        .common_btn,
        .btn-secondary,
        .auto-save-indicator,
        .form-steps,
        .dark-mode-toggle,
        .quick-fill-section {
            display: none !important;
        }
        .wsus__add_address_single input,
        .wsus__add_address_single select {
            border: none !important;
            background: transparent !important;
            font-weight: bold !important;
        }
    }
</style>

<!--=============================
    BREADCRUMB START
==============================-->
<!-- <section id="wsus__breadcrumb">
    <div class="wsus_breadcrumb_overlay">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h4><i class="fas fa-user-circle me-2"></i>User Dashboard</h4>
                    <ul>
                        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a></li>
                        <li><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                        <li><a href="{{ route('user.address.index') }}">Addresses</a></li>
                        <li><a href="#">Add New</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section> -->
<!--=============================
    BREADCRUMB END
==============================-->

<!--=============================
    DASHBOARD START
==============================-->
<section id="wsus__dashboard">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-3 col-xxl-3 col-lg-3">
                @include('frontend.dashboard.layouts.sidebar')
            </div>
            <div class="col-xl-9 col-xxl-9 col-lg-9">
                <div class="dashboard_content fade-in">
                    <!-- Dashboard Header -->
                    <div class="dashboard-header">
                        <h3><i class="fas fa-plus-circle"></i> Add New Address</h3>
                        <p class="form-description">
                            <i class="fas fa-info-circle"></i>
                            Add a new delivery address to your account
                        </p>
                    </div>
                    <div class="wsus__dashboard_add wsus__add_address slide-in">
                        <!-- Form Progress -->
                        <div class="form-progress">
                            <div class="form-progress-bar" id="formProgress"></div>
                        </div>
                        <div class="progress-text">
                            <span id="progressText">Get started by selecting an address type</span>
                        </div>
                        <!-- Form Steps Indicator -->
                        <div class="form-steps">
                            <div class="form-step active" data-step="1">1</div>
                            <div class="form-step" data-step="2">2</div>
                            <div class="form-step" data-step="3">3</div>
                        </div>
                        <!-- Auto-save Indicator -->
                        <div class="auto-save-indicator" id="autoSaveIndicator">
                            <i class="fas fa-cloud-upload-alt"></i>
                            Draft saved automatically
                        </div>
                        <!-- Quick Fill Section -->
                        <div class="quick-fill-section">
                            <div class="quick-fill-title">
                                <i class="fas fa-bolt"></i>
                                Quick Fill
                            </div>
                            <div class="quick-fill-buttons">
                                <button type="button" class="quick-fill-btn" onclick="fillSampleData('home')">
                                    <i class="fas fa-home me-1"></i>Sample Home
                                </button>
                                <button type="button" class="quick-fill-btn" onclick="fillSampleData('office')">
                                    <i class="fas fa-building me-1"></i>Sample Office
                                </button>
                                <button type="button" class="quick-fill-btn" onclick="detectLocation()">
                                    <i class="fas fa-crosshairs me-1"></i>Use My Location
                                </button>
                            </div>
                        </div>
                        <div class="address-form-container">
                            <form action="{{ route('user.address.store') }}" method="POST" id="addressForm">
                                @csrf
                                <!-- Step 1: Address Type Selection -->
                                <div class="form-section show" data-step="1">
                                    <div class="section-title">
                                        <i class="fas fa-home"></i>
                                        Select Address Type
                                    </div>
                                    <div class="address-type-selection">
                                        <div class="address-type-option">
                                            <input type="radio" name="type" value="home" id="type-home" {{ old('type', 'home') == 'home' ? 'checked' : '' }}>
                                            <label for="type-home">
                                                <i class="fas fa-home"></i>
                                                Home
                                            </label>
                                        </div>
                                        <div class="address-type-option">
                                            <input type="radio" name="type" value="office" id="type-office" {{ old('type') == 'office' ? 'checked' : '' }}>
                                            <label for="type-office">
                                                <i class="fas fa-building"></i>
                                                Office
                                            </label>
                                        </div>
                                        <div class="address-type-option">
                                            <input type="radio" name="type" value="other" id="type-other" {{ old('type') == 'other' ? 'checked' : '' }}>
                                            <label for="type-other">
                                                <i class="fas fa-map-marker-alt"></i>
                                                Other
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <!-- Step 2: Personal Information -->
                                <div class="form-section" data-step="2">
                                    <div class="section-title">
                                        <i class="fas fa-user"></i>
                                        Personal Information
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-6 col-md-6">
                                            <div class="wsus__add_address_single form-group field-with-icon">
                                                <label>Full Name <b>*</b></label>
                                                <i class="fas fa-user"></i>
                                                <input type="text"
                                                       placeholder="Enter your full name"
                                                       name="name"
                                                       value="{{ old('name', Auth::user()->name) }}"
                                                       required
                                                       data-validate="name"
                                                       maxlength="50">
                                                <div class="error-message">
                                                    <i class="fas fa-exclamation-circle"></i>
                                                    Please enter a valid name (2-50 characters)
                                                </div>
                                                <div class="success-message">
                                                    <i class="fas fa-check-circle"></i>
                                                    Name looks good!
                                                </div>
                                                <div class="char-counter">0/50</div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-md-6">
                                            <div class="wsus__add_address_single form-group field-with-icon">
                                                <label>Email Address</label>
                                                <i class="fas fa-envelope"></i>
                                                <input type="email"
                                                       placeholder="Enter your email"
                                                       name="email"
                                                       value="{{ old('email', Auth::user()->email) }}"
                                                       data-validate="email">
                                                <div class="error-message">
                                                    <i class="fas fa-exclamation-circle"></i>
                                                    Please enter a valid email address
                                                </div>
                                                <div class="success-message">
                                                    <i class="fas fa-check-circle"></i>
                                                    Email format is valid!
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-md-6">
                                            <div class="wsus__add_address_single form-group field-with-icon">
                                                <label>Phone Number <b>*</b></label>
                                                <i class="fas fa-phone"></i>
                                                <input type="text"
                                                       placeholder="Enter your phone number"
                                                       name="phone"
                                                       value="{{ old('phone') }}"
                                                       required
                                                       data-validate="phone"
                                                       maxlength="15">
                                                <div class="error-message">
                                                    <i class="fas fa-exclamation-circle"></i>
                                                    Please enter a valid phone number
                                                </div>
                                                <div class="success-message">
                                                    <i class="fas fa-check-circle"></i>
                                                    Phone number is valid!
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Step 3: Location Information -->
                                <div class="form-section" data-step="3">
                                    <div class="section-title">
                                        <i class="fas fa-map-marker-alt"></i>
                                        Location Details
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-6 col-md-6">
                                            <div class="wsus__add_address_single form-group">
                                                <label>Country <b>*</b></label>
                                                <div class="wsus__topbar_select">
                                                    <select class="select_2" name="country" required data-validate="country">
                                                        <option value="">Select Country</option>
                                                        @foreach (config('settings.country_list') as $country)
                                                            <option value="{{ $country }}" {{ old('country') == $country ? 'selected' : '' }}>{{ $country }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="error-message">
                                                    <i class="fas fa-exclamation-circle"></i>
                                                    Please select a country
                                                </div>
                                                <div class="success-message">
                                                    <i class="fas fa-check-circle"></i>
                                                    Country selected!
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-md-6">
                                            <div class="wsus__add_address_single form-group field-with-icon">
                                                <label>State / Province <b>*</b></label>
                                                <i class="fas fa-map"></i>
                                                <input type="text"
                                                       placeholder="Enter state or province"
                                                       name="state"
                                                       value="{{ old('state') }}"
                                                       required
                                                       data-validate="state"
                                                       maxlength="30">
                                                <div class="error-message">
                                                    <i class="fas fa-exclamation-circle"></i>
                                                    Please enter a valid state (2-30 characters)
                                                </div>
                                                <div class="success-message">
                                                    <i class="fas fa-check-circle"></i>
                                                    State looks good!
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-md-6">
                                            <div class="wsus__add_address_single form-group field-with-icon">
                                                <label>City <b>*</b></label>
                                                <i class="fas fa-city"></i>
                                                <input type="text"
                                                       placeholder="Enter city"
                                                       name="city"
                                                       value="{{ old('city') }}"
                                                       required
                                                       data-validate="city"
                                                       maxlength="30">
                                                <div class="error-message">
                                                    <i class="fas fa-exclamation-circle"></i>
                                                    Please enter a valid city (2-30 characters)
                                                </div>
                                                <div class="success-message">
                                                    <i class="fas fa-check-circle"></i>
                                                    City looks good!
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-md-6">
                                            <div class="wsus__add_address_single form-group field-with-icon">
                                                <label>ZIP / Postal Code <b>*</b></label>
                                                <i class="fas fa-mail-bulk"></i>
                                                <input type="text"
                                                       placeholder="Enter ZIP code"
                                                       name="zip"
                                                       value="{{ old('zip') }}"
                                                       required
                                                       data-validate="zip"
                                                       maxlength="10">
                                                <div class="error-message">
                                                    <i class="fas fa-exclamation-circle"></i>
                                                    Please enter a valid ZIP code
                                                </div>
                                                <div class="success-message">
                                                    <i class="fas fa-check-circle"></i>
                                                    ZIP code is valid!
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="wsus__add_address_single form-group field-with-icon">
                                                <label>Street Address <b>*</b></label>
                                                <i class="fas fa-road"></i>
                                                <input type="text"
                                                       placeholder="Enter complete address"
                                                       name="address"
                                                       value="{{ old('address') }}"
                                                       required
                                                       data-validate="address"
                                                       maxlength="100">
                                                <div class="error-message">
                                                    <i class="fas fa-exclamation-circle"></i>
                                                    Please enter a complete address (5-100 characters)
                                                </div>
                                                <div class="success-message">
                                                    <i class="fas fa-check-circle"></i>
                                                    Address looks complete!
                                                </div>
                                                <div class="char-counter">0/100</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Address Preview -->
                                <div class="address-preview-card" id="addressPreview">
                                    <div class="preview-title">
                                        <i class="fas fa-eye"></i>
                                        Address Preview
                                    </div>
                                    <div class="preview-content" id="previewContent">
                                        Complete the form to see your address preview
                                    </div>
                                </div>
                                <!-- Form Actions -->
                                <div class="form-actions">
                                    <div class="form-completion-info">
                                        <span id="completionText">
                                            <i class="fas fa-tasks me-2"></i>0% completed
                                        </span>
                                    </div>
                                    <div class="action-buttons">
                                        <a href="{{ route('user.address.index') }}" class="common_btn btn-secondary">
                                            <i class="fas fa-arrow-left"></i>
                                            Back to Addresses
                                        </a>
                                        <button type="submit" class="common_btn" id="submitBtn" disabled>
                                            <i class="fas fa-plus-circle"></i>
                                            Create Address
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--=============================
    DASHBOARD END
==============================-->
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('addressForm');
    const progressBar = document.getElementById('formProgress');
    const progressText = document.getElementById('progressText');
    const autoSaveIndicator = document.getElementById('autoSaveIndicator');
    const addressPreview = document.getElementById('addressPreview');
    const previewContent = document.getElementById('previewContent');
    const submitBtn = document.getElementById('submitBtn');
    const completionText = document.getElementById('completionText');

    // Form validation rules
    const validationRules = {
        name: (value) => value.trim().length >= 2 && value.trim().length <= 50,
        email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) || value.trim() === '',
        phone: (value) => /^[\+]?[0-9][\d\s\-\(\)]{8,15}$/.test(value.replace(/[\s\-\(\)]/g, '')),
        country: (value) => value.trim() !== '',
        state: (value) => value.trim().length >= 2 && value.trim().length <= 30,
        city: (value) => value.trim().length >= 2 && value.trim().length <= 30,
        zip: (value) => /^[0-9A-Za-z\s\-]{3,10}$/.test(value.replace(/[\s\-]/g, '')),
        address: (value) => value.trim().length >= 5 && value.trim().length <= 100
    };

    // Sample data for quick fill
    const sampleData = {
        home: {
            name: 'John Doe',
            email: 'john.doe@example.com',
            phone: '+1 (555) 123-4567',
            country: 'United States',
            state: 'California',
            city: 'Los Angeles',
            zip: '90210',
            address: '123 Hollywood Blvd, Apt 5A'
        },
        office: {
            name: 'John Doe',
            email: 'john.doe@company.com',
            phone: '+1 (555) 987-6543',
            country: 'United States',
            state: 'New York',
            city: 'New York',
            zip: '10001',
            address: '456 Business Ave, Suite 100'
        }
    };

    // Initialize form
    updateProgress();
    showFormSection(1);
    updateCharCounters();

    // Add focus/blur effects
    document.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('focus', function() {
            this.closest('.wsus__add_address_single').classList.add('focused');
        });
        input.addEventListener('blur', function() {
            this.closest('.wsus__add_address_single').classList.remove('focused');
            validateField(this);
        });
        input.addEventListener('input', function() {
            validateField(this);
            updateProgress();
            updatePreview();
            updateCharCounter(this);
            showAutoSave();
        });
    });

    // Address type selection
    document.querySelectorAll('input[name="type"]').forEach(radio => {
        radio.addEventListener('change', function() {
            updateProgress();
            updatePreview();
            showAutoSave();
            showFormSection(2);
        });
    });

    // Character counter
    function updateCharCounter(input) {
        const maxLength = input.maxLength;
        const currentLength = input.value.length;
        const counter = input.parentNode.querySelector('.char-counter');
        if (counter) {
            counter.textContent = `${currentLength}/${maxLength}`;
            counter.className = 'char-counter';
            if (currentLength > maxLength * 0.8) {
                counter.classList.add('warning');
            }
            if (currentLength > maxLength * 0.95) {
                counter.classList.add('danger');
            }
        }
    }

    function updateCharCounters() {
        document.querySelectorAll('input[maxlength]').forEach(input => {
            updateCharCounter(input);
        });
    }

    // Field validation
    function validateField(field) {
        const formGroup = field.closest('.form-group');
        if (!formGroup) return;
        const validateType = field.dataset.validate;
        const value = field.value;
        if (validateType && validationRules[validateType]) {
            const isValid = validationRules[validateType](value);
            if (value.trim() === '' && !field.required) {
                formGroup.classList.remove('error', 'success');
            } else if (isValid) {
                formGroup.classList.remove('error');
                formGroup.classList.add('success');
            } else {
                formGroup.classList.remove('success');
                formGroup.classList.add('error');
            }
        }
    }

    // Show form section with animation
    function showFormSection(stepNumber) {
        const sections = document.querySelectorAll('.form-section');
        const steps = document.querySelectorAll('.form-step');
        sections.forEach((section, index) => {
            const sectionStep = parseInt(section.dataset.step);
            if (sectionStep <= stepNumber) {
                setTimeout(() => {
                    section.classList.add('show');
                }, (sectionStep - 1) * 200);
            }
        });
        steps.forEach((step, index) => {
            const stepNum = parseInt(step.dataset.step);
            if (stepNum < stepNumber) {
                step.classList.add('completed');
                step.classList.remove('active');
            } else if (stepNum === stepNumber) {
                step.classList.add('active');
                step.classList.remove('completed');
            } else {
                step.classList.remove('active', 'completed');
            }
        });
    }

    // Update form progress
    function updateProgress() {
        const requiredFields = form.querySelectorAll('[required]');
        const filledFields = Array.from(requiredFields).filter(field => {
            if (field.type === 'radio') {
                return form.querySelector(`input[name="${field.name}"]:checked`) !== null;
            }
            return field.value.trim() !== '';
        });
        const validFields = Array.from(requiredFields).filter(field => {
            const formGroup = field.closest('.form-group');
            return formGroup && formGroup.classList.contains('success');
        });
        const progress = (filledFields.length / requiredFields.length) * 100;
        const validProgress = (validFields.length / requiredFields.length) * 100;
        progressBar.style.width = `${progress}%`;
        progressText.textContent = progress === 100 ? 'Form completed - ready to submit!' : `${Math.round(progress)}% completed`;
        completionText.innerHTML = `<i class="fas fa-tasks me-2"></i>${Math.round(progress)}% completed`;
        if (validProgress === 100) {
            submitBtn.disabled = false;
            submitBtn.style.opacity = '1';
        } else {
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.6';
        }
        if (progress >= 25) showFormSection(2);
        if (progress >= 60) showFormSection(3);
    }

    // Update address preview
    function updatePreview() {
        const name = form.querySelector('[name="name"]').value;
        const address = form.querySelector('[name="address"]').value;
        const city = form.querySelector('[name="city"]').value;
        const state = form.querySelector('[name="state"]').value;
        const zip = form.querySelector('[name="zip"]').value;
        const country = form.querySelector('[name="country"]').value;
        const phone = form.querySelector('[name="phone"]').value;
        const typeElement = form.querySelector('input[name="type"]:checked');
        const type = typeElement ? typeElement.value : '';
        if (name || address || city || state || zip || country || phone) {
            let preview = '';
            if (type) {
                preview += `<div style="display: inline-flex; align-items: center; gap: 5px; margin-bottom: 10px;">
                    <i class="fas fa-${type === 'home' ? 'home' : type === 'office' ? 'building' : 'map-marker-alt'}" style="color: #667eea;"></i>
                    <strong style="color: #667eea; text-transform: capitalize;">${type} Address</strong>
                </div><br>`;
            }
            if (name) preview += `<strong>${name}</strong><br>`;
            if (phone) preview += `<i class="fas fa-phone me-2" style="color: #6c757d; width: 16px;"></i>${phone}<br>`;
            if (address) preview += `<i class="fas fa-road me-2" style="color: #6c757d; width: 16px;"></i>${address}<br>`;
            if (city || state || zip) {
                preview += `<i class="fas fa-city me-2" style="color: #6c757d; width: 16px;"></i>${city ? city : ''}${state ? ', ' + state : ''}${zip ? ' ' + zip : ''}<br>`;
            }
            if (country) preview += `<i class="fas fa-globe me-2" style="color: #6c757d; width: 16px;"></i>${country}`;
            previewContent.innerHTML = preview;
            addressPreview.classList.add('show');
        } else {
            previewContent.innerHTML = 'Complete the form to see your address preview';
            addressPreview.classList.remove('show');
        }
    }

    // Show auto-save indicator
    let saveTimeout;
    function showAutoSave() {
        clearTimeout(saveTimeout);
        autoSaveIndicator.classList.add('show');
        saveTimeout = setTimeout(() => {
            autoSaveIndicator.classList.remove('show');
            const formData = new FormData(form);
            const data = {};
            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }
            localStorage.setItem('newAddressData', JSON.stringify(data));
        }, 2000);
    }

    // Phone number formatting
    const phoneInput = form.querySelector('[name="phone"]');
    phoneInput.addEventListener('input', function() {
        let value = this.value.replace(/[^0-9\s\-\+\(\)]/g, '');
        if (value.length >= 10) {
            value = value.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
        } else if (value.length >= 6) {
            value = value.replace(/(\d{3})(\d{3})/, '($1) $2-');
        } else if (value.length >= 3) {
            value = value.replace(/(\d{3})/, '($1) ');
        }
        this.value = value.slice(0, 15);
        updateCharCounter(this);
    });

    // ZIP code formatting
    const zipInput = form.querySelector('[name="zip"]');
    zipInput.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9A-Za-z\s\-]/g, '').slice(0, 10);
        updateCharCounter(this);
    });

    // Quick fill functions
    window.fillSampleData = function(type) {
        const data = sampleData[type];
        Object.keys(data).forEach(key => {
            const field = form.querySelector(`[name="${key}"]`);
            if (field) {
                field.value = data[key];
                validateField(field);
                updateCharCounter(field);
            }
        });
        const typeRadio = form.querySelector(`input[name="type"][value="${type}"]`);
        if (typeRadio) {
            typeRadio.checked = true;
        }
        updateProgress();
        updatePreview();
        showFormSection(3);
        showNotification(`Sample ${type} address filled!`, 'success');
    };

    // Detect location (placeholder)
    window.detectLocation = function() {
        if (navigator.geolocation) {
            showNotification('Detecting location...', 'info');
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    showNotification('Location detected! Please enter address manually for now.', 'info');
                },
                function(error) {
                    showNotification('Unable to detect location. Please enter manually.', 'error');
                }
            );
        } else {
            showNotification('Geolocation not supported. Please enter manually.', 'error');
        }
    };

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        let isValid = true;
        form.querySelectorAll('[data-validate]').forEach(field => {
            validateField(field);
            const formGroup = field.closest('.form-group');
            if (formGroup && formGroup.classList.contains('error')) {
                isValid = false;
            }
        });
        if (isValid) {
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;
            setTimeout(() => {
                form.submit();
            }, 1000);
        } else {
            showNotification('Please fix the errors in the form before submitting.', 'error');
            const firstError = form.querySelector('.form-group.error');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });

    // Load saved data on page load
    const savedData = localStorage.getItem('newAddressData');
    if (savedData) {
        try {
            const data = JSON.parse(savedData);
            Object.keys(data).forEach(key => {
                const field = form.querySelector(`[name="${key}"]`);
                if (field && field.type !== 'radio') {
                    field.value = data[key];
                    validateField(field);
                    updateCharCounter(field);
                } else if (field && field.type === 'radio' && field.value === data[key]) {
                    field.checked = true;
                }
            });
            updateProgress();
            updatePreview();
            showNotification('Draft loaded from previous session', 'info');
        } catch (e) {
            console.error('Error loading saved data:', e);
        }
    }

    // Clear saved data on successful submission
    window.addEventListener('beforeunload', function() {
        if (submitBtn.classList.contains('btn-loading')) {
            localStorage.removeItem('newAddressData');
        }
    });

    // Dark mode toggle
    let darkMode = localStorage.getItem('darkMode') === 'true';
    const darkModeToggle = document.createElement('button');
    darkModeToggle.className = 'dark-mode-toggle';
    darkModeToggle.innerHTML = `<i class="fas fa-${darkMode ? 'sun' : 'moon'}"></i>`;
    document.body.appendChild(darkModeToggle);
    
    function updateDarkMode() {
        if (darkMode) {
            document.body.classList.add('dark-mode');
            darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
        } else {
            document.body.classList.remove('dark-mode');
            darkModeToggle.innerHTML = '<i class="fas fa-moon"></i>';
        }
    }
    
    darkModeToggle.addEventListener('click', () => {
        darkMode = !darkMode;
        localStorage.setItem('darkMode', darkMode);
        updateDarkMode();
    });
    
    updateDarkMode();

    // Ripple effect for buttons
    document.querySelectorAll('.common_btn, .btn-secondary, .quick-fill-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            if (this.disabled) return;
            if (this.querySelector('.ripple')) return;
            const ripple = document.createElement('span');
            ripple.classList.add('ripple');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            ripple.style.width = ripple.style.height = `${size}px`;
            ripple.style.left = `${x}px`;
            ripple.style.top = `${y}px`;
            ripple.style.position = 'absolute';
            ripple.style.background = 'rgba(255, 255, 255, 0.5)';
            ripple.style.borderRadius = '50%';
            ripple.style.transform = 'scale(0)';
            ripple.style.animation = 'ripple 0.6s linear';
            ripple.style.pointerEvents = 'none';
            if (getComputedStyle(this).position !== 'absolute' && getComputedStyle(this).position !== 'fixed') {
                this.style.position = 'relative';
            }
            this.style.overflow = 'hidden';
            this.appendChild(ripple);
            ripple.addEventListener('animationend', () => {
                ripple.remove();
            });
        });
    });

    // CSS for ripple effect
    const style = document.createElement('style');
    style.textContent = `
        .ripple {
            position: absolute;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            transform: scale(0);
            animation: ripple 0.6s linear;
            pointer-events: none;
        }
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);

    // Notification function
    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#d4edda' : type === 'info' ? '#d1ecf1' : '#f8d7da'};
            color: ${type === 'success' ? '#155724' : type === 'info' ? '#0c5460' : '#721c24'};
            padding: 15px 20px;
            border-radius: 10px;
            border-left: 4px solid ${type === 'success' ? '#28a745' : type === 'info' ? '#17a2b8' : '#dc3545'};
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            z-index: 9999;
            max-width: 350px;
            transform: translateX(100%);
            transition: transform 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        `;
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'info' ? 'info-circle' : 'exclamation-circle'}"></i>
            <span>${message}</span>
            <button style="
                background: none;
                border: none;
                color: inherit;
                font-size: 18px;
                cursor: pointer;
                margin-left: auto;
                opacity: 0.7;
            ">&times;</button>
        `;
        document.body.appendChild(notification);
        notification.querySelector('button').addEventListener('click', () => notification.remove());
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);
        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => notification.remove(), 300);
        }, 4000);
    }

    // Server-side notifications
    @if(session('success'))
        showNotification('{{ session('success') }}', 'success');
        localStorage.removeItem('newAddressData');
    @endif
    @if(session('error'))
        showNotification('{{ session('error') }}', 'error');
    @endif
    @if($errors->any())
        @foreach($errors->all() as $error)
            showNotification('{{ $error }}', 'error');
        @endforeach
    @endif

    // Initialize Select2 for country dropdown
    if (typeof jQuery !== 'undefined' && jQuery.fn.select2) {
        jQuery('.select_2').select2({
            placeholder: 'Select Country',
            width: '100%',
            dropdownParent: jQuery('.wsus__topbar_select')
        });
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            if (form.offsetParent !== null) {
                submitBtn.click();
            }
        }
        if (e.key === 'Escape') {
            document.querySelectorAll('input:focus, select:focus').forEach(field => field.blur());
        }
    });

    // Track form analytics
    function trackFormEvent(action, field = null) {
        console.log(`Form ${action}`, { field, timestamp: new Date() });
    }

    document.querySelectorAll('input, select').forEach(field => {
        field.addEventListener('focus', () => trackFormEvent('field_focus', field.name));
    });

    form.addEventListener('submit', () => trackFormEvent('form_submit'));

    // Animate form sections on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animation = 'fadeInUp 0.6s ease-out';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    document.querySelectorAll('.form-section').forEach(section => {
        observer.observe(section);
    });
});
</script>
@endpush
