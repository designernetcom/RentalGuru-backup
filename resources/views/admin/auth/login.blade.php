<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Login - Modern Dashboard</title>

  <!-- General CSS Files -->
  <link rel="stylesheet" href="{{asset('backend/assets/modules/bootstrap/css/bootstrap.min.css')}}">
  <link rel="stylesheet" href="{{asset('backend/assets/modules/fontawesome/css/all.min.css')}}">

  <!-- CSS Libraries -->
  <link rel="stylesheet" href="{{asset('backend/assets/modules/bootstrap-social/bootstrap-social.css')}}">

  <!-- Template CSS -->
  <link rel="stylesheet" href="{{asset('backend/assets/css/style.css')}}">
  <link rel="stylesheet" href="{{asset('backend/assets/css/components.css')}}">

  <!-- Custom Modern Styles -->
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #f5576c 75%, #4facfe 100%);
      background-size: 400% 400%;
      animation: gradientShift 15s ease infinite;
      min-height: 100vh;
      position: relative;
      overflow-x: hidden;
    }
    
    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    
    /* Floating Elements */
    body::before {
      content: '';
      position: absolute;
      top: 10%;
      left: 10%;
      width: 200px;
      height: 200px;
      background: linear-gradient(45deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
      border-radius: 50%;
      animation: float 6s ease-in-out infinite;
      z-index: 1;
    }
    
    body::after {
      content: '';
      position: absolute;
      top: 60%;
      right: 15%;
      width: 150px;
      height: 150px;
      background: linear-gradient(45deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.03));
      border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
      animation: float 8s ease-in-out infinite reverse;
      z-index: 1;
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-20px) rotate(10deg); }
    }
    
    #app {
      position: relative;
      z-index: 2;
    }
    
    .login-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    
    .login-wrapper {
      width: 100%;
      max-width: 480px;
      position: relative;
    }
    
    .login-brand {
      text-align: center;
      margin-bottom: 2rem;
      position: relative;
    }
    
    .brand-logo {
      width: 80px;
      height: 80px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 20px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1rem;
      box-shadow: 0 15px 35px rgba(102, 126, 234, 0.3);
      position: relative;
      overflow: hidden;
    }
    
    .brand-logo::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      animation: shine 3s infinite;
    }
    
    @keyframes shine {
      0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
      100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }
    
    .brand-logo i {
      font-size: 2rem;
      color: white;
      z-index: 2;
      position: relative;
    }
    
    .brand-title {
      font-size: 1.8rem;
      font-weight: 700;
      color: white;
      margin-bottom: 0.5rem;
      text-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }
    
    .brand-subtitle {
      color: rgba(255, 255, 255, 0.8);
      font-size: 0.95rem;
      font-weight: 400;
    }
    
    .login-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 24px;
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
      overflow: hidden;
      position: relative;
    }
    
    .login-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #f5576c 75%, #4facfe 100%);
      background-size: 400% 100%;
      animation: gradientMove 3s ease infinite;
    }
    
    @keyframes gradientMove {
      0%, 100% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
    }
    
    .card-header {
      background: transparent;
      border: none;
      padding: 2rem 2rem 1rem;
      text-align: center;
    }
    
    .card-header h4 {
      font-size: 1.5rem;
      font-weight: 700;
      color: #2d3748;
      margin: 0;
      position: relative;
    }
    
    .card-header h4::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 40px;
      height: 3px;
      background: linear-gradient(90deg, #667eea, #764ba2);
      border-radius: 2px;
    }
    
    .card-body {
      padding: 1rem 2rem 2rem;
    }
    
    .form-group {
      margin-bottom: 1.5rem;
      position: relative;
    }
    
    .form-group label {
      font-weight: 600;
      color: #4a5568;
      margin-bottom: 0.5rem;
      display: block;
      font-size: 0.9rem;
    }
    
    .form-control {
      background: rgba(255, 255, 255, 0.9);
      border: 2px solid #e2e8f0;
      border-radius: 12px;
      padding: 0.875rem 1rem;
      font-size: 0.95rem;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      backdrop-filter: blur(10px);
    }
    
    .form-control:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
      background: rgba(255, 255, 255, 1);
      outline: none;
      transform: translateY(-1px);
    }
    
    .form-control:hover {
      border-color: #cbd5e0;
      transform: translateY(-1px);
    }
    
    .password-wrapper {
      position: relative;
    }
    
    .password-toggle {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: #718096;
      cursor: pointer;
      padding: 5px;
      transition: color 0.3s ease;
    }
    
    .password-toggle:hover {
      color: #4a5568;
    }
    
    .forgot-password {
      color: #667eea;
      text-decoration: none;
      font-size: 0.85rem;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    
    .forgot-password:hover {
      color: #764ba2;
      text-decoration: none;
    }
    
    .custom-checkbox {
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .custom-control-input {
      width: 18px;
      height: 18px;
      margin: 0;
    }
    
    .custom-control-label {
      font-size: 0.9rem;
      color: #4a5568;
      margin: 0;
      cursor: pointer;
    }
    
    .btn-login {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      border-radius: 12px;
      padding: 0.875rem 1.5rem;
      font-size: 1rem;
      font-weight: 600;
      color: white;
      width: 100%;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    }
    
    .btn-login::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s ease;
    }
    
    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
    }
    
    .btn-login:hover::before {
      left: 100%;
    }
    
    .btn-login:active {
      transform: translateY(0);
    }
    
    .error-message {
      color: #e53e3e;
      font-size: 0.85rem;
      margin-top: 0.25rem;
      display: flex;
      align-items: center;
      gap: 0.25rem;
    }
    
    .social-login {
      margin-top: 1.5rem;
      text-align: center;
    }
    
    .divider {
      position: relative;
      margin: 1.5rem 0;
      text-align: center;
    }
    
    .divider::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 0;
      right: 0;
      height: 1px;
      background: #e2e8f0;
    }
    
    .divider span {
      background: rgba(255, 255, 255, 0.95);
      padding: 0 1rem;
      color: #718096;
      font-size: 0.85rem;
    }
    
    /* Mobile Responsive */
    @media (max-width: 576px) {
      .login-container {
        padding: 15px;
      }
      
      .login-wrapper {
        max-width: 100%;
      }
      
      .card-body {
        padding: 1rem 1.5rem 1.5rem;
      }
      
      .card-header {
        padding: 1.5rem 1.5rem 0.5rem;
      }
      
      .brand-title {
        font-size: 1.5rem;
      }
    }
    
    /* Loading Animation */
    .btn-loading {
      position: relative;
      color: transparent !important;
    }
    
    .btn-loading::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 20px;
      height: 20px;
      margin: -10px 0 0 -10px;
      border: 2px solid transparent;
      border-top: 2px solid white;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>

