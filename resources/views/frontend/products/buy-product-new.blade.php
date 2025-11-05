@extends('frontend.layouts.master')

@section('title')
    {{$settings->site_name}} || Buy Products
@endsection

@section('content')
    <!--============================
        BUY PRODUCTS PAGE START
    ==============================-->
    <section id="wsus__product_page">
        <div class="container">
            <div class="row">  
                <div class="col-xl-6 col-lg-5 offset-4 hide" style="float: center;">
                    <ul class="nav nav-pills" id="product-type-tab" role="tablist">
                        <li class="nav-item" style="flex: 0 0 auto;">
                            <button class="nav-link active" id="buy-tab" data-bs-toggle="pill" data-bs-target="#buy-products" type="button" role="tab" aria-controls="buy-products" aria-selected="true" style="font-size:32px;color:#000;">Buy Furniture</button>
                        </li>
                    </ul>
                </div>
                                     
                <div class="container">
                    <div class="row-demo-1">
                        <div class="mega-menu-list" style="display: flex; flex-wrap: wrap; gap: 15px; padding: 15px;">
                            <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'sofa']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/Living Room.avif') }}" style="height: 70px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Sofa</p>
                                    </a>
                                </div>
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'bed']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/Bedroom.avif') }}" style="height: 70px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Bed</p>
                                    </a>
                                </div>
                            </div>
                            <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'table']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/table_icon.avif') }}" style="height: 70px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Table</p>
                                    </a>
                                </div>
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'wardrobe']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/Storage.avif') }}" style="height: 70px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Wardrobe</p>
                                    </a>
                                </div>
                            </div>
                            <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'study']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/study.jpg') }}" style="height: 70px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Study</p>
                                    </a>
                                </div>
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'dining-set']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/Dining.avif') }}" style="height: 70px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Dining Set</p>
                                    </a>
                                </div>
                            </div>
                            <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'refrigerator']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/refrigarator.jpg') }}" style="height: 70px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Refrigerator</p>
                                    </a>
                                </div>
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'mattress']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/Mattress.avif') }}" style="height: 70px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Mattress</p>
                                    </a>
                                </div>
                            </div>
                            <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'chair']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/chair_icon_v5.avif') }}" style="height: 70px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Chair</p>
                                    </a>
                                </div>
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'washing-machine']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/washing-machine.jpg') }}" style="height: 70px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Washing Machine</p>
                                    </a>
                                </div>
                            </div>
                            <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'oven']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/Mattress.avif') }}" style="height: 70px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Oven</p>
                                    </a>
                                </div>
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'tv']) }}">
                                        <img src="{{ asset('frontend/assets/images/payment/7009502430 (1).avif') }}" style="height: 70px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Television</p>
                                    </a>
                                </div>
                            </div>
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

                        /* Enhanced Button Styles */
                        .add_cart, .add_cart_two {
                            transition: all 0.3s ease;
                            position: relative;
                            overflow: hidden;
                        }

                        .add_cart:hover, .add_cart_two:hover {
                            background-color: #0066aa !important;
                            transform: translateY(-2px);
                            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
                        }

                        .add_cart:active, .add_cart_two:active {
                            transform: translateY(0);
                        }

                        .add_cart:disabled, .add_cart_two:disabled {
                            background-color: #6c757d !important;
                            cursor: not-allowed;
                            transform: none;
                        }

                        /* Quantity selector enhancements */
                        .wsus__quentity {
                            border: 1px solid #e0e0e0;
                            border-radius: 8px;
                            padding: 10px;
                            margin-bottom: 15px;
                            background: #f8f9fa;
                        }

                        .select_number {
                            justify-content: center;
                        }

                        .increment, .decrement {
                            transition: all 0.3s ease;
                        }

                        .increment:hover, .decrement:hover {
                            background-color: #e9ecef !important;
                            border-color: #adb5bd;
                        }

                        .number_area {
                            font-weight: 600;
                        }

                        /* Success animation */
                        @keyframes successPulse {
                            0% { transform: scale(1); }
                            50% { transform: scale(1.05); }
                            100% { transform: scale(1); }
                        }

                        .success-animation {
                            animation: successPulse 0.6s ease-in-out;
                        }

                        /* Loading spinner */
                        .spinner-border-sm {
                            width: 1rem;
                            height: 1rem;
                            border-width: 0.15em;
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
                                                <li><a href="{{ route('products.buy', ['category' => $category->slug]) }}">{{ $category->name }}</a></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Price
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
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree3">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree3" aria-expanded="false" aria-controls="collapseThree">
                                        Brand
                                    </button>
                                </h2>
                                <div id="collapseThree3" class="accordion-collapse collapse show"
                                    aria-labelledby="headingThree3" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <ul>
                                            @foreach ($brands as $brand)
                                                <li><a href="{{ route('products.buy', ['brand' => $brand->slug]) }}">{{ $brand->name }}</a></li>
                                            @endforeach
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
                                                    <span class="wsus__minus">-{{ calculateDiscountPercent($product->price, $product->offer_price) }}%</span>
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

                                                    <!-- Enhanced Purchase Form -->
                                                    <form class="shopping-cart-form" data-product-id="{{ $product->id }}">
                                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                        
                                                        <!-- Product Variants -->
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
                                                        
                                                        <!-- Enhanced Quantity Selector -->
                                                        {{-- <div class="wsus__quentity" style="margin-bottom: 15px;">
                                                            <h5 style="font-size: 14px; font-weight: 600; margin-bottom: 10px; color: #333;">Quantity:</h5>
                                                            <div class="select_number" style="display: flex; align-items: center; gap: 8px;">
                                                                <button type="button" class="decrement" style="width: 35px; height: 35px; border: 1px solid #ddd; background-color: #f8f9fa; color: #333; font-size: 16px; display: flex; align-items: center; justify-content: center; cursor: pointer; border-radius: 6px;">-</button>
                                                                <input class="number_area" name="qty" type="number" min="1" max="{{ $product->qty }}" value="1" style="width: 60px; height: 35px; text-align: center; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; padding: 0;" />
                                                                <button type="button" class="increment" style="width: 35px; height: 35px; border: 1px solid #ddd; background-color: #f8f9fa; color: #333; font-size: 16px; display: flex; align-items: center; justify-content: center; cursor: pointer; border-radius: 6px;">+</button>
                                                            </div>
                                                        </div> --}}
                                                        
                                                        <!-- Stock Status -->
                                                        @if($product->qty > 0)
                                                            <div class="stock-status" style="margin-bottom: 10px; font-size: 12px;">
                                                                @if($product->qty <= 5)
                                                                    <span style="color: #ff6b6b;">⚠️ Only {{ $product->qty }} left in stock!</span>
                                                                @else
                                                                    <span style="color: #28a745;">✓ In Stock ({{ $product->qty }} available)</span>
                                                                @endif
                                                            </div>
                                                        @endif
                                                        
                                                        <!-- Enhanced Add to Cart Button -->
                                                        {{-- <button class="add_cart" type="submit" 
                                                                style="width: 100%; background-color: #0088cc; color: #fff; padding: 12px 16px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 14px;"
                                                                {{ $product->qty <= 0 ? 'disabled' : '' }}>
                                                            {{ $product->qty <= 0 ? 'Out of Stock' : 'Add to Cart' }}
                                                        </button> --}}
                                                    </form>
                                                </div>
                                                
                                                <p class="wsus__pro_type" style="margin: 0px; font-size: 16px; font-weight: 500; color: rgb(85, 85, 85); padding: 6px 24px; display: inline-block; border-top-right-radius: 16px; border-bottom-right-radius: 16px; background: rgb(221, 227, 249); position: relative; top: 14px; line-height: 1.3;">
                                                    Buy
                                                </p>
                                                
                                                <div class="card-product-info" style="background-color:#ffdd4b;border-radius: 10px;padding: 15px;">
                                                    <div class="price text-body-default" style="font-size: 20px;font-weight: 600;">
                                                        @if (checkDiscount($product))
                                                            <div style="text-align: center;">
                                                                <span class="text-caption-1" style="font-size: 24px;font-weight: 700; color: #e74c3c;">-{{ calculateDiscountPercent($product->price, $product->offer_price) }}%</span>
                                                                <div style="margin-top: 5px;">
                                                                    <span class="wsus__price" style="font-size: 22px; color: #000; font-weight: 700;">{{ $settings->currency_icon }}{{ $product->offer_price }}</span>
                                                                    <del style="font-size: 16px; color: #666; margin-left: 8px;">{{ $settings->currency_icon }}{{ $product->price }}</del>
                                                                </div>
                                                                <div style="font-size: 12px; color: #666; margin-top: 3px;">
                                                                    You save {{ $settings->currency_icon }}{{ $product->price - $product->offer_price }}
                                                                </div>
                                                            </div>
                                                        @else
                                                            <div style="text-align: center;">
                                                                <span class="wsus__price" style="font-size: 24px;color:#000; font-weight: 700;">{{ $settings->currency_icon }}{{ $product->price }}</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- List View -->
                            <div class="tab-pane fade {{ session()->has('product_list_style') && session()->get('product_list_style') == 'list' ? 'show active' : '' }}" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                                <div class="row">
                                    @foreach ($products as $product)
                                        <div class="col-xl-12">
                                            <div class="wsus__product_item wsus__list_view">
                                                <span class="wsus__new">{{ productType($product->product_type) }}</span>
                                                @if (checkDiscount($product))
                                                    <span class="wsus__minus">-{{ calculateDiscountPercent($product->price, $product->offer_price) }}%</span>
                                                @endif
                                                <a class="wsus__pro_link" href="{{ route('product-detail', $product->slug) }}">
                                                    <img src="{{ asset($product->thumb_image) }}" alt="product" class="img-fluid w-100 img_1" />
                                                    <img src="@if(isset($product->productImageGalleries[0]->image)) {{ asset($product->productImageGalleries[0]->image) }} @else {{ asset($product->thumb_image) }} @endif" alt="product" class="img-fluid w-100 img_2" />
                                                </a>
                                                <div class="wsus__product_details">
                                                    <a class="wsus__category" href="#">{{ @$product->category->name }}</a>
                                                    <p class="wsus__pro_rating">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            @if ($i <= $product->reviews_avg_rating)
                                                                <i class="fas fa-star"></i>
                                                            @else
                                                                <i class="far fa-star"></i>
                                                            @endif
                                                        @endfor
                                                        <span>({{ $product->reviews_count }} review)</span>
                                                    </p>
                                                    <a class="wsus__pro_name" href="{{ route('product-detail', $product->slug) }}">{{ $product->name }}</a>
                                                    
                                                    <!-- Enhanced Price Display -->
                                                    <div class="price-section" style="margin: 10px 0;">
                                                        @if (checkDiscount($product))
                                                            <p class="wsus__price" style="margin: 5px 0;">
                                                                <span style="font-size: 20px; font-weight: 700; color: #000;">{{ $settings->currency_icon }}{{ number_format($product->offer_price, 2) }}</span>
                                                                <del style="font-size: 16px; color: #999; margin-left: 10px;">{{ $settings->currency_icon }}{{ number_format($product->price, 2) }}</del>
                                                                <span style="background: #e74c3c; color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px; margin-left: 10px;">
                                                                    SAVE {{ $settings->currency_icon }}{{ $product->price - $product->offer_price }}
                                                                </span>
                                                            </p>
                                                        @else
                                                            <p class="wsus__price" style="margin: 5px 0;">
                                                                <span style="font-size: 20px; font-weight: 700; color: #000;">{{ $settings->currency_icon }}{{ number_format($product->price, 2) }}</span>
                                                            </p>
                                                        @endif
                                                    </div>
                                                    
                                                    <p class="list_description" style="margin: 10px 0; color: #666; line-height: 1.4;">{{ $product->short_description }}</p>
                                                    
                                                    <!-- Enhanced Purchase Options -->
                                                    <div class="purchase-options" style="display: flex; align-items: center; gap: 15px; margin: 15px 0; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                                                        <form class="shopping-cart-form" data-product-id="{{ $product->id }}" style="display: flex; align-items: center; gap: 15px; flex: 1;">
                                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                            
                                                            <!-- Product Variants -->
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
                                                            
                                                            <!-- Quantity Selector -->
                                                            <div class="wsus__quentity" style="margin: 0;">
                                                                <label style="font-size: 12px; font-weight: 600; color: #333; margin-bottom: 5px; display: block;">Qty:</label>
                                                                <div class="select_number" style="display: flex; align-items: center; gap: 8px;">
                                                                    <button type="button" class="decrement" style="width: 32px; height: 32px; border: 1px solid #ddd; background-color: #fff; color: #333; font-size: 14px; display: flex; align-items: center; justify-content: center; cursor: pointer; border-radius: 4px;">-</button>
                                                                    <input class="number_area" name="qty" type="number" min="1" max="{{ $product->qty }}" value="1" style="width: 50px; height: 32px; text-align: center; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; padding: 0;" />
                                                                    <button type="button" class="increment" style="width: 32px; height: 32px; border: 1px solid #ddd; background-color: #fff; color: #333; font-size: 14px; display: flex; align-items: center; justify-content: center; cursor: pointer; border-radius: 4px;">+</button>
                                                                </div>
                                                            </div>
                                                            
                                                            <!-- Stock Status -->
                                                            <div class="stock-info" style="min-width: 120px;">
                                                                @if($product->qty > 0)
                                                                    @if($product->qty <= 5)
                                                                        <div style="color: #ff6b6b; font-size: 12px; font-weight: 600;">
                                                                            ⚠️ Only {{ $product->qty }} left!
                                                                        </div>
                                                                    @else
                                                                        <div style="color: #28a745; font-size: 12px; font-weight: 600;">
                                                                            ✓ In Stock
                                                                        </div>
                                                                    @endif
                                                                @else
                                                                    <div style="color: #dc3545; font-size: 12px; font-weight: 600;">
                                                                        ❌ Out of Stock
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            
                                                            <!-- Add to Cart Button -->
                                                            <button class="add_cart_two" type="submit" 
                                                                    style="background-color: #0088cc; color: #fff; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 14px; min-width: 120px;"
                                                                    {{ $product->qty <= 0 ? 'disabled' : '' }}>
                                                                {{ $product->qty <= 0 ? 'Out of Stock' : 'Add to Cart' }}
                                                            </button>
                                                        </form>
                                                        
                                                        <!-- Wishlist Button -->
                                                        <button class="add_to_wishlist" data-id="{{ $product->id }}" style="background: none; border: 2px solid #e0e0e0; color: #666; padding: 10px; border-radius: 6px; cursor: pointer; transition: all 0.3s;">
                                                            <i class="far fa-heart"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        @if ($products->isEmpty())
                            <div class="text-center mt-5">
                                <div class="card" style="border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                                    <div class="card-body" style="padding: 40px;">
                                        <i class="fas fa-shopping-bag" style="font-size: 48px; color: #ccc; margin-bottom: 20px;"></i>
                                        <h2 style="color: #666; margin-bottom: 10px;">No products available for purchase!</h2>
                                        <p style="color: #999;">Check back later or try adjusting your filters.</p>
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
        BUY PRODUCTS PAGE END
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

            // Enhanced quantity controls
            $('.increment').on('click', function() {
                let input = $(this).siblings('.number_area');
                let value = parseInt(input.val());
                let max = parseInt(input.attr('max'));
                
                if (value < max) {
                    input.val(value + 1);
                    // Add visual feedback
                    $(this).addClass('success-animation');
                    setTimeout(() => $(this).removeClass('success-animation'), 600);
                } else {
                    // Show max reached feedback
                    toastr.warning(`Maximum quantity is ${max}`);
                }
            });

            $('.decrement').on('click', function() {
                let input = $(this).siblings('.number_area');
                let value = parseInt(input.val());
                let min = parseInt(input.attr('min'));
                
                if (value > min) {
                    input.val(value - 1);
                    // Add visual feedback
                    $(this).addClass('success-animation');
                    setTimeout(() => $(this).removeClass('success-animation'), 600);
                }
            });

            // Enhanced input validation
            $('.number_area').on('input', function() {
                let value = parseInt($(this).val());
                let min = parseInt($(this).attr('min'));
                let max = parseInt($(this).attr('max'));
                
                if (isNaN(value) || value < min) {
                    $(this).val(min);
                    if (value < min && !isNaN(value)) {
                        toastr.warning(`Minimum quantity is ${min}`);
                    }
                } else if (value > max) {
                    $(this).val(max);
                    toastr.warning(`Maximum available quantity is ${max}`);
                }
            });

            // Enhanced add to cart functionality
            $('.shopping-cart-form').on('submit', function(e) {
                e.preventDefault();
                
                const form = $(this);
                const productId = form.data('product-id');
                const qty = form.find('.number_area').val();
                const submitBtn = form.find('.add_cart, .add_cart_two');
                const originalText = submitBtn.text();
                
                // Prepare form data (excluding rental_duration for purchase)
                let formData = form.serialize();
                
                // Enhanced loading state
                submitBtn.prop('disabled', true)
                    .html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...')
                    .css('cursor', 'not-allowed');
                
                $.ajax({
                    method: 'POST',
                    url: '{{ route("cart.add-to-cart") }}',
                    data: formData,
                    success: function(response) {
                        // Reset button state
                        submitBtn.prop('disabled', false)
                            .html(originalText)
                            .css('cursor', 'pointer');
                        
                        // Reset quantity to 1
                        form.find('.number_area').val(1);
                        
                        // Success feedback
                        toastr.success(response.message || 'Product added to cart successfully!');
                        
                        // Add success animation to product card
                        form.closest('.wsus__product_item').addClass('success-animation');
                        setTimeout(() => {
                            form.closest('.wsus__product_item').removeClass('success-animation');
                        }, 600);
                        
                        // Update cart count
                        updateCartCount();
                    },
                    error: function(xhr) {
                        // Reset button state
                        submitBtn.prop('disabled', false)
                            .html(originalText)
                            .css('cursor', 'pointer');
                        
                        // Error handling
                        let errorMessage = 'An error occurred. Please try again.';
                        
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.status === 422) {
                            errorMessage = 'Please check your selection and try again.';
                        } else if (xhr.status === 404) {
                            errorMessage = 'Product not found.';
                        }
                        
                        toastr.error(errorMessage);
                    }
                });
            });

            // Enhanced wishlist functionality
            $('.add_to_wishlist').on('click', function(e) {
                e.preventDefault();
                
                const button = $(this);
                const productId = button.data('id');
                const icon = button.find('i');
                
                // Visual feedback
                button.prop('disabled', true).css('opacity', '0.6');
                
                $.ajax({
                    method: 'POST',
                    url: '{{ route("user.wishlist.store") }}',
                    data: { 
                        product_id: productId, 
                        _token: "{{ csrf_token() }}" 
                    },
                    success: function(response) {
                        // Reset button state
                        button.prop('disabled', false).css('opacity', '1');
                        
                        // Toggle heart icon
                        if (icon.hasClass('far')) {
                            icon.removeClass('far').addClass('fas');
                            button.css('color', '#e74c3c');
                        } else {
                            icon.removeClass('fas').addClass('far');
                            button.css('color', '#666');
                        }
                        
                        // Success message
                        toastr.success(response.message || 'Added to wishlist!');
                        
                        // Animation
                        button.addClass('success-animation');
                        setTimeout(() => button.removeClass('success-animation'), 600);
                    },
                    error: function(xhr) {
                        // Reset button state
                        button.prop('disabled', false).css('opacity', '1');
                        
                        let errorMessage = 'Failed to add to wishlist.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        
                        toastr.error(errorMessage);
                    }
                });
            });

            // Function to update cart count
            function updateCartCount() {
                $.ajax({
                    method: 'GET',
                    url: '{{ route("cart.get-count") }}',
                    success: function(data) {
                        $('.cart_count').text(data);
                        
                        // Optional: Add badge animation
                        $('.cart_count').addClass('success-animation');
                        setTimeout(() => $('.cart_count').removeClass('success-animation'), 600);
                    },
                    error: function() {
                        console.log('Failed to update cart count');
                    }
                });
            }

            // Enhanced wishlist button hover effects
            $('.add_to_wishlist').hover(
                function() {
                    $(this).css({
                        'border-color': '#e74c3c',
                        'color': '#e74c3c',
                        'transform': 'scale(1.05)'
                    });
                },
                function() {
                    if (!$(this).find('i').hasClass('fas')) {
                        $(this).css({
                            'border-color': '#e0e0e0',
                            'color': '#666',
                            'transform': 'scale(1)'
                        });
                    }
                }
            );

            // Auto-hide success messages
            $(document).ajaxSuccess(function() {
                setTimeout(function() {
                    $('.alert-success').fadeOut();
                }, 3000);
            });

            // Initialize tooltips for stock status
            $('[data-bs-toggle="tooltip"]').tooltip();
        });

        // Price range slider initialization
        @php
            if (request()->has('range') && request()->range != '') {
                $price = explode(';', request()->range);
                $from = $price[0];
                $to = $price[1];
            } else {
                $from = 0;
                $to = 8000;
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