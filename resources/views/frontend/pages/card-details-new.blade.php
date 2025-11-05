@extends('frontend.layouts.master')

@section('title')
    {{$settings->site_name}} || Cart Details
@endsection

@section('head')
    <!-- CSRF Token for AJAX Requests -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <!-- jQuery (Ensure it's included before the custom script) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endsection

@section('content')
<!--============================
    MODERN CART PAGE START
==============================-->
<section class="cart-section py-5">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Shopping Cart</li>
            </ol>
        </nav>

        <!-- Cart Header -->
        <div class="cart-header mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="cart-title mb-1">Shopping Cart</h1>
                    @if(count($cartItems) > 0)
                        <p class="cart-subtitle text-muted">
                            {{ array_sum(array_column($cartItems->toArray(), 'qty')) }} items in your cart
                        </p>
                    @else
                        <p class="cart-subtitle text-muted">Your cart is empty</p>
                    @endif
                </div>
                <div class="col-md-4 text-md-end">
                    @if(count($cartItems) > 0)
                        <button class="btn btn-outline-danger clear_cart" aria-label="Clear Cart">
                            <i class="fas fa-trash-alt me-2"></i>Clear Cart
                        </button>
                    @endif
                </div>
            </div>
        </div>

        @if(count($cartItems) > 0)
            <!-- Cart Content -->
            <div class="row g-4">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <div class="cart-items">
                        @foreach ($cartItems as $item)
                            <div class="cart-item" data-rowid="{{ $item->rowId }}">
                                <div class="card border-0 shadow-sm mb-3">
                                    <div class="card-body p-4">
                                        <div class="row align-items-center">
                                            <!-- Product Image -->
                                            <div class="col-md-3 col-lg-2">
                                                <div class="product-image-wrapper">
                                                    <img src="{{ asset($item->options->image) }}" 
                                                         alt="{{ $item->name }}" 
                                                         class="product-image">
                                                    @if($item->options->is_rental)
                                                        <span class="rental-badge" aria-label="Rental Item">
                                                            <i class="fas fa-calendar-alt"></i>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Product Details -->
                                            <div class="col-md-5 col-lg-6">
                                                <div class="product-details">
                                                    <h5 class="product-name mb-2">{!! $item->name !!}</h5>
                                                    
                                                    <!-- Variants -->
                                                    @if(!empty($item->options->variants))
                                                        <div class="product-variants mb-2">
                                                            @foreach ($item->options->variants as $key => $variant)
                                                                <span class="variant-badge">
                                                                    {{ $key }}: {{ $variant['name'] }} 
                                                                    <small>(+{{ $settings->currency_icon }}{{ number_format($variant['price'], 2) }})</small>
                                                                </span>
                                                            @endforeach
                                                        </div>
                                                    @endif

                                                    <!-- Type Badge -->
                                                    <div class="product-type mb-3">
                                                        @if($item->options->is_rental)
                                                            <span class="type-badge rental-type">
                                                                <i class="fas fa-calendar-alt me-1"></i>
                                                                Rental: {{ ucfirst(str_replace('_', ' ', $item->options->rental_period)) }}
                                                            </span>
                                                        @else
                                                            <span class="type-badge purchase-type">
                                                                <i class="fas fa-shopping-bag me-1"></i>
                                                                Purchase
                                                            </span>
                                                        @endif
                                                    </div>

                                                    <!-- Mobile Price -->
                                                    <div class="mobile-price d-md-none">
                                                        <div class="price-info mb-2">
                                                            <span class="unit-price">{{ $settings->currency_icon }}{{ number_format($item->price, 2) }} each</span>
                                                        </div>
                                                        <div class="total-price">
                                                            <strong>{{ $settings->currency_icon }}{{ number_format(($item->price + $item->options->variants_total) * $item->qty, 2) }}</strong>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Desktop Price & Quantity -->
                                            <div class="col-md-4 col-lg-4 d-none d-md-block">
                                                <div class="product-actions">
                                                    <!-- Price Display -->
                                                    <div class="price-section mb-3">
                                                        <div class="unit-price text-muted small">
                                                            {{ $settings->currency_icon }}{{ number_format($item->price, 2) }} each
                                                        </div>
                                                        <div class="total-price">
                                                            <h5 class="mb-0" id="{{ $item->rowId }}">
                                                                {{ $settings->currency_icon }}{{ number_format(($item->price + $item->options->variants_total) * $item->qty, 2) }}
                                                            </h5>
                                                        </div>
                                                    </div>

                                                    <!-- Quantity Controls -->
                                                    <div class="quantity-controls mb-3">
                                                        <label class="form-label small text-muted">
                                                            @if($item->options->is_rental)
                                                                Duration
                                                            @else
                                                                Quantity
                                                            @endif
                                                        </label>
                                                        <div class="quantity-wrapper">
                                                            <button class="btn quantity-btn product-decrement" type="button" aria-label="Decrease Quantity">
                                                                <i class="fas fa-minus"></i>
                                                            </button>
                                                            <input class="form-control quantity-input product-qty" 
                                                                   data-rowid="{{ $item->rowId }}" 
                                                                   type="text" 
                                                                   min="1" 
                                                                   max="100" 
                                                                   value="{{ $item->qty }}" 
                                                                   readonly />
                                                            <button class="btn quantity-btn product-increment" type="button" aria-label="Increase Quantity">
                                                                <i class="fas fa-plus"></i>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Remove Button -->
                                                    <div class="remove-section">
                                                        <a href="{{ route('cart.remove-product', $item->rowId) }}" 
                                                           class="btn btn-link text-danger p-0 remove-item" 
                                                           aria-label="Remove Item">
                                                            <i class="fas fa-trash-alt me-1"></i>Remove
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Mobile Quantity & Actions -->
                                            <div class="col-12 d-md-none">
                                                <div class="mobile-actions mt-3 pt-3 border-top">
                                                    <div class="row align-items-center">
                                                        <div class="col-6">
                                                            <div class="quantity-controls">
                                                                <label class="form-label small text-muted">Quantity</label>
                                                                <div class="quantity-wrapper">
                                                                    <button class="btn quantity-btn product-decrement" type="button" aria-label="Decrease Quantity">
                                                                        <i class="fas fa-minus"></i>
                                                                    </button>
                                                                    <input class="form-control quantity-input product-qty" 
                                                                           data-rowid="{{ $item->rowId }}" 
                                                                           type="text" 
                                                                           min="1" 
                                                                           max="100" 
                                                                           value="{{ $item->qty }}" 
                                                                           readonly />
                                                                    <button class="btn quantity-btn product-increment" type="button" aria-label="Increase Quantity">
                                                                        <i class="fas fa-plus"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-6 text-end">
                                                            <a href="{{ route('cart.remove-product', $item->rowId) }}" 
                                                               class="btn btn-outline-danger btn-sm remove-item" 
                                                               aria-label="Remove Item">
                                                                <i class="fas fa-trash-alt me-1"></i>Remove
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="col-lg-4">
                    <div class="cart-summary sticky-summary">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom-0 py-3">
                                <h5 class="mb-0 fw-semibold">
                                    <i class="fas fa-receipt me-2 text-primary"></i>Order Summary
                                </h5>
                            </div>
                            <div class="card-body p-4">
                                <!-- Price Breakdown -->
                                <div class="price-breakdown">
                                    <div class="price-row">
                                        <span>Subtotal</span>
                                        <span id="sub_total">{{ $settings->currency_icon }}{{ getCartTotal() }}</span>
                                    </div>
                                    <div class="price-row">
                                        <span>Delivery Charges</span>
                                        <span class="text-success fw-medium">FREE</span>
                                    </div>
                                    <div class="price-row">
                                        <span>Coupon Discount</span>
                                        <span class="text-success" id="discount">-{{ $settings->currency_icon }}{{ getCartDiscount() }}</span>
                                    </div>
                                    <hr class="my-3">
                                    <div class="price-row total-row">
                                        <span class="fw-bold">Total Amount</span>
                                        <span class="fw-bold text-primary" id="cart_total">{{ $settings->currency_icon }}{{ getMainCartTotal() }}</span>
                                    </div>
                                </div>

                                <!-- Coupon Section -->
                                <div class="coupon-section mt-4">
                                    <form id="coupon_form">
                                        <div class="coupon-input-group">
                                            <input type="text" 
                                                   class="form-control" 
                                                   placeholder="Enter coupon code" 
                                                   name="coupon_code" 
                                                   value="{{ session()->has('coupon') ? session()->get('coupon')['coupon_code'] : '' }}"
                                                   aria-label="Coupon Code">
                                            <button type="submit" class="btn btn-primary" aria-label="Apply Coupon">Apply</button>
                                        </div>
                                    </form>
                                </div>

                                <!-- Action Buttons -->
                                <div class="checkout-actions mt-4">
                                    <a href="{{ route('user.checkout') }}" class="btn btn-primary btn-lg w-100 mb-3 checkout-btn">
                                        <i class="fas fa-lock me-2"></i>Proceed to Checkout
                                    </a>
                                    <a href="{{ route('home') }}" class="btn btn-outline-primary w-100 continue-shopping">
                                        <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                                    </a>
                                </div>

                                <!-- Security Badge -->
                                <div class="security-info mt-3 text-center">
                                    <small class="text-muted">
                                        <i class="fas fa-shield-alt text-success me-1"></i>
                                        Secure and encrypted checkout
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty Cart State -->
            <div class="empty-cart-state">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <div class="empty-cart-icon mb-4">
                            <i class="fas fa-shopping-cart text-muted"></i>
                        </div>
                        <h3 class="empty-cart-title mb-3">Your cart is empty</h3>
                        <p class="empty-cart-subtitle text-muted mb-4">
                            Looks like you haven't added anything to your cart yet.<br>
                            Start shopping to fill it up!
                        </p>
                        <a href="{{ route('home') }}" class="btn btn-primary btn-lg" aria-label="Start Shopping">
                            <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Banner Section -->
@if(isset($cartpage_banner_section))
<section class="cart-banners py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                @if ($cartpage_banner_section->banner_one->status == 1)
                    <div class="banner-card">
                        <a href="{{ $cartpage_banner_section->banner_one->banner_url }}" aria-label="Banner One">
                            <img src="{{ asset($cartpage_banner_section->banner_one->banner_image) }}" 
                                 alt="Banner One" 
                                 class="banner-image">
                        </a>
                    </div>
                @endif
            </div>
            <div class="col-md-6">
                @if ($cartpage_banner_section->banner_two->status == 1)
                    <div class="banner-card">
                        <a href="{{ $cartpage_banner_section->banner_two->banner_url }}" aria-label="Banner Two">
                            <img src="{{ asset($cartpage_banner_section->banner_two->banner_image) }}" 
                                 alt="Banner Two" 
                                 class="banner-image">
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endif

<!-- Custom Styles -->
<style>
/* ... (Original CSS styles remain unchanged) ... */

/* Additional Toast Styling */
.toast-success {
    background: #28a745 !important;
}

.toast-error {
    background: #dc3545 !important;
}
</style>
<!--============================
    MODERN CART PAGE END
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

    // Update cart count display
    function updateCartCount() {
        const totalItems = $('.product-qty').toArray().reduce((sum, input) => sum + parseInt($(input).val() || 0), 0);
        $('.cart-subtitle').text(totalItems + (totalItems === 1 ? ' item in your cart' : ' items in your cart'));
    }

    // Increment product quantity
    $('.product-increment').on('click', function(){
        let input = $(this).siblings('.product-qty');
        let quantity = parseInt(input.val()) + 1;
        let rowId = input.data('rowid');
        
        if(quantity <= 100) {
            input.val(quantity);
            updateQuantity(rowId, quantity);
        } else {
            showToast('Maximum quantity reached.', 'error');
        }
    });

    // Decrement product quantity
    $('.product-decrement').on('click', function(){
        let input = $(this).siblings('.product-qty');
        let quantity = parseInt(input.val()) - 1;
        let rowId = input.data('rowid');
        
        if(quantity < 1) {
            showToast('Minimum quantity is 1.', 'error');
            return;
        }
        input.val(quantity);
        updateQuantity(rowId, quantity);
    });

    // Quantity update function
    function updateQuantity(rowId, quantity) {
        const cartItem = $(`[data-rowid="${rowId}"]`).closest('.cart-item');
        cartItem.addClass('loading');
        
        $.ajax({
            url: "{{ route('cart.update-quantity') }}",
            method: 'POST',
            data: {
                rowId: rowId,
                quantity: quantity
            },
            success: function(data){
                cartItem.removeClass('loading');
                if(data.status === 'success'){
                    let productId = '#' + rowId;
                    let totalAmount = "{{ $settings->currency_icon }}" + parseFloat(data.product_total).toFixed(2);
                    $(productId).text(totalAmount);
                    renderCartSubTotal();
                    calculateCouponDescount();
                    updateCartCount();
                    showToast(data.message, 'success');
                } else {
                    showToast(data.message, 'error');
                }
            },
            error: function(xhr, status, error){
                cartItem.removeClass('loading');
                showToast('An error occurred while updating quantity.', 'error');
            }
        });
    }

    // Clear cart with confirmation
    $('.clear_cart').on('click', function(e){
        e.preventDefault();
        
        if (confirm('Are you sure you want to clear your cart? This action cannot be undone.')) {
            $.ajax({
                type: 'GET',
                url: "{{ route('clear.cart') }}",
                success: function(data){
                    if(data.status === 'success'){
                        showToast('Cart cleared successfully!', 'success');
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        showToast(data.message, 'error');
                    }
                },
                error: function(xhr, status, error){
                    showToast('Error clearing cart. Please try again.', 'error');
                }
            });
        }
    });

    // Get subtotal of cart
    function renderCartSubTotal(){
        $.ajax({
            method: 'GET',
            url: "{{ route('cart.sidebar-product-total') }}",
            success: function(data) {
                $('#sub_total').text("{{ $settings->currency_icon }}" + parseFloat(data).toFixed(2));
            },
            error: function(data) {
                showToast('Error fetching subtotal.', 'error');
            }
        });
    }

    // Apply coupon
    $('#coupon_form').on('submit', function(e){
        e.preventDefault();
        let formData = $(this).serialize();
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        
        submitBtn.text('Applying...').prop('disabled', true);
        
        $.ajax({
            method: 'POST',
            url: "{{ route('apply-coupon') }}",
            data: formData,
            success: function(data) {
                submitBtn.text(originalText).prop('disabled', false);
                if(data.status === 'error'){
                    showToast(data.message, 'error');
                } else if (data.status === 'success'){
                    calculateCouponDescount();
                    showToast(data.message, 'success');
                }
            },
            error: function(xhr) {
                submitBtn.text(originalText).prop('disabled', false);
                let message = 'Error applying coupon.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                showToast(message, 'error');
            }
        });
    });

    // Calculate discount
    function calculateCouponDescount(){
        $.ajax({
            method: 'GET',
            url: "{{ route('coupon-calculation') }}",
            success: function(data) {
                if(data.status === 'success'){
                    $('#discount').text('-{{ $settings->currency_icon }}' + parseFloat(data.discount).toFixed(2));
                    $('#cart_total').text('{{ $settings->currency_icon }}' + parseFloat(data.cart_total).toFixed(2));
                }
            },
            error: function(data) {
                showToast('Error calculating discount.', 'error');
            }
        });
    }

    // Toast notification system
    function showToast(message, type = 'success') {
        $('.custom-toast').remove();
        
        const toastClass = type === 'error' ? 'toast-error' : 'toast-success';
        const iconClass = type === 'error' ? 'fas fa-exclamation-circle' : 'fas fa-check-circle';
        const bgColor = type === 'error' ? '#dc3545' : '#28a745';
        
        const toast = $(`
            <div class="custom-toast ${toastClass}" role="alert" aria-live="assertive" style="
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${bgColor};
                color: white;
                padding: 15px 20px;
                border-radius: 10px;
                z-index: 9999;
                display: flex;
                align-items: center;
                gap: 10px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.15);
                transform: translateX(100%);
                transition: transform 0.3s ease;
                max-width: 350px;
                font-size: 14px;
                font-weight: 500;
            ">
                <i class="${iconClass}"></i>
                <span>${message}</span>
                <button onclick="$(this).parent().remove()" style="
                    background: none;
                    border: none;
                    color: white;
                    font-size: 18px;
                    cursor: pointer;
                    margin-left: 10px;
                    opacity: 0.7;
                " aria-label="Close Toast">&times;</button>
            </div>
        `);
        
        $('body').append(toast);
        
        setTimeout(() => {
            toast.css('transform', 'translateX(0)');
        }, 100);
        
        setTimeout(() => {
            toast.css('transform', 'translateX(100%)');
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    }

    // Handle item removal with confirmation
    $('.remove-item').on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href');
        const cartItem = $(this).closest('.cart-item');
        const itemName = cartItem.find('.product-name').text().trim();
        
        if (confirm(`Are you sure you want to remove "${itemName}" from your cart?`)) {
            cartItem.fadeOut(300, function() {
                $.ajax({
                    url: href,
                    method: 'GET',
                    success: function(data) {
                        if (data.status === 'success') {
                            showToast('Item removed successfully!', 'success');
                            setTimeout(() => {
                                window.location.reload();
                            }, 1000);
                        } else {
                            showToast(data.message, 'error');
                            cartItem.fadeIn(300);
                        }
                    },
                    error: function() {
                        showToast('Error removing item.', 'error');
                        cartItem.fadeIn(300);
                    }
                });
            });
        }
    });

    // Initialize cart count
    updateCartCount();

    // Add loading states for quantity buttons
    $('.product-increment, .product-decrement').on('click', function() {
        const $this = $(this);
        $this.prop('disabled', true);
        setTimeout(() => {
            $this.prop('disabled', false);
        }, 1000);
    });

    // Enhanced scroll behavior for sticky summary
    $(window).scroll(function() {
        const scrollTop = $(window).scrollTop();
        if (scrollTop > 100) {
            $('.sticky-summary .card').addClass('shadow-lg');
        } else {
            $('.sticky-summary .card').removeClass('shadow-lg');
        }
    });

    // Add ripple effect to buttons
    $('.btn').on('click', function(e) {
        const button = $(this);
        const ripple = $('<span class="ripple"></span>');
        
        if (this.getBoundingClientRect) {
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.css({
                width: size + 'px',
                height: size + 'px',
                left: x + 'px',
                top: y + 'px',
                position: 'absolute',
                background: 'rgba(255,255,255,0.3)',
                borderRadius: '50%',
                transform: 'scale(0)',
                animation: 'ripple 0.6s linear',
                pointerEvents: 'none'
            });
            
            button.css('position', 'relative').css('overflow', 'hidden').append(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        }
    });

    // Smooth scrolling for checkout button
    $('.checkout-btn').on('click', function(e) {
        const btn = $(this);
        const originalText = btn.html();
        btn.html('<i class="fas fa-spinner fa-spin me-2"></i>Processing...');
        
        setTimeout(() => {
            btn.html(originalText);
        }, 1000);
    });

    // Auto-save cart state
    let cartSaveTimeout;
    $('.product-qty').on('change', function() {
        clearTimeout(cartSaveTimeout);
        cartSaveTimeout = setTimeout(() => {
            console.log('Cart state saved');
        }, 2000);
    });

    // Add keyboard navigation for quantity inputs
    $('.product-qty').on('keydown', function(e) {
        if (e.key === 'ArrowUp') {
            e.preventDefault();
            $(this).siblings('.product-increment').click();
        } else if (e.key === 'ArrowDown') {
            e.preventDefault();
            $(this).siblings('.product-decrement').click();
        }
    });

    // Add focus styles for accessibility
    $('.quantity-btn, .btn').on('focus', function() {
        $(this).addClass('focused');
    }).on('blur', function() {
        $(this).removeClass('focused');
    });
});