<!-- Start GA -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-94034622-3"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'UA-94034622-3');
</script>
<!-- /END GA -->
</head>

<body>
  <div id="app">
    <div class="login-container">
      <div class="login-wrapper">
        <!-- Brand Section -->
        <div class="login-brand">
          <div class="brand-logo">
            <i class="fas fa-gem"></i>
          </div>
          <h1 class="brand-title">Dashboard</h1>
          <p class="brand-subtitle">Welcome back! Please sign in to your account</p>
        </div>

        <!-- Login Card -->
        <div class="login-card">
          <div class="card-header">
            <h4>Sign In</h4>
          </div>

          <div class="card-body">
            <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate="" id="loginForm">
              @csrf

              <!-- Email Field -->
              <div class="form-group">
                <label for="email">
                  <i class="fas fa-envelope" style="margin-right: 8px; color: #667eea;"></i>
                  Email Address
                </label>
                <input 
                  id="email" 
                  type="email" 
                  class="form-control" 
                  name="email" 
                  tabindex="1" 
                  required 
                  autofocus 
                  value="{{old('email')}}"
                  placeholder="Enter your email address"
                >
                @if ($errors->has('email'))
                  <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    {{$errors->first('email')}}
                  </div>
                @endif
              </div>

              <!-- Password Field -->
              <div class="form-group">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <label for="password" class="mb-0">
                    <i class="fas fa-lock" style="margin-right: 8px; color: #667eea;"></i>
                    Password
                  </label>
                  <a href="{{ route('password.request') }}" class="forgot-password">
                    Forgot Password?
                  </a>
                </div>
                <div class="password-wrapper">
                  <input 
                    id="password" 
                    type="password" 
                    class="form-control" 
                    name="password" 
                    tabindex="2" 
                    required
                    placeholder="Enter your password"
                  >
                  <button type="button" class="password-toggle" onclick="togglePassword()">
                    <i class="fas fa-eye" id="passwordIcon"></i>
                  </button>
                </div>
                @if ($errors->has('password'))
                  <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    {{$errors->first('password')}}
                  </div>
                @endif
              </div>

              <!-- Remember Me -->
              <div class="form-group">
                <div class="custom-checkbox">
                  <input 
                    type="checkbox" 
                    name="remember" 
                    class="custom-control-input" 
                    tabindex="3" 
                    id="remember-me"
                  >
                  <label class="custom-control-label" for="remember-me">
                    Keep me signed in
                  </label>
                </div>
              </div>

              <!-- Login Button -->
              <div class="form-group">
                <button type="submit" class="btn btn-login" tabindex="4" id="loginBtn">
                  <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>
                  Sign In
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- General JS Scripts -->
  <script src="{{asset('backend/assets/modules/jquery.min.js')}}"></script>
  <script src="{{asset('backend/assets/modules/popper.js')}}"></script>
  <script src="{{asset('backend/assets/modules/tooltip.js')}}"></script>
  <script src="{{asset('backend/assets/modules/bootstrap/js/bootstrap.min.js')}}"></script>
  <script src="{{asset('backend/assets/modules/nicescroll/jquery.nicescroll.min.js')}}"></script>
  <script src="{{asset('backend/assets/modules/moment.min.js')}}"></script>
  <script src="{{asset('backend/assets/js/stisla.js')}}"></script>

  <!-- Template JS File -->
  <script src="{{asset('backend/assets/js/scripts.js')}}"></script>
  <script src="{{asset('backend/assets/js/custom.js')}}"></script>

  <!-- Custom JS -->
  <script>
    // Password Toggle Function
    function togglePassword() {
      const passwordField = document.getElementById('password');
      const passwordIcon = document.getElementById('passwordIcon');
      
      if (passwordField.type === 'password') {
        passwordField.type = 'text';
        passwordIcon.className = 'fas fa-eye-slash';
      } else {
        passwordField.type = 'password';
        passwordIcon.className = 'fas fa-eye';
      }
    }

    // Form Submission with Loading State
    document.getElementById('loginForm').addEventListener('submit', function() {
      const loginBtn = document.getElementById('loginBtn');
      loginBtn.classList.add('btn-loading');
      loginBtn.disabled = true;
    });

    // Enhanced Form Validation
    document.addEventListener('DOMContentLoaded', function() {
      const inputs = document.querySelectorAll('.form-control');
      
      inputs.forEach(input => {
        input.addEventListener('blur', function() {
          if (this.value.trim() !== '') {
            this.classList.add('has-value');
          } else {
            this.classList.remove('has-value');
          }
        });
        
        // Add floating label effect
        if (input.value.trim() !== '') {
          input.classList.add('has-value');
        }
      });
    });
  </script>
</body>
</html>