@extends('frontend.layouts.master')

@section('title')
    {{$settings->site_name}} || Bikes on Rent
@endsection

@section('content')
    <!--============================
        BIKES ON RENT PAGE START
    ==============================-->
    <section id="wsus__product_page">
        <div class="container">
            <div class="row">  
                <div class="col-xl-6 col-lg-5 offset-4 hide" style="float: center;">
                    <ul class="nav nav-pills" id="product-type-tab" role="tablist">
                        <li class="nav-item" style="flex: 0 0 auto;">
                            <button class="nav-link active" id="rent-tab" data-bs-toggle="pill" data-bs-target="#rent-bikes" type="button" role="tab" aria-controls="rent-bikes" aria-selected="true" style="font-size:32px;color:#000;">Bikes on Rent</button>
                        </li>
                    </ul>
                </div>
                                     
                <div class="container">
                    <div class="row-demo-1">
                        <div class="mega-menu-list" style="display: flex; flex-wrap: wrap; gap: 15px; padding: 15px;">
                            @foreach ($subcategories as $subcategory)
                                <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                    <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                        <a href="{{ route('bikes.rent', ['subcategory' => $subcategory->slug]) }}">
                                            <img src="{{ asset($subcategory->image ?? 'frontend/assets/images/icon/bike-default.png') }}" style="height: 70px; width: auto;" />
                                            <p style="font-size: 14px; margin: 5px 0;">{{ $subcategory->name }}</p>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <style>
                        @media (max-width: 768px) {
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
                        }

                        /* Enhanced Slider Styles */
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
                            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
                            cursor: pointer;
                            transition: all 0.3s ease;
                        }

                        .duration-slider::-webkit-slider-thumb:hover {
                            background: #218838;
                            transform: scale(1.15);
                            box-shadow: 0 4px 12px rgba(0,0,0,0.4);
                        }

                        .duration-slider::-moz-range-thumb {
                            height: 22px;
                            width: 22px;
                            border-radius: 50%;
                            background: #28a745;
                            border: 3px solid #fff;
                            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
                            cursor: pointer;
                            transition: all 0.3s ease;
                        }

                        .duration-slider::-moz-range-thumb:hover {
                            background: #218838;
                            transform: scale(1.15);
                            box-shadow: 0 4px 12px rgba(0,0,0,0.4);
                        }

                        .rent-now-btn {
                            transition: all 0.3s ease;
                        }

                        .rent-now-btn:hover {
                            background-color: #218838 !important;
                            transform: translateY(-2px);
                            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
                        }

                        .rent-now-btn:active {
                            transform: translateY(0);
                        }

                        .rent-now-btn:disabled {
                            background-color: #6c757d !important;
                            cursor: not-allowed;
                            transform: none;
                        }

                        /* Enhanced discount badges */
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

                        /* Pricing display enhancements */
                        .pricing-display {
                            transition: all 0.3s ease;
                        }

                        .price-amount {
                            transition: all 0.3s ease;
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
                    </style>
                </div>

                <style> 
                    @media (max-width: 768px) { 
                        .row-demo-1 { display: none; } 
                        .mega-menu-list { flex-direction: column; align-items: center; gap: 10px; padding: 10px; } 
                        .mega-menu-item { min-width: 100%; display: flex; flex-direction: row; justify-content: space-around; flex-wrap: wrap; } 
                        .menu-heading { flex: 1 1 45%; padding: 8px; } 
                        .menu-heading img { height: 40px; } 
                        .menu-heading p { font-size: 12px; margin: 3px 0; } 
                        .hide{display: none;} 
                    } 
                    @media (min-width: 769px) { 
                        .mega-menu-list { flex-direction: row; justify-content: center; } 
                        .mega-menu-item { display: flex; flex-direction: column; align-items: center; } 
                        .hide{display: none}
                    } 
                </style>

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
                            <!-- Subcategories Filter -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        Bike Types
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show"
                                    aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <ul>
                                            @foreach ($subcategories as $subcategory)
                                                <li><a href="{{ route('bikes.rent', ['subcategory' => $subcategory->slug]) }}">{{ $subcategory->name }}</a></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Price Range Filter -->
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
                                                    @if ($key != 'range')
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

                            <!-- Brand Filter -->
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
                                                <li><a href="{{ route('bikes.rent', ['brand' => $brand->slug]) }}">{{ $brand->name }}</a></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Engine Capacity Filter -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                        Engine Capacity
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse show"
                                    aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <ul>
                                            <li><a href="{{ route('bikes.rent', ['engine_capacity' => '100-150cc']) }}">100-150cc</a></li>
                                            <li><a href="{{ route('bikes.rent', ['engine_capacity' => '150-200cc']) }}">150-200cc</a></li>
                                            <li><a href="{{ route('bikes.rent', ['engine_capacity' => '200-300cc']) }}">200-300cc</a></li>
                                            <li><a href="{{ route('bikes.rent', ['engine_capacity' => '300cc+']) }}">300cc+</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Fuel Type Filter -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFive">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                        Fuel Type
                                    </button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse show"
                                    aria-labelledby="headingFive" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <ul>
                                            <li><a href="{{ route('bikes.rent', ['fuel_type' => 'petrol']) }}">Petrol</a></li>
                                            <li><a href="{{ route('bikes.rent', ['fuel_type' => 'electric']) }}">Electric</a></li>
                                            <li><a href="{{ route('bikes.rent', ['fuel_type' => 'hybrid']) }}">Hybrid</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Rental Duration Filter -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingSix">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                        Popular Rental Periods
                                    </button>
                                </h2>
                                <div id="collapseSix" class="accordion-collapse collapse show"
                                    aria-labelledby="headingSix" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <ul>
                                            <li><a href="{{ route('bikes.rent', array_merge(request()->query(), ['suggested_duration' => '1'])) }}">1 Month</a></li>
                                            <li><a href="{{ route('bikes.rent', array_merge(request()->query(), ['suggested_duration' => '3'])) }}">3 Months <small class="text-success">(5% off)</small></a></li>
                                            <li><a href="{{ route('bikes.rent', array_merge(request()->query(), ['suggested_duration' => '6'])) }}">6 Months <small class="text-success">(10% off)</small></a></li>
                                            <li><a href="{{ route('bikes.rent', array_merge(request()->query(), ['suggested_duration' => '12'])) }}">12 Months <small class="text-success">(20% off)</small></a></li>
                                            <li><a href="{{ route('bikes.rent', array_merge(request()->query(), ['suggested_duration' => '24'])) }}">24 Months <small class="text-success">(25% off)</small></a></li>
                                            <li><a href="{{ route('bikes.rent', array_merge(request()->query(), ['suggested_duration' => '36'])) }}">36 Months <small class="text-success">(25% off)</small></a></li>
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
                                                @if (checkDiscount($product))
                                                    <span class="wsus__minus">-{{ calculateDiscountPercent($product->rent_price_1_month, $product->offer_price) }}%</span>
                                                @endif
                                                <a class="wsus__pro_link" href="{{ route('product-detail', $product->slug) }}">
                                                    <img src="{{ asset($product->thumb_image) }}" alt="bike" class="img-fluid w-100 img_1" />
                                                    <img src="@if(isset($product->productImageGalleries[0]->image)) {{ asset($product->productImageGalleries[0]->image) }} @else {{ asset($product->thumb_image) }} @endif" alt="bike" class="img-fluid w-100 img_2" />
                                                </a>
                                                <ul class="wsus__single_pro_icon">
                                                    <li><a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal" class="show_product_modal" data-id="{{ $product->id }}"><i class="far fa-eye"></i></a></li>
                                                    <li><a href="#" class="add_to_wishlist" data-id="{{ $product->id }}"><i class="far fa-heart"></i></a></li>
                                                </ul>
                                     
                                                <div class="wsus__product_details">
                                                    <p style="margin: 0 4px 5px; font-family: 'Recline'; font-size: 18px; font-weight: 500; color: #222; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.3;">{{ $product->category->name }}</p>
                                                    <a class="wsus__pro_name" href="{{ route('product-detail', $product->slug) }}">{{ $product->name }}</a>
                                                    
                                                    <p class="list_description">{{ $product->short_description }}</p>
                                                    
                                                    <!-- Bike specifications -->
                                                    <div class="bike_specifications" style="margin: 10px 0;">
                                                        @if($product->engine_capacity)
                                                            <span class="spec_item" style="margin-right: 15px;"><strong>Engine:</strong> {{ $product->engine_capacity }}</span>
                                                        @endif
                                                        @if($product->fuel_type)
                                                            <span class="spec_item"><strong>Fuel:</strong> {{ ucfirst($product->fuel_type) }}</span>
                                                        @endif
                                                    </div>

                                                    <!-- Enhanced Rental Duration Selector for List View -->
                                                    <div class="rental-duration-selector-list" style="margin: 15px 0; border: 1px solid #e0e0e0; border-radius: 8px; padding: 15px;">
                                                        <form class="rental-form" data-product-id="{{ $product->id }}">
                                                            <div style="display: flex; flex-direction: column; gap: 15px;">
                                                                <label style="font-size: 14px; font-weight: 600; color: #333;">Rental Period:</label>
                                                                
                                                                <!-- Enhanced Drag Slider for List View -->
                                                                <div class="duration-slider-container">
                                                                    <div class="slider-wrapper" style="position: relative;">
                                                                        <input type="range" 
                                                                               class="duration-slider" 
                                                                               name="rental_duration" 
                                                                               min="1" 
                                                                               max="36" 
                                                                               value="1" 
                                                                               style="width: 100%; height: 8px;"
                                                                               data-product-id="{{ $product->id }}"
                                                                               data-base-price="{{ $product->rent_price_1_month }}">
                                                                        
                                                                        <!-- Enhanced Slider Value Display -->
                                                                        <div class="slider-value" style="text-align: center; margin: 10px 0; font-size: 16px; font-weight: 600; color: #28a745;">
                                                                            <span class="duration-display">1 Month</span>
                                                                            <span class="savings-display" style="font-size: 12px; color: #666; display: block; margin-top: 2px;"></span>
                                                                        </div>
                                                                        
                                                                        <!-- Slider Markers -->
                                                                        <div class="slider-markers" style="display: flex; justify-content: space-between; margin-top: 8px; font-size: 11px; color: #666;">
                                                                            <span>1M</span>
                                                                            <span>6M</span>
                                                                            <span>12M</span>
                                                                            <span>18M</span>
                                                                            <span>24M</span>
                                                                            <span>36M</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                
                                                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                                    <input type="hidden" name="qty" value="1">
                                                                    <button type="submit" class="rent-now-btn" style="background-color: #28a745; color: white; border: none; padding: 12px 24px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer;">
                                                                        Rent Now
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                    
                                                    <!-- Enhanced Rent pricing in list view -->
                                                    <div class="rent_pricing_list" style="background: #f8f9fa; border-radius: 8px; padding: 15px; margin: 10px 0;">
                                                        <div class="pricing-display" data-product-id="{{ $product->id }}">
                                                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                                                <div>
                                                                    <p class="wsus__price" style="margin: 0; font-size: 18px; font-weight: 600; color: #333;">
                                                                        <strong>Total Cost:</strong> 
                                                                        <span class="total-price" data-base-price="{{ $product->rent_price_1_month }}">
                                                                            {{ $settings->currency_icon }}{{ $product->rent_price_1_month }}
                                                                        </span>
                                                                        <small style="color: #666;">(<span class="duration-text">1 Month</span>)</small>
                                                                    </p>
                                                                    <p style="font-size: 12px; color: #666; margin: 5px 0 0 0;">
                                                                        <span class="price-breakdown">{{ $settings->currency_icon }}{{ $product->rent_price_1_month }}/month</span>
                                                                    </p>
                                                                </div>
                                                                <div class="discount-indicator" style="display: none;">
                                                                    <span class="discount-badge">SAVE</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <ul class="wsus__single_pro_icon">
                                                        <li><a href="#" class="add_to_wishlist" data-id="{{ $product->id }}"><i class="far fa-heart"></i></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        @if ($products->isEmpty())
                            <div class="text-center mt-5">
                                <div class="card">
                                    <div class="card-body">
                                        <h2>No bikes available for rent!</h2>
                                        <p class="text-muted">Check back later or try adjusting your filters.</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <div class="col-xl-12 text-center">
                        <div class="mt-5" style="display:flex; justify-content:center">
                            @if ($products->hasPages())
                                {{ $products->withQueryString()->links() }}
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
        BIKES ON RENT PAGE END
    ==============================-->
@endsection

@push('scripts')
    <script>
        $(document).ready(function(){
            // CSRF Token Setup
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // List view toggle
            $('.list-view').on('click', function(){
                let style = $(this).data('id');
                $.ajax({
                    method: 'GET',
                    url: "{{ route('change-product-list-view') }}",
                    data: { style: style },
                    success: function(data){
                        // Handle success if needed
                    }
                });
            });

            // Add to wishlist
            $('.add_to_wishlist').on('click', function(e) {
                e.preventDefault();
                let productId = $(this).data('id');
                $.ajax({
                    method: 'POST',
                    url: '{{ route("user.wishlist.store") }}',
                    data: { product_id: productId, _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        toastr.success(response.message);
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON?.message || 'Error adding to wishlist');
                    }
                });
            });

            // Enhanced rental pricing calculation with progressive discounts
            function calculateRentalPrice(basePrice, duration) {
                let totalPrice = basePrice * duration;
                let discountPercent = 0;
                
                // Progressive discount tiers matching CartController
                if (duration >= 24) {
                    discountPercent = 25; // 25% discount for 24+ months
                } else if (duration >= 12) {
                    discountPercent = 20; // 20% discount for 12+ months
                } else if (duration >= 6) {
                    discountPercent = 10; // 10% discount for 6+ months
                } else if (duration >= 3) {
                    discountPercent = 5; // 5% discount for 3+ months
                }
                
                if (discountPercent > 0) {
                    totalPrice = totalPrice * (1 - discountPercent / 100);
                }
                
                return {
                    totalPrice: Math.round(totalPrice),
                    discountPercent: discountPercent,
                    pricePerMonth: Math.round(totalPrice / duration),
                    originalTotal: basePrice * duration,
                    savings: Math.round((basePrice * duration) - totalPrice)
                };
            }

            // Update slider background based on value
            function updateSliderBackground(slider, value) {
                const percentage = ((value - 1) / (36 - 1)) * 100;
                slider.style.background = `linear-gradient(to right, #28a745 0%, #28a745 ${percentage}%, #ddd ${percentage}%, #ddd 100%)`;
            }

            // Enhanced duration slider change handler
            $('.duration-slider').on('input', function() {
                const duration = parseInt($(this).val());
                const productId = $(this).data('product-id');
                const basePrice = parseFloat($(this).data('base-price'));
                
                // Update slider background
                updateSliderBackground(this, duration);
                
                // Calculate pricing with discounts
                const pricing = calculateRentalPrice(basePrice, duration);
                
                // Update duration display
                const durationText = duration + (duration == 1 ? ' Month' : ' Months');
                const sliderContainer = $(this).closest('.duration-slider-container');
                sliderContainer.find('.duration-display').text(durationText);
                
                // Update savings display
                const savingsDisplay = sliderContainer.find('.savings-display');
                if (pricing.discountPercent > 0) {
                    savingsDisplay.text(`Save ${pricing.discountPercent}% ({{ $settings->currency_icon }}${pricing.savings})`).show();
                } else {
                    savingsDisplay.hide();
                }
                
                // Update pricing display
                const pricingDisplay = $(this).closest('.wsus__product_item').find('.pricing-display[data-product-id="' + productId + '"]');
                
                // For grid view
                if (pricingDisplay.find('.price-amount').length) {
                    const rentalText = duration + (duration == 1 ? ' Month Rental' : ' Months Rental');
                    let displayText = rentalText;
                    
                    if (pricing.discountPercent > 0) {
                        displayText += `<span class="discount-badge">${pricing.discountPercent}% OFF</span>`;
                    }
                    
                    pricingDisplay.find('.duration-text').html(displayText);
                    pricingDisplay.find('.price-amount').text('{{ $settings->currency_icon }}' + pricing.totalPrice);
                    pricingDisplay.find('.price-per-month').text('{{ $settings->currency_icon }}' + pricing.pricePerMonth + '/month');
                }
                
                // For list view
                if (pricingDisplay.find('.total-price').length) {
                    let displayText = durationText;
                    if (pricing.discountPercent > 0) {
                        displayText += ` - ${pricing.discountPercent}% OFF`;
                    }
                    
                    pricingDisplay.find('.duration-text').text(displayText);
                    pricingDisplay.find('.total-price').text('{{ $settings->currency_icon }}' + pricing.totalPrice);
                    pricingDisplay.find('.price-breakdown').text('{{ $settings->currency_icon }}' + pricing.pricePerMonth + '/month');
                    
                    // Show/hide discount indicator
                    const discountIndicator = pricingDisplay.closest('.rent_pricing_list').find('.discount-indicator');
                    if (pricing.discountPercent > 0) {
                        discountIndicator.find('.discount-badge').text(`SAVE ${pricing.discountPercent}%`);
                        discountIndicator.show();
                    } else {
                        discountIndicator.hide();
                    }
                }
            });

            // Initialize sliders on page load
            $('.duration-slider').each(function() {
                updateSliderBackground(this, 1);
            });

            // Enhanced rental form submission
            $('.rental-form').on('submit', function(e) {
                e.preventDefault();
                
                const form = $(this);
                const duration = form.find('.duration-slider').val();
                const productId = form.find('input[name="product_id"]').val();
                const qty = form.find('input[name="qty"]').val() || 1;
                
                const formData = {
                    product_id: productId,
                    rental_duration: parseInt(duration),
                    qty: parseInt(qty),
                    _token: "{{ csrf_token() }}"
                };
                
                // Enhanced button loading state
                const submitBtn = form.find('.rent-now-btn');
                const originalText = submitBtn.text();
                const originalHtml = submitBtn.html();
                
                submitBtn.prop('disabled', true)
                    .html('<span class="spinner"></span> Adding to Cart...')
                    .css('cursor', 'not-allowed');
                
                $.ajax({
                    method: 'POST',
                    url: '{{ route("cart.add-to-cart") }}',
                    data: formData,
                    success: function(response) {
                        // Reset button
                        submitBtn.prop('disabled', false)
                            .html(originalHtml)
                            .css('cursor', 'pointer');
                        
                        // Show success message with details
                        const durationText = duration == 1 ? '1 month' : duration + ' months';
                        const message = response.message || `Added to cart for ${durationText} rental!`;
                        toastr.success(message);
                        
                        // Update cart count if function exists
                        if (typeof updateCartCount === 'function') {
                            updateCartCount();
                        }
                        
                        // Optional: Update cart icon count
                        $.ajax({
                            method: 'GET',
                            url: '{{ route("cart.get-count") }}',
                            success: function(data) {
                                $('.cart_count').text(data);
                            }
                        });
                    },
                    error: function(xhr) {
                        // Reset button
                        submitBtn.prop('disabled', false)
                            .html(originalHtml)
                            .css('cursor', 'pointer');
                        
                        let errorMessage = 'An error occurred. Please try again.';
                        
                        if (xhr.responseJSON) {
                            errorMessage = xhr.responseJSON.message || errorMessage;
                        } else if (xhr.status === 404) {
                            errorMessage = 'Service temporarily unavailable. Please try again later.';
                        } else if (xhr.status === 422) {
                            errorMessage = 'Invalid rental duration selected.';
                        }
                        
                        toastr.error(errorMessage);
                    }
                });
            });

            // Real-time pricing preview on hover
            $('.duration-slider').on('mousemove', function(e) {
                const slider = this;
                const rect = slider.getBoundingClientRect();
                const percentage = (e.clientX - rect.left) / rect.width;
                const value = Math.round((percentage * (36 - 1)) + 1);
                
                if (value >= 1 && value <= 36) {
                    const basePrice = parseFloat($(this).data('base-price'));
                    const pricing = calculateRentalPrice(basePrice, value);
                    
                    // Show tooltip with pricing info
                    const tooltip = $(this).siblings('.pricing-tooltip');
                    if (tooltip.length === 0) {
                        $(this).parent().append(`
                            <div class="pricing-tooltip" style="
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
                            ">
                                ${value} months: {{ $settings->currency_icon }}${pricing.totalPrice}
                                ${pricing.discountPercent > 0 ? ` (${pricing.discountPercent}% off)` : ''}
                            </div>
                        `);
                    } else {
                        tooltip.html(`
                            ${value} months: {{ $settings->currency_icon }}${pricing.totalPrice}
                            ${pricing.discountPercent > 0 ? ` (${pricing.discountPercent}% off)` : ''}
                        `);
                    }
                    
                    tooltip.css({
                        left: e.clientX - rect.left - (tooltip.outerWidth() / 2),
                        top: -tooltip.outerHeight() - 10
                    }).show();
                }
            });

            // Hide tooltip on mouse leave
            $('.duration-slider').on('mouseleave', function() {
                $(this).siblings('.pricing-tooltip').hide();
            });
        });

        // Price range slider initialization
        @php
            if (request()->has('range') && request()->range != '') {
                $price = explode(';', request()->range);
                $from = $price[0];
                $to = $price[1];
            } else {
                $from = 0;
                $to = 5000;
            }
        @endphp
        jQuery(function () {
            jQuery("#slider_range").flatslider({
                min: 0, max: 10000,
                step: 100,
                values: [{{ $from }}, {{ $to }}],
                range: true,
                einheit: '{{ $settings->currency_icon }}'
            });
        });
    </script>
@endpush