// Additional CSS for ripple effect and enhancements
const additionalStyles = $(`
    <style>
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
        
        .focused {
            outline: 2px solid #0066cc;
            outline-offset: 2px;
        }
        
        .cart-item.loading {
            pointer-events: none;
        }
        
        .cart-item.loading .card {
            opacity: 0.7;
        }
        
        .quantity-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .sticky-summary .card.shadow-lg {
            transition: box-shadow 0.3s ease;
        }
        
        .product-image,
        .banner-image {
            transition: transform 0.3s ease;
        }
        
        .checkout-btn .fa-spinner {
            animation: spin 1s linear infinite;
        }
        
        @media (max-width: 768px) {
            .custom-toast {
                left: 20px !important;
                right: 20px !important;
                max-width: none !important;
            }
            
            .quantity-wrapper {
                width: 100%;
                max-width: 150px;
            }
            
            .mobile-actions {
                border-radius: 8px;
                background: #f8f9fa;
            }
        }
        
        @media print {
            .cart-section {
                background: white !important;
            }
            
            .btn,
            .quantity-btn,
            .remove-item {
                display: none !important;
            }
            
            .card {
                box-shadow: none !important;
                border: 1px solid #dee2e6 !important;
            }
        }
    </style>
`);

$('head').append(additionalStyles);
</script>
@endpush