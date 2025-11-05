<section id="wsus__banner" >
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="wsus__banner_content">
                    <div class="row banner_slider">
                        @foreach ($sliders as $slider)
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                <div class="wsus__single_slider" style="background: url({{$slider->banner}});">
                                    <div class="wsus__single_slider_text" style="padding-top:100px;padding-bottom:100px;">
                                        <!-- <h3>{!! $slider->type !!}</h3>
                                        <h1>{!! $slider->title !!}</h1>
                                        <h6>start at {{$settings->currency_icon}}{{$slider->starting_price}}</h6>
                                        <a class="common_btn" href="{{$slider->btn_url}}">shop now</a> -->
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
  <section class="categories-section" >
        {{-- <h2 class="section-title">Rent Furniture & Appliances</h2> --}}
        
        <div class="categories-grid">
            <div class="category-card packages" onclick="navigateToCategory('packages')">
              <a href="{{route('packages.index')}}">   <img
                                    src="{{ asset('frontend/assets/images/icon/package.png') }}"
                                    style="height: 50px"
                                  />
                <h3 class="category-name">Packages</h3></a>
            </div>
                 <div class="category-card bikes" onclick="navigateToCategory('bikes')">
               <a href="{{route('bikes.index')}}">  <img
                                    src="{{ asset('frontend/assets/images/icon/icon4.png') }}"
                                    style="height: 50px"
                                  />
                <h3 class="category-name">Bikes</h3></a>
            </div>
                       <div class="category-card fitness" onclick="navigateToCategory('fitness')">
               <a href="{{route('aggreement.index')}}">   <img
                                    src="{{ asset('frontend/assets/images/icon/agreement.png') }}"
                                    style="height: 50px"
                                  />
                <h3 class="category-name">Agreement</h3></a>
            </div>
            <div class="category-card furniture" onclick="navigateToCategory('furniture')">
               <a href="{{route('carpenter.rent')}}">  <img
                                    src="{{ asset('frontend/assets/images/icon/carpenter.png') }}"
                                    style="height: 50px"
                                  />
                <h3 class="category-name">Carpentor</h3></a>
            </div>
                   <div class="category-card fitness" onclick="navigateToCategory('fitness')">
               <a href="{{route('painter.rent')}}">  <img
                                    src="{{ asset('frontend/assets/images/icon/painting.png') }}"
                                    style="height: 50px"
                                  />
                <h3 class="category-name">Painter</h3></a>
            </div>
                    <div class="category-card fitness" onclick="navigateToCategory('fitness')">
                <a href="{{route('cleaning.rent')}}"> <img
                                    src="{{ asset('frontend/assets/images/icon/cleaning.png') }}"
                                    style="height: 50px"
                                  />
                <h3 class="category-name">Cleaning</h3></a>
            </div>

            

            
       
            

            
    
   
{{--        
      
              <div class="category-card fitness" onclick="navigateToCategory('fitness')">
                <div class="category-icon">💪</div>
                <h3 class="category-name">Upcoming</h3>
            </div> --}}
        </div>
    </section>
     <section id="wsus__large_banner">
    <div class="container">
        <div class="row">
            <div class="cl-xl-12">
              
                <a href="">
                    <img class="img-gluid" src="{{asset('frontend/assets/images/banner/Rental-05.webp')}}" alt="">
                </a>
                
            </div>
        </div>
    </div>
</section>
    <section id="wsus__single_banner" class="wsus__single_banner_2">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-6">
               
                <div class="wsus__single_banner_content" >
                    <a href="">
                        <img class="img-gluid" src="{{asset('frontend/assets/images/banner/s5.jpeg')}}" alt="">
                    </a>
                </div>
                
            </div>
            <div class="col-xl-6 col-lg-6">
               
                <div class="wsus__single_banner_content">
                    <a href="">
                        <img class="img-gluid" src="{{asset('frontend/assets/images/banner/s4.jpeg')}}" alt="">
                    </a>
                </div>
               
            </div>
        </div>
    </div>
</section>


<!--<section id="wsus__large_banner">-->
<!--    <div class="container">-->
<!--        <div class="row">-->
<!--            <div class="cl-xl-12">-->
              
<!--                <a href="">-->
<!--                    <img class="img-gluid" src="{{asset('frontend/assets/images/banner/top_banner_unlmtd_web.png')}}" alt="">-->
<!--                </a>-->
                
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->
    <section id="wsus__large_banner">
    <div class="container">
        <div class="row">
            <div class="cl-xl-12">
              
                <a href="">
                    <img class="img-gluid" src="{{asset('frontend/assets/images/banner/Rental 08.webp')}}" alt="">
                </a>
                
            </div>
        </div>
    </div>
</section>

<!--    <section id="wsus__large_banner">-->
<!--    <div class="container">-->
<!--        <div class="row">-->
<!--            <div class="cl-xl-12">-->
              
