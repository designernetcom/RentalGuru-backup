
@extends('frontend.layouts.master')

@section('title')
{{ $settings->site_name }} || Profile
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

    .wsus__dashboard_profile {
        padding: 0;
    }

    .wsus__dash_pro_area {
        padding: 40px;
    }

    /* Profile Image Section */
    .profile-image-section {
        display: flex;
        align-items: center;
        gap: 30px;
        margin-bottom: 40px;
        padding: 30px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 20px;
        border: 1px solid #dee2e6;
    }

    .wsus__dash_pro_img {
        position: relative;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        overflow: hidden;
        border: 5px solid white;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        transition: all 0.3s ease;
    }

    .wsus__dash_pro_img:hover {
        transform: scale(1.05);
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.3);
    }

    .wsus__dash_pro_img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.3s ease;
    }

    .wsus__dash_pro_img input[type="file"] {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        opacity: 0;
        cursor: pointer;
        height: 40px;
    }

    .image-upload-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        text-align: center;
        padding: 8px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .image-upload-overlay:hover {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    }

    .profile-info {
        flex: 1;
    }

    .profile-info h4 {
        color: #2c3e50;
        font-size: 28px;
        font-weight: 700;
        margin: 0 0 10px 0;
    }

    .profile-info p {
        color: #6c757d;
        font-size: 16px;
        margin: 0 0 20px 0;
    }

    .profile-stats {
        display: flex;
        gap: 20px;
        margin-top: 15px;
    }

    .stat-item {
        text-align: center;
        padding: 10px 15px;
        background: white;
        border-radius: 10px;
        border: 1px solid #e9ecef;
        min-width: 80px;
    }

    .stat-number {
        font-size: 20px;
        font-weight: 700;
        color: #667eea;
        margin: 0;
    }

    .stat-label {
        font-size: 12px;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 2px;
    }

    /* Form Sections */
    .form-section {
        background: white;
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .form-section:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .form-section h4 {
        color: #2c3e50;
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f1f3f4;
    }

    .form-section h4 i {
        color: #667eea;
        font-size: 20px;
    }

    /* Input Styling */
    .wsus__dash_pro_single {
        position: relative;
        margin-bottom: 25px;
    }

    .wsus__dash_pro_single i {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #667eea;
        font-size: 16px;
        z-index: 2;
    }

    .wsus__dash_pro_single input {
        width: 100%;
        padding: 18px 20px 18px 55px;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 16px;
        background: #f8f9fa;
        transition: all 0.3s ease;
        color: #2c3e50;
        font-weight: 500;
    }

    .wsus__dash_pro_single input:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        transform: translateY(-1px);
    }

    .wsus__dash_pro_single input::placeholder {
        color: #adb5bd;
        font-weight: 400;
    }

    /* Password Section */
    .password-section {
        background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
        border: 2px solid #e3e8ff;
    }

    .password-section h4 {
        color: #4c63d2;
    }

    .password-section h4 i {
        color: #4c63d2;
    }

    .password-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    /* Buttons */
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
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        color: white;
        text-decoration: none;
    }

    .common_btn:active {
        transform: translateY(0);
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

    /* Ripple Effect */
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

    /* Security Features */
    .security-tips {
        background: linear-gradient(135deg, #e8f5e8 0%, #f0f9f0 100%);
        border: 1px solid #c3e6cb;
        border-radius: 15px;
        padding: 20px;
        margin-top: 25px;
    }

    .security-tips h5 {
        color: #155724;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .security-tips ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .security-tips li {
        color: #155724;
        font-size: 14px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .security-tips li::before {
        content: '✓';
        background: #28a745;
        color: white;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: bold;
        flex-shrink: 0;
    }

    /* Success/Error Messages */
    .alert {
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        border: none;
        font-weight: 500;
    }

    .alert-success {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        color: #155724;
        border-left: 4px solid #28a745;
    }

    .alert-danger {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        color: #721c24;
        border-left: 4px solid #dc3545;
    }

    /* Progress Indicator */
    .profile-completion {
        background: white;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 30px;
        border: 1px solid #e9ecef;
    }

    .completion-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .completion-text {
        font-weight: 600;
        color: #2c3e50;
    }

    .completion-percentage {
        font-weight: 700;
        color: #667eea;
        font-size: 18px;
    }

    .progress-bar {
        height: 8px;
        background: #f1f3f4;
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
        transition: width 1s ease;
    }

    /* Dark Mode */
    .dark-mode {
        background: linear-gradient(135deg, #2c3e50 0%, #4a5568 100%);
    }

    .dark-mode .dashboard_content,
    .dark-mode .form-section,
    .dark-mode .profile-completion,
    .dark-mode .stat-item {
        background: #2d3748;
        color: #e2e8f0;
        border-color: #4a5568;
    }

    .dark-mode .wsus_breadcrumb_overlay {
        background: rgba(0,0,0,0.5);
        border-color: #4a5568;
    }

    .dark-mode .profile-image-section {
        background: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
        border-color: #4a5568;
    }

    .dark-mode .wsus__dash_pro_single input {
        background: #4a5568;
        color: #e2e8f0;
        border-color: #718096;
    }

    .dark-mode .wsus__dash_pro_single input:focus {
        background: #2d3748;
        border-color: #667eea;
    }

    .dark-mode .password-section {
        background: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
        border-color: #718096;
    }

    .dark-mode .profile-info h4,
    .dark-mode .form-section h4,
    .dark-mode .completion-text {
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

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .dashboard-header {
            padding: 25px 20px;
        }

        .wsus__dash_pro_area {
            padding: 20px;
        }

        .profile-image-section {
            flex-direction: column;
            text-align: center;
            gap: 20px;
        }

        .wsus__dash_pro_img {
            width: 120px;
            height: 120px;
        }

        .profile-stats {
            justify-content: center;
        }

        .form-section {
            padding: 20px;
        }

        .password-grid {
            grid-template-columns: 1fr;
        }

        .common_btn {
            width: 100%;
            margin-bottom: 10px;
        }
    }

    @media (max-width: 480px) {
        .wsus__dash_pro_img {
            width: 100px !important;
            height: 100px !important;
        }

        .profile-stats {
            flex-wrap: wrap;
            gap: 10px;
        }

        .stat-item {
            min-width: 70px;
            padding: 8px 12px;
        }

        .dashboard-header h3 {
            font-size: 24px;
        }

        .form-section h4 {
            font-size: 18px;
        }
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

    /* Loading states */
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

    /* Print styles */
    @media print {
        .form-section,
        .dashboard_content {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }

        .common_btn,
        .security-tips,
        input[type="file"],
        .dark-mode-toggle {
            display: none !important;
        }

        .wsus__dash_pro_single input {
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
                        <li><a href="#">Profile</a></li>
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
                        <h3><i class="fas fa-user-edit"></i> My Profile</h3>
                    </div>

                    <div class="wsus__dashboard_profile">
                        <div class="wsus__dash_pro_area">
                            <!-- Profile Completion -->
                            <div class="profile-completion slide-in">
                                <div class="completion-header">
                                    <span class="completion-text">
                                        <i class="fas fa-chart-line me-2"></i>Profile Completion
                                    </span>
                                    <span class="completion-percentage">%</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: %;"></div>
                                </div>
                            </div>

                            <!-- Basic Information Form -->
                            <div class="form-section">
                                <h4><i class="fas fa-user"></i> Basic Information</h4>
                                
                                <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
                                    @csrf
                                    @method('PUT')
                                    
                                    <!-- Profile Image Section -->
                                    <div class="profile-image-section">
                                        <div class="wsus__dash_pro_img">
                                            <img src="{{ Auth::user()->image ? asset(Auth::user()->image) : asset('frontend/images/ts-2.jpg') }}" 
                                                 alt="Profile Picture" 
                                                 class="img-fluid" 
                                                 id="profilePreview">
                                            <input type="file" name="image" id="imageInput" accept="image/*">
                                            <div class="image-upload-overlay">
                                                <i class="fas fa-camera me-1"></i> Change Photo
                                            </div>
                                        </div>
                                        <div class="profile-info">
                                            <h4>{{ Auth::user()->name }}</h4>
                                            <p class="copyable">{{ Auth::user()->email }}</p>
                                            <p><i class="fas fa-calendar-alt me-2"></i>Member since {{ Auth::user()->created_at->format('M Y') }}</p>
                                            <div class="profile-stats">
                                                <div class="stat-item">
                                                    <div class="stat-number"></div>
                                                    <div class="stat-label">Orders</div>
                                                </div>
                                                <div class="stat-item">
                                                    <div class="stat-number"></div>
                                                    <div class="stat-label">Reviews</div>
                                                </div>
                                                <div class="stat-item">
                                                    <div class="stat-number"></div>
                                                    <div class="stat-label">Wishlist</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="wsus__dash_pro_single">
                                               
                                                <input type="text" 
                                                       placeholder="Full Name" 
                                                       name="name" 
                                                       value="{{ Auth::user()->name }}"
                                                       required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="wsus__dash_pro_single">
                                               
                                                <input type="email" 
                                                       placeholder="Email Address" 
                                                       name="email" 
                                                       value="{{ Auth::user()->email }}"
                                                       required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="wsus__dash_pro_single">
                                               
                                                <input type="tel" 
                                                       placeholder="Phone Number" 
                                                       name="phone" 
                                                       value="{{ Auth::user()->phone }}"
                                                       pattern="[0-9+\-\s()]*"
                                                       title="Please enter a valid phone number">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-end">
                                        <button class="common_btn" type="submit" id="profileSubmitBtn">
                                            <i class="fas fa-save"></i>
                                            Update Profile
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Password Change Section -->
                            <div class="form-section password-section">
                                <h4><i class="fas fa-shield-alt"></i> Update Password</h4>
                                
                                <form action="{{ route('user.profile.update.password') }}" method="POST" id="passwordForm">
                                    @csrf
                                    <div class="password-grid">
                                        <div class="wsus__dash_pro_single">
                                           
                                            <input type="password" 
                                                   placeholder="Current Password" 
                                                   name="current_password"
                                                   required>
                                        </div>
                                        <div class="wsus__dash_pro_single">
                                           
                                            <input type="password" 
                                                   placeholder="New Password" 
                                                   name="password"
                                                   id="newPassword"
                                                   required>
                                        </div>
                                        <div class="wsus__dash_pro_single">
                                          
                                            <input type="password" 
                                                   placeholder="Confirm New Password" 
                                                   name="password_confirmation"
                                                   id="confirmPassword"
                                                   required>
                                        </div>
                                    </div>

                                    <div class="text-end">
                                        <button class="common_btn" type="submit" id="passwordSubmitBtn">
                                            <i class="fas fa-key"></i>
                                            Update Password
                                        </button>
                                    </div>
                                </form>

                                <!-- Security Tips -->
                                <div class="security-tips">
                                    <h5><i class="fas fa-shield-alt"></i> Password Security Tips</h5>
                                    <ul>
                                        <li>Use at least 8 characters with a mix of letters, numbers, and symbols</li>
                                        <li>Avoid using personal information or common words</li>
                                        <li>Don't reuse passwords from other accounts</li>
                                        <li>Consider using a password manager for better security</li>
                                    </ul>
                                </div>
                            </div>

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
    // Image preview functionality
    const imageInput = document.getElementById('imageInput');
    const profilePreview = document.getElementById('profilePreview');
    
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Validate file size (max 5MB)
            if (file.size > 5 * 1024 * 1024) {
                showNotification('error', 'Image size should not exceed 5MB');
                this.value = '';
                return;
            }
            
            // Validate file type
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!allowedTypes.includes(file.type)) {
                showNotification('error', 'Please select a valid image file (JPEG, PNG, GIF)');
                this.value = '';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                profilePreview.src = e.target.result;
                profilePreview.style.transform = 'scale(0.8)';
                setTimeout(() => {
                    profilePreview.style.transition = 'transform 0.3s ease';
                    profilePreview.style.transform = 'scale(1)';
                }, 100);
                showNotification('success', 'Image selected successfully');
            };
            reader.readAsDataURL(file);
        }
    });

    // Form submission with loading states
    const profileForm = document.getElementById('profileForm');
    const profileSubmitBtn = document.getElementById('profileSubmitBtn');
    
    profileForm.addEventListener('submit', function(e) {
        const name = profileForm.querySelector('input[name="name"]').value.trim();
        const email = profileForm.querySelector('input[name="email"]').value.trim();
        
        if (name.length < 2) {
            e.preventDefault();
            showNotification('error', 'Name must be at least 2 characters long');
            return false;
        }
        
        if (!isValidEmail(email)) {
            e.preventDefault();
            showNotification('error', 'Please enter a valid email address');
            return false;
        }
        
        profileSubmitBtn.classList.add('btn-loading');
        profileSubmitBtn.disabled = true;
    });

    const passwordForm = document.getElementById('passwordForm');
    const passwordSubmitBtn = document.getElementById('passwordSubmitBtn');
    
    passwordForm.addEventListener('submit', function(e) {
        const currentPassword = passwordForm.querySelector('input[name="current_password"]').value;
        const newPassword = passwordForm.querySelector('input[name="password"]').value;
        const confirmPassword = passwordForm.querySelector('input[name="password_confirmation"]').value;
        
        if (currentPassword.length < 1) {
            e.preventDefault();
            showNotification('error', 'Current password is required');
            return false;
        }
        
        if (newPassword.length < 8) {
            e.preventDefault();
            showNotification('error', 'New password must be at least 8 characters long');
            return false;
        }
        
        if (newPassword !== confirmPassword) {
            e.preventDefault();
            showNotification('error', 'Password confirmation does not match');
            return false;
        }
        
        if (currentPassword === newPassword) {
            e.preventDefault();
            showNotification('error', 'New password must be different from current password');
            return false;
        }
        
        passwordSubmitBtn.classList.add('btn-loading');
        passwordSubmitBtn.disabled = true;
    });

    // Password confirmation validation
    const newPassword = document.getElementById('newPassword');
    const confirmPassword = document.getElementById('confirmPassword');
    
    function validatePasswords() {
        if (newPassword.value !== confirmPassword.value) {
            confirmPassword.setCustomValidity('Passwords do not match');
            confirmPassword.style.borderColor = '#dc3545';
        } else {
            confirmPassword.setCustomValidity('');
            confirmPassword.style.borderColor = '#28a745';
        }
    }
    
    newPassword.addEventListener('input', validatePasswords);
    confirmPassword.addEventListener('input', validatePasswords);

    // Password strength indicator
    newPassword.addEventListener('input', function() {
        const password = this.value;
        const strength = calculatePasswordStrength(password);
        showPasswordStrength(strength);
    });

    function calculatePasswordStrength(password) {
        let score = 0;
        if (password.length >= 8) score++;
        if (/[a-z]/.test(password)) score++;
        if (/[A-Z]/.test(password)) score++;
        if (/[0-9]/.test(password)) score++;
        if (/[^A-Za-z0-9]/.test(password)) score++;
        return score;
    }

    function showPasswordStrength(strength) {
        const strengthTexts = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
        const strengthColors = ['#dc3545', '#fd7e14', '#ffc107', '#198754', '#20c997'];
        
        let strengthIndicator = document.getElementById('passwordStrength');
        if (!strengthIndicator) {
            strengthIndicator = document.createElement('div');
            strengthIndicator.id = 'passwordStrength';
            strengthIndicator.style.marginTop = '5px';
            strengthIndicator.style.fontSize = '12px';
            strengthIndicator.style.fontWeight = '600';
            newPassword.parentNode.appendChild(strengthIndicator);
        }
        
        if (newPassword.value.length > 0) {
            strengthIndicator.textContent = `Password Strength: ${strengthTexts[strength]}`;
            strengthIndicator.style.color = strengthColors[strength];
        } else {
            strengthIndicator.textContent = '';
        }
    }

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

    // Email validation
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Profile completion calculation
    function updateProfileCompletion() {
        let completedFields = 0;
        const totalFields = 4; // name, email, image, password
        
        if (profileForm.querySelector('input[name="name"]').value.trim().length > 0) completedFields++;
        if (profileForm.querySelector('input[name="email"]').value.trim().length > 0) completedFields++;
        if (profilePreview.src.indexOf('ts-2.jpg') === -1) completedFields++;
        if (passwordForm.querySelector('input[name="current_password"]').value.length > 0) completedFields++;
        
        const percentage = Math.round((completedFields / totalFields) * 100);
        document.querySelector('.completion-percentage').textContent = `${percentage}%`;
        document.querySelector('.progress-fill').style.width = `${percentage}%`;
    }

    // Update completion on input changes
    document.querySelectorAll('input').forEach(input => {
        input.addEventListener('input', updateProfileCompletion);
        input.addEventListener('change', updateProfileCompletion);
    });

    // Copy email functionality
    document.querySelectorAll('.profile-info .copyable').forEach(element => {
        element.addEventListener('click', function() {
            const email = this.textContent.trim();
            if (email.includes('@')) {
                navigator.clipboard.writeText(email).then(() => {
                    showNotification('success', 'Email copied to clipboard');
                });
            }
        });
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl+S to save profile
        if (e.ctrlKey && e.key === 's') {
            e.preventDefault();
            if (profileForm.offsetParent !== null) {
                profileSubmitBtn.click();
            }
        }
        
        // Escape to clear focus
        if (e.key === 'Escape') {
            document.querySelectorAll('input:focus').forEach(input => input.blur());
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

    // Auto-save functionality
    let saveTimeout;
    document.querySelectorAll('input[type="text"], input[type="email"]').forEach(input => {
        input.addEventListener('input', function() {
            clearTimeout(saveTimeout);
            saveTimeout = setTimeout(() => {
                console.log('Auto-saving draft...');
                // Implement auto-save logic here if needed
            }, 2000);
        });
    });

    // Animate form sections on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animation = 'fadeInUp 0.6s ease-out';
                observer.unobserve(entry.target); // Unobserve after animation
            }
        });
    }, observerOptions);

    document.querySelectorAll('.form-section').forEach(section => {
        observer.observe(section);
    });

    // Initialize completion calculation
    updateProfileCompletion();
});
</script>
@endpush
