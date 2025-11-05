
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

                        .rent-now-btn {
                            transition: all 0.3s ease;
                            position: relative;
                            overflow: hidden;
                            background-color: #28a745;
                            color: white;
                            border: none;
                            padding: 8px 16px;
                            border-radius: 4px;
                            cursor: pointer;
                            width: 100%;
                            font-size: 14px;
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

                        .success-animation {
                            animation: successPulse 0.6s ease-in-out;
                        }

                        @keyframes successPulse {
                            0% { transform: scale(1); }
                            50% { transform: scale(1.05); }
                            100% { transform: scale(1); }
                        }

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

                        .wishlist-btn {
                            position: absolute;
                            top: 10px;
                            right: 10px;
                            background: rgba(255, 255, 255, 0.8);
                            border: none;
                            border-radius: 50%;
                            width: 30px;
                            height: 30px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            cursor: pointer;
                            transition: all 0.3s ease;
                        }

                        .wishlist-btn:hover {
                            background: rgba(255, 255, 255, 1);
                            color: #e74c3c;
                        }

                        .badge {
                            position: absolute;
                            top: 10px;
                            left: 10px;
                            background: #28a745;
                            color: white;
                            padding: 5px 10px;
                            border-radius: 12px;
                            font-size: 12px;
                            font-weight: 700;
                        }

                        .product-card {
                            border: 1px solid #e0e0e0;
                            border-radius: 8px;
                            overflow: hidden;
                            cursor: pointer;
                            transition: box-shadow 0.3s ease;
                        }

                        .product-card:hover {
                            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                        }

                        .product-image {
                            position: relative;
                            width: 100%;
                            height: 200px;
                            overflow: hidden;
                        }

                        .product-image img {
                            width: 100%;
                            height: 100%;
                            object-fit: cover;
                        }

                        .product-info {
                            padding: 15px;
                            text-align: left;
                        }

                        .product-name {
                            font-size: 18px;
                            font-weight: 600;
                            color: #333;
                            margin: 0 0 10px;
                            display: -webkit-box;
                            -webkit-line-clamp: 2;
                            -webkit-box-orient: vertical;
                            overflow: hidden;
                        }

                        .product-price {
                            display: flex;
                            align-items: center;
                            gap: 5px;
                            margin-bottom: 10px;
                        }

                        .current-price {
                            font-size: 20px;
                            font-weight: 700;
                            color: #7355b0;
                        }

                        .delivery-info {
                            display: flex;
                            gap: 10px;
                            font-size: 12px;
                            color: #666;
                        }

                        .delivery-icon {
                            margin-right: 5px;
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
                            background-color: #7355b0;
                            color: white;
                            border-color: #7355b0;
                        }

                        .pagination .page-item.active .page-link {
                            background-color: #7355b0;
                            color: white;
                            border-color: #7355b0;
                        }

                        .pagination .page-item.disabled .page-link {
                            color: #6c757d;
                            cursor: not-allowed;
                            border-color: #e0e0e0;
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
                            <div class="tab-pane fade {{ session()->has('product_list_style') && session()->get('product_list_style') == 'grid' ? 'show active' : '' }} {{ !session()->has('product_list_style') ? 'show active' : '' }}" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                                <div class="row">
                                    @foreach ($products as $product)
                                        <div class="col-xl-4 col-sm-6" style="padding: 5px;">
                                            <div class="product-card" data-category="{{ $product->category->slug }}" onclick="window.location.href='{{ route('product-detail', $product->slug) }}'">
                                                <div class="product-image">
                                                    <img src="{{ asset($product->thumb_image) }}" alt="{{ $product->name }}" class="product-img">
                                                    <button class="wishlist-btn" onclick="toggleWishlist(event, this, {{ $product->id }})">
                                                        <i class="far fa-heart"></i>
                                                    </button>
                                                    @if ($product->is_best_seller)
                                                        <div class="badge best-seller">Best Seller</div>
                                                    @endif
                                                    @if (checkDiscount($product))
                                                        <div class="badge discount-badge">{{ calculateDiscountPercent($product->rent_price_1_month, $product->offer_price) }}% OFF</div>
                                                    @endif
                                                </div>
                                                <div class="product-info">
                                                    <h3 class="product-name">{{ limitText($product->name, 52) }}</h3>
                                                    <div class="product-price">
                                                        <span class="current-price">{{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month, 2) }}</span>
                                                        <span style="font-size: 12px; color: #666;">/mo</span>
                                                    </div>
                                                    <div class="delivery-info">
                                                        <div class="delivery-item">
                                                            <i class="fas fa-clock delivery-icon"></i>
                                                            <span>{{ $product->delivery_time ?? '2-4 days' }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <!-- Pagination -->
                                <div class="pagination">
                                    {{ $products->links('') }}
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
                window.toggleWishlist = function (event, button, productId) {
                    event.stopPropagation();
                    fetch('/wishlist/toggle', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ product_id: productId })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.added) {
                            button.querySelector('i').classList.remove('far');
                            button.querySelector('i').classList.add('fas');
                        } else {
                            button.querySelector('i').classList.remove('fas');
                            button.querySelector('i').classList.add('far');
                        }
                    })
                    .catch(error => {
                        alert('Error toggling wishlist: ' + error.message);
                    });
                };
            });
        </script>
    @endsection
@endsection
