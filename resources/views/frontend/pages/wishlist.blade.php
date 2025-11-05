@extends('frontend.layouts.master')

@section('title')
    {{ $settings->site_name }} || Wishlist
@endsection

@section('content')
    <!--============================
        MODERN WISHLIST START
    ==============================-->
    <section class="wishlist-section py-5">
        <div class="container">
            <!-- Header Section -->
            <div class="wishlist-header mb-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-2">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active">Wishlist</li>
                            </ol>
                        </nav>
                        <h1 class="wishlist-title mb-0">My Wishlist</h1>
                        <p class="wishlist-subtitle text-muted">{{ count($wishlistProducts) }} items saved for later</p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        @if(count($wishlistProducts) > 0)
                            <button class="btn btn-outline-danger clear-wishlist-btn">
                                <i class="fas fa-trash-alt me-2"></i>Clear All
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Wishlist Content -->
            @forelse ($wishlistProducts as $item)
                @if ($item->product)
                    <div class="wishlist-item mb-4" data-product-id="{{ $item->product->id }}">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <div class="row align-items-center">
                                    <!-- Product Image -->
                                    <div class="col-md-3 col-lg-2">
                                        <div class="product-image-wrapper">
                                            <img src="{{ asset($item->product->thumb_image) }}" 
                                                 alt="{{ $item->product->name }}" 
                                                 class="product-image">
                                            @if (checkDiscount($item->product))
                                                <span class="discount-badge">
                                                    {{ round((($item->product->price - $item->product->offer_price) / $item->product->price) * 100) }}% OFF
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Product Details -->
                                    <div class="col-md-5 col-lg-6">
                                        <div class="product-details">
                                            <h5 class="product-name mb-2">
                                                <a href="{{ route('product-detail', $item->product->slug) }}">
                                                    {{ $item->product->name }}
                                                </a>
                                            </h5>
                                            
                                            <!-- Price -->
                                            <div class="product-price mb-2">
                                                @if (checkDiscount($item->product))
                                                    <span class="current-price">{{ $settings->currency_icon }}{{ number_format($item->product->offer_price, 2) }}</span>
                                                    <span class="original-price">{{ $settings->currency_icon }}{{ number_format($item->product->price, 2) }}</span>
                                                @else
                                                    <span class="current-price">{{ $settings->currency_icon }}{{ number_format($item->product->price, 2) }}</span>
                                                @endif
                                            </div>

                                            <!-- Rental Options -->
                                            @if ($item->product->rent_price_1_month || $item->product->rent_price_6_months || $item->product->rent_price_12_months)
                                                <div class="rental-options">
                                                    <small class="text-muted d-block mb-1">Also available for rent:</small>
                                                    <div class="rental-prices">
                                                        @if ($item->product->rent_price_1_month)
                                                            <span class="rental-price-tag">1M: {{ $settings->currency_icon }}{{ number_format($item->product->rent_price_1_month, 2) }}</span>
                                                        @endif
                                                        @if ($item->product->rent_price_6_months)
                                                            <span class="rental-price-tag">6M: {{ $settings->currency_icon }}{{ number_format($item->product->rent_price_6_months, 2) }}</span>
                                                        @endif
                                                        @if ($item->product->rent_price_12_months)
                                                            <span class="rental-price-tag">12M: {{ $settings->currency_icon }}{{ number_format($item->product->rent_price_12_months, 2) }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif

                                            <!-- Stock Status -->
                                            <div class="stock-status mt-2">
                                                @if($item->product->qty > 0)
                                                    <span class="badge bg-success">In Stock ({{ $item->product->qty }} available)</span>
                                                @else
                                                    <span class="badge bg-danger">Out of Stock</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <div class="col-md-4 col-lg-4">
                                        <div class="product-actions">
                                            <!-- Purchase/Rental Options -->
                                            <div class="purchase-options mb-3">
                                                <form class="shopping-cart-form">
                                                    <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                                    
                                                    @if ($item->product->rent_price_1_month || $item->product->rent_price_6_months || $item->product->rent_price_12_months)
                                                        <select name="rental_period" class="form-select mb-2 modern-select">
                                                            <option value="">Buy Now</option>
                                                            @if ($item->product->rent_price_1_month)
                                                                <option value="1_month">Rent (1 Month) - {{ $settings->currency_icon }}{{ number_format($item->product->rent_price_1_month, 2) }}</option>
                                                            @endif
                                                            @if ($item->product->rent_price_6_months)
                                                                <option value="6_months">Rent (6 Months) - {{ $settings->currency_icon }}{{ number_format($item->product->rent_price_6_months, 2) }}</option>
                                                            @endif
                                                            @if ($item->product->rent_price_12_months)
                                                                <option value="12_months">Rent (12 Months) - {{ $settings->currency_icon }}{{ number_format($item->product->rent_price_12_months, 2) }}</option>
                                                            @endif
                                                        </select>
                                                    @endif

                                                    <!-- Hidden Variants -->
                                                    @foreach ($item->product->variants as $variant)
                                                        @if ($variant->status != 0)
                                                            <select class="d-none" name="variants_items[]">
                                                                @foreach ($variant->productVariantItems as $variantItem)
                                                                    @if ($variantItem->status != 0)
                                                                        <option value="{{ $variantItem->id }}" {{ $variantItem->is_default == 1 ? 'selected' : '' }}>
                                                                            {{ $variantItem->name }} ({{ $settings->currency_icon }}{{ number_format($variantItem->price, 2) }})
                                                                        </option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                        @endif
                                                    @endforeach

                                                    <input class="d-none" name="qty" type="text" min="1" max="100" value="1" />
                                                    
                                                    @if($item->product->qty > 0)
                                                        <button class="btn btn-primary w-100 mb-2 add_cart modern-btn" type="submit">
                                                            <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                                        </button>
                                                    @else
                                                        <button class="btn btn-secondary w-100 mb-2" disabled>
                                                            Out of Stock
                                                        </button>
                                                    @endif
                                                </form>
                                            </div>

                                            <!-- Secondary Actions -->
                                            <div class="secondary-actions d-flex gap-2">
                                                <a href="{{ route('product-detail', $item->product->slug) }}" 
                                                   class="btn btn-outline-primary flex-fill modern-btn-outline">
                                                    <i class="fas fa-eye me-1"></i>View Details
                                                </a>
                                                <form action="{{ route('wishlist.destroy', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-outline-danger remove-wishlist-btn" 
                                                            title="Remove from wishlist">
                                                        <i class="fas fa-heart-broken"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @empty
                <!-- Empty Wishlist State -->
                <div class="empty-wishlist text-center py-5">
                    <div class="empty-state-illustration mb-4">
                        <i class="fas fa-heart text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                    </div>
                    <h3 class="empty-title mb-3">Your wishlist is empty</h3>
                    <p class="empty-subtitle text-muted mb-4">
                        Save items you love to your wishlist and shop them anytime
                    </p>
                    <a href="{{ route('home') }}" class="btn btn-primary modern-btn">
                        <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                    </a>
                </div>
            @endforelse
        </div>
    </section>

    <!-- Custom Styles -->
    <style>
        /* Main Wishlist Styles */
        .wishlist-section {
            background-color: #f8f9fa;
            min-height: 80vh;
        }

        .wishlist-header {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }

        .wishlist-title {
            font-size: 2rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 0.5rem;
        }

        .wishlist-subtitle {
            font-size: 1rem;
            color: #6c757d;
        }

        /* Breadcrumb */
        .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 0;
        }

        .breadcrumb-item a {
            color: #0066cc;
            text-decoration: none;
        }

        .breadcrumb-item.active {
            color: #6c757d;
        }

        /* Wishlist Item Card */
        .wishlist-item {
            transition: all 0.3s ease;
        }

        .wishlist-item:hover {
            transform: translateY(-2px);
        }

        .wishlist-item .card {
            border-radius: 12px;
            overflow: hidden;
            transition: box-shadow 0.3s ease;
        }

        .wishlist-item:hover .card {
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        /* Product Image */
        .product-image-wrapper {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            background: #f8f9fa;
        }

        .product-image {
            width: 100%;
            height: 120px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .product-image:hover {
            transform: scale(1.05);
        }

        .discount-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            background: #ff4757;
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Product Details */
        .product-name a {
            color: #1a1a1a;
            text-decoration: none;
            font-weight: 600;
            line-height: 1.4;
            transition: color 0.3s ease;
        }

        .product-name a:hover {
            color: #0066cc;
        }

        /* Price Styling */
        .product-price .current-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0066cc;
            margin-right: 0.5rem;
        }

        .product-price .original-price {
            font-size: 1rem;
            color: #6c757d;
            text-decoration: line-through;
        }

        /* Rental Options */
        .rental-options {
            background: #f8f9fa;
            padding: 0.75rem;
            border-radius: 8px;
            margin-top: 0.75rem;
        }

        .rental-price-tag {
            display: inline-block;
            background: white;
            color: #0066cc;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-right: 0.5rem;
            margin-bottom: 0.25rem;
            border: 1px solid #e9ecef;
        }

        /* Stock Status */
        .stock-status .badge {
            font-size: 0.75rem;
            padding: 0.5rem 1rem;
        }

        /* Modern Buttons */
        .modern-btn, .modern-btn-outline {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            border: none;
        }

        .modern-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(0,102,204,0.3);
        }

        .modern-btn-outline {
            border: 1px solid #0066cc !important;
            color: #0066cc;
            background: white;
        }

        .modern-btn-outline:hover {
            background: #0066cc;
            color: white;
            transform: translateY(-1px);
        }

        .remove-wishlist-btn {
            border-radius: 8px;
            padding: 0.75rem;
            border: 1px solid #dc3545;
            background: white;
            color: #dc3545;
            transition: all 0.3s ease;
        }

        .remove-wishlist-btn:hover {
            background: #dc3545;
            color: white;
            transform: scale(1.05);
        }

        /* Modern Select */
        .modern-select {
            border-radius: 8px;
            border: 1px solid #e9ecef;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .modern-select:focus {
            border-color: #0066cc;
            box-shadow: 0 0 0 0.2rem rgba(0,102,204,0.15);
        }

        /* Clear Wishlist Button */
        .clear-wishlist-btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
        }

        .clear-wishlist-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(220,53,69,0.3);
        }

        /* Empty State */
        .empty-wishlist {
            background: white;
            border-radius: 12px;
            padding: 4rem 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .empty-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1a1a1a;
        }

        .empty-subtitle {
            font-size: 1rem;
            max-width: 400px;
            margin: 0 auto;
        }

        /* Loading State */
        .loading-btn {
            position: relative;
            overflow: hidden;
        }

        .loading-btn:disabled {
            opacity: 0.7;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .wishlist-header {
                padding: 1.5rem;
                text-align: center;
            }

            .wishlist-title {
                font-size: 1.5rem;
            }

            .product-actions {
                margin-top: 1rem;
            }

            .secondary-actions {
                flex-direction: column;
            }

            .secondary-actions .btn {
                margin-bottom: 0.5rem;
            }

            .product-image {
                height: 100px;
            }

            .empty-wishlist {
                padding: 2rem 1rem;
            }
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .wishlist-item {
            animation: fadeInUp 0.5s ease forwards;
        }

        .wishlist-item:nth-child(2) { animation-delay: 0.1s; }
        .wishlist-item:nth-child(3) { animation-delay: 0.2s; }
        .wishlist-item:nth-child(4) { animation-delay: 0.3s; }
        .wishlist-item:nth-child(5) { animation-delay: 0.4s; }
    </style>
    <!--============================
        MODERN WISHLIST END
    ==============================-->
@endsection

@push('scripts')
    <script>
        $(document).ready(function(){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Add to cart with enhanced UX
            $('.shopping-cart-form').on('submit', function(e) {
                e.preventDefault();
                let formData = $(this).serialize();
                let button = $(this).find('.add_cart');
                let originalText = button.html();
                
                $.ajax({
                    method: 'POST',
                    url: '{{ route("cart.add-to-cart") }}',
                    data: formData,
                    beforeSend: function() {
                        button.prop('disabled', true)
                              .addClass('loading-btn')
                              .html('<span class="spinner-border spinner-border-sm me-2" role="status"></span>Adding...');
                    },
                    success: function(response) {
                        button.prop('disabled', false)
                              .removeClass('loading-btn')
                              .html('<i class="fas fa-check me-2"></i>Added!');
                        
                        // Restore original button after 2 seconds
                        setTimeout(() => {
                            button.html(originalText);
                        }, 2000);
                        
                        toastr.success(response.message);
                        
                        // Update cart count
                        $.ajax({
                            method: 'GET',
                            url: '{{ route("cart.get-count") }}',
                            success: function(data) {
                                $('.cart_count').text(data);
                            }
                        });
                    },
                    error: function(xhr) {
                        button.prop('disabled', false)
                              .removeClass('loading-btn')
                              .html(originalText);
                        toastr.error(xhr.responseJSON?.message || 'Something went wrong!');
                    }
                });
            });

            // Remove from wishlist with confirmation
            $('.remove-wishlist-btn').on('click', function(e) {
                e.preventDefault();
                let form = $(this).closest('form');
                let wishlistItem = $(this).closest('.wishlist-item');
                
                if (confirm('Are you sure you want to remove this item from your wishlist?')) {
                    // Add fade out animation
                    wishlistItem.fadeOut(300, function() {
                        form.submit();
                    });
                }
            });

            // Clear all wishlist with confirmation
            $('.clear-wishlist-btn').on('click', function(e) {
                e.preventDefault();
                if (confirm('Are you sure you want to clear your entire wishlist?')) {
                    // Add your clear all wishlist logic here
                    toastr.info('Clear all functionality needs to be implemented');
                }
            });

            // Enhanced rental option selection
            $('select[name="rental_period"]').on('change', function() {
                let selectedOption = $(this).find('option:selected');
                let button = $(this).closest('form').find('.add_cart');
                
                if ($(this).val() === '') {
                    button.html('<i class="fas fa-shopping-cart me-2"></i>Buy Now');
                } else {
                    button.html('<i class="fas fa-calendar-alt me-2"></i>Rent Now');
                }
            });
        });
    </script>
@endpush