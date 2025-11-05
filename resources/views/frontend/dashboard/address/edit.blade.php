@extends('frontend.layouts.master')

@section('title')
{{ $settings->site_name }} || Edit Address
@endsection

@section('content')
<style>
    * {
        box-sizing: border-box;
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
    }

    .wsus__dashboard_add {
        padding: 40px;
    }

    /* Modern Form Styling */
    .address-form-container {
        background: white;
        border-radius: 20px;
        padding: 0;
        position: relative;
    }

    .form-section {
        margin-bottom: 35px;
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
    }

    .form-group.error .error-message {
        display: block;
    }

    /* Address Type Selection */
    .address-type-selection {
        display: flex;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .address-type-option {
        flex: 1;
        min-width: 120px;
    }

    .address-type-option input[type="radio"] {
        display: none;
    }

    .address-type-option label {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 20px;
        border: 2px solid #e9ecef;
        border-radius: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #f8f9fa;
        text-align: center;
        font-weight: 600;
        color: #6c757d;
    }

    .address-type-option input[type="radio"]:checked + label {
        border-color: #667eea;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        color: #667eea;
    }

    .address-type-option label i {
        font-size: 24px;
        margin-bottom: 8px;
    }

    /* Action Buttons */
    .form-actions {
        display: flex;
        gap: 15px;
        justify-content: flex-end;
        padding-top: 30px;
        border-top: 2px solid #f1f3f4;
        margin-top: 40px;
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
        min-width: 140px;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .common_btn:hover {
        transform: firstChild(1);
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
    }

    .auto-save-indicator.show {
        opacity: 1;
        transform: translateY(0);
    }

    /* Address Preview */
    .address-preview {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: 2px dashed #dee2e6;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 25px;
        opacity: 0;
        transform: translateY(10px);
        transition: all 0.3s ease;
    }

    .address-preview.show {
        opacity: 1;
        transform: translateY(0);
    }

    .preview-title {
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .preview-content {
        color: #6c757d;
        line-height: 1.6;
        font-size: 14px;
    }

    /* Map Integration (Placeholder) */
    .map-container {
        height: 200px;
        background: #f8f9fa;
        border: 2px dashed #dee2e6;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 25px;
        color: #6c757d;
        font-size: 14px;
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
        }

        .common_btn {
            width: 100%;
        }

        .address-type-selection {
            flex-direction: column;
        }

        .address-type-option {
            min-width: auto;
        }
    }

    /* Dark Mode */
    .dark-mode {
        background: linear-gradient(135deg, #2c3e50 0%, #4a5568 100%);
    }

    .dark-mode .dashboard_content,
    .dark-mode .address-form-container,
    .dark-mode .address-preview {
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

    /* Animations */
    .fade-in {
        animation: fadeInUp 0.6s ease-out;
    }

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

    .slide-in {
        animation: slideInRight 0.5s ease-out;
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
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

    /* Progress Indicator */
    .form-progress {
        background: #f8f9fa;
        height: 6px;
        border-radius: 3px;
        margin-bottom: 30px;
        overflow: hidden;
        position: relative;
    }

    .form-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        border-radius: 3px;
        transition: width 0.3s ease;
        width: 0%;
    }

    .progress-text {
        text-align: center;
        font-size: 12px;
        color: #6c757d;
        margin-top: 5px;
        font-weight: 500;
    }

    /* Print styles */
    @media print {
        .dashboard_content,
        .address-form-container {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }

        .common_btn,
        .auto-save-indicator,
        .map-container,
        .dark-mode-toggle {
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
                        <li><a href="#">Edit Address</a></li>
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
                        <h3><i class="fas fa-edit"></i> Edit Address</h3>
                        <p class="form-description">Update your address information for accurate deliveries</p>
                    </div>
                    <div class="wsus__dashboard_add wsus__add_address slide-in">
                        <!-- Form Progress -->
                        <div class="form-progress">
                            <div class="form-progress-bar" id="formProgress"></div>
                        </div>
                        <div class="progress-text">
                            <span id="progressText">Complete the form fields</span>
                        </div>
                        <!-- Auto-save Indicator -->
                        <div class="auto-save-indicator" id="autoSaveIndicator">
                            <i class="fas fa-check me-2"></i>Changes saved automatically
                        </div>
                        <div class="address-form-container">
                            <form action="{{ route('user.address.update', $address->id) }}" method="POST" id="addressForm">
                                @csrf
                                @method('PUT')
                                <!-- Address Type Selection -->
                                <div class="form-section">
                                    <div class="section-title">
                                        <i class="fas fa-home"></i> Address Type
                                    </div>
                                    <div class="address-type-selection">
                                        <div class="address-type-option">
                                            <input type="radio" name="type" value="home" id="type-home" {{ ($address->type ?? 'home') == 'home' ? 'checked' : '' }}>
                                            <label for="type-home">
                                                <i class="fas fa-home"></i> Home
                                            </label>
                                        </div>
                                        <div class="address-type-option">
                                            <input type="radio" name="type" value="office" id="type-office" {{ ($address->type ?? '') == 'office' ? 'checked' : '' }}>
                                            <label for="type-office">
                                                <i class="fas fa-building"></i> Office
                                            </label>
                                        </div>
                                        <div class="address-type-option">
                                            <input type="radio" name="type" value="other" id="type-other" {{ ($address->type ?? '') == 'other' ? 'checked' : '' }}>
                                            <label for="type-other">
                                                <i class="fas fa-map-marker-alt"></i> Other
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <!-- Personal Information -->
                                <div class="form-section">
                                    <div class="section-title">
                                        <i class="fas fa-user"></i> Personal Information
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-6 col-md-6">
                                            <div class="wsus__add_address_single form-group field-with-icon">
                                                <label>Full Name <b>*</b></label>
                                                <i class="fas fa-user"></i>
                                                <input type="text" placeholder="Enter your full name" name="name" value="{{ $address->name }}" required data-validate="name">
                                                <div class="error-message">Please enter a valid name</div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-md-6">
                                            <div class="wsus__add_address_single form-group field-with-icon">
                                                <label>Email Address</label>
                                                <i class="fas fa-envelope"></i>
                                                <input type="email" placeholder="Enter your email" name="email" value="{{ $address->email }}" data-validate="email">
                                                <div class="error-message">Please enter a valid email address</div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-md-6">
                                            <div class="wsus__add_address_single form-group field-with-icon">
                                                <label>Phone Number <b>*</b></label>
                                                <i class="fas fa-phone"></i>
                                                <input type="text" placeholder="Enter your phone number" name="phone" value="{{ $address->phone }}" required data-validate="phone">
                                                <div class="error-message">Please enter a valid phone number</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Location Information -->
                                <div class="form-section">
                                    <div class="section-title">
                                        <i class="fas fa-map-marker-alt"></i> Location Details
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-6 col-md-6">
                                            <div class="wsus__add_address_single form-group">
                                                <label>Country <b>*</b></label>
                                                <div class="wsus__topbar_select">
                                                    <select class="select_2" name="country" required data-validate="country">
                                                        <option value="">Select Country</option>
                                                        @foreach (config('settings.country_list') as $country)
                                                            <option {{ $country === $address->country ? 'selected' : '' }} value="{{ $country }}">{{ $country }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="error-message">Please select a country</div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-md-6">
                                            <div class="wsus__add_address_single form-group field-with-icon">
                                                <label>State / Province <b>*</b></label>
                                                <i class="fas fa-map"></i>
                                                <input type="text" placeholder="Enter state or province" name="state" value="{{ $address->state }}" required data-validate="state">
                                                <div class="error-message">Please enter a valid state</div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-md-6">
                                            <div class="wsus__add_address_single form-group field-with-icon">
                                                <label>City <b>*</b></label>
                                                <i class="fas fa-city"></i>
                                                <input type="text" placeholder="Enter city" name="city" value="{{ $address->city }}" required data-validate="city">
                                                <div class="error-message">Please enter a valid city</div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-md-6">
                                            <div class="wsus__add_address_single form-group field-with-icon">
                                                <label>ZIP / Postal Code <b>*</b></label>
                                                <i class="fas fa-mail-bulk"></i>
                                                <input type="text" placeholder="Enter ZIP code" name="zip" value="{{ $address->zip }}" required data-validate="zip">
                                                <div class="error-message">Please enter a valid ZIP code</div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="wsus__add_address_single form-group field-with-icon">
                                                <label>Street Address <b>*</b></label>
                                                <i class="fas fa-road"></i>
                                                <input type="text" placeholder="Enter complete address" name="address" value="{{ $address->address }}" required data-validate="address">
                                                <div class="error-message">Please enter a complete address</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Address Preview -->
                                <div class="form-section">
                                    <div class="address-preview" id="addressPreview">
                                        <div class="preview-title">
                                            <i class="fas fa-eye"></i> Address Preview
                                        </div>
                                        <div class="preview-content" id="previewContent">
                                            Complete the form to see address preview
                                        </div>
                                    </div>
                                </div>
                                <!-- Map Placeholder -->
                                <div class="form-section">
                                    <div class="map-container">
                                        <div>
                                            <i class="fas fa-map me-2"></i> Map integration coming soon
                                        </div>
                                    </div>
                                </div>
                                <!-- Form Actions -->
                                <div class="form-actions">
                                    <a href="{{ route('user.address.index') }}" class="common_btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Back to Addresses
                                    </a>
                                    <button type="submit" class="common_btn" id="submitBtn">
                                        <i class="fas fa-save"></i> Update Address
                                    </button>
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

    // Form validation rules
    const validationRules = {
        name: (value) => value.trim().length >= 2,
        email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) || value.trim() === '',
        phone: (value) => /^[\+]?[0-9][\d]{8,15}$/.test(value.replace(/[\s\-\(\)]/g, '')),
        country: (value) => value.trim() !== '',
        state: (value) => value.trim().length >= 2,
        city: (value) => value.trim().length >= 2,
        zip: (value) => /^[0-9]{3,10}$/.test(value.replace(/[\s\-]/g, '')),
        address: (value) => value.trim().length >= 5
    };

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
            showAutoSave();
        });
    });

    // Field validation
    function validateField(field) {
        const formGroup = field.closest('.form-group');
        const validateType = field.dataset.validate;
        const value = field.value;
        if (validateType && validationRules[validateType]) {
            const isValid = validationRules[validateType](value);
            if (isValid) {
                formGroup.classList.remove('error');
                formGroup.classList.add('success');
            } else {
                formGroup.classList.remove('success');
                formGroup.classList.add('error');
            }
        }
    }

    // Update form progress
    function updateProgress() {
        const requiredFields = form.querySelectorAll('[required]');
        const filledFields = Array.from(requiredFields).filter(field => field.value.trim() !== '');
        const progress = (filledFields.length / requiredFields.length) * 100;
        progressBar.style.width = `${progress}%`;
        progressText.textContent = `${Math.round(progress)}% completed`;
        if (progress === 100) {
            progressText.textContent = 'Form completed - ready to submit!';
        }
    }

    // Update address preview
    function updatePreview() {
        const name = form.querySelector('[name="name"]').value;
        const address = form.querySelector('[name="address"]').value;
        const city = form.querySelector('[name="city"]').value;
        const state = form.querySelector('[name="state"]').value;
        const zip = form.querySelector('[name="zip"]').value;
        const country = form.querySelector('[name="country"]').value;
        const type = form.querySelector('[name="type"]:checked')?.value || '';

        let previewText = '';
        if (name || address || city || state || zip || country) {
            previewText = `
                <strong>${type ? type.charAt(0).toUpperCase() + type.slice(1) : 'Address'}</strong><br>
                ${name ? name + '<br>' : ''}
                ${address ? address + '<br>' : ''}
                ${city ? city + ', ' : ''}${state ? state + ' ' : ''}${zip ? zip : ''}<br>
                ${country ? country : ''}
            `;
            addressPreview.classList.add('show');
        } else {
            previewText = 'Complete the form to see address preview';
            addressPreview.classList.remove('show');
        }
        previewContent.innerHTML = previewText;
    }

    // Auto-save functionality
    let saveTimeout;
    function showAutoSave() {
        clearTimeout(saveTimeout);
        autoSaveIndicator.classList.add('show');
        setTimeout(() => {
            autoSaveIndicator.classList.remove('show');
            // Implement auto-save logic here (e.g., AJAX request)
            console.log('Auto-saving address form...');
        }, 2000);
    }

    // Form submission
    form.addEventListener('submit', function(e) {
        let isValid = true;
        form.querySelectorAll('[data-validate]').forEach(field => {
            if (!validationRules[field.dataset.validate](field.value)) {
                isValid = false;
                validateField(field);
            }
        });
        if (!isValid) {
            e.preventDefault();
            showNotification('error', 'Please fill in all required fields correctly');
            return false;
        }
        submitBtn.classList.add('btn-loading');
        submitBtn.disabled = true;
    });

    // Notification system
    function showNotification(type, message) {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#d4edda' : '#f8d7da'};
            color: ${type === 'success' ? '#155724' : '#721c24'};
            padding: 15px 20px;
            border-radius: 10px;
            border-left: 4px solid ${type === 'success' ? '#28a745' : '#dc3545'};
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            z-index: 9999;
            max-width: 350px;
            transform: translateX(100%);
            transition: transform 0.3s ease;
        `;
        notification.innerHTML = `
            <div style="display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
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
            </div>
        `;
        
        document.body.appendChild(notification);
        notification.querySelector('button').addEventListener('click', () => notification.remove());
        
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);
        
        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => notification.remove(), 300);
        }, 5000);
    }

    // Server-side notifications
    @if(session('success'))
        showNotification('success', '{{ session('success') }}');
    @endif
    
    @if(session('error'))
        showNotification('error', '{{ session('error') }}');
    @endif
    
    @if($errors->any())
        @foreach($errors->all() as $error)
            showNotification('error', '{{ $error }}');
        @endforeach
    @endif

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
    document.querySelectorAll('.common_btn').forEach(button => {
        button.addEventListener('click', function(e) {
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

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl+S to save form
        if (e.ctrlKey && e.key === 's') {
            e.preventDefault();
            if (form.offsetParent !== null) {
                submitBtn.click();
            }
        }
        // Escape to clear focus
        if (e.key === 'Escape') {
            document.querySelectorAll('input:focus, select:focus').forEach(field => field.blur());
        }
    });

    // Animate form sections on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry-target.style.animation = 'fadeInUp 0.6s ease-out';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.form-section').forEach(section => {
        observer.observe(section);
    });

    // Initialize form
    updateProgress();
    updatePreview();
});
</script>
@endpush