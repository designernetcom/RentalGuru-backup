@extends('frontend.layouts.master')
@section('title')
{{$settings->site_name}} || Cart Details
@endsection
@section('content')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background: #f8fafc;
        color: #1a202c;
        line-height: 1.6;
    }
    /* Modern Header */
    .cart-header {
        background: white;
        border-bottom: 1px solid #e2e8f0;
        padding: 1.5rem 0;
        position: sticky;
        top: 0;
        z-index: 100;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .cart-header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1rem;
    }
    .cart-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #2d3748;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .delivery-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #4a5568;
        font-size: 0.875rem;
    }
    .delivery-info .free-delivery {
        color: #38a169;
        font-weight: 600;
    }
    /* Main Cart Container */
    .cart-container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 1rem;
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 2rem;
    }
    /* Cart Items Section */
    .cart-items-section {
        background: white;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .section-header {
        padding: 1.5rem 2rem;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8fafc;
    }
    .section-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #2d3748;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .item-count {
        color: #4a5568;
        font-size: 0.875rem;
        background: rgba(0, 180, 216, 0.1);
        padding: 0.25rem 0.5rem;
        border-radius: 12px;
        margin-left: 0.5rem;
    }
    .clear-cart-btn {
        background: rgba(239, 68, 68, 0.1);
        color: #dc2626;
        border: 1px solid rgba(239, 68, 68, 0.2);
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-size: 0.875rem;
        text-decoration: none;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .clear-cart-btn:hover {
        background: rgba(239, 68, 68, 0.2);
        color: #dc2626;
    }
    /* Payment Plans */
    .payment-plans {
        padding: 1.5rem 2rem;
        border-bottom: 1px solid #e2e8f0;
        display: none; /* Hidden by default, show only for rental items */
    }
    .payment-plans.has-rentals {
        display: block;
    }
    .payment-plans-title {
        font-size: 1rem;
        font-weight: 500;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }
    .payment-plans-subtitle {
        font-size: 0.875rem;
        color: #4a5568;
        margin-bottom: 1rem;
    }
    .payment-options {
        display: flex;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .payment-option {
        flex: 1;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        padding: 1rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }
    .payment-option.selected {
        border-color: #00b4d8;
        background: rgba(0, 180, 216, 0.05);
    }
    .payment-option .discount {
        position: absolute;
        top: -8px;
        right: -8px;
        background: #ff6b35;
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .payment-option .duration {
        font-size: 0.875rem;
        color: #4a5568;
        margin-bottom: 0.25rem;
    }
    .payment-option .price {
        font-size: 1.125rem;
        font-weight: 700;
        color: #2d3748;
    }
    /* Product Items */
    .product-items {
        padding: 0;
    }
    .product-item {
        padding: 1.5rem 2rem;
        border-bottom: 1px solid #f1f5f9;
        display: grid;
        grid-template-columns: 100px 1fr auto auto auto;
        gap: 1.5rem;
        align-items: center;
        transition: background 0.2s ease;
    }
    .product-item:hover {
        background: #f8fafc;
    }
    .product-item:last-child {
        border-bottom: none;
    }
    .product-image {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
    .product-details h4 {
        font-size: 1rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.5rem;
        line-height: 1.4;
    }
    .product-variants {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
    }
    .product-variant {
        background: #f1f5f9;
        color: #4a5568;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.75rem;
    }
    .product-type {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    .product-type.rental {
        background: #e6fffa;
        color: #00b4d8;
    }
    .product-type.purchase {
        background: #fff5f5;
        color: #e53e3e;
    }
    .product-price {
        text-align: right;
    }
    .current-price {
        font-size: 1.125rem;
        font-weight: 700;
        color: #2d3748;
    }
    .quantity-controls {
        display: flex;
        align-items: center;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        overflow: hidden;
    }
    .quantity-btn {
        background: #f8fafc !important;
        border: none !important;
        width: 32px !important;
        height: 32px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        cursor: pointer !important;
        color: #4a5568 !important;
        transition: background 0.2s !important;
        font-size: 14px !important;
        font-weight: 600 !important;
    }
    .quantity-btn:hover {
        background: #e2e8f0 !important;
    }
    .quantity-input {
        border: none !important;
        width: 40px !important;
        height: 32px !important;
        text-align: center !important;
        font-weight: 600 !important;
        background: white !important;
        color: #2d3748 !important;
    }
    .remove-item {
        color: #e53e3e;
        text-decoration: none;
        padding: 0.5rem;
        border-radius: 4px;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .remove-item:hover {
        background: #fed7d7;
        color: #e53e3e;
    }
    /* Sidebar */
    .cart-sidebar {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        height: fit-content;
        position: sticky;
        top: 6rem;
    }
    /* Price Summary */
    .price-summary {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .summary-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .summary-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #2d3748;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .summary-amount {
        font-size: 1.25rem;
        font-weight: 700;
        color: #2d3748;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .summary-row:last-child {
        border-bottom: none;
        font-weight: 600;
        font-size: 1.125rem;
        padding-top: 1rem;
        border-top: 2px dashed #e2e8f0;
    }
    .summary-label {
        color: #4a5568;
    }
    .summary-value {
        font-weight: 500;
        color: #2d3748;
    }
    .free-text {
        color: #38a169;
        font-weight: 600;
    }
    .gst-text {
        color: #e53e3e;
        font-weight: 600;
    }
    .gst-row {
        background: rgba(229, 62, 62, 0.05);
        border-radius: 4px;
        margin: 2px 0;
        padding: 0.75rem 0;
    }
    /* Coupon Section */
    .coupon-section {
        background: #f8fafc;
        border: 1px dashed #d1d5db;
        border-radius: 8px;
        padding: 1rem;
        margin: 1rem 0;
    }
    .coupon-input-group {
        display: flex;
        gap: 0.5rem;
    }
    .coupon-input {
        flex: 1;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 0.875rem;
        background: white;
    }
    .coupon-btn {
        background: #00b4d8 !important;
        color: white !important;
        border: none !important;
        padding: 0.75rem 1.5rem !important;
        border-radius: 6px !important;
        font-weight: 500 !important;
        cursor: pointer !important;
        transition: background 0.2s !important;
        text-decoration: none !important;
    }
    .coupon-btn:hover {
        background: #0096c7 !important;
        color: white !important;
    }
    /* Action Buttons */
    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .btn-primary {
        background: #00b4d8 !important;
        color: white !important;
        border: none !important;
        padding: 1rem 2rem !important;
        border-radius: 8px !important;
        font-size: 1rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        transition: all 0.3s ease !important;
        text-decoration: none !important;
        text-align: center !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 0.5rem !important;
        width: 100% !important;
    }
    .btn-primary:hover {
        background: #0096c7 !important;
        color: white !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 180, 216, 0.3);
    }
    .btn-secondary {
        background: white !important;
        color: #4a5568 !important;
        border: 1px solid #e2e8f0 !important;
        padding: 0.875rem 2rem !important;
        border-radius: 8px !important;
        font-size: 0.875rem !important;
        font-weight: 500 !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        text-decoration: none !important;
        text-align: center !important;
        display: inline-block !important;
        width: 100% !important;
    }
    .btn-secondary:hover {
        background: #f8fafc !important;
        border-color: #cbd5e0 !important;
        color: #4a5568 !important;
    }
    /* Empty Cart */
    .empty-cart {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .empty-cart i {
        font-size: 4rem;
        color: #e2e8f0;
        margin-bottom: 1rem;
    }
    .empty-cart h3 {
        font-size: 1.5rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }
    .empty-cart p {
        color: #4a5568;
        margin-bottom: 2rem;
    }
    /* Loading States */
    .loading {
        opacity: 0.7;
        pointer-events: none;
        position: relative;
    }
    .loading::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 20px;
        height: 20px;
        margin: -10px 0 0 -10px;
        border: 2px solid #f3f3f3;
        border-top: 2px solid #00b4d8;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        z-index: 10;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    /* Responsive Design */
    @media (max-width: 1024px) {
        .cart-container {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        .cart-sidebar {
            position: static;
        }
    }
    @media (max-width: 768px) {
        .cart-container {
            margin: 1rem auto;
            padding: 0 0.5rem;
        }
        .cart-header-content {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }
        .product-item {
            grid-template-columns: 80px 1fr;
            gap: 1rem;
            padding: 1rem;
        }
        .product-price,
        .quantity-controls,
        .remove-item {
            grid-column: 1 / -1;
            justify-self: start;
            margin-top: 0.5rem;
        }
        .quantity-controls {
            justify-self: center;
        }
        .remove-item {
            justify-self: end;
            margin-top: -2.5rem;
        }
        .section-header {
            padding: 1rem;
        }
        .price-summary {
            padding: 1rem;
        }
        .payment-options {
            flex-direction: column;
            gap: 0.5rem;
        }
    }
</style>
<!-- Cart Header -->
<div class="cart-header">
    <div class="cart-header-content">
        <h1 class="cart-title">
            <i class="fas fa-shopping-cart"></i>
            Cart
        </h1>
        <div class="delivery-info">
            <i class="fas fa-truck"></i>
            <span>Delivery Estimate</span>
            <span class="free-delivery">FREE Delivery</span>
        </div>
    </div>
</div>
<!-- Main Container -->
<div class="cart-container">
    <!-- Left Side - Cart Items -->
    <div class="cart-items-section">
        <!-- Section Header -->
        <div class="section-header">
            <div>
                <div class="section-title">
                    <i class="fas fa-box-open"></i>
                    My Cart
                    @if(count($cartItems) > 0)
                        <span class="item-count">{{array_sum(array_column($cartItems->toArray(), 'qty'))}} items</span>
                    @endif
                </div>
            </div>
            @if(count($cartItems) > 0)
                <a href="#" class="clear-cart-btn clear_cart">
                    <i class="fas fa-trash"></i>
                    Clear Cart
                </a>
            @endif
        </div>
        <!-- Payment Plans (shown only if rental items exist) -->
        @php
            $hasRental = $cartItems->contains(function($item) {
                return $item->options->is_rental ?? false;
            });
        @endphp
       
        @if($hasRental)
        <div class="payment-plans has-rentals">
            <h3 class="payment-plans-title">Choose a payment plan</h3>
            <p class="payment-plans-subtitle">Switch and compare payment plans for all rental products in one go.</p>
           
            <div class="payment-options">
                <div class="payment-option">
                    <div class="discount">-20%</div>
                    <div class="duration">Pay Monthly</div>
                    <div class="price">Monthly Plan</div>
                </div>
                <div class="payment-option">
                    <div class="discount">-33%</div>
                    <div class="duration">Upfront 6 Months</div>
                    <div class="price">6 Month Plan</div>
                </div>
                <div class="payment-option selected">
                    <div class="discount">-40%</div>
                    <div class="duration">Upfront 12 Months</div>
                    <div class="price">12 Month Plan</div>
                </div>
            </div>
        </div>
        @endif
        <!-- Product Items -->
        <div class="product-items">
            @forelse ($cartItems as $item)
            <div class="product-item">
                <img src="{{asset($item->options->image)}}" alt="{{$item->name}}" class="product-image">
               
                <div class="product-details">
                    <h4>{!! $item->name !!}</h4>
                    @if(isset($item->options->variants) && count($item->options->variants) > 0)
                    <div class="product-variants">
                        @foreach ($item->options->variants as $key => $variant)
                            <span class="product-variant">{{$key}}: {{$variant['name']}} (+{{$settings->currency_icon}}{{number_format($variant['price'], 2)}})</span>
                        @endforeach
                    </div>
                    @endif
                    <div class="product-type {{ isset($item->options->is_rental) && $item->options->is_rental ? 'rental' : 'purchase' }}">
                        @if(isset($item->options->is_rental) && $item->options->is_rental)
                            <i class="fas fa-calendar-alt"></i>
                            Rental: {{ucfirst(str_replace('_', ' ', $item->options->rental_period ?? 'monthly'))}}
                        @else
                            <i class="fas fa-shopping-bag"></i>
                            Purchase
                        @endif
                    </div>
                </div>
                <div class="product-price">
                    <div class="current-price" id="{{$item->rowId}}">
                        {{$settings->currency_icon}}{{number_format(($item->price + ($item->options->variants_total ?? 0)) * $item->qty, 2)}}
                    </div>
                </div>
                <div class="quantity-controls">
                    <button class="quantity-btn product-decrement">−</button>
                    <input type="text" class="quantity-input product-qty" data-rowid="{{$item->rowId}}" value="{{$item->qty}}" readonly>
                    <button class="quantity-btn product-increment">+</button>
                </div>
                <a href="{{route('cart.remove-product', $item->rowId)}}" class="remove-item">
                    <i class="fas fa-times"></i>
                </a>
            </div>
            @empty
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h3>Your cart is empty</h3>
                <p>Looks like you haven't added anything to your cart yet. Start shopping to fill it up!</p>
                <a href="{{route('home')}}" class="btn-primary">
                    <i class="fas fa-store"></i>
                    Shop Now
                </a>
            </div>
            @endforelse
        </div>
    </div>
    <!-- Right Side - Sidebar -->
    @if(count($cartItems) > 0)
    <div class="cart-sidebar">
        <!-- Price Summary -->
        <div class="price-summary">
            <div class="summary-header">
                <div class="summary-title">
                    <i class="fas fa-calculator"></i>
                    Price Details
                </div>
                <div class="summary-amount">
                    @php 
                        $subtotal = $cartItems->sum(function($item) { return ($item->price + ($item->options->variants_total ?? 0)) * $item->qty; });
                        $gst = $subtotal * 0.18;
                        $total = $subtotal + $gst;
                    @endphp
                    {{$settings->currency_icon}}{{number_format($total, 2)}}
                </div>
            </div>
            <div class="summary-row">
                <span class="summary-label">Subtotal</span>
                <span class="summary-value subtotal-amount">{{$settings->currency_icon}}{{number_format($subtotal, 2)}}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Delivery Charges</span>
                <span class="summary-value free-text">Free</span>
            </div>
            <div class="summary-row gst-row">
                <span class="summary-label">GST (18%)</span>
                <span class="summary-value gst-text gst-amount">{{$settings->currency_icon}}{{number_format($gst, 2)}}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Total</span>
                <span class="summary-value total-amount">{{$settings->currency_icon}}{{number_format($total, 2)}}</span>
            </div>
        </div>
        <!-- Coupon Section -->
        <div class="coupon-section">
            <h3 class="payment-plans-title">Apply Coupon</h3>
            <div class="coupon-input-group">
                <input type="text" class="coupon-input" placeholder="Enter coupon code">
                <button class="coupon-btn">Apply</button>
            </div>
        </div>
        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="{{route('user.checkout')}}" class="btn-primary">
                <i class="fas fa-credit-card"></i>
                Proceed to Checkout
            </a>
            <a href="{{route('home')}}" class="btn-secondary">
                Continue Shopping
            </a>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Increment quantity
        $(document).on('click', '.product-increment', function(e) {
            e.preventDefault();
            let input = $(this).siblings('.product-qty');
            let currentVal = parseInt(input.val());
            let rowId = input.data('rowid');
            let newVal = currentVal + 1;
            
            // Update quantity via AJAX
            updateQuantity(rowId, newVal, input);
        });

        // Decrement quantity
        $(document).on('click', '.product-decrement', function(e) {
            e.preventDefault();
            let input = $(this).siblings('.product-qty');
            let currentVal = parseInt(input.val());
            let rowId = input.data('rowid');
            
            if (currentVal > 1) {
                let newVal = currentVal - 1;
                // Update quantity via AJAX
                updateQuantity(rowId, newVal, input);
            }
        });

        // Function to update quantity via AJAX
        function updateQuantity(rowId, quantity, input) {
            // Add loading state
            input.closest('.product-item').addClass('loading');
            
            $.ajax({
                url: "{{ route('cart.update-quantity') }}",
                method: 'POST',
                data: {
                    rowId: rowId,
                    quantity: quantity,
                    _token: "{{ csrf_token() }}"
                },
                success: function(data) {
                    if (data.status === 'success') {
                        // Update the input value
                        input.val(quantity);
                        
                        // Update the price for this item
                        let priceElement = $('#' + rowId);
                        let productTotal = parseFloat(data.product_total);
                        priceElement.text("{{$settings->currency_icon}}" + productTotal.toLocaleString('en-US', {minimumFractionDigits: 2}));
                        
                        // Recalculate and update cart totals
                        updateCartTotals();
                        
                        toastr.success(data.message || 'Cart updated successfully!');
                    } else {
                        toastr.error(data.message || 'Failed to update cart');
                    }
                },
                error: function() {
                    toastr.error('An error occurred while updating cart');
                },
                complete: function() {
                    // Remove loading state
                    input.closest('.product-item').removeClass('loading');
                }
            });
        }

        // Function to update cart totals in the sidebar
        function updateCartTotals() {
            let subtotal = 0;
            
            // Calculate subtotal by summing all individual product prices
            $('.current-price').each(function() {
                let priceText = $(this).text().replace('{{$settings->currency_icon}}', '').replace(/,/g, '');
                let price = parseFloat(priceText) || 0;
                subtotal += price;
            });
            
            // Calculate GST (18% of subtotal)
            let gst = subtotal * 0.18;
            
            // Calculate total (subtotal + GST)
            let total = subtotal + gst;
            
            // Format currency values
            let formattedSubtotal = "{{$settings->currency_icon}}" + subtotal.toLocaleString('en-US', {minimumFractionDigits: 2});
            let formattedGst = "{{$settings->currency_icon}}" + gst.toLocaleString('en-US', {minimumFractionDigits: 2});
            let formattedTotal = "{{$settings->currency_icon}}" + total.toLocaleString('en-US', {minimumFractionDigits: 2});
            
            // Update summary amounts
            $('.summary-amount').text(formattedTotal);
            $('.subtotal-amount').text(formattedSubtotal);
            $('.gst-amount').text(formattedGst).addClass('gst-text');
            $('.total-amount').text(formattedTotal);
        }

        // Clear cart functionality
        $('.clear_cart').on('click', function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: 'Clear Cart?',
                text: 'Are you sure you want to remove all items from your cart?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, clear cart!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('clear.cart') }}",
                        method: 'GET',
                        success: function(data) {
                            if (data.status === 'success') {
                                window.location.reload();
                            }
                        },
                        error: function() {
                            toastr.error('Failed to clear cart');
                        }
                    });
                }
            });
        });
    });
</script>
@endpush

@endsection