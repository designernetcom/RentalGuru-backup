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
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #fafafa;
            color: #333;
            line-height: 1.6;
        }

        .breadcrumb-section {
            background: white;
            padding: 1rem 0;
            border-bottom: 1px solid #e8e8e8;
        }

        .breadcrumb {
            margin: 0;
            background: none;
            padding: 0;
        }

        .breadcrumb-item a {
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }

        .breadcrumb-item.active {
            color: #333;
            font-weight: 500;
        }

        .product-detail-container {
            background: white;
            min-height: 100vh;
        }

        .product-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            min-height: 80vh;
        }

        /* Left side - Images */
        .product-images {
            background: #f8f8f8;
            padding: 3rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }

        .main-image-container {
            text-align: center;
            margin-bottom: 2rem;
        }

        .main-product-image {
            max-width: 100%;
            max-height: 400px;
            object-fit: contain;
            border-radius: 12px;
            transition: transform 0.3s ease;
        }

        .main-product-image:hover {
            transform: scale(1.05);
        }

        .thumbnail-gallery {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .thumbnail-item {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .thumbnail-item.active {
            border-color: #2196F3;
        }

        .thumbnail-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .new-arrival-badge {
            position: absolute;
            top: 2rem;
            left: 2rem;
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Right side - Product Info */
        .product-info {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .brand-name {
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .product-name {
            font-size: 2.2rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .price-container {
            margin-bottom: 2rem;
        }

        .price-row {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .buy-option {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .buy-radio {
            width: 20px;
            height: 20px;
            border: 2px solid #2196F3;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .buy-radio.selected::after {
            content: '';
            width: 10px;
            height: 10px;
            background: #2196F3;
            border-radius: 50%;
        }

        .price-amount {
            font-size: 1.8rem;
            font-weight: 700;
            color: #333;
        }

        .original-price {
            font-size: 1.2rem;
            color: #999;
            text-decoration: line-through;
        }

        .discount-percent {
            background: #ff4444;
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .rent-option {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #666;
            font-size: 14px;
        }

        .rent-radio {
            width: 20px;
            height: 20px;
            border: 2px solid #ddd;
            border-radius: 50%;
            cursor: pointer;
        }

        .delivery-info {
            background: #f0f9ff;
            border: 1px solid #e0f2fe;
            border-radius: 8px;
            padding: 1rem;
            margin: 1.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .delivery-info i {
            color: #2196F3;
        }

        .condition-badge {
            background: #e8f5e8;
            color: #2e7d32;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 1rem;
            display: inline-block;
        }

        /* Action Buttons */
        .action-section {
            margin-top: 2rem;
        }

        .primary-actions {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .add-to-cart-btn {
            flex: 1;
            background: #00b4d8;
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .add-to-cart-btn:hover {
            background: #0096c7;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 180, 216, 0.3);
        }

        .secondary-actions {
            display: flex;
            gap: 1rem;
        }

        .icon-btn {
            width: 48px;
            height: 48px;
            border: 2px solid #e0e0e0;
            background: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #666;
        }

        .icon-btn:hover {
            border-color: #2196F3;
            color: #2196F3;
            transform: translateY(-1px);
        }

        .wishlist-btn.active {
            background: #ff4444;
            border-color: #ff4444;
            color: white;
        }

        /* Product Options */
        .options-section {
            margin: 2rem 0;
        }

        .option-group {
            margin-bottom: 1.5rem;
        }

        .option-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.75rem;
            display: block;
        }

        .color-options {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .color-option {
            padding: 8px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 20px;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 500;
        }

        .color-option.selected {
            border-color: #2196F3;
            background: #e3f2fd;
            color: #1976d2;
        }

        .seater-options {
            display: flex;
            gap: 0.75rem;
        }

        .seater-option {
            width: 48px;
            height: 48px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            color: #666;
        }

        .seater-option.selected {
            border-color: #2196F3;
            background: #2196F3;
            color: white;
        }

        /* Offers Section */
        .offers-section {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.5rem;
            margin: 2rem 0;
        }

        .offers-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .offer-item {
            background: white;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 0.75rem;
            border-left: 4px solid #4CAF50;
        }

        .offer-title {
            font-weight: 600;
            color: #2e7d32;
            font-size: 14px;
            margin-bottom: 0.25rem;
        }

        .offer-description {
            color: #666;
            font-size: 13px;
        }

        /* Tabs Section */
        .product-tabs {
            background: white;
            margin-top: 3rem;
            border-top: 1px solid #e8e8e8;
        }

        .tab-navigation {
            display: flex;
            border-bottom: 1px solid #e8e8e8;
        }

        .tab-btn {
            background: none;
            border: none;
            padding: 1.5rem 2rem;
            font-size: 14px;
            font-weight: 500;
            color: #666;
            cursor: pointer;
            transition: all 0.3s ease;
            border-bottom: 2px solid transparent;
        }

        .tab-btn.active {
            color: #2196F3;
            border-bottom-color: #2196F3;
        }

        .tab-content-area {
            padding: 2rem;
        }

        .tab-pane {
            display: none;
        }

        .tab-pane.active {
            display: block;
        }

        /* Reviews Section */
        .review-summary {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        .rating-display {
            font-size: 3rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .rating-stars {
            font-size: 1.2rem;
            color: #ffc107;
            margin-bottom: 0.5rem;
        }

        .review-count {
            color: #666;
            font-size: 14px;
        }

        .individual-review {
            background: white;
            border: 1px solid #e8e8e8;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        .reviewer-info {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .reviewer-avatar {
            width: 40px;
            height: 40px;
            background: #e3f2fd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1976d2;
            font-weight: 600;
            margin-right: 1rem;
        }

        .reviewer-details h6 {
            margin: 0;
            font-weight: 600;
            color: #333;
        }

        .review-date {
            color: #999;
            font-size: 12px;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .product-layout {
                grid-template-columns: 1fr;
            }
            
            .product-info {
                padding: 2rem 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .product-name {
                font-size: 1.8rem;
            }
            
            .primary-actions {
                flex-direction: column;
            }
            
            .secondary-actions {
                justify-content: center;
            }
            
            .tab-navigation {
                overflow-x: auto;
                white-space: nowrap;
            }
            
            .tab-btn {
                min-width: max-content;
                padding: 1rem 1.5rem;
            }
        }

        /* Enhanced Visual Elements */
        .stock-indicator {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: #e8f5e8;
            color: #2e7d32;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .stock-indicator.out-of-stock {
            background: #ffebee;
            color: #c62828;
        }

        .rating-section {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .star-rating {
            color: #ffc107;
            font-size: 1rem;
        }

        .rating-text {
            color: #666;
            font-size: 14px;
            margin-left: 0.5rem;
        }

        .product-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        /* Sticky positioning for product info on desktop */
        @media (min-width: 993px) {
            .product-info {
                position: sticky;
                top: 2rem;
                height: fit-content;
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
            width: 16px;
            height: 16px;
            top: 50%;
            left: 50%;
            margin-left: -8px;
            margin-top: -8px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* View Cart Button */
        .view-cart-btn {
            background: white;
            color: #00b4d8;
            border: 2px solid #00b4d8;
            padding: 1rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .view-cart-btn:hover {
            background: #00b4d8;
            color: white;
            transform: translateY(-1px);
        }

        /* Modal Improvements */
        .modal-content {
            border: none;
            border-radius: 16px;
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(135deg, #00b4d8, #0096c7);
            color: white;
            border-bottom: none;
            padding: 1.5rem;
        }

        .modal-body {
            padding: 2rem;
        }

        .message-textarea {
            width: 100%;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 1rem;
            font-family: inherit;
            resize: vertical;
            min-height: 120px;
        }

        .message-textarea:focus {
            outline: none;
            border-color: #2196F3;
        }

        /* Enhanced Form Elements */
        .modern-form-group {
            margin-bottom: 1.5rem;
        }

        .modern-label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
            font-size: 14px;
        }

        .modern-select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            background: white;
            font-size: 14px;
            color: #333;
            transition: all 0.3s ease;
        }

        .modern-select:focus {
            outline: none;
            border-color: #2196F3;
        }
    </style>

    <!-- Breadcrumb -->
    <div class="breadcrumb-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="fas fa-home"></i> Home</a></li>
                    <li class="breadcrumb-item"><a href="#">{{ $product->category->name }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Main Product Section -->
    <div class="product-detail-container">
        <div class="container-fluid p-0">
            <div class="product-layout">
                <!-- Left Side - Product Images -->
                <div class="product-images">
                    @if($product->created_at->diffInDays() <= 30)
                        <div class="new-arrival-badge">New Arrivals</div>
                    @endif
                    
                    <div class="main-image-container">
                        <img src="{{ asset($product->thumb_image) }}" alt="{{ $product->name }}" class="main-product-image" id="mainProductImage">
                    </div>
                    
                    @if(count($product->productImageGalleries) > 0)
                        <div class="thumbnail-gallery">
                            <div class="thumbnail-item active" onclick="changeMainImage('{{ asset($product->thumb_image) }}', this)">
                                <img src="{{ asset($product->thumb_image) }}" alt="Main image">
                            </div>
                            @foreach ($product->productImageGalleries as $image)
                                <div class="thumbnail-item" onclick="changeMainImage('{{ asset($image->image) }}', this)">
                                    <img src="{{ asset($image->image) }}" alt="Product gallery">
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Right Side - Product Information -->
                <div class="product-info">
                    <div class="brand-name">{{ $product->brand->name ?? 'Brand Name' }}</div>
                    <h1 class="product-name">{{ $product->name }}</h1>
                    
                    <!-- Stock Status -->
                    <div class="stock-indicator {{ $product->qty > 0 || $product->rent_qty > 0 ? '' : 'out-of-stock' }}">
                        <i class="fas fa-circle" style="font-size: 8px;"></i>
                        {{ $product->qty > 0 || $product->rent_qty > 0 ? 'In Stock' : 'Out of Stock' }}
                        @if($product->qty > 0 || $product->rent_qty > 0)
                            <span>({{ $product->qty }} available)</span>
                        @endif
                    </div>

                    <!-- Rating -->
                    <div class="rating-section">
                        <div class="star-rating">
                            @php
                                $avgRating = $product->reviews()->avg('rating') ?? 0;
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
                        <span class="rating-text">{{ number_format($avgRating, 1) }} ({{ count($product->reviews) }} reviews)</span>
                    </div>

                    <!-- Price Section -->
                    <div class="price-container">
                        <!-- Buy Option -->
                        @if(!$product->is_rentable || $product->price > 0)
                            <div class="buy-option" onclick="selectPurchaseType('buy')">
                                <div class="buy-radio selected" id="buyRadio"></div>
                                <div>
                                    <div style="font-weight: 600; margin-bottom: 4px;">Buy</div>
                                    <div class="price-row">
                                        @if (checkDiscount($product))
                                            <span class="price-amount">{{ $settings->currency_icon }}{{ number_format($product->offer_price, 2) }}</span>
                                            <span class="original-price">{{ $settings->currency_icon }}{{ number_format($product->price, 2) }}</span>
                                            <span class="discount-percent">-{{ round((($product->price - $product->offer_price) / $product->price) * 100) }}% OFF</span>
                                        @else
                                            <span class="price-amount">{{ $settings->currency_icon }}{{ number_format($product->price, 2) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Rent Option -->
                        @if ($product->is_rentable && $product->rent_price_1_month)
                            <div class="rent-option" onclick="selectPurchaseType('rent')">
                                <div class="rent-radio" id="rentRadio"></div>
                                <span><strong>Rent</strong> Starting at {{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month, 2) }}/mo</span>
                            </div>
                        @endif
                    </div>

                    <!-- Delivery Info -->
                    <div class="delivery-info">
                        <i class="fas fa-truck"></i>
                        <span><strong>Get it by</strong> {{ now()->addDays(3)->format('d M Y') }}</span>
                        <span style="margin-left: auto;"><a href="#" style="color: #2196F3; text-decoration: none; font-size: 12px;">change pincode</a></span>
                    </div>

                    <!-- Condition Badge -->
                    <div class="condition-badge">Condition: Brand new products</div>

                    <!-- Product Options -->
                    @if($product->variants->count() > 0)
                        <div class="options-section">
                            @foreach ($product->variants as $variant)
                                @if ($variant->status != 0)
                                    <div class="option-group">
                                        <label class="option-label">{{ $variant->name }}:</label>
                                        @if(strtolower($variant->name) == 'color' || strtolower($variant->name) == 'colour')
                                            <div class="color-options">
                                                @foreach ($variant->productVariantItems as $variantItem)
                                                    @if ($variantItem->status != 0)
                                                        <div class="color-option {{ $variantItem->is_default == 1 ? 'selected' : '' }}" data-variant="{{ $variantItem->id }}">
                                                            {{ $variantItem->name }}
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @elseif(strtolower($variant->name) == 'seater' || strtolower($variant->name) == 'size')
                                            <div class="seater-options">
                                                @foreach ($variant->productVariantItems as $variantItem)
                                                    @if ($variantItem->status != 0)
                                                        <div class="seater-option {{ $variantItem->is_default == 1 ? 'selected' : '' }}" data-variant="{{ $variantItem->id }}">
                                                            {{ $variantItem->name }}
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @else
                                            <select class="modern-select" name="variants_items[]">
                                                @foreach ($variant->productVariantItems as $variantItem)
                                                    @if ($variantItem->status != 0)
                                                        <option value="{{ $variantItem->id }}" {{ $variantItem->is_default == 1 ? 'selected' : '' }}>
                                                            {{ $variantItem->name }}
                                                            @if($variantItem->price > 0)
                                                                (+{{ $settings->currency_icon }}{{ number_format($variantItem->price, 2) }})
                                                            @endif
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="action-section">
                        <form class="shopping-cart-form">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="purchase_type" value="buy" id="purchaseType">
                            
                            <div class="primary-actions">
                                <button type="submit" class="add-to-cart-btn add_cart">
                                    <i class="fas fa-shopping-cart"></i>
                                    ADD TO CART
                                </button>
                            </div>
                        </form>
                        
                        <div class="secondary-actions">
                            <a href="{{route('cart-details')}}" class="view-cart-btn">
                                <i class="fas fa-shopping-bag"></i>
                                View Cart
                            </a>
                            <button class="icon-btn wishlist-btn add_to_wishlist" data-id="{{ $product->id }}">
                                <i class="far fa-heart"></i>
                            </button>
                            <button class="icon-btn" data-bs-toggle="modal" data-bs-target="#messageModal">
                                <i class="fas fa-comment"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Offers Section -->
                    <div class="offers-section">
                        <div class="offers-title">
                            <i class="fas fa-tag"></i>
                            Offers & Discounts
                        </div>
                        <div class="offer-item">
                            <div class="offer-title">First Time Users</div>
                            <div class="offer-description">Get 10% off on your first rental</div>
                        </div>
                        <div class="offer-item">
                            <div class="offer-title">Extended Rental</div>
                            <div class="offer-description">Rent for 6+ months and save up to 25%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Information Tabs -->
    <div class="product-tabs">
        <div class="container">
            <div class="tab-navigation">
                <button class="tab-btn active" onclick="showTab('description')">Description</button>
                <button class="tab-btn" onclick="showTab('specifications')">Specifications</button>
                <button class="tab-btn" onclick="showTab('vendor')">Vendor Info</button>
                <button class="tab-btn" onclick="showTab('reviews')">Reviews ({{ count($product->reviews) }})</button>
            </div>
            
            <div class="tab-content-area">
                <!-- Description Tab -->
                <div class="tab-pane active" id="descriptionTab">
                    <div class="product-description">
                        {!! $product->long_description !!}
                    </div>
                </div>

                <!-- Specifications Tab -->
                <div class="tab-pane" id="specificationsTab">
                    <div class="specifications-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                        <div class="spec-group">
                            <h6 style="font-weight: 600; color: #333; margin-bottom: 1rem; border-bottom: 2px solid #f0f0f0; padding-bottom: 0.5rem;">General Information</h6>
                            <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid #f5f5f5;">
                                <span style="color: #666;">Category:</span>
                                <span style="font-weight: 500;">{{ $product->category->name }}</span>
                            </div>
                            <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid #f5f5f5;">
                                <span style="color: #666;">Brand:</span>
                                <span style="font-weight: 500;">{{ $product->brand->name ?? 'N/A' }}</span>
                            </div>
                            <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid #f5f5f5;">
                                <span style="color: #666;">SKU:</span>
                                <span style="font-weight: 500; font-family: monospace;">{{ $product->sku }}</span>
                            </div>
                            <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.5rem 0;">
                                <span style="color: #666;">Delivery Time:</span>
                                <span style="font-weight: 500;">{{ $product->delivery_time ?? '2-4 days' }}</span>
                            </div>
                        </div>
                        
                        @if($product->is_rentable)
                        <div class="spec-group">
                            <h6 style="font-weight: 600; color: #333; margin-bottom: 1rem; border-bottom: 2px solid #f0f0f0; padding-bottom: 0.5rem;">Rental Information</h6>
                            @if($product->rent_price_1_month)
                            <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid #f5f5f5;">
                                <span style="color: #666;">1 Month:</span>
                                <span style="font-weight: 500;">{{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month, 2) }}</span>
                            </div>
                            @endif
                            @if($product->rent_price_6_months)
                            <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid #f5f5f5;">
                                <span style="color: #666;">6 Months:</span>
                                <span style="font-weight: 500;">{{ $settings->currency_icon }}{{ number_format($product->rent_price_6_months, 2) }}</span>
                            </div>
                            @endif
                            @if($product->rent_price_12_months)
                            <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.5rem 0;">
                                <span style="color: #666;">12 Months:</span>
                                <span style="font-weight: 500;">{{ $settings->currency_icon }}{{ number_format($product->rent_price_12_months, 2) }}</span>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Vendor Tab -->
                <div class="tab-pane" id="vendorTab">
                    <div class="vendor-card" style="background: #f8f9fa; border-radius: 16px; padding: 2rem;">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <div class="vendor-logo" style="text-align: center;">
                                    <img src="{{ asset($product->vendor->banner) }}" alt="vendor" class="img-fluid" style="max-width: 120px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="vendor-details">
                                    <h4 style="font-size: 1.5rem; font-weight: 600; color: #333; margin-bottom: 0.5rem;">{{ $product->vendor->user->name }}</h4>
                                    <p style="color: #666; margin-bottom: 1rem;">{{ $product->vendor->shop_name }}</p>
                                    
                                    <div class="vendor-meta" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                                        <div class="meta-item" style="display: flex; align-items: center; gap: 0.5rem;">
                                            <i class="fas fa-map-marker-alt" style="color: #2196F3;"></i>
                                            <span style="color: #666; font-size: 14px;">{{ $product->vendor->address }}</span>
                                        </div>
                                        <div class="meta-item" style="display: flex; align-items: center; gap: 0.5rem;">
                                            <i class="fas fa-phone" style="color: #2196F3;"></i>
                                            <span style="color: #666; font-size: 14px;">{{ $product->vendor->phone }}</span>
                                        </div>
                                        <div class="meta-item" style="display: flex; align-items: center; gap: 0.5rem;">
                                            <i class="fas fa-envelope" style="color: #2196F3;"></i>
                                            <span style="color: #666; font-size: 14px;">{{ $product->vendor->email }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        @if($product->vendor->description)
                        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e0e0e0;">
                            <h5 style="font-weight: 600; color: #333; margin-bottom: 1rem;">About the Store</h5>
                            <div style="color: #666; line-height: 1.6;">{!! $product->vendor->description !!}</div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Reviews Tab -->
                <div class="tab-pane" id="reviewsTab">
                    @if(count($product->reviews) > 0)
                        <div class="reviews-container">
                            <div class="review-summary">
                                <div class="rating-display">{{ number_format($avgRating, 1) }}</div>
                                <div class="rating-stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= $fullRating)
                                            <i class="fas fa-star"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </div>
                                <div class="review-count">Based on {{ count($product->reviews) }} customer reviews</div>
                            </div>

                            <div class="reviews-list">
                                @foreach ($product->reviews->take(5) as $review)
                                    <div class="individual-review">
                                        <div class="reviewer-info">
                                            <div class="reviewer-avatar">
                                                {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                            </div>
                                            <div class="reviewer-details">
                                                <h6>{{ $review->user->name }}</h6>
                                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                                    <div class="star-rating" style="color: #ffc107; font-size: 0.9rem;">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            @if ($i <= $review->rating)
                                                                <i class="fas fa-star"></i>
                                                            @else
                                                                <i class="far fa-star"></i>
                                                            @endif
                                                        @endfor
                                                    </div>
                                                    <span class="review-date">{{ $review->created_at->format('d M Y') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="review-text" style="color: #666; line-height: 1.6; margin-top: 1rem;">
                                            {{ $review->review }}
                                        </div>
                                        @if($review->images)
                                            <div class="review-images" style="display: flex; gap: 1rem; margin-top: 1rem;">
                                                @foreach (json_decode($review->images, true) as $image)
                                                    <img src="{{ asset($image) }}" alt="review image" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; cursor: pointer;" onclick="openImageModal(this.src)">
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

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
                                    <div class="write-review-section" style="background: #f0f9ff; border: 1px solid #e0f2fe; border-radius: 16px; padding: 2rem; margin-top: 2rem;">
                                        <h5 style="color: #0369a1; font-weight: 600; margin-bottom: 1.5rem;">Write Your Review</h5>
                                        <form action="{{ route('user.review.create') }}" method="POST" enctype="multipart/form-data" class="review-form">
                                            @csrf
                                            <div class="modern-form-group">
                                                <label class="modern-label">Rating</label>
                                                <div class="rating-input" style="display: flex; gap: 0.5rem; margin-bottom: 1rem;">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <span class="rating-star" data-rating="{{ $i }}" style="font-size: 1.5rem; color: #ddd; cursor: pointer; transition: all 0.3s ease;">★</span>
                                                    @endfor
                                                </div>
                                                <input type="hidden" name="rating" id="selectedRating" required>
                                            </div>
                                            <div class="modern-form-group">
                                                <label class="modern-label">Your Review</label>
                                                <textarea name="review" class="message-textarea" placeholder="Share your experience with this product..." required></textarea>
                                            </div>
                                            <div class="modern-form-group">
                                                <label class="modern-label">Upload Images (Optional)</label>
                                                <input type="file" name="images[]" multiple accept="image/*" style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 8px;">
                                            </div>
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="vendor_id" value="{{ $product->vendor_id }}">
                                            <button type="submit" class="add-to-cart-btn w-100">
                                                <i class="fas fa-paper-plane"></i>
                                                Submit Review
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @endauth
                        </div>
                    @else
                        <div style="text-align: center; padding: 3rem; color: #666;">
                            <i class="fas fa-star-half-alt" style="font-size: 3rem; margin-bottom: 1rem; color: #ddd;"></i>
                            <h5>No Reviews Yet</h5>
                            <p>Be the first to review this product!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Message Modal -->
    <div class="modal fade" id="messageModal" tabindex="-1" aria-labelledby="messageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="messageModalLabel">
                        <i class="fas fa-comment-dots"></i>
                        Send Message to Vendor
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="message_modal" action="{{ route('user.send-message') }}" method="POST">
                        @csrf
                        <div class="modern-form-group">
                            <label class="modern-label">Your Message</label>
                            <textarea name="message" class="message-textarea message-box" placeholder="Type your message to the vendor here..." required></textarea>
                            <input type="hidden" name="receiver_id" value="{{ $product->vendor->user_id }}">
                        </div>
                        <button type="submit" class="add-to-cart-btn w-100 send-button">
                            <i class="fas fa-paper-plane"></i>
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="background: transparent; border: none;">
                <div class="modal-header" style="border: none; padding: 1rem;">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center" style="padding: 0;">
                    <img id="modalImage" src="" alt="Product Image" class="img-fluid" style="max-height: 80vh; border-radius: 8px;">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Setup CSRF token for AJAX requests
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            // Image gallery functionality
            window.changeMainImage = function(imageSrc, element) {
                document.getElementById('mainProductImage').src = imageSrc;
                
                // Remove active class from all thumbnails
                document.querySelectorAll('.thumbnail-item').forEach(thumb => {
                    thumb.classList.remove('active');
                });
                
                // Add active class to clicked thumbnail
                element.classList.add('active');
            };

            // Tab functionality
            window.showTab = function(tabName) {
                // Hide all tab panes
                document.querySelectorAll('.tab-pane').forEach(pane => {
                    pane.classList.remove('active');
                });
                
                // Remove active class from all tab buttons
                document.querySelectorAll('.tab-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                
                // Show selected tab
                document.getElementById(tabName + 'Tab').classList.add('active');
                event.target.classList.add('active');
            };

            // Purchase type selection
            window.selectPurchaseType = function(type) {
                const buyRadio = document.getElementById('buyRadio');
                const rentRadio = document.getElementById('rentRadio');
                const purchaseTypeInput = document.getElementById('purchaseType');
                
                if (type === 'buy') {
                    buyRadio.classList.add('selected');
                    if (rentRadio) rentRadio.classList.remove('selected');
                    purchaseTypeInput.value = 'buy';
                } else if (type === 'rent') {
                    if (rentRadio) rentRadio.classList.add('selected');
                    buyRadio.classList.remove('selected');
                    purchaseTypeInput.value = 'rent';
                }
            };

            // Color/variant selection
            document.querySelectorAll('.color-option, .seater-option').forEach(option => {
                option.addEventListener('click', function() {
                    // Remove selected from siblings
                    this.parentElement.querySelectorAll('.color-option, .seater-option').forEach(sibling => {
                        sibling.classList.remove('selected');
                    });
                    
                    // Add selected to clicked option
                    this.classList.add('selected');
                });
            });

            // Rating input functionality
            document.querySelectorAll('.rating-star').forEach(star => {
                star.addEventListener('click', function() {
                    const rating = parseInt(this.getAttribute('data-rating'));
                    document.getElementById('selectedRating').value = rating;
                    
                    // Update visual rating
                    document.querySelectorAll('.rating-star').forEach((s, index) => {
                        if (index < rating) {
                            s.style.color = '#ffc107';
                        } else {
                            s.style.color = '#ddd';
                        }
                    });
                });
                
                // Hover effect
                star.addEventListener('mouseenter', function() {
                    const rating = parseInt(this.getAttribute('data-rating'));
                    document.querySelectorAll('.rating-star').forEach((s, index) => {
                        if (index < rating) {
                            s.style.color = '#ffc107';
                        } else {
                            s.style.color = '#ddd';
                        }
                    });
                });
            });

            // Image modal functionality
            window.openImageModal = function(imageSrc) {
                document.getElementById('modalImage').src = imageSrc;
                const modal = new bootstrap.Modal(document.getElementById('imageModal'));
                modal.show();
            };

            // Enhanced AJAX functionality with jQuery fallback
            function makeAjaxRequest(options) {
                const xhr = new XMLHttpRequest();
                xhr.open(options.method || 'GET', options.url, true);
                xhr.setRequestHeader('Content-Type', 'application/json');
                xhr.setRequestHeader('X-CSRF-TOKEN', token);
                xhr.setRequestHeader('Accept', 'application/json');
                
                if (options.beforeSend) options.beforeSend();
                
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4) {
                        if (xhr.status >= 200 && xhr.status < 300) {
                            const response = JSON.parse(xhr.responseText);
                            if (options.success) options.success(response);
                        } else {
                            const error = JSON.parse(xhr.responseText);
                            if (options.error) options.error(error);
                        }
                    }
                };
                
                if (options.data) {
                    xhr.send(JSON.stringify(options.data));
                } else {
                    xhr.send();
                }
            }

            // Add to cart functionality
            document.querySelector('.shopping-cart-form').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                const button = this.querySelector('.add_cart');
                
                // Get selected variants
                const selectedVariants = [];
                document.querySelectorAll('.color-option.selected, .seater-option.selected').forEach(option => {
                    const variantId = option.getAttribute('data-variant');
                    if (variantId) {
                        selectedVariants.push(variantId);
                    }
                });
                
                // Add selected variants to form data
                selectedVariants.forEach(variant => {
                    formData.append('variants_items[]', variant);
                });
                
                button.classList.add('btn-loading');
                button.disabled = true;
                
                fetch('{{ route("cart.add-to-cart") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': token
                    }
                })
                .then(response => response.json())
                .then(data => {
                    showNotification('Success!', data.message, 'success');
                    updateCartCount();
                })
                .catch(error => {
                    showNotification('Error!', 'Failed to add item to cart', 'error');
                })
                .finally(() => {
                    button.classList.remove('btn-loading');
                    button.disabled = false;
                });
            });

            // Add to wishlist functionality
            document.querySelector('.add_to_wishlist').addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.getAttribute('data-id');
                const icon = this.querySelector('i');
                
                fetch('{{ route("user.wishlist.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify({ product_id: productId })
                })
                .then(response => response.json())
                .then(data => {
                    if (icon.classList.contains('far')) {
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                        this.classList.add('active');
                        showNotification('Added!', data.message, 'success');
                    } else {
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                        this.classList.remove('active');
                        showNotification('Removed!', 'Removed from wishlist', 'info');
                    }
                })
                .catch(error => {
                    showNotification('Error!', 'Failed to update wishlist', 'error');
                });
            });

            // Send message functionality
            document.querySelector('.message_modal').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                const button = this.querySelector('.send-button');
                const textarea = this.querySelector('.message-box');
                
                button.classList.add('btn-loading');
                button.disabled = true;
                
                fetch('{{ route("user.send-message") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': token
                    }
                })
                .then(response => response.json())
                .then(data => {
                    textarea.value = '';
                    showNotification('Message Sent!', data.message, 'success');
                    
                    // Add success message to modal
                    const modalBody = this.closest('.modal-body');
                    const successDiv = document.createElement('div');
                    successDiv.innerHTML = `
                        <div class="alert alert-success mt-3" style="border-radius: 8px; text-align: center;">
                            <a href="{{ route('user.messages.index') }}" style="color: #155724; text-decoration: none;">
                                <i class="fas fa-comments"></i> View Messages
                            </a>
                        </div>
                    `;
                    modalBody.appendChild(successDiv);
                })
                .catch(error => {
                    showNotification('Error!', 'Failed to send message', 'error');
                })
                .finally(() => {
                    button.classList.remove('btn-loading');
                    button.disabled = false;
                });
            });

            // Utility functions
            function showNotification(title, message, type) {
                // Create a simple notification
                const notification = document.createElement('div');
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: ${type === 'success' ? '#4CAF50' : type === 'error' ? '#f44336' : '#2196F3'};
                    color: white;
                    padding: 1rem 1.5rem;
                    border-radius: 8px;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                    z-index: 10000;
                    transform: translateX(100%);
                    transition: transform 0.3s ease;
                `;
                notification.innerHTML = `<strong>${title}</strong><br>${message}`;
                document.body.appendChild(notification);
                
                // Animate in
                setTimeout(() => {
                    notification.style.transform = 'translateX(0)';
                }, 100);
                
                // Remove after 3 seconds
                setTimeout(() => {
                    notification.style.transform = 'translateX(100%)';
                    setTimeout(() => {
                        document.body.removeChild(notification);
                    }, 300);
                }, 3000);
            }

            function updateCartCount() {
                fetch('{{ route("cart.get-count") }}')
                    .then(response => response.json())
                    .then(data => {
                        const cartCountElements = document.querySelectorAll('.cart_count');
                        cartCountElements.forEach(element => {
                            element.textContent = data;
                        });
                    });
            }

            // Enhanced image zoom effect
            const mainImage = document.getElementById('mainProductImage');
            mainImage.addEventListener('click', function() {
                openImageModal(this.src);
            });

            // Smooth scroll for internal links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Product card entrance animation
            const productCard = document.querySelector('.product-layout');
            productCard.style.opacity = '0';
            productCard.style.transform = 'translateY(30px)';
            
            setTimeout(() => {
                productCard.style.transition = 'all 0.8s ease';
                productCard.style.opacity = '1';
                productCard.style.transform = 'translateY(0)';
            }, 200);
        });

        // Additional enhancement: Lazy loading for images
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }

        // Enhanced keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const modals = document.querySelectorAll('.modal.show');
                modals.forEach(modal => {
                    const bsModal = bootstrap.Modal.getInstance(modal);
                    if (bsModal) bsModal.hide();
                });
            }
        });

        // Price animation when purchase type changes
        function animatePrice() {
            const priceElements = document.querySelectorAll('.price-amount');
            priceElements.forEach(price => {
                price.style.transform = 'scale(1.05)';
                setTimeout(() => {
                    price.style.transform = 'scale(1)';
                }, 200);
            });
        }

        // Add animation triggers
        document.querySelectorAll('.buy-option, .rent-option').forEach(option => {
            option.addEventListener('click', animatePrice);
        });
    </script>
@endsection

@push('scripts')
    <script>
        // Additional jQuery-based functionality for compatibility
        $(document).ready(function() {
            // Setup AJAX headers
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Enhanced wishlist functionality with animation
            $('.add_to_wishlist').on('click', function(e) {
                e.preventDefault();
                const $button = $(this);
                const productId = $button.data('id');
                
                $button.addClass('loading');
                
                $.ajax({
                    method: 'POST',
                    url: '{{ route("user.wishlist.store") }}',
                    data: { product_id: productId },
                    success: function(response) {
                        const $icon = $button.find('i');
                        if ($icon.hasClass('far')) {
                            $icon.removeClass('far').addClass('fas');
                            $button.addClass('active');
                        } else {
                            $icon.removeClass('fas').addClass('far');
                            $button.removeClass('active');
                        }
                        
                        // Trigger success animation
                        $button.addClass('success-pulse');
                        setTimeout(() => {
                            $button.removeClass('success-pulse');
                        }, 600);
                        
                        if (typeof toastr !== 'undefined') {
                            toastr.success(response.message);
                        }
                    },
                    error: function(xhr) {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(xhr.responseJSON?.message || 'Error updating wishlist');
                        }
                    },
                    complete: function() {
                        $button.removeClass('loading');
                    }
                });
            });

            // Enhanced add to cart with better UX
            $('.shopping-cart-form').on('submit', function(e) {
                e.preventDefault();
                
                const $form = $(this);
                const $button = $form.find('.add_cart');
                const originalText = $button.html();
                
                // Collect selected variants
                const selectedVariants = [];
                $('.color-option.selected, .seater-option.selected').each(function() {
                    const variantId = $(this).data('variant');
                    if (variantId) {
                        selectedVariants.push(variantId);
                    }
                });
                
                const formData = $form.serialize();
                const additionalData = selectedVariants.map(id => `variants_items[]=${id}`).join('&');
                const finalData = formData + (additionalData ? '&' + additionalData : '');
                
                $button.addClass('btn-loading').prop('disabled', true);
                
                $.ajax({
                    method: 'POST',
                    url: '{{ route("cart.add-to-cart") }}',
                    data: finalData,
                    success: function(response) {
                        $button.removeClass('btn-loading').prop('disabled', false);
                        $button.addClass('success-animation');
                        
                        if (typeof toastr !== 'undefined') {
                            toastr.success(response.message || 'Item added to cart successfully!');
                        }
                        
                        // Update cart count
                        $.ajax({
                            method: 'GET',
                            url: '{{ route("cart.get-count") }}',
                            success: function(data) {
                                $('.cart_count').text(data);
                            }
                        });
                        
                        setTimeout(() => {
                            $button.removeClass('success-animation');
                        }, 600);
                    },
                    error: function(xhr) {
                        $button.removeClass('btn-loading').prop('disabled', false);
                        
                        const errorMessage = xhr.responseJSON?.message || 'Failed to add item to cart';
                        if (typeof toastr !== 'undefined') {
                            toastr.error(errorMessage);
                        }
                    }
                });
            });

            // Send message enhanced functionality
            $('.message_modal').on('submit', function(e) {
                e.preventDefault();
                
                const $form = $(this);
                const $button = $form.find('.send-button');
                const $textarea = $form.find('.message-box');
                
                $button.addClass('btn-loading').prop('disabled', true);
                
                $.ajax({
                    method: 'POST',
                    url: '{{ route("user.send-message") }}',
                    data: $form.serialize(),
                    success: function(response) {
                        $textarea.val('');
                        
                        if (typeof toastr !== 'undefined') {
                            toastr.success(response.message || 'Message sent successfully!');
                        }
                        
                        // Add success message to modal
                        const successHtml = `
                            <div class="alert alert-success mt-3" style="border-radius: 8px; text-align: center;">
                                <a href="{{ route('user.messages.index') }}" style="color: #155724; text-decoration: none;">
                                    <i class="fas fa-comments"></i> Click here to view your messages
                                </a>
                            </div>
                        `;
                        $('.modal-body').append(successHtml);
                    },
                    error: function(xhr) {
                        const errorMessage = xhr.responseJSON?.message || 'Failed to send message';
                        if (typeof toastr !== 'undefined') {
                            toastr.error(errorMessage);
                        }
                    },
                    complete: function() {
                        $button.removeClass('btn-loading').prop('disabled', false);
                    }
                });
            });

            // Image zoom functionality
            $('.main-product-image').on('click', function() {
                const imageSrc = $(this).attr('src');
                $('#modalImage').attr('src', imageSrc);
                const modal = new bootstrap.Modal($('#imageModal')[0]);
                modal.show();
            });

            // Enhanced tab switching with smooth transitions
            $('.tab-btn').on('click', function() {
                const tabName = $(this).text().toLowerCase().replace(/\s+/g, '').replace(/\(\d+\)/, '');
                
                $('.tab-pane').removeClass('active').hide();
                $('.tab-btn').removeClass('active');
                
                $(this).addClass('active');
                
                // Map tab names to IDs
                const tabMapping = {
                    'description': 'descriptionTab',
                    'specifications': 'specificationsTab',
                    'vendorinfo': 'vendorTab',
                    'reviews': 'reviewsTab'
                };
                
                const targetTab = tabMapping[tabName] || 'descriptionTab';
                $('#' + targetTab).addClass('active').fadeIn(300);
            });

            // Product options enhancement
            $('.color-option, .seater-option').on('click', function() {
                $(this).siblings().removeClass('selected');
                $(this).addClass('selected');
                
                // Add subtle animation
                $(this).css('transform', 'scale(0.95)');
                setTimeout(() => {
                    $(this).css('transform', 'scale(1)');
                }, 150);
            });

            // Enhanced rating interaction for review form
            $('.rating-star').on('mouseenter', function() {
                const rating = $(this).data('rating');
                $('.rating-star').each(function(index) {
                    if (index < rating) {
                        $(this).css('color', '#ffc107');
                    } else {
                        $(this).css('color', '#ddd');
                    }
                });
            }).on('mouseleave', function() {
                const selectedRating = $('#selectedRating').val();
                $('.rating-star').each(function(index) {
                    if (index < selectedRating) {
                        $(this).css('color', '#ffc107');
                    } else {
                        $(this).css('color', '#ddd');
                    }
                });
            });

            // Parallax effect for product images
            $(window).on('scroll', function() {
                const scrolled = $(this).scrollTop();
                const rate = scrolled * -0.5;
                $('.product-images').css('transform', `translateY(${rate}px)`);
            });

            // Auto-hide notifications
            setTimeout(function() {
                $('.alert').fadeOut(500);
            }, 5000);
        });

        // Additional CSS for animations and loading states
        const additionalStyles = `
            <style>
                .success-pulse {
                    animation: successPulse 0.6s ease-out;
                }

                @keyframes successPulse {
                    0% { transform: scale(1); }
                    50% { transform: scale(1.1); }
                    100% { transform: scale(1); }
                }

                .success-animation {
                    background: #4CAF50 !important;
                    animation: successFlash 0.6s ease-out;
                }

                @keyframes successFlash {
                    0% { background: #4CAF50; }
                    50% { background: #66BB6A; }
                    100% { background: #4CAF50; }
                }

                .loading {
                    opacity: 0.7;
                    pointer-events: none;
                }

                .fade-in {
                    animation: fadeIn 0.5s ease-in;
                }

                @keyframes fadeIn {
                    from { opacity: 0; transform: translateY(20px); }
                    to { opacity: 1; transform: translateY(0); }
                }

                .thumbnail-item:hover {
                    transform: scale(1.05);
                    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                }

                .product-card-hover {
                    transition: all 0.3s ease;
                }

                .product-card-hover:hover {
                    transform: translateY(-4px);
                    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
                }

                /* Enhanced mobile responsive design */
                @media (max-width: 576px) {
                    .product-info {
                        padding: 1.5rem;
                    }
                    
                    .product-name {
                        font-size: 1.5rem;
                    }
                    
                    .price-amount {
                        font-size: 1.5rem;
                    }
                    
                    .thumbnail-gallery {
                        gap: 0.5rem;
                    }
                    
                    .thumbnail-item {
                        width: 60px;
                        height: 60px;
                    }
                    
                    .tab-btn {
                        font-size: 12px;
                        padding: 1rem;
                    }
                }

                /* Loading overlay for better UX */
                .loading-overlay {
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: rgba(255, 255, 255, 0.8);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    z-index: 1000;
                    border-radius: inherit;
                }

                .loading-overlay .spinner {
                    width: 40px;
                    height: 40px;
                    border: 4px solid #f3f3f3;
                    border-top: 4px solid #2196F3;
                    border-radius: 50%;
                    animation: spin 1s linear infinite;
                }

                /* Enhanced focus states for accessibility */
                .add-to-cart-btn:focus,
                .icon-btn:focus,
                .tab-btn:focus {
                    outline: 2px solid #2196F3;
                    outline-offset: 2px;
                }

                /* Smooth transitions for all interactive elements */
                .color-option,
                .seater-option,
                .thumbnail-item,
                .tab-btn,
                .add-to-cart-btn,
                .icon-btn {
                    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                }
            </style>
        `;
        document.head.insertAdjacentHTML('beforeend', additionalStyles);
    </script>
@endpush