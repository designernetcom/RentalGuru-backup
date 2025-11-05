<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no, target-densityDpi=device-dpi" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <title>
        @yield('title')
    </title>

    {{-- @yield('metas') --}}





    <!-- font -->
    <link rel="stylesheet" href="{{asset('fonts/fonts.css')}}" />
    <!-- Icons -->
    <link rel="stylesheet" href="" />
    <link rel="stylesheet" href="{{asset('frontend/assets/css/bootstrap.min.css')}}" />
    <link rel="stylesheet" href="{{asset('frontend/assets/css/swiper-bundle.min.css')}}" />
    <link rel="stylesheet" href="{{asset('frontend/assets/css/animate.css')}}" />
    <link rel="stylesheet" type="text/css" href="{{asset('frontend/assets/css/styles.css')}}" />
    <link rel="icon" type="image/png" href="{{asset($logoSetting->favicon)}}">
    <link rel="stylesheet" href="{{asset('frontend/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/select2.min.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/slick.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/jquery.nice-number.min.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/jquery.calendar.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/add_row_custon.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/mobile_menu.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/jquery.exzoom.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/multiple-image-video.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/ranger_style.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/jquery.classycountdown.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/venobox.min.css')}}">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <link rel="stylesheet" href="{{asset('frontend/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/responsive.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/rental-pricing.css')}}">






    @if($settings->layout === 'RTL')
    <link rel="stylesheet" href="{{asset('frontend/css/rtl.css')}}">
    @endif
    @vite(['resources/js/app.js'])

       <style>
        /* RentoMojo-style background and layout */
        body {
            background: #fff !important;
            font-family: 'Poppins', sans-serif;
        }
        
        .main-content {
            background-color: #ffffff;
            min-height: 100vh;
        }

        .section-header {
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 36px;
            font-weight: 400;
            color: #333;
            line-height: 1.2;
            margin-bottom: 0;
        }

        .section-subtitle {
            font-size: 36px;
            font-weight: 400;
            color: #333;
            line-height: 1.2;
        }

        .products-wrapper {
            position: relative;
        }

        .navigation-arrows {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: white;
            border: 1px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 10;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .navigation-arrows:hover {
            background: #f8f8f8;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .nav-prev {
            right: 120px;
        }

        .nav-next {
            right: 60px;
        }

        .nav-prev i,
        .nav-next i {
            color: #666;
            font-size: 18px;
        }

        .products-container {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
            overflow: hidden;
        }

        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .product-image-container {
            position: relative;
            height: 200px;
            overflow: hidden;
            background: #f8f8f8;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-details {
            padding: 20px;
        }

        .product-name {
            font-size: 16px;
            font-weight: 500;
            color: #333;
            margin-bottom: 12px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-decoration: none;
        }

        .product-name:hover {
            color: #333;
        }

        .product-type {
            font-size: 14px;
            color: #888;
            margin-bottom: 8px;
            font-weight: 400;
        }

        .product-price {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
        }

        .see-more-btn {
            background: transparent;
            border: 1px solid #ff4757;
            color: #ff4757;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }

        .see-more-btn:hover {
            background: #ff4757;
            color: white;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .products-container {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (max-width: 992px) {
            .products-container {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .navigation-arrows {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .products-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }

            .section-title,
            .section-subtitle {
                font-size: 28px;
            }

            .container {
                padding: 20px 10px;
            }
        }

        @media (max-width: 480px) {
            .products-container {
                grid-template-columns: 1fr;
            }
        }

        /* Fix for Select2 dropdown z-index issue in modal */
        .select2-container {
            z-index: 9999 !important;
        }
        
        .select2-container--default .select2-selection--single {
            z-index: 9999 !important;
        }
        
        .select2-dropdown {
            z-index: 9999 !important;
        }
        
        .select2-results {
            z-index: 9999 !important;
        }
        
        /* Ensure modal backdrop doesn't interfere */
        .modal-backdrop {
            z-index: 1040 !important;
        }
        
        /* Additional fix for select2 container inside modal */
        .modal .select2-container .select2-dropdown {
            z-index: 9999 !important;
        }
    </style>
       
</head>

<body style="background-color: #f8f9fa; margin: 0; padding: 0;">

    <!--============================
        HEADER START
    ==============================-->
        @include('frontend.layouts.header')
    <!--============================
        HEADER END
    ==============================-->


    <!--============================
        MAIN MENU START
    ==============================-->
        @include('frontend.layouts.menu')
    <!--============================
        MAIN MENU END
    ==============================-->


    <!--============================
        Main Content Start
    ==============================-->
        @yield('content')
    <!--============================
       Main Content End
    ==============================-->


    <section class="product_popup_modal">
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content product-modal-content">

                </div>
            </div>
        </div>
    </section>

    <!--============================
        FOOTER PART START
    ==============================-->
        @include('frontend.layouts.footer')
    <!--============================
        FOOTER PART END
    ==============================-->


    <!--============================
        SCROLL BUTTON START
    ==============================-->
    <!-- <div class="wsus__scroll_btn">
        <i class="fas fa-chevron-up"></i>
    </div> -->
    <!--============================
        SCROLL BUTTON  END
    ==============================-->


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
    <!--Start of Tawk.to Script-->
<!-- <script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/68a4377ca4330219243a0a09/1j30nhgfl';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script> -->
<!--End of Tawk.to Script-->
<script src='https://www.noupe.com/embed/0198c2b8b2c47fcab04e58a48979ad02cb40.js'></script>
</body>

</html>
