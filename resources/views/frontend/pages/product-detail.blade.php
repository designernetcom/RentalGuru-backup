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
        /* Modern Compact Design Variables */
        :root {
            --primary: #FF6B35;
            --secondary: #2196F3;
            --success: #4CAF50;
            --danger: #f44336;
            --warning: #ff9800;
            --info: #00bcd4;
            --dark: #212529;
            --light: #f8f9fa;
            --white: #ffffff;
            --gray-100: #f8f9fa;
            --gray-200: #e9ecef;
            --gray-300: #dee2e6;
            --gray-600: #6c757d;
            --border-radius: 8px;
            --border-radius-lg: 12px;
            --box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            --box-shadow-lg: 0 4px 20px rgba(0, 0, 0, 0.12);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Reset and Base */
        * { box-sizing: border-box; }
        
        body { 
            background: #f5f7fa;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        /* Sticky Header */
        .product-header-sticky {
            position: sticky;
            top: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            z-index: 100;
            border-bottom: 1px solid var(--gray-200);
            padding: 0.5rem 0;
        }

        .breadcrumb-compact {
            margin: 0;
            background: none;
            padding: 0;
            font-size: 12px;
        }

        .breadcrumb-compact a {
            color: var(--gray-600);
            text-decoration: none;
            transition: var(--transition);
        }

        .breadcrumb-compact a:hover {
            color: var(--primary);
        }

        .breadcrumb-compact .active {
            color: var(--dark);
            font-weight: 600;
        }

        /* Main Container */
        .product-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem;
        }

        .product-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            background: var(--white);
            border-radius: var(--border-radius-lg);
            overflow: hidden;
            box-shadow: var(--box-shadow-lg);
        }

        /* Image Section */
        .product-gallery {
            padding: 1rem;
            background: linear-gradient(135deg, #fafbfc 0%, #f1f3f4 100%);
            position: relative;
        }

        .main-image-wrapper {
            position: relative;
            margin-bottom: 1rem;
            background: var(--white);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
        }

        .image-slider {
            position: relative;
            width: 100%;
            height: 500px;
            overflow: hidden;
        }

        .image-slider-track {
            display: flex;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
        }

        .image-slide {
            flex: 0 0 100%;
            height: 100%;
            position: relative;
        }

        .main-product-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            cursor: zoom-in;
            transition: var(--transition);
            background: var(--white);
        }

        .main-product-image:hover {
            transform: scale(1.05);
        }

        .slider-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 35px;
            height: 35px;
            background: rgba(0, 0, 0, 0.6);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: var(--transition);
            z-index: 10;
            opacity: 0;
        }

        .image-slider:hover .slider-nav {
            opacity: 1;
        }

        .slider-nav:hover {
            background: rgba(0, 0, 0, 0.8);
            transform: translateY(-50%) scale(1.1);
        }

        .slider-nav.prev {
            left: 10px;
        }

        .slider-nav.next {
            right: 10px;
        }

        .slider-indicators {
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 6px;
            z-index: 10;
        }

        .slider-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: var(--transition);
        }

        .slider-indicator.active {
            background: var(--primary);
            transform: scale(1.2);
        }

        .image-badges {
            position: absolute;
            top: 0.5rem;
            left: 0.5rem;
            z-index: 10;
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .badge {
            padding: 0.25rem 0.5rem;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-new { background: var(--success); color: white; }
        .badge-sale { background: var(--danger); color: white; }
        .badge-hot { background: var(--warning); color: white; }

        .zoom-overlay {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            width: 30px;
            height: 30px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            opacity: 0;
            transition: var(--transition);
            cursor: pointer;
            z-index: 15;
        }

        .image-slider:hover .zoom-overlay {
            opacity: 1;
        }

        .zoom-overlay:hover {
            background: var(--primary);
            transform: scale(1.1);
        }

        /* Enhanced Image Modal */
        .image-modal .modal-dialog {
            max-width: 90vw;
            margin: 1rem auto;
        }

        .image-modal .modal-content {
            background: rgba(0, 0, 0, 0.9);
            border: none;
            border-radius: var(--border-radius);
        }

        .image-modal .modal-body {
            position: relative;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 70vh;
        }

        .modal-image-container {
            position: relative;
            max-width: 100%;
            max-height: 80vh;
        }

        .modal-image {
            max-width: 100%;
            max-height: 80vh;
            object-fit: contain;
            border-radius: var(--border-radius);
            transition: var(--transition);
            cursor: zoom-in;
        }

        .modal-image.zoomed {
            cursor: zoom-out;
            transform: scale(2);
        }

        .modal-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: var(--transition);
            backdrop-filter: blur(10px);
        }

        .modal-nav:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-50%) scale(1.1);
        }

        .modal-nav.prev {
            left: 20px;
        }

        .modal-nav.next {
            right: 20px;
        }

        .modal-counter {
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.5);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 14px;
            backdrop-filter: blur(10px);
        }

        .thumbnail-grid {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .thumbnail {
            width: 60px;
            height: 60px;
            border-radius: var(--border-radius);
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            transition: var(--transition);
            background: var(--white);
        }

        .thumbnail.active {
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(255, 107, 53, 0.2);
        }

        .thumbnail:hover {
            transform: translateY(-2px);
            box-shadow: var(--box-shadow);
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Product Info */
        .product-details {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            overflow-y: auto;
            max-height: calc(100vh);
        }

        .product-details::-webkit-scrollbar {
            width: 4px;
        }

        .product-details::-webkit-scrollbar-track {
            background: var(--gray-100);
        }

        .product-details::-webkit-scrollbar-thumb {
            background: var(--gray-300);
            border-radius: 2px;
        }

        .brand-badge {
            display: inline-block;
            background: rgba(255, 107, 53, 0.1);
            color: var(--primary);
            padding: 0.25rem 0.5rem;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .product-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark);
            line-height: 1.3;
            margin: 0;
        }

        .product-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.25rem 0.5rem;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-badge.in-stock {
            background: rgba(76, 175, 80, 0.1);
            color: var(--success);
        }

        .status-badge.out-of-stock {
            background: rgba(244, 67, 54, 0.1);
            color: var(--danger);
        }

        .rating-display {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .stars {
            color: #ffc107;
            font-size: 14px;
        }

        .rating-text {
            font-size: 12px;
            color: var(--gray-600);
        }

        /* Price Section */
        .price-section {
            padding: 1rem;
            background: var(--gray-100);
            border-radius: var(--border-radius);
            border: 1px solid var(--gray-200);
        }

        .price-options {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .price-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem;
            border: 1px solid var(--gray-200);
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            background: var(--white);
        }

        .price-option:hover {
            border-color: var(--primary);
            background: rgba(255, 107, 53, 0.02);
        }

        .price-option.selected {
            border-color: var(--primary);
            background: rgba(255, 107, 53, 0.05);
        }

        .price-option-left {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .price-radio {
            width: 16px;
            height: 16px;
            border: 2px solid var(--gray-300);
            border-radius: 50%;
            position: relative;
        }

        .price-radio.selected {
            border-color: var(--primary);
        }

        .price-radio.selected::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 6px;
            height: 6px;
            background: var(--primary);
            border-radius: 50%;
        }

        .price-info h4 {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            color: var(--dark);
        }

        .price-info p {
            margin: 0;
            font-size: 12px;
            color: var(--gray-600);
        }

        .price-amount {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
        }

        .price-original {
            font-size: 1rem;
            color: var(--gray-600);
            text-decoration: line-through;
        }

        .discount-badge {
            background: var(--danger);
            color: white;
            padding: 0.125rem 0.375rem;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            gap: 0.5rem;
        }

        .feature-item {
            text-align: center;
            padding: 0.75rem 0.5rem;
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: var(--border-radius);
            transition: var(--transition);
        }

        .feature-item:hover {
            border-color: var(--primary);
            background: rgba(255, 107, 53, 0.02);
        }

        .feature-icon {
            font-size: 18px;
            color: var(--primary);
            margin-bottom: 0.25rem;
        }

        .feature-text {
            font-size: 11px;
            font-weight: 600;
            color: var(--dark);
        }

        .feature-desc {
            font-size: 9px;
            color: var(--gray-600);
            margin-top: 0.25rem;
        }

        /* Variant Options */
        .variant-section {
            padding: 0.75rem;
            background: var(--gray-100);
            border-radius: var(--border-radius);
        }

        .variant-group {
            margin-bottom: 0.75rem;
        }

        .variant-group:last-child {
            margin-bottom: 0;
        }

        .variant-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.5rem;
            display: block;
        }

        .variant-options {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .variant-option {
            padding: 0.375rem 0.75rem;
            border: 1px solid var(--gray-300);
            border-radius: 20px;
            background: var(--white);
            cursor: pointer;
            transition: var(--transition);
            font-size: 12px;
            font-weight: 500;
        }

        .variant-option.selected {
            border-color: var(--secondary);
            background: rgba(33, 150, 243, 0.1);
            color: var(--secondary);
        }

        .variant-option:hover {
            border-color: var(--secondary);
            background: rgba(33, 150, 243, 0.05);
        }

        /* Action Buttons */
        .action-section {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .primary-actions {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 0.5rem;
        }

        .add-to-cart-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.875rem 1.5rem;
            border-radius: var(--border-radius);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .add-to-cart-btn:hover {
            background: #e55a2b;
            transform: translateY(-1px);
            box-shadow: var(--box-shadow);
        }

        .buy-now-btn {
            background: var(--success);
            color: white;
            border: none;
            padding: 0.875rem 1.5rem;
            border-radius: var(--border-radius);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            white-space: nowrap;
        }

        .buy-now-btn:hover {
            background: #43a047;
        }

        .secondary-actions {
            display: flex;
            justify-content: space-between;
            gap: 0.5rem;
        }

        .action-group {
            display: flex;
            gap: 0.5rem;
        }

        .icon-btn {
            width: 40px;
            height: 40px;
            border: 1px solid var(--gray-300);
            background: var(--white);
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-600);
            font-size: 16px;
        }

        .icon-btn:hover {
            border-color: var(--secondary);
            color: var(--secondary);
            background: rgba(33, 150, 243, 0.05);
        }

        .icon-btn.active {
            background: var(--danger);
            border-color: var(--danger);
            color: white;
        }

        .social-share {
            display: flex;
            gap: 0.5rem;
        }

        .share-btn {
            padding: 0.5rem 0.75rem;
            border: 1px solid var(--gray-300);
            background: var(--white);
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            font-size: 11px;
            font-weight: 600;
            color: var(--gray-600);
        }

        .share-btn:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        /* Delivery Info */
        .delivery-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem;
            background: rgba(0, 188, 212, 0.05);
            border: 1px solid rgba(0, 188, 212, 0.2);
            border-radius: var(--border-radius);
            font-size: 13px;
        }

        .delivery-info i {
            color: var(--info);
        }

        /* Quick Info Tags */
        .info-tags {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .info-tag {
            padding: 0.25rem 0.5rem;
            background: rgba(255, 152, 0, 0.1);
            color: var(--warning);
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        /* Compact Tabs */
        .compact-tabs {
            background: var(--white);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--box-shadow);
            margin-top: 2rem;
            overflow: hidden;
        }

        .tab-nav {
            display: flex;
            background: var(--gray-100);
            border-bottom: 1px solid var(--gray-200);
        }

        .tab-btn {
            flex: 1;
            padding: 0.75rem 1rem;
            background: none;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            font-size: 13px;
            font-weight: 600;
            color: var(--gray-600);
        }

        .tab-btn.active {
            background: var(--white);
            color: var(--primary);
            border-bottom: 2px solid var(--primary);
        }

        .tab-btn:hover:not(.active) {
            background: rgba(255, 107, 53, 0.05);
            color: var(--primary);
        }

        .tab-content {
            padding: 1.5rem;
        }

        .tab-pane {
            display: none;
        }

        .tab-pane.active {
            display: block;
        }

        /* Floating Cart Button (Mobile) */
        .floating-cart {
            position: fixed;
            bottom: 1rem;
            left: 1rem;
            right: 1rem;
            background: var(--primary);
            color: white;
            border: none;
            padding: 1rem;
            border-radius: var(--border-radius-lg);
            font-weight: 600;
            cursor: pointer;
            box-shadow: var(--box-shadow-lg);
            z-index: 1000;
            display: none;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .product-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .product-gallery {
                padding: 1rem;
            }

            .main-product-image {
                height: 300px;
            }

            .product-details {
                max-height: none;
                padding: 1rem;
            }

            .floating-cart {
                display: block;
            }

            .action-section {
                padding-bottom: 5rem;
            }
        }

        @media (max-width: 768px) {
            .product-container {
                padding: 0.5rem;
            }

            .product-grid {
                border-radius: var(--border-radius);
            }

            .image-slider {
                height: 250px;
            }

            .slider-nav {
                width: 30px;
                height: 30px;
                font-size: 12px;
            }

            .slider-nav.prev {
                left: 5px;
            }

            .slider-nav.next {
                right: 5px;
            }

            .thumbnail {
                width: 50px;
                height: 50px;
            }

            .product-title {
                font-size: 1.25rem;
            }

            .primary-actions {
                grid-template-columns: 1fr;
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .tab-btn {
                font-size: 12px;
                padding: 0.5rem 0.75rem;
            }
            
            .modal-nav {
                width: 35px;
                height: 35px;
            }
            
            .modal-nav.prev {
                left: 10px;
            }
            
            .modal-nav.next {
                right: 10px;
            }
        }

        @media (max-width: 576px) {
            .product-container {
                padding: 0.25rem;
            }

            .breadcrumb-compact {
                font-size: 11px;
            }

            .image-slider {
                height: 200px;
            }
            
            .slider-nav {
                width: 25px;
                height: 25px;
                font-size: 10px;
            }
            
            .zoom-overlay {
                width: 25px;
                height: 25px;
                font-size: 10px;
            }

            .thumbnail {
                width: 40px;
                height: 40px;
            }

            .product-title {
                font-size: 1.125rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .secondary-actions {
                flex-direction: column;
                gap: 0.75rem;
            }

            .action-group,
            .social-share {
                justify-content: center;
            }
            
            .modal-nav {
                width: 30px;
                height: 30px;
                font-size: 14px;
            }
            
            .modal-counter {
                font-size: 12px;
                padding: 0.25rem 0.5rem;
            }
        }

        /* Animation Classes */
        .fade-in {
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .loading {
            opacity: 0.7;
            pointer-events: none;
        }

        .success-flash {
            animation: successFlash 0.6s ease-out;
        }

        @keyframes successFlash {
            0% { background-color: var(--success); }
            100% { background-color: var(--primary); }
        }
    </style>

    <!-- Sticky Header -->
    <div class="product-header-sticky">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb-compact">
                    <!-- <li><a href="{{ url('/') }}"><i class="fas fa-home"></i></a> /</li>
                    <li><a href="#">{{ $product->category->name }}</a> /</li>
                    <li class="active">{{ Str::limit($product->name, 25) }}</li> -->
                </ol>
            </nav>
        </div>
    </div>

    <!-- Main Product Container -->
    <div class="product-container">
        <div class="product-grid">
            <!-- Product Gallery -->
            <div class="product-gallery">
                <div class="main-image-wrapper">
                    <!-- Image Badges -->
                    <!-- <div class="image-badges">
                        @if($product->product_type === 'new_arrival')
                            <span class="badge badge-new">New</span>
                        @endif
                        @if(checkDiscount($product))
                            <span class="badge badge-sale">Sale</span>
                        @endif
                    </div> -->
                    
                    <!-- Image Slider -->
                    <div class="image-slider" id="imageSlider">
                        <!-- Zoom Overlay -->
                        <div class="zoom-overlay" onclick="openImageModal()">
                            <i class="fas fa-search-plus"></i>
                        </div>
                        
                        <!-- Slider Track -->
                        <div class="image-slider-track" id="sliderTrack">
                            <div class="image-slide">
                                <img src="{{ asset($product->thumb_image) }}" alt="{{ $product->name }}" class="main-product-image">
                            </div>
                            @foreach($product->productImageGalleries as $image)
                                <div class="image-slide">
                                    <img src="{{ asset($image->image) }}" alt="{{ $product->name }}" class="main-product-image">
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Navigation Arrows -->
                        <button class="slider-nav prev" onclick="prevSlide()">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="slider-nav next" onclick="nextSlide()">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                        
                        <!-- Indicators -->
                        <div class="slider-indicators" id="sliderIndicators">
                            <div class="slider-indicator active" onclick="goToSlide(0)"></div>
                            @foreach($product->productImageGalleries as $index => $image)
                                <div class="slider-indicator" onclick="goToSlide({{ $index + 1 }})"></div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Video Link -->
                    <!-- @if($product->video_link)
                        <div class="video-overlay" onclick="window.open('{{ $product->video_link }}', '_blank')" 
                             style="position: absolute; bottom: 10px; left: 10px; width: 40px; height: 40px; background: rgba(255, 107, 53, 0.9); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 16px; z-index: 15; transition: var(--transition);">
                            <i class="fas fa-play"></i>
                        </div>
                    @endif -->
                </div>

                <!-- Thumbnails -->
                <div class="thumbnail-grid">
                    <div class="thumbnail active" onclick="changeMainImage('{{ asset($product->thumb_image) }}', this)">
                        <img src="{{ asset($product->thumb_image) }}" alt="thumbnail">
                    </div>
                    @foreach($product->productImageGalleries as $image)
                        <div class="thumbnail" onclick="changeMainImage('{{ asset($image->image) }}', this)">
                            <img src="{{ asset($image->image) }}" alt="thumbnail">
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Product Details -->
            <div class="product-details">
                <!-- Brand and Title -->
                <div>
                    @if($product->brand)
                        <span class="brand-badge">{{ $product->brand->name }}</span>
                    @endif
                    <h1 class="product-title">{{ $product->name }}</h1>
                </div>

                <!-- Product Meta -->
                <div class="product-meta">
                    <div class="status-badge {{ $product->qty > 0 || $product->rent_qty > 0 ? 'in-stock' : 'out-of-stock' }}">
                        <i class="fas fa-circle" style="font-size: 6px;"></i>
                        {{ $product->qty > 0 || $product->rent_qty > 0 ? 'In Stock' : 'Out of Stock' }}
                        @if($product->qty > 0)
                            ({{ $product->qty }})
                        @endif
                    </div>

                    <!-- Rating -->
                    <div class="rating-display">
                        <div class="stars">
                            @php
                                $avgRating = $product->reviews()->avg('rating') ?? 0;
                                $fullRating = round($avgRating);
                            @endphp
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $fullRating)
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                        <span class="rating-text">{{ number_format($avgRating, 1) }} ({{ count($product->reviews) }})</span>
                    </div>
                </div>

                <!-- Price Section -->
                <div class="price-section">
                    <div class="price-options">
                        @if(!$product->is_rentable || $product->price > 0)
                            <div class="price-option selected" onclick="selectPriceOption(this, 'buy')">
                                <div class="price-option-left">
                                    <div class="price-radio selected"></div>
                                    <div class="price-info">
                                        <h4>Rent Now</h4>
                                        <p>Own it forever</p>
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    @if(checkDiscount($product))
                                        <div class="price-amount">{{ $settings->currency_icon }}{{ number_format($product->offer_price, 2) }}</div>
                                        <div style="display: flex; align-items: center; gap: 0.5rem; justify-content: flex-end;">
                                            <span class="price-original">{{ $settings->currency_icon }}{{ number_format($product->price, 2) }}</span>
                                            <span class="discount-badge">{{ round((($product->price - $product->offer_price) / $product->price) * 100) }}% OFF</span>
                                        </div>
                                    @else
                                        <div class="price-amount">{{ $settings->currency_icon }}{{ number_format($product->price, 2) }}</div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if($product->is_rentable && $product->rent_price_1_month)
                            <div class="price-option" onclick="selectPriceOption(this, 'rent')">
                                <div class="price-option-left">
                                    <div class="price-radio"></div>
                                    <div class="price-info">
                                        <h4>Rent</h4>
                                        <p>Flexible terms available</p>
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <div class="price-amount">{{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month, 2) }}/mo</div>
                                    <p style="font-size: 11px; color: var(--gray-600); margin: 0;">Starting price</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Features Grid -->
                <div class="features-grid">
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-shipping-fast"></i></div>
                        <div class="feature-text">Fast Delivery</div>
                        <div class="feature-desc">2-4 days</div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                        <div class="feature-text">Warranty</div>
                        <div class="feature-desc">Covered</div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-undo"></i></div>
                        <div class="feature-text">Easy Return</div>
                        <div class="feature-desc">7 days</div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-tools"></i></div>
                        <div class="feature-text">Free Setup</div>
                        <div class="feature-desc">Included</div>
                    </div>
                </div>

                <!-- Product Variants -->
                @if($product->variants->count() > 0)
                    <div class="variant-section">
                        @foreach($product->variants as $variant)
                            @if($variant->status != 0)
                                <div class="variant-group">
                                    <label class="variant-label">{{ $variant->name }}:</label>
                                    <div class="variant-options">
                                        @foreach($variant->productVariantItems as $variantItem)
                                            @if($variantItem->status != 0)
                                                <div class="variant-option {{ $variantItem->is_default == 1 ? 'selected' : '' }}" 
                                                     data-variant="{{ $variantItem->id }}"
                                                     onclick="selectVariant(this)">
                                                    {{ $variantItem->name }}
                                                    @if($variantItem->price > 0)
                                                        (+{{ $settings->currency_icon }}{{ number_format($variantItem->price, 2) }})
                                                    @endif
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif


                <!-- Action Section -->
                <div class="action-section">
                    <form class="shopping-cart-form">
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="purchase_type" value="buy" id="purchaseType">
                        
                        <div class="primary-actions">
                            <button type="submit" class="add-to-cart-btn add_cart">
                                <i class="fas fa-shopping-cart"></i>
                                Add to Cart
                            </button>
                           
                        </div>
                    </form>
                      <button type="button"  >
                                 <a href="{{route('cart-details')}}" class="view-cart-btn">
                                <i class="fas fa-shopping-bag"></i>
                                View Cart
                            </a>
                            </button>
                  
                </div>
                
                <!-- Delivery Info -->
                <div class="delivery-info">
                    <i class="fas fa-truck"></i>
                    <span><strong>Get it by {{ now()->addDays(3)->format('M j, Y') }}</strong> - Free delivery </span>
                </div>

                <!-- Quick Info Tags -->
                <div class="info-tags">
                    <span class="info-tag">Brand New</span>
                    <span class="info-tag">Authentic</span>
                    <span class="info-tag">Secure Payment</span>
                </div>
                  <div class="secondary-actions">
                        <div class="action-group">
                            <button class="icon-btn add_to_wishlist" data-id="{{ $product->id }}" title="Add to Wishlist">
                                <i class="far fa-heart"></i>
                            </button>
                            <button class="icon-btn" data-bs-toggle="modal" data-bs-target="#messageModal" title="Message Seller">
                                <i class="fas fa-comment"></i>
                            </button>
                            <button class="icon-btn" onclick="addToCompare({{ $product->id }})" title="Compare">
                                <i class="fas fa-balance-scale"></i>
                            </button>
                        </div>

                        <div class="social-share">
                            <button class="share-btn" onclick="shareProduct('facebook')" title="Share on Facebook">
                                <i class="fab fa-facebook-f"></i> Share
                            </button>
                            <button class="share-btn" onclick="shareProduct('twitter')" title="Share on Twitter">
                                <i class="fab fa-twitter"></i> Tweet
                            </button>
                            <button class="share-btn" onclick="shareProduct('whatsapp')" title="Share on WhatsApp">
                                <i class="fab fa-whatsapp"></i> Send
                            </button>
                        </div>
                    </div>
            </div>
        </div>
    </div>

    <!-- Compact Tabs Section -->
    <div class="product-container">
        <div class="compact-tabs">
            <div class="tab-nav">
                <button class="tab-btn active" onclick="showTab('description')">Description</button>
                <button class="tab-btn" onclick="showTab('specifications')">Specs</button>
                <button class="tab-btn" onclick="showTab('reviews')">Reviews ({{ count($product->reviews) }})</button>
                <button class="tab-btn" onclick="showTab('vendor')">Seller</button>
            </div>

            <div class="tab-content">
                <!-- Description Tab -->
                <div class="tab-pane active" id="descriptionTab">
                    <div class="product-description">
                        {!! $product->long_description !!}
                    </div>
                </div>

                <!-- Specifications Tab -->
                <div class="tab-pane" id="specificationsTab">
                    <div class="specs-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                        <div class="spec-section">
                            <h6 style="font-weight: 600; margin-bottom: 0.75rem; color: var(--primary);">General</h6>
                            <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid var(--gray-200);">
                                <span style="color: var(--gray-600);">Category:</span>
                                <span style="font-weight: 500;">{{ $product->category->name }}</span>
                            </div>
                            <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid var(--gray-200);">
                                <span style="color: var(--gray-600);">Brand:</span>
                                <span style="font-weight: 500;">{{ $product->brand->name ?? 'N/A' }}</span>
                            </div>
                            <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.5rem 0;">
                                <span style="color: var(--gray-600);">SKU:</span>
                                <span style="font-weight: 500; font-family: monospace;">{{ $product->sku }}</span>
                            </div>
                        </div>

                        @if($product->is_rentable)
                        <div class="spec-section">
                            <h6 style="font-weight: 600; margin-bottom: 0.75rem; color: var(--primary);">Rental Pricing</h6>
                            @if($product->rent_price_1_month)
                            <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid var(--gray-200);">
                                <span style="color: var(--gray-600);">1 Month:</span>
                                <span style="font-weight: 500;">{{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month, 2) }}</span>
                            </div>
                            @endif
                            @if($product->rent_price_6_months)
                            <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid var(--gray-200);">
                                <span style="color: var(--gray-600);">6 Months:</span>
                                <span style="font-weight: 500;">{{ $settings->currency_icon }}{{ number_format($product->rent_price_6_months, 2) }}</span>
                            </div>
                            @endif
                            @if($product->rent_price_12_months)
                            <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.5rem 0;">
                                <span style="color: var(--gray-600);">12 Months:</span>
                                <span style="font-weight: 500;">{{ $settings->currency_icon }}{{ number_format($product->rent_price_12_months, 2) }}</span>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Reviews Tab -->
                <div class="tab-pane" id="reviewsTab">
                    @if(count($product->reviews) > 0)
                        <div class="reviews-section">
                            <div class="reviews-summary" style="text-align: center; padding: 1.5rem; background: var(--gray-100); border-radius: var(--border-radius); margin-bottom: 1.5rem;">
                                <div style="font-size: 2.5rem; font-weight: 700; color: var(--dark);">{{ number_format($avgRating, 1) }}</div>
                                <div class="stars" style="font-size: 1.2rem; margin: 0.5rem 0;">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $fullRating)
                                            <i class="fas fa-star"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </div>
                                <div style="color: var(--gray-600);">Based on {{ count($product->reviews) }} reviews</div>
                            </div>

                            <div class="reviews-list" style="display: flex; flex-direction: column; gap: 1rem;">
                                @foreach($product->reviews->take(3) as $review)
                                    <div class="review-card" style="padding: 1rem; border: 1px solid var(--gray-200); border-radius: var(--border-radius);">
                                        <div style="display: flex; align-items: center; margin-bottom: 0.75rem;">
                                            <div style="width: 32px; height: 32px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; margin-right: 0.75rem;">
                                                {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div style="font-weight: 600; font-size: 14px;">{{ $review->user->name }}</div>
                                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                                    <div class="stars" style="font-size: 12px;">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            @if($i <= $review->rating)
                                                                <i class="fas fa-star"></i>
                                                            @else
                                                                <i class="far fa-star"></i>
                                                            @endif
                                                        @endfor
                                                    </div>
                                                    <span style="font-size: 11px; color: var(--gray-600);">{{ $review->created_at->format('M j, Y') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div style="color: var(--gray-600); font-size: 14px; line-height: 1.5;">{{ $review->review }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div style="text-align: center; padding: 2rem; color: var(--gray-600);">
                            <i class="fas fa-star-half-alt" style="font-size: 2rem; margin-bottom: 1rem; color: var(--gray-300);"></i>
                            <h6>No Reviews Yet</h6>
                            <p>Be the first to review this product!</p>
                        </div>
                    @endif
                </div>

                <!-- Vendor Tab -->
                <div class="tab-pane" id="vendorTab">
                    <div class="vendor-info" style="display: flex; align-items: center; gap: 1rem; padding: 1.5rem; background: var(--gray-100); border-radius: var(--border-radius);">
                        <div style="flex-shrink: 0;">
                            <img src="{{ asset($product->vendor->banner) }}" alt="vendor" style="width: 80px; height: 80px; border-radius: var(--border-radius); object-fit: cover;">
                        </div>
                        <div>
                            <h5 style="font-weight: 600; margin-bottom: 0.5rem;">{{ $product->vendor->user->name }}</h5>
                            <p style="color: var(--gray-600); margin-bottom: 0.5rem;">{{ $product->vendor->shop_name }}</p>
                            <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; font-size: 13px;">
                                <span style="color: var(--gray-600);"><i class="fas fa-map-marker-alt" style="color: var(--primary);"></i> {{ $product->vendor->address }}</span>
                                <span style="color: var(--gray-600);"><i class="fas fa-phone" style="color: var(--primary);"></i> {{ $product->vendor->phone }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Cart Button (Mobile) -->
    <button class="floating-cart add_cart">
        <i class="fas fa-shopping-cart"></i>
        Add to Cart - {{ $settings->currency_icon }}{{ checkDiscount($product) ? number_format($product->offer_price, 2) : number_format($product->price, 2) }}
    </button>

    <!-- Enhanced Image Modal -->
    <div class="modal fade image-modal" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="border: none; padding: 1rem; background: rgba(0,0,0,0.5); position: absolute; top: 0; right: 0; z-index: 1060;">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="modal-counter" id="modalCounter">1 / {{ count($product->productImageGalleries) + 1 }}</div>
                    
                    <div class="modal-image-container">
                        <img id="modalImage" src="" alt="Product Image" class="modal-image" onclick="toggleZoom(this)">
                    </div>
                    
                    <!-- Modal Navigation -->
                    <button class="modal-nav prev" onclick="prevModalImage()">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="modal-nav next" onclick="nextModalImage()">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Message Modal -->
    <div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: var(--border-radius-lg); border: none;">
                <div class="modal-header" style="background: var(--primary); color: white; border: none;">
                    <h5 class="modal-title"><i class="fas fa-comment-dots"></i> Message Seller</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="padding: 1.5rem;">
                    <form class="message_modal compact-form" action="{{ route('user.send-message') }}" method="POST">
                        @csrf
                        <div>
                            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 13px;">Your Message</label>
                            <textarea name="message" class="message-textarea" placeholder="Type your message here..." required></textarea>
                            <input type="hidden" name="receiver_id" value="{{ $product->vendor->user_id }}">
                        </div>
                        <button type="submit" class="add-to-cart-btn w-100">
                            <i class="fas fa-paper-plane"></i>
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Image slider state
            let currentSlide = 0;
            const slides = document.querySelectorAll('.image-slide');
            const totalSlides = slides.length;
            let modalCurrentSlide = 0;
            
            // All images array for modal
            const allImages = [
                '{{ asset($product->thumb_image) }}',
                @foreach($product->productImageGalleries as $image)
                    '{{ asset($image->image) }}',
                @endforeach
            ];

            // Image slider functions
            window.nextSlide = function() {
                currentSlide = (currentSlide + 1) % totalSlides;
                updateSlider();
            };

            window.prevSlide = function() {
                currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
                updateSlider();
            };

            window.goToSlide = function(index) {
                currentSlide = index;
                updateSlider();
            };

            function updateSlider() {
                const track = document.getElementById('sliderTrack');
                const indicators = document.querySelectorAll('.slider-indicator');
                
                track.style.transform = `translateX(-${currentSlide * 100}%)`;
                
                indicators.forEach((indicator, index) => {
                    indicator.classList.toggle('active', index === currentSlide);
                });
            }

            // Thumbnail functionality
            window.changeMainImage = function(src, element) {
                const slideIndex = Array.from(slides).findIndex(slide => 
                    slide.querySelector('img').src.includes(src.split('/').pop())
                );
                if (slideIndex !== -1) {
                    currentSlide = slideIndex;
                    updateSlider();
                }
                document.querySelectorAll('.thumbnail').forEach(thumb => thumb.classList.remove('active'));
                element.classList.add('active');
            };

            // Enhanced image modal
            window.openImageModal = function() {
                modalCurrentSlide = currentSlide;
                updateModalImage();
                const modal = new bootstrap.Modal(document.getElementById('imageModal'));
                modal.show();
            };

            window.nextModalImage = function() {
                modalCurrentSlide = (modalCurrentSlide + 1) % allImages.length;
                updateModalImage();
            };

            window.prevModalImage = function() {
                modalCurrentSlide = (modalCurrentSlide - 1 + allImages.length) % allImages.length;
                updateModalImage();
            };

            function updateModalImage() {
                const modalImage = document.getElementById('modalImage');
                const modalCounter = document.getElementById('modalCounter');
                
                modalImage.src = allImages[modalCurrentSlide];
                modalImage.classList.remove('zoomed');
                modalCounter.textContent = `${modalCurrentSlide + 1} / ${allImages.length}`;
            }

            // Zoom functionality
            window.toggleZoom = function(img) {
                img.classList.toggle('zoomed');
            };

            // Auto-play slider (optional)
            let autoPlayInterval;
            
            function startAutoPlay() {
                autoPlayInterval = setInterval(() => {
                    nextSlide();
                }, 5000);
            }
            
            function stopAutoPlay() {
                clearInterval(autoPlayInterval);
            }
            
            // Start auto-play on load
            startAutoPlay();
            
            // Pause on hover
            const imageSlider = document.getElementById('imageSlider');
            imageSlider.addEventListener('mouseenter', stopAutoPlay);
            imageSlider.addEventListener('mouseleave', startAutoPlay);
            
            // Keyboard navigation for modal
            document.addEventListener('keydown', function(e) {
                const modal = document.getElementById('imageModal');
                if (modal.classList.contains('show')) {
                    if (e.key === 'ArrowLeft') {
                        prevModalImage();
                    } else if (e.key === 'ArrowRight') {
                        nextModalImage();
                    } else if (e.key === 'Escape') {
                        bootstrap.Modal.getInstance(modal).hide();
                    }
                }
            });
            
            // Touch support for mobile
            let startX, startY;
            
            imageSlider.addEventListener('touchstart', function(e) {
                startX = e.touches[0].clientX;
                startY = e.touches[0].clientY;
            });
            
            imageSlider.addEventListener('touchend', function(e) {
                if (!startX || !startY) return;
                
                const endX = e.changedTouches[0].clientX;
                const endY = e.changedTouches[0].clientY;
                const diffX = startX - endX;
                const diffY = startY - endY;
                
                if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 50) {
                    if (diffX > 0) {
                        nextSlide();
                    } else {
                        prevSlide();
                    }
                }
                
                startX = null;
                startY = null;
            });

            // Price option selection
            window.selectPriceOption = function(element, type) {
                document.querySelectorAll('.price-option').forEach(option => {
                    option.classList.remove('selected');
                    option.querySelector('.price-radio').classList.remove('selected');
                });
                element.classList.add('selected');
                element.querySelector('.price-radio').classList.add('selected');
                document.getElementById('purchaseType').value = type;
            };

            // Variant selection
            window.selectVariant = function(element) {
                element.parentElement.querySelectorAll('.variant-option').forEach(option => {
                    option.classList.remove('selected');
                });
                element.classList.add('selected');
            };

            // Tab functionality
            window.showTab = function(tabName) {
                document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));
                document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
                
                document.getElementById(tabName + 'Tab').classList.add('active');
                event.target.classList.add('active');
            };

            // Social sharing
            window.shareProduct = function(platform) {
                const url = encodeURIComponent(window.location.href);
                const title = encodeURIComponent('{{ $product->name }}');
                
                let shareUrl;
                switch(platform) {
                    case 'facebook':
                        shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                        break;
                    case 'twitter':
                        shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`;
                        break;
                    case 'whatsapp':
                        shareUrl = `https://wa.me/?text=${title} ${url}`;
                        break;
                }
                window.open(shareUrl, '_blank', 'width=600,height=400');
            };

            // Buy now functionality
            window.buyNow = function() {
                // Add to cart first, then redirect to checkout
                const form = document.querySelector('.shopping-cart-form');
                const formData = new FormData(form);
                
                fetch('{{ route("cart.add-to-cart") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        window.location.href = '{{ route("user.checkout") }}';
                    }
                });
            };

            // Compare functionality
            window.addToCompare = function(productId) {
                // Implement compare functionality
                console.log('Add to compare:', productId);
            };

            // Smooth animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('fade-in');
                    }
                });
            }, observerOptions);

            // Observe elements for animation
            document.querySelectorAll('.feature-item, .price-option, .variant-group').forEach(el => {
                observer.observe(el);
            });

            // Mobile floating cart visibility
            const floatingCart = document.querySelector('.floating-cart');
            const productDetails = document.querySelector('.product-details');
            
            const toggleFloatingCart = () => {
                if (window.innerWidth <= 992) {
                    const rect = productDetails.getBoundingClientRect();
                    floatingCart.style.display = rect.bottom < window.innerHeight ? 'none' : 'block';
                } else {
                    floatingCart.style.display = 'none';
                }
            };

            window.addEventListener('scroll', toggleFloatingCart);
            window.addEventListener('resize', toggleFloatingCart);
            toggleFloatingCart();
        });
    </script>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // AJAX setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Add to cart functionality
    $('.shopping-cart-form, .floating-cart').on('click submit', function(e) {
        e.preventDefault();
        
        const $button = $(this).hasClass('floating-cart') ? $(this) : $(this).find('.add_cart');
        const originalText = $button.html();
        
        if ($button.hasClass('loading')) return false;
        
        // Get selected variants
        const selectedVariants = [];
        $('.variant-option.selected').each(function() {
            const variantId = $(this).data('variant');
            if (variantId) selectedVariants.push(variantId);
        });
        
        const formData = {
            product_id: '{{ $product->id }}',
            purchase_type: $('#purchaseType').val(),
            variants_items: selectedVariants
        };
        
        $button.addClass('loading').html('<i class="fas fa-spinner fa-spin"></i> Adding...');
        
        $.ajax({
            method: 'POST',
            url: '{{ route("cart.add-to-cart") }}',
            data: formData,
            success: function(response) {
                $button.removeClass('loading').addClass('success-flash');
                $button.html('<i class="fas fa-check"></i> Added!');
                
                if (typeof toastr !== 'undefined') {
                    toastr.success(response.message || 'Item added to cart!');
                }
                
                // Update cart count
                $.get('{{ route("cart.get-count") }}', function(data) {
                    $('.cart_count').text(data);
                });
                
                setTimeout(() => {
                    $button.removeClass('success-flash').html(originalText);
                }, 2000);
            },
            error: function(xhr) {
                $button.removeClass('loading').html(originalText);
                const message = xhr.responseJSON?.message || 'Failed to add item to cart';
                if (typeof toastr !== 'undefined') {
                    toastr.error(message);
                }
            }
        });
    });

    // Wishlist functionality
    $('.add_to_wishlist').on('click', function(e) {
        e.preventDefault();
        const $button = $(this);
        const productId = $button.data('id');
        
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
                
                if (typeof toastr !== 'undefined') {
                    toastr.success(response.message);
                }
            },
            error: function(xhr) {
                if (typeof toastr !== 'undefined') {
                    toastr.error(xhr.responseJSON?.message || 'Error updating wishlist');
                }
            }
        });
    });

    // Message form
    $('.message_modal').on('submit', function(e) {
        e.preventDefault();
        const $form = $(this);
        const $button = $form.find('button[type="submit"]');
        const originalText = $button.html();
        
        $button.html('<i class="fas fa-spinner fa-spin"></i> Sending...').prop('disabled', true);
        
        $.ajax({
            method: 'POST',
            url: $form.attr('action'),
            data: $form.serialize(),
            success: function(response) {
                $form.find('textarea').val('');
                if (typeof toastr !== 'undefined') {
                    toastr.success(response.message || 'Message sent successfully!');
                }
                $('#messageModal').modal('hide');
            },
            error: function(xhr) {
                if (typeof toastr !== 'undefined') {
                    toastr.error(xhr.responseJSON?.message || 'Failed to send message');
                }
            },
            complete: function() {
                $button.html(originalText).prop('disabled', false);
            }
        });
    });

    // Enhanced tab switching
    $('.tab-btn').on('click', function() {
        const $btn = $(this);
        const tabName = $btn.text().toLowerCase().split(' ')[0];
        
        $('.tab-pane').removeClass('active').hide();
        $('.tab-btn').removeClass('active');
        $btn.addClass('active');
        
        const tabMap = {
            'description': 'descriptionTab',
            'specs': 'specificationsTab', 
            'reviews': 'reviewsTab',
            'seller': 'vendorTab'
        };
        
        const targetTab = tabMap[tabName] || 'descriptionTab';
        $('#' + targetTab).addClass('active').fadeIn(300);
    });
});
</script>
@endpush