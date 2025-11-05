
@extends('frontend.layouts.master')

@section('title')
    {{$settings->site_name}} || Rent Products
@endsection

@section('content')
    <!--============================
        RENT PRODUCTS PAGE START
    ==============================-->
    <section id="wsus__product_page">
        <div class="container">
            <div class="row">  
                <div class="col-xl-6 col-lg-5 offset-4 hide" style="float: center;">
                    <ul class="nav nav-pills" id="product-type-tab" role="tablist">
                        <li class="nav-item active" style="flex: 0 0 auto;">
                            <button class="nav-link active" id="rent-tab" data-bs-toggle="pill" data-bs-target="#rent-products" type="button" role="tab" aria-controls="rent-products" aria-selected="true" style="font-size:32px;color:#000;">Rent Furniture</button>
                        </li>
                    </ul>
                </div>
                                     
                <div class="container">
                    <div class="row-demo-1">
                        <div class="mega-menu-list" style="display: flex; flex-wrap: wrap; gap: 15px; padding: 15px;">
                            <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.rent', ['category' => 'sofa']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/Living Room.avif') }}" style="height: 50px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Sofa</p>
                                    </a>
                                </div>
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.rent', ['category' => 'bed']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/Bedroom.avif') }}" style="height: 50px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Bed</p>
                                    </a>
                                </div>
                            </div>
                            <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.rent', ['category' => 'table']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/table_icon.avif') }}" style="height: 50px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Table</p>
                                    </a>
                                </div>
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.rent', ['category' => 'wardrobe']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/Storage.avif') }}" style="height: 50px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Wardrobe</p>
                                    </a>
                                </div>
                            </div>
                            <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.rent', ['category' => 'study']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/study.jpg') }}" style="height: 50px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Study</p>
                                    </a>
                                </div>
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.rent', ['category' => 'dining-set']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/Dining.avif') }}" style="height: 50px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Dining Set</p>
                                    </a>
                                </div>
                            </div>
                            <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.rent', ['category' => 'refrigerator']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/refrigarator.jpg') }}" style="height: 50px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Refrigerator</p>
                                    </a>
                                </div>
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.rent', ['category' => 'mattress']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/Mattress.avif') }}" style="height: 50px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Mattress</p>
                                    </a>
                                </div>
                            </div>
                            <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.rent', ['category' => 'chair']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/chair_icon_v5.avif') }}" style="height: 50px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Chair</p>
                                    </a>
                                </div>
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.rent', ['category' => 'washing-machine']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/washing-machine.jpg') }}" style="height: 50px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Washing Machine</p>
                                    </a>
                                </div>
                            </div>
                            <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.rent', ['category' => 'oven']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/Mattress.avif') }}" style="height: 50px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Oven</p>
                                    </a>
                                </div>
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.rent', ['category' => 'tv']) }}">
                                        <img src="{{ asset('frontend/assets/images/payment/7009502430 (1).avif') }}" style="height: 50px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Television</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <style>
                        @media (max-width: 768px) {
                            .row-demo-1 { display: none; }
                            .mega-menu-list {
                                flex-direction: column;
                                align-items: center;
                                gap: 10px;
                                padding: 10px;
                            }
                            .mega-menu-item {
                                min-width: 100%;
                                display: flex;
                                flex-direction: row;
                                justify-content: space-around;
                                flex-wrap: wrap;
                            }
                            .menu-heading {
                                flex: 1 1 45%;
                                padding: 8px;
                            }
                            .menu-heading img {
                                height: 40px;
                            }
                            .menu-heading p {
                                font-size: 12px;
                                margin: 3px 0;
                            }
                            .hide { display: none; }
                        }

                        @media (min-width: 769px) {
                            .mega-menu-list {
                                flex-direction: row;
                                justify-content: center;
                            }
                            .mega-menu-item {
                                display: flex;
                                flex-direction: column;
                                align-items: center;
                            }
                            .hide { display: none; }
                        }

                        /* Enhanced Rental Slider Styles */
                        .duration-slider {
                            -webkit-appearance: none;
                            appearance: none;
                            background: linear-gradient(to right, #28a745 0%, #28a745 2.7%, #ddd 2.7%, #ddd 100%);
                            cursor: pointer;
                            height: 6px;
                            border-radius: 3px;
                            outline: none;
                        }

                        .duration-slider::-webkit-slider-thumb {
                            -webkit-appearance: none;
                            appearance: none;
                            height: 22px;
                            width: 22px;
                            border-radius: 50%;
                            background: #28a745;
                            border: 3px solid #fff;
                            box-shadow: 0 3px 10px rgba(0,0,0,0.3);
                            cursor: pointer;
                            transition: all 0.3s ease;
                        }

                        .duration-slider::-webkit-slider-thumb:hover {
                            background: #218838;
                            transform: scale(1.15);
                            box-shadow: 0 4px 15px rgba(0,0,0,0.4);
                        }

                        .duration-slider::-moz-range-thumb {
                            height: 22px;
                            width: 22px;
                            border-radius: 50%;
                            background: #28a745;
                            border: 3px solid #fff;
                            box-shadow: 0 3px 10px rgba(0,0,0,0.3);
                            cursor: pointer;
                            transition: all 0.3s ease;
                        }

                        .duration-slider::-moz-range-thumb:hover {
                            background: #218838;
                            transform: scale(1.15);
                            box-shadow: 0 4px 15px rgba(0,0,0,0.4);
                        }

                        /* Enhanced button styles */
                        .rent-now-btn {
                            transition: all 0.3s ease;
                            position: relative;
                            overflow: hidden;
                        }

                        .rent-now-btn:hover {
                            background-color: #218838 !important;
                            transform: translateY(-2px);
                            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                        }

                        .rent-now-btn:active {
                            transform: translateY(0);
                        }

                        .rent-now-btn:disabled {
                            background-color: #6c757d !important;
                            cursor: not-allowed;
                            transform: none;
                        }

                        /* Discount badges */
                        .discount-badge {
                            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
                            color: white;
                            padding: 3px 8px;
                            border-radius: 12px;
                            font-size: 10px;
                            font-weight: 700;
                            margin-left: 8px;
                            display: inline-block;
                            animation: pulse 2s infinite;
                            box-shadow: 0 2px 4px rgba(238, 90, 82, 0.3);
                        }

                        @keyframes pulse {
                            0% { transform: scale(1); }
                            50% { transform: scale(1.05); }
                            100% { transform: scale(1); }
                        }

                        /* Loading spinner */
                        .spinner {
                            display: inline-block;
                            width: 12px;
                            height: 12px;
                            border: 2px solid #ffffff;
                            border-radius: 50%;
                            border-top-color: transparent;
                            animation: spin 1s ease-in-out infinite;
                        }

                        @keyframes spin {
                            to { transform: rotate(360deg); }
                        }

                        /* Success animation */
                        .success-animation {
                            animation: successPulse 0.6s ease-in-out;
                        }

                        @keyframes successPulse {
                            0% { transform: scale(1); }
                            50% { transform: scale(1.05); }
                            100% { transform: scale(1); }
                        }

                        /* Tooltip styles */
                        .pricing-tooltip {
                            position: absolute;
                            background: #333;
                            color: white;
                            padding: 8px 12px;
                            border-radius: 6px;
                            font-size: 12px;
                            z-index: 1000;
                            opacity: 0.9;
                            pointer-events: none;
                            white-space: nowrap;
                            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
                        }

                        /* Wishlist hover effects */
                        .add_to_wishlist {
                            transition: all 0.3s ease;
                        }

                        .add_to_wishlist:hover {
                            transform: scale(1.1);
                            color: #e74c3c !important;
                        }
                    </style>
                </div>

                <div class="col-xl-3 col-lg-4">
                    <div class="wsus__sidebar_filter">
                        <p>Filter</p>
                        <span class="wsus__filter_icon">
                            <i class="far fa-minus" id="minus"></i>
                            <i class="far fa-plus" id="plus"></i>
                        </span>
                    </div>
                    <div class="wsus__product_sidebar" id="sticky_sidebar">
                        <div class="accordion" id="accordionExample">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        All Categories
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show"
                                    aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <ul>
                                            @foreach ($categories as $category)
                                                <li><a href="{{ route('products.rent', ['category' => $category->slug]) }}">{{ $category->name }}</a></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Price Range
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse show"
                                    aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <div class="price_ranger">
                                            <form action="{{ url()->current() }}">
                                                @foreach (request()->query() as $key => $value)
                                                    @if($key != 'range')
                                                        <input type="hidden" name="{{ $key }}" value="{{ $value }}" />
                                                    @endif
                                                @endforeach
                                                <input type="hidden" id="slider_range" name="range" class="flat-slider" />
                                                <button type="submit" class="common_btn">Filter</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        Brand
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse show"
                                    aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <ul>
                                            @foreach ($brands as $brand)
                                                <li><a href="{{ route('products.rent', ['brand' => $brand->slug]) }}">{{ $brand->name }}</a></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- Popular Rental Periods Filter -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                        Popular Rental Periods
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse show"
                                    aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <ul>
                                            <li><a href="{{ route('products.rent', array_merge(request()->query(), ['suggested_duration' => '1'])) }}">1 Month</a></li>
                                            <li><a href="{{ route('products.rent', array_merge(request()->query(), ['suggested_duration' => '3'])) }}">3 Months <small class="text-success">(5% off)</small></a></li>
                                            <li><a href="{{ route('products.rent', array_merge(request()->query(), ['suggested_duration' => '6'])) }}">6 Months <small class="text-success">(10% off)</small></a></li>
                                            <li><a href="{{ route('products.rent', array_merge(request()->query(), ['suggested_duration' => '12'])) }}">12 Months <small class="text-success">(20% off)</small></a></li>
                                            <li><a href="{{ route('products.rent', array_merge(request()->query(), ['suggested_duration' => '24'])) }}">24 Months <small class="text-success">(25% off)</small></a></li>
                                            <li><a href="{{ route('products.rent', array_merge(request()->query(), ['suggested_duration' => '36'])) }}">36 Months <small class="text-success">(25% off)</small></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-9 col-lg-8">
                    <div class="row">
                        <div class="col-xl-12 d-none d-md-block mt-md-4 mt-lg-0">
                            <div class="wsus__product_topbar">
                                <div class="wsus__product_topbar_left">
                                    <div class="nav nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                        <button class="nav-link {{ session()->has('product_list_style') && session()->get('product_list_style') == 'grid' ? 'active' : '' }} {{ !session()->has('product_list_style') ? 'active' : '' }} list-view" data-id="grid" id="v-pills-home-tab" data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home" aria-selected="true">
                                            <i class="fas fa-th"></i>
                                        </button>
                                        <button class="nav-link list-view {{ session()->has('product_list_style') && session()->get('product_list_style') == 'list' ? 'active' : '' }}" data-id="list" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="false">
                                            <i class="fas fa-list-ul"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-content" id="v-pills-tabContent">
                            <!-- Grid View -->
                            <div class="tab-pane fade {{ session()->has('product_list_style') && session()->get('product_list_style') == 'grid' ? 'show active' : '' }} {{ !session()->has('product_list_style') ? 'show active' : '' }}" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                                <div class="row">
                                    @foreach ($products as $product)
                                        <div class="col-xl-4 col-sm-6" style="padding: 5px;">
                                            <div class="wsus__product_item">
                                                <span class="wsus__new">{{ productType($product->product_type) }}</span>
                                                @if (checkDiscount($product) && $product->offer_price)
                                                    <span class="wsus__minus">-{{ calculateDiscountPercent($product->rent_price_1_month, $product->offer_price) }}%</span>
                                                @endif
                                                <a class="wsus__pro_link" href="{{ route('product-detail', $product->slug) }}">
                                                    <img src="{{ asset($product->thumb_image) }}" alt="product" class="img-fluid w-100 img_1" />
                                                    <img src="@if(isset($product->productImageGalleries[0]->image)) {{ asset($product->productImageGalleries[0]->image) }} @else {{ asset($product->thumb_image) }} @endif" alt="product" class="img-fluid w-100 img_2" />
                                                </a>
                                                <ul class="wsus__single_pro_icon">
                                                    <li><a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal" class="show_product_modal" data-id="{{ $product->id }}"><i class="far fa-eye"></i></a></li>
                                                    <li><a href="#" class="add_to_wishlist" data-id="{{ $product->id }}"><i class="far fa-heart"></i></a></li>
                                                </ul>

                                                <div class="wsus__product_details">
                                                    <p style="margin: 0 4px 5px; font-family: 'Recline'; font-size: 18px; font-weight: 500; color: #222; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.3;">{{ $product->category->name }}</p>
                                                    <a class="wsus__pro_name" href="{{ route('product-detail', $product->slug) }}">{{ limitText($product->name, 52) }}</a>
                                                    <p class="wsus__pro_rating">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            @if ($i <= $product->ratings_avg_review)
                                                                <i class="fas fa-star"></i>
                                                            @else
                                                                <i class="far fa-star"></i>
                                                            @endif
                                                        @endfor
                                                        <span>({{ $product->reviews_count }} review)</span>
                                                    </p>

                                                    @if($product->rent_price_1_month)
                                                        <!-- Enhanced Rental Duration Selector -->
                                                        <div class="rental-duration-selector" style="margin: 10px 0;">
                                                            <label style="font-size: 12px; font-weight: 500; margin-bottom: 8px; display: block;">Rental Period:</label>
                                                            <form class="rental-form" data-product-id="{{ $product->id }}">
                                                                <!-- Enhanced Drag Slider -->
                                                                <div class="duration-slider-container" style="margin-bottom: 10px;">
                                                                    <div class="slider-wrapper" style="position: relative; margin: 15px 0;">
                                                                        <input type="range" 
                                                                               class="duration-slider" 
                                                                               name="rental_duration" 
                                                                               min="1" 
                                                                               max="36" 
                                                                               value="1" 
                                                                               style="width: 100%;"
                                                                               data-product-id="{{ $product->id }}"
                                                                               data-base-price="{{ $product->rent_price_1_month }}">
                                                                        
                                                                        <!-- Enhanced Slider Value Display -->
                                                                        <div class="slider-value" style="text-align: center; margin-top: 8px; font-size: 14px; font-weight: 600; color: #28a745;">
                                                                            <span class="duration-display">1 Month</span>
                                                                            <span class="savings-display" style="font-size: 10px; color: #666; display: block;"></span>
                                                                        </div>
                                                                        
                                                                        <!-- Slider Markers -->
                                                                        <div class="slider-markers" style="display: flex; justify-content: space-between; margin-top: 5px; font-size: 10px; color: #666;">
                                                                            <span>1M</span>
                                                                            <span>6M</span>
                                                                            <span>12M</span>
                                                                            <span>18M</span>
                                                                            <span>24M</span>
                                                                            <span>36M</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                
                                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                                <input type="hidden" name="qty" value="1">
                                                                @foreach ($product->variants as $variant)
                                                                    @if ($variant->status != 0)
                                                                        <select class="d-none" name="variants_items[]">
                                                                            @foreach ($variant->productVariantItems as $variantItem)
                                                                                @if ($variantItem->status != 0)
                                                                                    <option value="{{ $variantItem->id }}" {{ $variantItem->is_default == 1 ? 'selected' : '' }}>{{ $variantItem->name }} ({{ $settings->currency_icon }}{{ $variantItem->price }})</option>
                                                                                @endif
                                                                            @endforeach
                                                                        </select>
                                                                    @endif
                                                                @endforeach
                                                                
                                                                <button type="submit" class="rent-now-btn" style="width: 100%; background-color: #28a745; color: white; border: none; padding: 8px; border-radius: 4px; font-size: 12px; cursor: pointer;">
                                                                    Rent Now
                                                                </button>
                                                            </form>
                                                        </div>
                                                    @endif
                                                </div>

                                                <p class="wsus__pro_type" style="margin: 0px; font-size: 16px; font-weight: 500; color: rgb(85, 85, 85); padding: 6px 24px; display: inline-block; border-top-right-radius: 16px; border-bottom-right-radius: 16px; background: rgb(221, 227, 249); position: relative; top: 14px; line-height: 1.3;">
                                                    Rent
                                                </p>

                                                @if($product->rent_price_1_month)
                                                    <div class="card-product-info" style="background-color:#28a745;border-radius: 10px;padding: 15px;">
                                                        <div class="rent-pricing" style="color: white;">
                                                            <div class="pricing-display" data-product-id="{{ $product->id }}">
                                                                <div class="current-price" style="text-align: center;">
                                                                    <div style="font-size: 14px; margin-bottom: 5px;">
                                                                        <span class="duration-text">1 Month Rental</span>
                                                                        @if (checkDiscount($product) && $product->offer_price)
                                                                            <span class="discount-badge">{{ calculateDiscountPercent($product->rent_price_1_month, $product->offer_price) }}% OFF</span>
                                                                        @endif
                                                                    </div>
                                                                    <div style="font-size: 24px; font-weight: 700;">
                                                                        <span class="price-amount" data-base-price="{{ $product->rent_price_1_month }}">
                                                                            {{ $settings->currency_icon }}{{ number_format($product->offer_price ?? $product->rent_price_1_month, 2) }}
                                                                        </span>
                                                                        <span style="font-size: 12px; font-weight: 400;">/month</span>
                                                                    </div>
                                                                </div>
                                                                <div class="savings-info" style="text-align: center; font-size: 12px; margin-top: 8px;">
                                                                    <span class="savings-text"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
        RENT PRODUCTS PAGE END
    ==============================-->

    @section('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const sliders = document.querySelectorAll('.duration-slider');
                const discountRates = {
                    1: 0,    // 1 month: no discount
                    3: 5,    // 3 months: 5% off
                    6: 10,   // 6 months: 10% off
                    12: 20,  // 12 months: 20% off
                    24: 25,  // 24 months: 25% off
                    36: 25   // 36 months: 25% off
                };

                sliders.forEach(slider => {
                    const productId = slider.getAttribute('data-product-id');
                    const basePrice = parseFloat(slider.getAttribute('data-base-price'));
                    const durationDisplay = slider.closest('.rental-duration-selector').querySelector('.duration-display');
                    const savingsDisplay = slider.closest('.rental-duration-selector').querySelector('.savings-display');
                    const priceAmount = document.querySelector(`.pricing-display[data-product-id="${productId}"] .price-amount`);
                    const durationText = document.querySelector(`.pricing-display[data-product-id="${productId}"] .duration-text`);
                    const savingsText = document.querySelector(`.pricing-display[data-product-id="${productId}"] .savings-text`);
                    const currencyIcon = '{{ $settings->currency_icon }}';

                    // Update UI on slider change
                    slider.addEventListener('input', function () {
                        const duration = parseInt(this.value);
                        let discount = 0;

                        // Determine discount based on duration
                        if (duration >= 36) discount = discountRates[36];
                        else if (duration >= 24) discount = discountRates[24];
                        else if (duration >= 12) discount = discountRates[12];
                        else if (duration >= 6) discount = discountRates[6];
                        else if (duration >= 3) discount = discountRates[3];
                        else discount = discountRates[1];

                        // Calculate discounted price
                        const discountedPrice = basePrice * (1 - discount / 100);
                        const monthlyPrice = (discountedPrice / duration).toFixed(2);

                        // Update slider background to reflect progress
                        const percentage = ((duration - 1) / (36 - 1)) * 100;
                        this.style.background = `linear-gradient(to right, #28a745 ${percentage}%, #ddd ${percentage}%)`;

                        // Update duration display
                        durationDisplay.textContent = `${duration} Month${duration > 1 ? 's' : ''}`;
                        durationText.textContent = `${duration} Month${duration > 1 ? 's' : ''} Rental`;

                        // Update price display
                        priceAmount.textContent = `${currencyIcon}${monthlyPrice}`;

                        // Update savings display
                        if (discount > 0) {
                            const savings = (basePrice - discountedPrice).toFixed(2);
                            savingsDisplay.textContent = `Save ${discount}% on ${duration} months`;
                            savingsText.textContent = `You save ${currencyIcon}${savings} over ${duration} months`;
                        } else {
                            savingsDisplay.textContent = '';
                            savingsText.textContent = '';
                        }
                    });

                    // Trigger initial update
                    slider.dispatchEvent(new Event('input'));
                });

                // Handle Rent Now button click
                document.querySelectorAll('.rent-now-btn').forEach(button => {
                    button.addEventListener('click', function (e) {
                        e.preventDefault();
                        const form = this.closest('.rental-form');
                        const duration = form.querySelector('.duration-slider').value;
                        const productId = form.querySelector('input[name="product_id"]').value;

                        // Add spinner to button
                        this.innerHTML = '<span class="spinner"></span> Processing...';
                        this.disabled = true;

                        // Simulate form submission (replace with actual AJAX call)
                        setTimeout(() => {
                            // Example: Submit form via AJAX or redirect
                            console.log(`Renting product ${productId} for ${duration} months`);
                            this.innerHTML = 'Rent Now';
                            this.disabled = false;
                            this.classList.add('success-animation');
                            setTimeout(() => this.classList.remove('success-animation'), 600);
                        }, 1000);
                    });
                });
            });
        </script>
    @endsection
@endsection
