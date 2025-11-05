
@extends('frontend.layouts.master')

@section('title')
    {{$settings->site_name}} || Product Details
@endsection

@section('metas')
    <meta property="og:title" content="{{ $product->name }}" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image" content="{{ asset($product->thumb_image) }}" />
@endsection

@section('content')
    <!-- Custom Styles -->
    <style>
        .product-container {
            /* background: linear-gradient(135deg, #f8fafc 0%, #e3f2fd 100%); */
            min-height: 100vh;
            padding: 2rem 0;
        }
        
        .product-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .product-image-section {
            /* background: linear-gradient(45deg, #667eea 0%, #764ba2 100%); */
            background: linear-gradient(45deg, #f1f1f1 0%, #f1f1f1 100%);
            padding: 2rem;
            position: relative;
        }
        
        .product-image-wrapper {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 1rem;
        }
        
        .product-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #000;
            margin-bottom: 1rem;
            line-height: 1.2;
        }
        
        .stock-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            
        }
        
        .in-stock {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border-radius: 15px;
            padding: 1.5rem;
            margin: 1rem 0;
            border-left: 4px solid #7355b0;
        }
        
        .out-stock {
            background: linear-gradient(135deg, #f87171, #ef4444);
            color: white;
        }
        
        .price-section {
            margin-bottom: 1.5rem;
        }
        
        .current-price {
            font-size: 2rem;
            font-weight: 700;
            color: #1e40a;
        }
        
        .original-price {
            font-size: 1.2rem;
            color: #9ca3af;
            text-decoration: line-through;
            margin-left: 0.5rem;
        }
        
        .rent-prices {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border-radius: 15px;
            padding: 1.5rem;
            margin: 1rem 0;
            border-left: 4px solid #7355b0;
        }
        
        .rent-prices h5 {
            color: #92400e;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .rent-price-item {
            background: rgba(255,255,255,0.7);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            margin-bottom: 0.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .rating-section {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .stars {
            color: #7355b0;
            margin-right: 0.5rem;
        }
        
        .review-count {
            background: #f3f4f6;
            color: #4b5563;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        
        .description-text {
            color: #6b7280;
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 2rem;
        }
        
        .form-section {
            background: #f8fafc;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .form-group-modern {
            margin-bottom: 1.5rem;
        }
        
        .form-group-modern label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        .modern-select {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            background: white;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .modern-select:focus {
            outline: none;
            border-color: #7355b0;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }
        
        .btn-add-cart {
            background: linear-gradient(135deg, #1e3a8a, #1e3a8a	);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            flex: 1;
            min-width: 200px;
        }
        
        .btn-add-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
        }
        
        .btn-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            border: 2px solid #e5e7eb;
            background: white;
        }
        
        .btn-wishlist {
            color: #ef4444;
            border-color: #1e3a8a	;
        }
        
        .btn-message {
            color: #fff;
            border-color: #0891b2;
            background: linear-gradient(135deg, #1e3a8a	, #1e3a8a	);
            color: white;
        }
        
        .btn-icon:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .brand-info {
            background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin-top: 1rem;
        }
        
        .brand-info span {
            font-weight: 600;
            color: #374151;
        }
        
        .tabs-modern {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-top: 3rem;
        }
        
        .tabs-nav {
            background: linear-gradient(135deg, #1E3A8A	0%, #1E3A8A 100%);
            padding: 0;
            margin: 0;
        }
        
        .tab-btn {
            background: transparent;
            color: rgba(255,255,255,0.8);
            border: none;
            padding: 1.5rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            border-radius: 0;
        }
        
        .tab-btn.active,
        .tab-btn:hover {
            background: #0d2049ff;
            color: white;
        }
        
        .tab-content-modern {
            padding: 2rem;
        }
        
        .vendor-card {
            background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .vendor-image {
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 1rem;
        }
        
        .vendor-info h4 {
            color: #1e40af;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .vendor-detail {
            background: rgba(255,255,255,0.7);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            margin-bottom: 0.5rem;
            border-left: 4px solid #3b82f6;
        }
        
        .review-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border-left: 4px solid #fbbf24;
        }
        
        .review-form {
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            border-radius: 15px;
            padding: 2rem;
            border: 2px solid #22c55e;
        }
        
        .modal-modern .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .modal-modern .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px 20px 0 0;
            border-bottom: none;
        }
        
        .modal-modern .modal-body {
            padding: 2rem;
        }
        
@media (max-width: 768px) {
            .product-title {
                font-size: 1.8rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-add-cart {
                min-width: auto;
            }
        }
    </style>
        <div class="custom-breadcrumb" style="background: white; padding: 1rem 0; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" style="color: #667eea; text-decoration: none; font-weight: 500;"><i class="fas fa-home"></i> Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="product-container">
        <div class="container">
            <!-- Main Product Section -->
            <div class="product-card">
                <div class="row g-0">
                    <!-- Product Images -->
                    <div class="col-xl-5 col-lg-6">
                        <div class="product-image-section">
                            <div class="product-image-wrapper" style="z-index:999">
                                <div id="sticky_pro_zoom">
                                    <div class="exzoom hidden" id="exzoom">
                                        <div class="exzoom_img_box">
                                            @if ($product->video_link)
                                                <a class="venobox wsus__pro_det_video" data-autoplay="true" data-vbtype="video"
                                                    href="{{ $product->video_link }}">
                                                    <i class="fas fa-play"></i>
                                                </a>
                                            @endif
                                            <ul class='exzoom_img_ul'>
                                                <li><img class="zoom img-fluid w-100" src="{{ asset($product->thumb_image) }}" alt="product"></li>
                                                @foreach ($product->productImageGalleries as $productImage)
                                                    <li><img class="zoom img-fluid w-100" src="{{ asset($productImage->image) }}" alt="product"></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        <div class="exzoom_nav"></div>
                                        <p class="exzoom_btn">
                                            <a href="javascript:void(0);" class="exzoom_prev_btn"> <i class="far fa-chevron-left"></i> </a>
                                            <a href="javascript:void(0);" class="exzoom_next_btn"> <i class="far fa-chevron-right"></i> </a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Product Details -->
                    <div class="col-xl-7 col-lg-6">
    <div class="p-4 p-xl-5">
        <h1 class="product-title" style="font-size:26px">{{ $product->name }}</h1>
        
        <!-- Stock Status -->
        <div class="stock-badge {{ $product->qty > 0 || $product->rent_qty > 0 ? 'in-stock' : 'out-stock' }}">
            <i class="fas fa-circle me-2" style="font-size: 0.5rem;"></i>
            <span class="stock-status" style="color:#1F2937;font-size:20px;">{{ $product->qty > 0 || $product->rent_qty > 0 ? 'In Stock' : 'Stock Out' }} &nbsp</span>
            [<span class="stock-qty" style="color:#92400e;"> {{ $product->qty }}</span> ] &nbsp  items available
        </div>

        <!-- Price Section -->
        <div class="price-section">
            @if ($product->is_rentable && ($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months))
                <span class="current-price">{{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month, 2) }}</span>
            @else
                @if (checkDiscount($product))
                    <div class="price-wrapper">
                        <span class="current-price">{{ $settings->currency_icon }}{{ number_format($product->offer_price, 2) }}</span>
                        <span class="original-price crossed-price">{{ $settings->currency_icon }}{{ number_format($product->price, 2) }}</span>
                        <span class="discount-badge">
                            {{ round((($product->price - $product->offer_price) / $product->price) * 100) }}% OFF
                        </span>
                    </div>
                @else
                    <span class="current-price">{{ $settings->currency_icon }}{{ number_format($product->price, 2) }}</span>
                @endif
            @endif
        </div>

        <!-- Rental Prices -->
        @if ($product->is_rentable && ($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months))
            <div class="rent-prices">
                <h5><i class="fas fa-clock me-2"></i>Rental Options</h5>
                @if ($product->rent_price_1_month)
                    <div class="rent-price-item">
                        <span>1 Month</span>
                        <strong>{{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month, 2) }}/mo</strong>
                    </div>
                @endif
                <!-- @if ($product->rent_price_6_months)
                    <div class="rent-price-item">
                        <span>6 Months Rental</span>
                        <strong>{{ $settings->currency_icon }}{{ number_format($product->rent_price_6_months, 2) }}</strong>
                    </div>
                @endif
                @if ($product->rent_price_12_months)
                    <div class="rent-price-item">
                        <span>12 Months Rental</span>
                        <strong>{{ $settings->currency_icon }}{{ number_format($product->rent_price_12_months, 2) }}</strong>
                    </div>
                @endif -->
            </div>
        @endif

        <!-- Rating -->
        <div class="rating-section">
            <div class="stars">
                @php
                    $avgRating = $product->reviews()->avg('rating');
                    $fullRating = round($avgRating);
                @endphp
                @for ($i = 1; $i <= 5; $i++)
                    @if ($i <= $fullRating)
                        <i class="fas fa-star"></i>
                    @else
                        <i class="far fa-star"></i>
                    @endif
                @endfor
            </div>
            <span class="review-count">{{ count($product->reviews) }} reviews</span>
        </div>

        <!-- Description -->
        <div class="description-text">
            {!! $product->short_description !!}
        </div>

        <!-- Product Form -->
        <div class="form-section">
            <form class="shopping-cart-form">
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                
                <!-- <div class="row">
                    @if ($product->is_rentable && ($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months))
                        <div class="col-md-6">
                            <div class="form-group-modern">
                                <label><i class="fas fa-shopping-cart me-2"></i>Purchase Type</label>
                                <select class="modern-select select_2" name="rent_duration" id="rent_duration">
                                    @if ($product->rent_price_1_month)
                                        <option value="1_month" {{ old('rent_duration') == '1_month' ? 'selected' : '' }}>Rent (1 Month) - {{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month, 2) }}</option>
                                    @endif
                                    @if ($product->rent_price_6_months)
                                        <option value="6_months" {{ old('rent_duration') == '6_months' ? 'selected' : '' }}>Rent (6 Months) - {{ $settings->currency_icon }}{{ number_format($product->rent_price_6_months, 2) }}</option>
                                    @endif
                                    @if ($product->rent_price_12_months)
                                        <option value="12_months" {{ old('rent_duration') == '12_months' ? 'selected' : '' }}>Rent (12 Months) - {{ $settings->currency_icon }}{{ number_format($product->rent_price_12_months, 2) }}</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                    @else
                        <input type="hidden" name="rent_duration" value="buy">
                    @endif
                    
                    @foreach ($product->variants as $variant)
                        @if ($variant->status != 0)
                            <div class="col-md-6">
                                <div class="form-group-modern">
                                    <label><i class="fas fa-cog me-2"></i>{{ $variant->name }}</label>
                                    <select class="modern-select select_2" name="variants_items[]">
                                        @foreach ($variant->productVariantItems as $variantItem)
                                            @if ($variantItem->status != 0)
                                                <option value="{{ $variantItem->id }}" {{ $variantItem->is_default == 1 ? 'selected' : '' }}>{{ $variantItem->name }} (+{{ $settings->currency_icon }}{{ number_format($variantItem->price, 2) }})</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div> -->

                <!-- Action Buttons -->
                <div class="action-buttons">
                     <a href="{{route('cart-details')}}" class="view-cart-btn">
                    <i class="fas fa-shopping-cart"></i>
                    View Cart
                </a>
                     <button type="submit" class="btn-add-cart add_cart">
                        <i class="fas fa-cart-plus me-2"></i>Add to Cart
                    </button>
                    <button type="button" class="btn-icon btn-wishlist add_to_wishlist" data-id="{{ $product->id }}">
                        <i class="far fa-heart"></i>
                    </button>
                    <button type="button" class="btn-icon btn-message" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        <i class="far fa-comment-alt"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Brand Info -->
        <div class="brand-info">
            <i class="fas fa-tag me-2"></i>
            <span>Brand:</span> {{ $product->brand->name }}
        </div>
    </div>
</div>

<!-- CSS for Price Styling with Crossmark -->
<style>
.price-section {
    margin: 20px 0;
}

.price-wrapper {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.current-price {
    font-size: 28px;
    font-weight: 700;
    color: #e74c3c;
    margin: 0;
}

.original-price {
    font-size: 18px;
    color: #7f8c8d;
    margin: 0;
}

.crossed-price {
    position: relative;
    text-decoration: line-through;
    text-decoration-color: #e74c3c;
    text-decoration-thickness: 2px;
}

.crossed-price::before {
    content: '';
    position: absolute;
    top: 50%;
    left: -2px;
    right: -2px;
    height: 2px;
    background: #e74c3c;
    transform: translateY(-50%) rotate(-5deg);
    z-index: 1;
}

.discount-badge {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 8px rgba(231, 76, 60, 0.3);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        box-shadow: 0 2px 8px rgba(231, 76, 60, 0.3);
    }
    50% {
        box-shadow: 0 4px 15px rgba(231, 76, 60, 0.5);
        transform: scale(1.05);
    }
    100% {
        box-shadow: 0 2px 8px rgba(231, 76, 60, 0.3);
    }
}

/* Enhanced Mobile Responsiveness */
@media (max-width: 768px) {
    .price-wrapper {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    
    .current-price {
        font-size: 24px;
    }
    
    .original-price {
        font-size: 16px;
    }
}

/* Alternative Crossmark Style (Choose one) */
.crossed-price-alt {
    position: relative;
    text-decoration: none !important;
}

.crossed-price-alt::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        linear-gradient(45deg, transparent 40%, #e74c3c 40%, #e74c3c 60%, transparent 60%),
        linear-gradient(-45deg, transparent 40%, #e74c3c 40%, #e74c3c 60%, transparent 60%);
}

/* Savings Amount Display */
.savings-amount {
    background: #27ae60;
    color: white;
    padding: 4px 8px;
    border-radius: 15px;
    font-size: 11px;
    font-weight: 600;
    margin-left: 8px;
}

.price-section.with-discount {
    position: relative;
}

.price-section.with-discount::before {
    content: 'SALE';
    position: absolute;
    top: -10px;
    left: -5px;
    background: #f39c12;
    color: white;
    padding: 2px 8px;
    border-radius: 3px;
    font-size: 10px;
    font-weight: bold;
    transform: rotate(-15deg);
    z-index: 1;
}
</style>
                </div>
            </div>

            <!-- Tabs Section -->
            <div class="tabs-modern">
                <ul class="nav nav-pills tabs-nav" id="pills-tab3" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link tab-btn active" id="pills-home-tab7" data-bs-toggle="pill"
                            data-bs-target="#pills-home22" type="button" role="tab"
                            aria-controls="pills-home" aria-selected="true">
                            <i class="fas fa-file-alt me-2"></i>Description
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link tab-btn" id="pills-contact-tab" data-bs-toggle="pill"
                            data-bs-target="#pills-contact" type="button" role="tab"
                            aria-controls="pills-contact" aria-selected="false">
                            <i class="fas fa-store me-2"></i>Vendor Info
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link tab-btn" id="pills-contact-tab2" data-bs-toggle="pill"
                            data-bs-target="#pills-contact2" type="button" role="tab"
                            aria-controls="pills-contact2" aria-selected="false">
                            <i class="fas fa-star me-2"></i>Reviews
                        </button>
                    </li>
                </ul>
                
                <div class="tab-content tab-content-modern" id="pills-tabContent4">
                    <!-- Description Tab -->
                    <div class="tab-pane fade show active" id="pills-home22" role="tabpanel" aria-labelledby="pills-home-tab7">
                        <div class="description-content">
                            {!! $product->long_description !!}
                        </div>
                    </div>

                    <!-- Vendor Info Tab -->
                    <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                        <div class="vendor-card">
                            <div class="row">
                                <div class="col-xl-4 col-md-5">
                                    <div class="vendor-image">
                                        <img src="{{ asset($product->vendor->banner) }}" alt="vendor" class="img-fluid w-100">
                                    </div>
                                </div>
                                <div class="col-xl-8 col-md-7">
                                    <div class="vendor-info">
                                        <h4>{{ $product->vendor->user->name }}</h4>
                                        <div class="rating-section mb-3">
                                            <div class="stars">
                                                @php
                                                    $avgRating = $product->reviews()->avg('rating');
                                                    $fullRating = round($avgRating);
                                                @endphp
                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= $fullRating)
                                                        <i class="fas fa-star"></i>
                                                    @else
                                                        <i class="far fa-star"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                            <span class="review-count">{{ count($product->reviews) }} reviews</span>
                                        </div>
                                        
                                        <div class="vendor-detail">
                                            <i class="fas fa-store me-2"></i>
                                            <strong>Store:</strong> {{ $product->vendor->shop_name }}
                                        </div>
                                        <div class="vendor-detail">
                                            <i class="fas fa-map-marker-alt me-2"></i>
                                            <strong>Address:</strong> {{ $product->vendor->address }}
                                        </div>
                                        <div class="vendor-detail">
                                            <i class="fas fa-phone me-2"></i>
                                            <strong>Phone:</strong> {{ $product->vendor->phone }}
                                        </div>
                                        <div class="vendor-detail">
                                            <i class="fas fa-envelope me-2"></i>
                                            <strong>Email:</strong> {{ $product->vendor->email }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <h5><i class="fas fa-info-circle me-2"></i>About the Store</h5>
                                <div class="vendor-description">
                                    {!! $product->vendor->description !!}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Reviews Tab -->
                    <div class="tab-pane fade" id="pills-contact2" role="tabpanel" aria-labelledby="pills-contact-tab2">
                        <div class="row">
                            <div class="col-xl-8">
                                @foreach ($product->reviews as $review)
                                    <div class="review-card">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="stars me-2">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= $review->rating)
                                                        <i class="fas fa-star"></i>
                                                    @else
                                                        <i class="far fa-star"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                            <span class="fw-bold">{{ $review->user->name }}</span>
                                            <span class="ms-2 text-muted">{{ $review->created_at->format('d M Y') }}</span>
                                        </div>
                                        <p>{{ $review->review }}</p>
                                        @if ($review->images)
                                            <div class="review-images d-flex gap-2">
                                                @foreach (json_decode($review->images, true) as $image)
                                                    <img src="{{ asset($image) }}" alt="review image" class="img-fluid" style="max-width: 100px; border-radius: 8px;">
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                                <!-- Pagination -->
                                <div class="pagination">
                                    {{ $product->reviews()->paginate(10)->links('') }}
                                </div>
                            </div>
                            <div class="col-xl-4">
                                @auth
                                    @php
                                        $isBrought = false;
                                        $orders = \App\Models\Order::where(['user_id' => auth()->user()->id, 'order_status' => 'delivered'])->get();
                                        foreach ($orders as $key => $order) {
                                            $existItem = $order->orderProducts()->where('product_id', $product->id)->first();
                                            if ($existItem) {
                                                $isBrought = true;
                                            }
                                        }
                                    @endphp
                                    @if ($isBrought === true)
                                        <div class="review-form">
                                            <h5><i class="fas fa-edit me-2"></i>Write a Review</h5>
                                            <form action="{{ route('user.review.create') }}" enctype="multipart/form-data" method="POST">
                                                @csrf
                                                <div class="form-group-modern">
                                                    <label>Your Rating</label>
                                                    <select name="rating" class="modern-select">
                                                        <option value="">Select Rating</option>
                                                        <option value="1">⭐ 1 Star</option>
                                                        <option value="2">⭐⭐ 2 Stars</option>
                                                        <option value="3">⭐⭐⭐ 3 Stars</option>
                                                        <option value="4">⭐⭐⭐⭐ 4 Stars</option>
                                                        <option value="5">⭐⭐⭐⭐⭐ 5 Stars</option>
                                                    </select>
                                                </div>
                                                <div class="form-group-modern">
                                                    <label>Your Review</label>
                                                    <textarea name="review" rows="4" class="modern-select" placeholder="Share your experience with this product..."></textarea>
                                                </div>
                                                <div class="form-group-modern">
                                                    <label>Upload Images (Optional)</label>
                                                    <input type="file" name="images[]" multiple class="modern-select" accept="image/*">
                                                </div>
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="vendor_id" value="{{ $product->vendor_id }}">
                                                <button class="btn-add-cart w-100" type="submit">
                                                    <i class="fas fa-paper-plane me-2"></i>Submit Review
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modern Message Modal -->
    <div class="modal fade modal-modern" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">
                        <i class="fas fa-comment-dots me-2"></i>Send Message to Vendor
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('user.send-message') }}" class="message_modal">
                        @csrf
                        <div class="form-group-modern">
                            <label><i class="fas fa-envelope me-2"></i>Your Message</label>
                            <textarea name="message" class="modern-select message-box" rows="5" placeholder="Type your message to the vendor here..."></textarea>
                            <input type="hidden" name="receiver_id" value="{{ $product->vendor->user_id }}">
                        </div>
                        <button type="submit" class="btn-add-cart w-100 send-button">
                            <i class="fas fa-paper-plane me-2"></i>Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function(){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Add to cart
            $('.shopping-cart-form').on('submit', function(e) {
                e.preventDefault();
                let formData = $(this).serialize();
                $.ajax({
                    method: 'POST',
                    url: '{{ route("cart.add-to-cart") }}',
                    data: formData,
                    beforeSend: function() {
                        $('.add_cart').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...');
                    },
                    success: function(response) {
                        $('.add_cart').prop('disabled', false).html('<i class="fas fa-cart-plus me-2"></i>Add to Cart');
                        toastr.success(response.message);
                        $.ajax({
                            method: 'GET',
                            url: '{{ route("cart.get-count") }}',
                            success: function(data) {
                                $('.cart_count').text(data);
                            }
                        });
                    },
                    error: function(xhr) {
                        $('.add_cart').prop('disabled', false).html('<i class="fas fa-cart-plus me-2"></i>Add to Cart');
                        toastr.error(xhr.responseJSON.message);
                    }
                });
            });

            // Send message
            $('.message_modal').on('submit', function(e) {
                e.preventDefault();
                let formData = $(this).serialize();
                $.ajax({
                    method: 'POST',
                    url: '{{ route("user.send-message") }}',
                    data: formData,
                    beforeSend: function() {
                        let html = `<span class="spinner-border spinner-border-sm text-light" role="status" aria-hidden="true"></span> Sending...`;
                        $('.send-button').html(html);
                        $('.send-button').prop('disabled', true);
                    },
                    success: function(response) {
                        $('.message-box').val('');
                        $('.modal-body').append(`<div class="alert alert-success mt-3 rounded-pill text-center"><a href="{{ route('user.messages.index') }}" class="text-decoration-none"><i class="fas fa-comments me-2"></i>Click here to go to messenger</a></div>`);
                        toastr.success(response.message);
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON.message);
                        $('.send-button').html('<i class="fas fa-paper-plane me-2"></i>Send Message');
                        $('.send-button').prop('disabled', false);
                    },
                    complete: function() {
                        $('.send-button').html('<i class="fas fa-paper-plane me-2"></i>Send Message');
                        $('.send-button').prop('disabled', false);
                    }
                });
            });

            // Update stock display based on rent_duration
            $('#rent_duration').on('change', function() {
                let rentDuration = $(this).val();
                let productId = $('input[name="product_id"]').val();
                if (rentDuration && rentDuration !== 'buy') {
                    $.ajax({
                        method: 'GET',
                        url: '{{ route("product.get-stock") }}',
                        data: { product_id: productId, rent_duration: rentDuration },
                        success: function(data) {
                            $('.stock-qty').text(data.qty);
                            $('.stock-status').text(data.qty > 0 ? 'In Stock' : 'Stock Out');
                            $('.stock-badge').removeClass('in-stock out-stock').addClass(data.qty > 0 ? 'in-stock' : 'out-stock');
                        },
                        error: function() {
                            toastr.error('Unable to fetch stock information.');
                        }
                    });
                } else {
                    $('.stock-qty').text({{ $product->qty }});
                    $('.stock-status').text({{ $product->qty > 0 ? "'In Stock'" : "'Stock Out'" }});
                    $('.stock-badge').removeClass('in-stock out-stock').addClass({{ $product->qty > 0 ? "'in-stock'" : "'out-stock'" }});
                }
            });

            // Add to wishlist with enhanced feedback
            $('.add_to_wishlist').on('click', function(e) {
                e.preventDefault();
                let productId = $(this).data('id');
                let $button = $(this);
                
                $.ajax({
                    method: 'POST',
                    url: '{{ route("user.wishlist.store") }}',
                    data: { product_id: productId, _token: "{{ csrf_token() }}" },
                    beforeSend: function() {
                        $button.html('<i class="fas fa-spinner fa-spin"></i>');
                    },
                    success: function(response) {
                        $button.html('<i class="fas fa-heart"></i>');
                        $button.addClass('btn-wishlist-added');
                        toastr.success(response.message);
                    },
                    error: function(xhr) {
                        $button.html('<i class="far fa-heart"></i>');
                        toastr.error(xhr.responseJSON.message);
                    }
                });
            });

            // Enhanced tab animations
            $('.tab-btn').on('click', function() {
                $('.tab-btn').removeClass('active');
                $(this).addClass('active');
            });

            // Smooth scrolling for better UX
            $('a[href^="#"]').on('click', function(event) {
                var target = $(this.getAttribute('href'));
                if( target.length ) {
                    event.preventDefault();
                    $('html, body').stop().animate({
                        scrollTop: target.offset().top - 100
                    }, 1000);
                }
            });

            // Image zoom effect on hover
            $('.zoom').on('mouseenter', function() {
                $(this).css('transform', 'scale(1.05)');
            }).on('mouseleave', function() {
                $(this).css('transform', 'scale(1)');
            });
        });
    </script>

    <style>
        /* Additional responsive styles and animations */
        .btn-wishlist-added {
            background: linear-gradient(135deg, #ef4444, #dc2626) !important;
            color: white !important;
            border-color: #ef4444 !important;
        }
        
        .zoom {
            transition: transform 0.3s ease;
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .review-images img {
            transition: transform 0.3s ease;
        }
        
        .review-images img:hover {
            transform: scale(1.1);
        }
        
        /* Mobile optimizations */
        @media (max-width: 576px) {
            .product-container {
                padding: 1rem 0;
            }
            
            .product-card {
                border-radius: 15px;
            }
            
            .product-image-section {
                padding: 1.5rem;
            }
            
            .product-title {
                font-size: 1.5rem;
            }
            
            .current-price {
                font-size: 1.5rem;
            }
            
            .form-section {
                padding: 1.5rem;
            }
            
            .action-buttons {
                gap: 0.5rem;
            }
            
            .btn-add-cart {
                font-size: 1rem;
                padding: 0.875rem 1.5rem;
            }
            
            .tabs-nav .tab-btn {
                padding: 1rem 1.5rem;
                font-size: 0.9rem;
            }
        }
        
        /* Loading states */
        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255,255,255,0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            border-radius: inherit;
        }
        
        /* Enhanced success states */
        .success-animation {
            animation: successPulse 0.6s ease-out;
        }
        
        @keyframes successPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 30px;
            margin-bottom: 30px;
        }

        .pagination .page-item {
            margin: 0 5px;
        }

        .pagination .page-link {
            color: #28a745;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            padding: 8px 12px;
            transition: all 0.3s ease;
        }

        .pagination .page-link:hover {
            background-color: #28a745;
            color: white;
            border-color: #28a745;
        }

        .pagination .page-item.active .page-link {
            background-color: #28a745;
            color: white;
            border-color: #28a745;
        }

    </style>
@endpush
