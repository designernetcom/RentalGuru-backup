@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || Cart Details
@endsection

@section('content')
<style>
    * {
        box-sizing: border-box;
    }

    body {
        background-color: #f8f9fa;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    /* Header Section */
    .cart-header-section {
        background: white;
        border-bottom: 1px solid #e9ecef;
        padding: 20px 0;
        margin-bottom: 30px;
    }

    .delivery-info {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .delivery-info .delivery-text {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #495057;
        font-size: 14px;
        font-weight: 500;
    }

    .delivery-info .delivery-badge {
        background: #28a745;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    /* Main Cart Container */
    #wsus__cart_view {
        background: #f8f9fa;
        min-height: 70vh;
        padding: 0;
    }

    .cart-main-container {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    /* Cart Header with Payment Plans */
    .cart-header-with-plans {
        background: #e8f6f3;
        padding: 24px;
        border-bottom: 1px solid #d1ecf1;
    }

    .cart-title-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .cart-title {
        font-size: 18px;
        font-weight: 600;
        color: #212529;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .cart-count {
        background: #6c757d;
        color: white;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }

    .rent-toggle {
        background: #17a2b8;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Payment Plans Section */
    .payment-plans {
        margin-top: 20px;
    }

    .payment-plans-title {
        font-size: 14px;
        color: #495057;
        margin-bottom: 12px;
        font-weight: 500;
    }

    .payment-options {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .payment-option {
        background: white;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 12px 16px;
        min-width: 120px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
    }

    .payment-option.selected {
        border-color: #17a2b8;
        background: #17a2b8;
        color: white;
    }

    .payment-option .duration {
        font-weight: 600;
        font-size: 13px;
        margin-bottom: 2px;
    }

    .payment-option .price {
        font-size: 16px;
        font-weight: 700;
    }

    .payment-option .discount-badge {
        position: absolute;
        top: -8px;
        right: -8px;
        background: #ff6b35;
        color: white;
        border-radius: 10px;
        padding: 2px 6px;
        font-size: 10px;
        font-weight: 600;
    }

    /* Product List */
    .cart-products-section {
        padding: 24px;
    }

    .product-item {
        display: flex;
        align-items: center;
        padding: 20px 0;
        border-bottom: 1px solid #f0f0f0;
        gap: 20px;
    }

    .product-item:last-child {
        border-bottom: none;
    }

    .product-image {
        width: 100px;
        height: 100px;
        border-radius: 8px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .product-details {
        flex: 1;
        min-width: 0;
    }

    .product-name {
        font-size: 16px;
        font-weight: 600;
        color: #212529;
        margin-bottom: 8px;
        line-height: 1.4;
    }

    .product-variants {
        margin-bottom: 8px;
    }

    .variant-badge {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        color: #6c757d;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 11px;
        margin-right: 6px;
        display: inline-block;
        margin-bottom: 4px;
    }

    .product-price {
        font-size: 14px;
        color: #6c757d;
    }

    .original-price {
        text-decoration: line-through;
        margin-right: 8px;
    }

    .discounted-price {
        color: #17a2b8;
        font-weight: 600;
    }

    .discount-percent {
        color: #28a745;
        font-size: 12px;
        font-weight: 600;
    }

    /* Duration Selector */
    .duration-selector {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 12px;
    }

    .duration-dropdown {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 13px;
        color: #495057;
        cursor: pointer;
        min-width: 140px;
    }

    .duration-dropdown:focus {
        outline: none;
        border-color: #17a2b8;
        box-shadow: 0 0 0 2px rgba(23, 162, 184, 0.1);
    }

    /* Quantity Controls */
    .quantity-controls {
        display: flex;
        align-items: center;
        border: 1px solid #e9ecef;
        border-radius: 6px;
        overflow: hidden;
        width: fit-content;
    }

    .qty-btn {
        background: #f8f9fa;
        border: none;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: #6c757d;
        font-size: 14px;
        font-weight: 600;
        transition: background 0.2s ease;
    }

    .qty-btn:hover {
        background: #e9ecef;
    }

    .qty-input {
        border: none;
        width: 40px;
        height: 32px;
        text-align: center;
        font-weight: 600;
        background: white;
        color: #495057;
    }

    /* Remove Button */
    .remove-btn {
        background: none;
        border: none;
        color: #dc3545;
        font-size: 16px;
        cursor: pointer;
        padding: 8px;
        border-radius: 4px;
        transition: background 0.2s ease;
    }

    .remove-btn:hover {
        background: #f8f9fa;
    }

    /* Right Sidebar */
    .cart-summary {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        padding: 24px;
        position: sticky;
        top: 20px;
        height: fit-content;
    }

    .summary-section {
        margin-bottom: 24px;
    }

    .summary-title {
        font-size: 16px;
        font-weight: 600;
        color: #212529;
        margin-bottom: 16px;
    }

    .rental-amount {
        background: #17a2b8;
        color: white;
        padding: 16px 20px;
        border-radius: 8px;
        text-align: center;
        margin-bottom: 16px;
    }

    .rental-amount .amount {
        font-size: 24px;
        font-weight: 700;
    }

    .rental-amount .period {
        font-size: 12px;
        opacity: 0.9;
        margin-top: 4px;
    }

    .proceed-btn {
        background: #17a2b8;
        color: white;
        border: none;
        width: 100%;
        padding: 16px;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
    }

    .proceed-btn:hover {
        background: #138b9f;
        color: white;
        text-decoration: none;
    }

    /* Coupon Section */
    .coupon-section {
        background: #fff8e1;
        border: 1px dashed #ffc107;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 16px;
    }

    .coupon-title {
        font-size: 14px;
        font-weight: 600;
        color: #856404;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .coupon-form {
        display: flex;
        gap: 8px;
    }

    .coupon-input {
        flex: 1;
        border: 1px solid #e9ecef;
        border-radius: 4px;
        padding: 8px 12px;
        font-size: 14px;
    }

    .coupon-btn {
        background: #17a2b8;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
    }

    /* Cost Breakdown */
    .cost-breakdown {
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 16px;
    }

    .cost-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        font-size: 14px;
    }

    .cost-item:not(:last-child) {
        border-bottom: 1px solid #f0f0f0;
    }

    .cost-item.total {
        font-weight: 700;
        font-size: 16px;
        color: #212529;
        padding-top: 12px;
        border-top: 2px solid #e9ecef;
        margin-top: 8px;
    }

    .cost-value {
        font-weight: 600;
    }

    .cost-value.savings {
        color: #28a745;
    }

    .cost-value.free {
        color: #28a745;
    }

    /* Empty Cart */
    .empty-cart {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }

    .empty-cart i {
        font-size: 64px;
        margin-bottom: 16px;
        color: #dee2e6;
    }

    .empty-cart h3 {
        font-size: 20px;
        margin-bottom: 8px;
        color: #495057;
    }

    .empty-cart p {
        margin-bottom: 24px;
    }

    .empty-cart .btn {
        background: #17a2b8;
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    /* Services Section */
    .value-added-services {
        background: #e8f6f3;
        border-radius: 8px;
        padding: 16px;
        margin-top: 20px;
    }

    .services-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }

    .service-name {
        font-weight: 600;
        color: #495057;
    }

    .service-price {
        font-weight: 700;
        color: #17a2b8;
    }

    .service-description {
        font-size: 13px;
        color: #6c757d;
        margin-bottom: 12px;
    }

    .edit-service {
        background: none;
        border: 1px solid #17a2b8;
        color: #17a2b8;
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 12px;
        cursor: pointer;
        text-transform: uppercase;
        font-weight: 500;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .payment-options {
            overflow-x: auto;
            flex-wrap: nowrap;
            padding-bottom: 8px;
        }

        .product-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .product-image {
            width: 80px;
            height: 80px;
        }

        .cart-main-container,
        .cart-summary {
            border-radius: 8px;
            margin: 0 -15px;
        }

        .delivery-info {
            flex-direction: column;
            gap: 12px;
            text-align: center;
        }
    }

    /* Loading States */
    .loading {
        position: relative;
        opacity: 0.7;
        pointer-events: none;
    }

    .loading::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 16px;
        height: 16px;
        margin: -8px 0 0 -8px;
        border: 2px solid #f3f3f3;
        border-top: 2px solid #17a2b8;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        z-index: 999;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Toast Notifications */
    .toast {
        position: fixed;
        top: 20px;
        right: 20px;
        background: white;
        border-left: 4px solid #28a745;
        border-radius: 4px;
        padding: 16px 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        z-index: 9999;
        transform: translateX(100%);
        transition: transform 0.3s ease;
        max-width: 350px;
    }

    .toast.show {
        transform: translateX(0);
    }

    .toast.error {
        border-left-color: #dc3545;
    }

    .clear_cart {
        background: #dc3545 !important;
        color: white !important;
        border: none !important;
        padding: 6px 12px !important;
        border-radius: 4px !important;
        font-size: 12px !important;
        text-decoration: none !important;
        font-weight: 500 !important;
        text-transform: uppercase !important;
    }
</style>

<!-- Delivery Info Header -->
<div class="cart-header-section">
    <div class="container">
        <div class="delivery-info">
            <div class="delivery-text">
                <i class="fas fa-truck"></i>
                <span>Delivery by 1 Sep to {{auth()->user()->address ?? '560114'}}</span>
            </div>
            <div class="delivery-badge">FREE</div>
        </div>
    </div>
</div>

<!-- Main Cart Section -->
<section id="wsus__cart_view">
    <div class="container">
        <div class="row">
            <div class="col-xl-8 col-lg-7">
                <div class="cart-main-container">
                    <!-- Cart Header with Payment Plans -->
                    <div class="cart-header-with-plans">
                        <div class="cart-title-row">
                            <div class="cart-title">
                                Rent Cart
                                @if(count($cartItems) > 0)
                                    <span class="cart-count">{{array_sum(array_column($cartItems->toArray(), 'qty'))}} items</span>
                                @endif
                            </div>
                            <div style="display: flex; gap: 12px; align-items: center;">
                                <button class="rent-toggle">
                                    <i class="fas fa-calendar-alt"></i>
                                    Rent
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                @if(count($cartItems) > 0)
                                    <a href="#" class="clear_cart">
                                        Clear Cart
                                    </a>
                                @endif
                            </div>
                        </div>

                        <!-- Payment Plans -->
                        <div class="payment-plans">
                            <div class="payment-plans-title">
                                Choose a payment plan
                                <small style="color: #6c757d; font-weight: 400;">- Switch and compare payment plans for all products in one go</small>
                            </div>
                            <div class="payment-options">
                                <div class="payment-option" data-duration="1">
                                    <div class="duration">Pay Monthly</div>
                                    <div class="price">₹1921/mo</div>
                                </div>
                                <div class="payment-option" data-duration="6">
                                    <div class="duration">Upfront 6 Months</div>
                                    <div class="price">₹1719/mo</div>
                                    <div class="discount-badge">-27%</div>
                                </div>
                                <div class="payment-option selected" data-duration="12">
                                    <div class="duration">Upfront 12 Months</div>
                                    <div class="price">₹1537/mo</div>
                                    <div class="discount-badge">-42%</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Products List -->
                    <div class="cart-products-section">
                        @forelse ($cartItems as $item)
                            <div class="product-item">
                                <img src="{{asset($item->options->image)}}" alt="product" class="product-image">
                                
                                <div class="product-details">
                                    <div class="product-name">{!! $item->name !!}</div>
                                    
                                    @if($item->options->variants && count($item->options->variants) > 0)
                                        <div class="product-variants">
                                            @foreach ($item->options->variants as $key => $variant)
                                                <span class="variant-badge">{{$key}}: {{$variant['name']}}</span>
                                            @endforeach
                                        </div>
                                    @endif

                                    <div class="product-price">
                                        @if($item->options->is_rental)
                                            <span class="discounted-price">{{$settings->currency_icon}}{{number_format($item->price, 0)}}/mo</span>
                                            <span class="discount-percent">-{{$item->options->discount ?? 25}}%</span>
                                        @else
                                            <span class="discounted-price">{{$settings->currency_icon}}{{number_format($item->price, 2)}}</span>
                                        @endif
                                    </div>

                                    <!-- Duration/Quantity Controls -->
                                    <div class="duration-selector">
                                        @if($item->options->is_rental)
                                            <select class="duration-dropdown rental-duration-select" 
                                                    data-rowid="{{$item->rowId}}" 
                                                    data-product-id="{{$item->options->product_id}}"
                                                    data-base-price="{{$item->options->base_monthly_price ?? ($item->price / ($item->options->rental_duration ?? 1))}}">
                                                <option value="1" {{ ($item->options->rental_duration ?? 1) == 1 ? 'selected' : '' }}>
                                                    1 Month - {{$settings->currency_icon}}{{ number_format($item->options->base_monthly_price ?? ($item->price / ($item->options->rental_duration ?? 1)), 0) }}
                                                </option>
                                                <option value="6" {{ ($item->options->rental_duration ?? 1) == 6 ? 'selected' : '' }}>
                                                    6 Months - {{$settings->currency_icon}}{{ number_format(($item->options->base_monthly_price ?? ($item->price / ($item->options->rental_duration ?? 1))) * 6 * 0.90, 0) }}
                                                </option>
                                                <option value="12" {{ ($item->options->rental_duration ?? 1) == 12 ? 'selected' : '' }}>
                                                    12 Months - {{$settings->currency_icon}}{{ number_format(($item->options->base_monthly_price ?? ($item->price / ($item->options->rental_duration ?? 1))) * 12 * 0.80, 0) }}
                                                </option>
                                            </select>
                                        @else
                                            <div class="quantity-controls">
                                                <button class="qty-btn product-decrement">−</button>
                                                <input class="qty-input product-qty" data-rowid="{{$item->rowId}}" type="text" min="1" max="100" value="{{$item->qty}}" readonly />
                                                <button class="qty-btn product-increment">+</button>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <button class="remove-btn" onclick="window.location.href='{{route('cart.remove-product', $item->rowId)}}'">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        @empty
                            <div class="empty-cart">
                                <i class="fas fa-shopping-cart"></i>
                                <h3>Your cart is empty</h3>
                                <p>Looks like you haven't added anything to your cart yet.</p>
                                <a href="{{route('home')}}" class="btn">
                                    <i class="fas fa-shopping-bag"></i> Start Shopping
                                </a>
                            </div>
                        @endforelse

                        @if(count($cartItems) > 0)
                            <!-- Value Added Services -->
                            <div class="value-added-services">
                                <div class="services-header">
                                    <i class="fas fa-shield-alt" style="color: #17a2b8;"></i>
                                    <span class="service-name">{{$settings->site_name}} Care</span>
                                    <span class="service-price">₹242/mo</span>
                                </div>
                                <div class="service-description">
                                    Add warranty and security to these product with value added services.
                                </div>
                                <button class="edit-service">EDIT</button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-5">
                <div class="cart-summary">
                    <!-- Rental Amount Display -->
                    @if(count($cartItems) > 0)
                        <div class="rental-amount">
                            <div class="amount" id="display_total">{{$settings->currency_icon}}{{number_format(getMainCartTotal(), 0)}}</div>
                            <div class="period">
                                @php
                                    $hasRental = $cartItems->contains(function($item) {
                                        return $item->options->is_rental;
                                    });
                                @endphp
                                @if($hasRental)
                                    <span id="duration_display">12 Months</span> 
                                    <i class="fas fa-chevron-down" style="margin-left: 8px;"></i>
                                @else
                                    Total Amount
                                @endif
                            </div>
                        </div>

                        <a href="{{route('user.checkout')}}" class="proceed-btn">
                            @auth
                                PROCEED TO CHECKOUT
                            @else
                                LOGIN TO PROCEED
                            @endauth
                            <i class="fas fa-arrow-right"></i>
                        </a>

                        <!-- Coupon Section -->
                        <div class="coupon-section">
                            <div class="coupon-title">
                                <i class="fas fa-tags"></i>
                                Rental Offers & Discounts
                                <a href="#" style="color: #17a2b8; text-decoration: none; margin-left: auto; font-size: 12px;">Have a Coupon code?</a>
                            </div>
                            
                            <form id="coupon_form" class="coupon-form">
                                <input type="text" class="coupon-input" placeholder="Enter coupon code" name="coupon_code" value="{{session()->has('coupon') ? session()->get('coupon')['coupon_code'] : ''}}">
                                <button type="submit" class="coupon-btn">Apply</button>
                            </form>

                            <!-- Coupon Offers -->
                            <div style="display: flex; gap: 8px; margin-top: 12px;">
                                <div style="background: #fff; border: 1px solid #ffc107; border-radius: 4px; padding: 8px 12px; font-size: 12px; text-align: center; flex: 1;">
                                    <div style="font-weight: 600; color: #856404;">Get 22% off upto ₹1050</div>
                                    <div style="color: #6c757d; font-size: 11px; margin-top: 2px;">MAXSAVING</div>
                                    <button style="background: none; border: none; color: #17a2b8; font-size: 10px; text-decoration: underline; margin-top: 4px;">Apply</button>
                                </div>
                                <div style="background: #fff; border: 1px solid #ffc107; border-radius: 4px; padding: 8px 12px; font-size: 12px; text-align: center; flex: 1;">
                                    <div style="font-weight: 600; color: #856404;">Get 20% off</div>
                                    <div style="color: #6c757d; font-size: 11px; margin-top: 2px;">FURMAX</div>
                                    <button style="background: none; border: none; color: #17a2b8; font-size: 10px; text-decoration: underline; margin-top: 4px;">Apply</button>
                                </div>
                            </div>
                        </div>

                        <!-- Cost Breakdown -->
                        <div class="summary-section">
                            <div class="summary-title" style="display: flex; justify-content: space-between; align-items: center;">
                                Rent Cost Breakup
                                <a href="#" style="color: #17a2b8; text-decoration: none; font-size: 14px; font-weight: 400;">View Breakup</a>
                            </div>
                            
                            <div class="cost-breakdown">
                                <div class="cost-item">
                                    <span>Total Cost</span>
                                    <span class="cost-value">{{$settings->currency_icon}}{{number_format(getCartTotal(), 2)}}</span>
                                </div>
                                <div class="cost-item">
                                    <span>Deposit</span>
                                    <span class="cost-value free">₹0.00</span>
                                </div>
                                <div class="cost-item">
                                    <span>Delivery Fee</span>
                                    <span class="cost-value free">₹0.00</span>
                                </div>
                                <div class="cost-item">
                                    <span>GST</span>
                                    <span class="cost-value">{{$settings->currency_icon}}{{number_format(getCartTotal() * 0.18, 2)}}</span>
                                </div>
                                @if(session()->has('coupon'))
                                    <div class="cost-item">
                                        <span>Coupon Discount ({{session()->get('coupon')['coupon_code']}})</span>
                                        <span class="cost-value savings">-{{$settings->currency_icon}}{{number_format(session()->get('coupon')['discount'], 2)}}</span>
                                    </div>
                                @endif
                                <div class="cost-item total">
                                    <span>Total Payable Amount</span>
                                    <span class="cost-value">{{$settings->currency_icon}}{{number_format(getMainCartTotal(), 2)}}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information -->
                        <div class="summary-section">
                            <div class="summary-title">Rental Information</div>
                            <div style="font-size: 13px; color: #6c757d; line-height: 1.6;">
                                <p>✓ Free delivery and setup</p>
                                <p>✓ Flexible rental tenure</p>
                                <p>✓ Easy returns and cancellations</p>
                                <p>✓ {{$settings->site_name}} Care included</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Toast Notification Container -->
<div id="toast-container"></div>

@endsection

@section('scripts')
<script>
    // Payment Plan Selection
    document.querySelectorAll('.payment-option').forEach(option => {
        option.addEventListener('click', function() {
            document.querySelectorAll('.payment-option').forEach(opt => opt.classList.remove('selected'));
            this.classList.add('selected');
            
            const duration = this.dataset.duration;
            // Update rental duration for all items
            document.querySelectorAll('.rental-duration-select').forEach(select => {
                if (select.value !== duration) {
                    select.value = duration;
                    const rowId = select.dataset.rowid;
                    updateCartRental(rowId, duration);
                }
            });
            
            // Update duration display
            const durationDisplay = document.getElementById('duration_display');
            if (durationDisplay) {
                durationDisplay.textContent = duration == 1 ? '1 Month' : duration + ' Months';
            }
        });
    });

    // Quantity Controls
    document.querySelectorAll('.product-increment').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.product-qty');
            let qty = parseInt(input.value);
            if (qty < 100) {
                input.value = qty + 1;
                updateCart(input.dataset.rowid, qty + 1);
            }
        });
    });

    document.querySelectorAll('.product-decrement').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.product-qty');
            let qty = parseInt(input.value);
            if (qty > 1) {
                input.value = qty - 1;
                updateCart(input.dataset.rowid, qty - 1);
            }
        });
    });

    // Rental Duration Change
    document.querySelectorAll('.rental-duration-select').forEach(select => {
        select.addEventListener('change', function() {
            const rowId = this.dataset.rowid;
            const duration = this.value;
            
            updateCartRental(rowId, duration);
        });
    });

    // Coupon Form Submission
    document.getElementById('coupon_form').addEventListener('submit', function(e) {
        e.preventDefault();
        const couponCode = this.querySelector('.coupon-input').value;
        
        fetch('{{route("apply-coupon")}}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{csrf_token()}}'
            },
            body: JSON.stringify({ coupon_code: couponCode })
        })
        .then(response => response.json())
        .then(data => {
            showToast(data.message, data.status);
            if (data.status === 'success') {
                location.reload();
            }
        })
        .catch(error => {
            showToast('Error applying coupon', 'error');
        });
    });

    // Clear Cart
    document.querySelectorAll('.clear_cart').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to clear your cart?')) {
                fetch('{{route("clear.cart")}}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{csrf_token()}}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    showToast(data.message, data.status);
                    if (data.status === 'success') {
                        location.reload();
                    }
                });
            }
        });
    });

    // Update Cart Function
    function updateCart(rowId, qty) {
        fetch('{{route("cart.update-quantity")}}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{csrf_token()}}'
            },
            body: JSON.stringify({ rowId, qty })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                location.reload();
            } else {
                showToast(data.message, 'error');
            }
        });
    }

    // Update Cart Rental Function
    function updateCartRental(rowId, duration) {
        fetch('{{route("cart.update-rental-duration")}}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{csrf_token()}}'
            },
            body: JSON.stringify({ rowId, duration })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Update the display total without full page reload
                updateDisplayTotal();
                showToast(data.message, 'success');
            } else {
                showToast(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Error updating rental duration', 'error');
        });
    }

    // Toast Notification Function
    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.textContent = message;
        
        document.getElementById('toast-container').appendChild(toast);
        
        setTimeout(() => {
            toast.classList.add('show');
        }, 100);

        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => {
                toast.remove();
            }, 300);
        }, 3000);
    }

    // Update Display Total Function
    function updateDisplayTotal() {
        fetch('{{route("cart.sidebar-product-total")}}', {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': '{{csrf_token()}}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const displayTotal = document.getElementById('display_total');
                if (displayTotal) {
                    displayTotal.textContent = '{{$settings->currency_icon}}' + parseFloat(data.total).toLocaleString();
                }
                // Also update cost breakdown if exists
                const costBreakdownTotal = document.querySelector('.cost-item.total .cost-value');
                if (costBreakdownTotal) {
                    costBreakdownTotal.textContent = '{{$settings->currency_icon}}' + parseFloat(data.total).toLocaleString();
                }
            }
        })
        .catch(error => {
            console.error('Error updating total:', error);
            // Fallback to reload if AJAX fails
            location.reload();
        });
    }
</script>
@endsection