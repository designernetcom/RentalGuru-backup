<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Login / Register - Modern Dashboard</title>

    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/fontawesome/css/all.min.css') }}">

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

        /* Breadcrumb Styling */
        #wsus__breadcrumb {
            padding: 2rem 0;
            background: transparent;
            position: relative;
            z-index: 2;
        }

        .wsus_breadcrumb_overlay {
            background: transparent;
        }

        #wsus__breadcrumb h4 {
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            margin-bottom: 0.5rem;
        }

        #wsus__breadcrumb ul {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 1rem;
            padding: 0;
        }

        #wsus__breadcrumb ul li {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.95rem;
        }

        #wsus__breadcrumb ul li a {
            color: white;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        #wsus__breadcrumb ul li a:hover {
            color: #f093fb;
        }

        #wsus__breadcrumb ul li::after {
            content: '>';
            margin-left: 1rem;
            color: rgba(255, 255, 255, 0.8);
        }

        #wsus__breadcrumb ul li:last-child::after {
            content: '';
        }

        /* Login/Register Section */
        #wsus__login_register {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .wsus__login_reg_area {
            width: 100%;
            max-width: 480px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            position: relative;
        }

        .wsus__login_reg_area::before {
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

        /* Tab Styling */
        .nav-pills {
            padding: 1.5rem 2rem 0;
            display: flex;
            justify-content: center;
            gap: 1rem;
        }

        .nav-pills .nav-link {
            background: transparent;
            color: #4a5568;
            font-weight: 600;
            font-size: 1.1rem;
            padding: 0.5rem 1.5rem;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .nav-pills .nav-link:hover {
            color: #667eea;
        }

        /* Form Styling */
        .wsus__login {
            padding: 1.5rem 2rem 2rem;
        }

        .wsus__login_input {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .wsus__login_input i {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #667eea;
            font-size: 1rem;
        }

        .wsus__login_input input {
            background: rgba(255, 255, 255, 0.9);
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.875rem 1rem 0.875rem 2.5rem;
            font-size: 0.95rem;
            width: 100%;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
        }

        .wsus__login_input input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            background: rgba(255, 255, 255, 1);
            outline: none;
            transform: translateY(-1px);
        }

        .wsus__login_input input:hover {
            border-color: #cbd5e0;
            transform: translateY(-1px);
        }

        /* Password Toggle */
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

        /* Remember Me and Forgot Password */
        .wsus__login_save {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-check-input {
            width: 18px;
            height: 18px;
            margin: 0;
        }

        .form-check-label {
            font-size: 0.9rem;
            color: #4a5568;
            cursor: pointer;
        }

        .forget_p {
            color: #667eea;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .forget_p:hover {
            color: #764ba2;
            text-decoration: none;
        }

        /* Submit Button */
        .common_btn {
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

        .common_btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .common_btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
        }

        .common_btn:hover::before {
            left: 100%;
        }

        .common_btn:active {
            transform: translateY(0);
        }

        /* Loading Animation */
        .common_btn.btn-loading {
            color: transparent !important;
            position: relative;
        }

        .common_btn.btn-loading::after {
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

        /* Error Messages */
        .error-message {
            color: #e53e3e;
            font-size: 0.85rem;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        /* Mobile Responsive */
        @media (max-width: 576px) {
            #wsus__login_register {
                padding: 15px;
            }

            .wsus__login_reg_area {
                max-width: 100%;
            }

            .wsus__login {
                padding: 1rem 1.5rem 1.5rem;
            }

            #wsus__breadcrumb h4 {
                font-size: 1.5rem;
            }
        }
    </style>

    <!-- General JS Scripts -->
    <script src="{{ asset('backend/assets/modules/jquery.min.js') }}"></script>
    <script src="{{ asset('backend/assets/modules/popper.js') }}"></script>
    <script src="{{ asset('backend/assets/modules/bootstrap/js/bootstrap.min.js') }}"></script>

    <!-- Custom JS -->
    <script>
        // Initialize Bootstrap tabs
        document.addEventListener('DOMContentLoaded', function () {
            const triggerTabList = document.querySelectorAll('#pills-tab2 button');
            triggerTabList.forEach(function (triggerEl) {
                triggerEl.addEventListener('click', function (event) {
                    event.preventDefault();
                    const tab = new bootstrap.Tab(triggerEl);
                    tab.show();
                });
            });

            // Password Toggle Function
            function togglePassword(fieldId, iconId) {
                const passwordField = document.getElementById(fieldId);
                const passwordIcon = document.getElementById(iconId);
                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    passwordIcon.className = 'fas fa-eye-slash';
                } else {
                    passwordField.type = 'password';
                    passwordIcon.className = 'fas fa-eye';
                }
            }

            // Form Submission with Loading State
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function () {
                    const submitBtn = this.querySelector('.common_btn');
                    submitBtn.classList.add('btn-loading');
                    submitBtn.disabled = true;
                });
            });

            // Enhanced Form Validation
            const inputs = document.querySelectorAll('.wsus__login_input input');
            inputs.forEach(input => {
                input.addEventListener('blur', function () {
                    if (this.value.trim() !== '') {
                        this.classList.add('has-value');
                    } else {
                        this.classList.remove('has-value');
                    }
                });
                if (input.value.trim() !== '') {
                    input.classList.add('has-value');
                }
            });
        });
    </script>