<!--                <a href="">-->
<!--                    <img class="img-gluid" src="{{asset('frontend/assets/images/banner/Rental-07.webp')}}" alt="">-->
<!--                </a>-->
                
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

     <style>
       

      
        /* Main Banner Section */
        .banner-section {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .banner-container {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            height: 400px;
            background: linear-gradient(135deg, #8B4513 0%, #D2691E 50%, #F4A460 100%);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .banner-content {
            flex: 1;
            padding: 60px;
            color: white;
        }

        .banner-title {
            font-size: 48px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .banner-title .highlight {
            color: #fff;
        }

        .banner-subtitle {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .banner-subtitle .offer-text {
            color: #FFD700;
            font-weight: 600;
        }

        .discount-badge {
            position: relative;
            display: inline-block;
            margin-bottom: 20px;
        }

        .discount-banner {
            background: linear-gradient(45deg, #e53e3e, #ff6b6b);
            color: white;
            padding: 15px 30px;
            font-size: 32px;
            font-weight: 800;
            transform: rotate(-5deg);
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(229, 62, 62, 0.3);
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .offer-period {
            background: #FFD700;
            color: #333;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            display: inline-block;
            margin-top: 10px;
        }

        .banner-visual {
            flex: 1;
            height: 100%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .room-box {
            width: 300px;
            height: 250px;
            background: linear-gradient(45deg, #e53e3e, #ff6b6b);
            border-radius: 15px;
            position: relative;
            transform: perspective(600px) rotateX(10deg) rotateY(-15deg);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }

        .room-interior {
            position: absolute;
            top: 20px;
            left: 20px;
            right: 20px;
            bottom: 20px;
            background: #FFF8DC;
            border-radius: 10px;
            overflow: hidden;
        }

        .furniture-items {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 60%;
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            padding: 20px;
        }

        .sofa {
            width: 80px;
            height: 40px;
            background: #D2B48C;
            border-radius: 8px;
            position: relative;
        }

        .sofa::before {
            content: '';
            position: absolute;
            top: -15px;
            left: 10px;
            right: 10px;
            height: 20px;
            background: #DEB887;
            border-radius: 5px;
        }

        .table {
            width: 40px;
            height: 25px;
            background: #8B4513;
            border-radius: 5px;
        }

        .plant {
            width: 15px;
            height: 30px;
            background: #228B22;
            border-radius: 50% 50% 0 0;
            position: relative;
        }

        .plant::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 8px;
            background: #8B4513;
            border-radius: 50%;
        }

        .moving-boxes {
            position: absolute;
            left: -50px;
            top: 50%;
            transform: translateY(-50%);
        }

        .box {
            width: 30px;
            height: 30px;
            background: #DEB887;
            border: 2px solid #D2B48C;
            margin-bottom: 5px;
            border-radius: 3px;
        }

        .box:nth-child(2) {
            width: 35px;
            height: 25px;
        }

        .box:nth-child(3) {
            width: 25px;
            height: 35px;
        }

        /* Banner Navigation */
        .banner-nav {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
        }

        .nav-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .nav-dot.active {
            background: white;
            transform: scale(1.2);
        }

        .banner-arrows {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .banner-arrows:hover {
            background: rgba(255,255,255,0.3);
        }

        .prev-arrow {
            left: 20px;
        }

        .next-arrow {
            right: 20px;
        }

        /* Categories Section */
        .categories-section {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .section-title {
            text-align: center;
            font-size: 32px;
            color: #2d3748;
            margin-bottom: 50px;
            font-weight: 600;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .category-card {
            background: white;
            border-radius: 16px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .category-card:hover {
            transform: translateY(-8px);
            border-color: #e53e3e;
            box-shadow: 0 12px 30px rgba(229, 62, 62, 0.15);
        }

        .category-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 24px;
            color: white;
        }

        .packages .category-icon { background: linear-gradient(135deg, #667eea, #764ba2); }
        .furniture .category-icon { background: linear-gradient(135deg, #f093fb, #f5576c); }
        .appliances .category-icon { background: linear-gradient(135deg, #4facfe, #00f2fe); }
        .electronics .category-icon { background: linear-gradient(135deg, #a8edea, #fed6e3); color: #333; }
        .bikes .category-icon { background: linear-gradient(135deg, #ff9a9e, #fecfef); }
        .baby-kids .category-icon { background: linear-gradient(135deg, #a18cd1, #fbc2eb); }
        .fitness .category-icon { background: linear-gradient(135deg, #ffecd2, #fcb69f); color: #333; }

        .category-name {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
            margin: 0;
        }

        /* Help Button */
        .help-button {
            position: fixed;
            bottom: 30px;
            left: 30px;
            background: #e53e3e;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(229, 62, 62, 0.3);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .help-button:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 30px rgba(229, 62, 62, 0.4);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
                padding: 15px 20px;
            }

            .search-container {
                max-width: none;
                margin: 0;
                width: 100%;
            }

            .banner-container {
                height: auto;
                flex-direction: column;
                padding: 40px 20px;
            }

            .banner-content {
                padding: 20px;
                text-align: center;
            }

            .banner-title {
                font-size: 32px;
            }

            .discount-banner {
                font-size: 24px;
                padding: 10px 20px;
            }

            .banner-visual {
                margin-top: 30px;
            }

            .room-box {
                width: 250px;
                height: 200px;
            }

            .categories-grid {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
                gap: 20px;
            }

            .category-card {
                padding: 20px 15px;
            }

            .category-icon {
                width: 50px;
                height: 50px;
                font-size: 20px;
            }

            .section-title {
                font-size: 24px;
            }
        }

        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .room-box {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .banner-content > * {
            animation: slideIn 0.8s ease-out forwards;
        }

        .banner-content > *:nth-child(1) { animation-delay: 0.2s; }
        .banner-content > *:nth-child(2) { animation-delay: 0.4s; }
        .banner-content > *:nth-child(3) { animation-delay: 0.6s; }
        .banner-content > *:nth-child(4) { animation-delay: 0.8s; }
    </style>