</head>

<body>
    <div id="app">
        <!--============================
             BREADCRUMB START
        ==============================-->
        <section id="wsus__breadcrumb">
            <div class="wsus_breadcrumb_overlay">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <h4>Rental Guru Furniture</h4>
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li>Login / Register</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--============================
            BREADCRUMB END
        ==============================-->

        <!--============================
           LOGIN/REGISTER PAGE START
        ==============================-->
        <section id="wsus__login_register">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5 m-auto">
                        <div class="wsus__login_reg_area">
                            <ul class="nav nav-pills mb-3" id="pills-tab2" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-home-tab2" data-bs-toggle="pill"
                                        data-bs-target="#pills-homes" type="button" role="tab" aria-controls="pills-homes"
                                        aria-selected="true">Login</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-profile-tab2" data-bs-toggle="pill"
                                        data-bs-target="#pills-profiles" type="button" role="tab"
                                        aria-controls="pills-profiles" aria-selected="false">Signup</button>
                                </li>
                            </ul>
                            <div class="tab-content" id="pills-tabContent2">
                                <!-- Login Form -->
                                <div class="tab-pane fade show active" id="pills-homes" role="tabpanel"
                                    aria-labelledby="pills-home-tab2">
                                    <div class="wsus__login">
                                        <form method="POST" action="{{ route('login') }}">
                                            @csrf
                                            <div class="wsus__login_input">
                                                <i class="fas fa-envelope"></i>
                                                <input id="email" type="email" value="{{ old('email') }}" name="email" placeholder="Enter your email address">
                                                @if ($errors->has('email'))
                                                    <div class="error-message">
                                                        <i class="fas fa-exclamation-circle"></i>
                                                        {{ $errors->first('email') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="wsus__login_input password-wrapper">
                                                <i class="fas fa-key"></i>
                                                <input id="password" type="password" name="password" placeholder="Enter your password">
                                                <button type="button" class="password-toggle" onclick="togglePassword('password', 'passwordIcon')">
                                                    <i class="fas fa-eye" id="passwordIcon"></i>
                                                </button>
                                                @if ($errors->has('password'))
                                                    <div class="error-message">
                                                        <i class="fas fa-exclamation-circle"></i>
                                                        {{ $errors->first('password') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="wsus__login_save">
                                                <div class="form-check">
                                                    <input id="remember_me" name="remember" class="form-check-input" type="checkbox">
                                                    <label class="form-check-label" for="remember_me">Remember me</label>
                                                </div>
                                                <a class="forget_p" href="{{ route('password.request') }}">Forgot Password?</a>
                                            </div>

                                            <button class="common_btn" type="submit">Login</button>
                                        </form>
                                    </div>
                                </div>
                                <!-- Register Form -->
                                <div class="tab-pane fade" id="pills-profiles" role="tabpanel"
                                    aria-labelledby="pills-profile-tab2">
                                    <div class="wsus__login">
                                        <form method="POST" action="{{ route('register') }}">
                                            @csrf
                                            <div class="wsus__login_input">
                                                <i class="fas fa-user-tie"></i>
                                                <input id="name" name="name" value="{{ old('name') }}" type="text" placeholder="Enter your name">
                                                @if ($errors->has('name'))
                                                    <div class="error-message">
                                                        <i class="fas fa-exclamation-circle"></i>
                                                        {{ $errors->first('name') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="wsus__login_input">
                                                <i class="far fa-envelope"></i>
                                                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email address">
                                                @if ($errors->has('email'))
                                                    <div class="error-message">
                                                        <i class="fas fa-exclamation-circle"></i>
                                                        {{ $errors->first('email') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="wsus__login_input password-wrapper">
                                                <i class="fas fa-key"></i>
                                                <input id="password" name="password" type="password" placeholder="Enter your password">
                                                <button type="button" class="password-toggle" onclick="togglePassword('password', 'passwordIconReg')">
                                                    <i class="fas fa-eye" id="passwordIconReg"></i>
                                                </button>
                                                @if ($errors->has('password'))
                                                    <div class="error-message">
                                                        <i class="fas fa-exclamation-circle"></i>
                                                        {{ $errors->first('password') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="wsus__login_input password-wrapper">
                                                <i class="fas fa-key"></i>
                                                <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Confirm your password">
                                                <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', 'passwordConfirmIcon')">
                                                    <i class="fas fa-eye" id="passwordConfirmIcon"></i>
                                                </button>
                                            </div>

                                            <button class="common_btn mt-4" type="submit">Signup</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--============================
           LOGIN/REGISTER PAGE END
        ==============================-->
    </div>
    
    <!--jquery library js-->
    <script src="{{asset('frontend/js/jquery-3.6.0.min.js')}}"></script>
    <!--bootstrap js-->
    <script src="{{asset('frontend/js/bootstrap.bundle.min.js')}}"></script>
    <!--font-awesome js-->
    <script src="{{asset('frontend/js/Font-Awesome.js')}}"></script>
    <!--select2 js-->
    <script src="{{asset('frontend/js/select2.min.js')}}"></script>
    <!--slick slider js-->
    <script src="{{asset('frontend/js/slick.min.js')}}"></script>
    <!--simplyCountdown js-->
    <script src="{{asset('frontend/js/simplyCountdown.js')}}"></script>
    <!--product zoomer js-->
    <script src="{{asset('frontend/js/jquery.exzoom.js')}}"></script>
    <!--nice-number js-->
    <script src="{{asset('frontend/js/jquery.nice-number.min.js')}}"></script>
    <!--counter js-->
    <script src="{{asset('frontend/js/jquery.waypoints.min.js')}}"></script>
    <script src="{{asset('frontend/js/jquery.countup.min.js')}}"></script>
    <!--add row js-->
    <script src="{{asset('frontend/js/add_row_custon.js')}}"></script>
    <!--multiple-image-video js-->
    <script src="{{asset('frontend/js/multiple-image-video.js')}}"></script>
    <!--sticky sidebar js-->
    <script src="{{asset('frontend/js/sticky_sidebar.js')}}"></script>
    <!--price ranger js-->
    <script src="{{asset('frontend/js/ranger_jquery-ui.min.js')}}"></script>
    <script src="{{asset('frontend/js/ranger_slider.js')}}"></script>
    <!--isotope js-->
    <script src="{{asset('frontend/js/isotope.pkgd.min.js')}}"></script>
    <!--venobox js-->
    <script src="{{asset('frontend/js/venobox.min.js')}}"></script>
    <!--Toaster js-->
    <script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <!--Sweetalert js-->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!--classycountdown js-->
    <script src="{{asset('frontend/js/jquery.classycountdown.js')}}"></script>


    <!--main/custom js-->
    <script src="{{asset('frontend/js/main.js')}}"></script>

    <script>
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error("{{$error}}")
            @endforeach
        @endif
    </script>
    <script>
        $(document).ready(function(){
            $('.auto_click').click();
        })
    </script>
    @include('frontend.layouts.scripts')
    @stack('scripts')

        {{-- <script type="text/javascript" src="{{asset('frontend/assets/js/bootstrap.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/jquery.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/swiper-bundle.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/carousel.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/bootstrap-select.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/lazysize.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/wow.min.js')}}"></script> --}}
    <script type="text/javascript" src="{{asset('frontend/assets/js/multiple-modal.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/nouislider.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/shop.js')}}"></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/parallax.min.js')}}"></script>
    <script
      type="text/javascript"
      src="{{asset('frontend/assets/js/simpleParallaxVanilla.umd.js')}}"
    ></script>
    <script type="text/javascript" src="{{asset('frontend/assets/js/main.js')}}"></script> 
</body>
</html>