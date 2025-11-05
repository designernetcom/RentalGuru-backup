
@extends('frontend.layouts.master')

@section('title')
    {{ $settings->site_name }} || Packages on Rent
@endsection

@section('content')
    <!--============================
        BIKES ON RENT PAGE START
    ==============================-->
    <!-- Hero Section -->


    <!-- Breadcrumb -->
    <div class="custom-breadcrumb" style="background: white; padding: 1rem 0; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" style="color: #667eea; text-decoration: none; font-weight: 500;"><i class="fas fa-home"></i> Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Packages on Rent</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="container">
        <!-- <div class="filter-bar" style="background: white; padding: 1.5rem; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); margin: -60px auto 40px; position: relative; z-index: 3; max-width: 1200px;">
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="filter-item">
                        <label class="filter-label" style="font-size: 0.85rem; font-weight: 600; color: #4a5568; margin-bottom: 0.5rem; display: block;">Bike Type</label>
                        <select class="form-select" style="border: 2px solid #e2e8f0; border-radius: 12px; padding: 12px 16px; font-size: 0.95rem; font-weight: 500; background: white; transition: all 0.3s ease;">
                            <option value="">All Types</option>
                            @foreach ($subcategories as $subcategory)
                                <option value="{{ $subcategory->slug }}" {{ request('subcategory') == $subcategory->slug ? 'selected' : '' }}>{{ $subcategory->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="filter-item">
                        <label class="filter-label" style="font-size: 0.85rem; font-weight: 600; color: #4a5568; margin-bottom: 0.5rem; display: block;">Brand</label>
                        <select class="form-select" style="border: 2px solid #e2e8f0; border-radius: 12px; padding: 12px 16px; font-size: 0.95rem; font-weight: 500; background: white; transition: all 0.3s ease;">
                            <option value="">All Brands</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->slug }}" {{ request('brand') == $brand->slug ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="filter-item">
                        <label class="filter-label" style="font-size: 0.85rem; font-weight: 600; color: #4a5568; margin-bottom: 0.5rem; display: block;">Price Range</label>
                        <input type="text" id="slider_range" name="range" class="flat-slider form-control" style="border: 2px solid #e2e8f0; border-radius: 12px; padding: 12px 16px; font-size: 0.95rem; font-weight: 500; background: white; transition: all 0.3s ease;" />
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="filter-item">
                        <label class="filter-label" style="font-size: 0.85rem; font-weight: 600; color: #4a5568; margin-bottom: 0.5rem; display: block;">Engine</label>
                        <select class="form-select" style="border: 2px solid #e2e8f0; border-radius: 12px; padding: 12px 16px; font-size: 0.95rem; font-weight: 500; background: white; transition: all 0.3s ease;">
                            <option value="">All Engines</option>
                            <option value="100-150cc" {{ request('engine_capacity') == '100-150cc' ? 'selected' : '' }}>100-150cc</option>
                            <option value="150-200cc" {{ request('engine_capacity') == '150-200cc' ? 'selected' : '' }}>150-200cc</option>
                            <option value="200-300cc" {{ request('engine_capacity') == '200-300cc' ? 'selected' : '' }}>200-300cc</option>
                            <option value="300cc+" {{ request('engine_capacity') == '300cc+' ? 'selected' : '' }}>300cc+</option>
                        </select>
                    </div>
                </div>
            </div>
        </div> -->
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- View Toggle -->
        <div class="view-toggle-container" style="background: white; padding: 1rem 1.5rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
            <div class="results-count" style="font-size: 0.95rem; color: #718096; font-weight: 500;">
                <strong>{{ $products->total() }} bikes</strong> available for rent
            </div>
            <div class="view-controls">
                <span class="text-muted me-2">View:</span>
                <button class="btn btn-sm view-toggle {{ session()->has('product_list_style') && session()->get('product_list_style') == 'grid' ? 'active' : '' }} {{ !session()->has('product_list_style') ? 'active' : '' }}" data-id="grid" data-view="grid" style="border: 2px solid #e2e8f0; background: white; color: #718096; border-radius: 8px; padding: 8px 12px; margin-left: 0.5rem; transition: all 0.3s ease;">
                    <i class="fas fa-th"></i>
                </button>
                <button class="btn btn-sm view-toggle {{ session()->has('product_list_style') && session()->get('product_list_style') == 'list' ? 'active' : '' }}" data-id="list" data-view="list" style="border: 2px solid #e2e8f0; background: white; color: #718096; border-radius: 8px; padding: 8px 12px; margin-left: 0.5rem; transition: all 0.3s ease;">
                    <i class="fas fa-list"></i>
                </button>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="tab-content" id="v-pills-tabContent">
            <!-- Grid View -->
            <div class="tab-pane fade {{ session()->has('product_list_style') && session()->get('product_list_style') == 'grid' ? 'show active' : '' }} {{ !session()->has('product_list_style') ? 'show active' : '' }}" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                <div class="product-grid" id="productsContainer" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(380px, 1fr)); gap: 24px; margin-bottom: 3rem;">
                    @foreach ($products as $product)
                        <div class="product-card" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid rgba(226, 232, 240, 0.8);">
                            <div class="product-image-container" style="position: relative; height: 240px; background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%); display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                <a class="wsus__pro_link" href="{{ route('product-detail', $product->slug) }}">
                                    <img src="{{ asset($product->thumb_image) }}" alt="{{ $product->name }} thumbnail" class="product-image" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;" loading="lazy">
                                </a>
                                <div class="product-badge" style="position: absolute; top: 16px; left: 16px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">{{ productType($product->product_type) }}</div>
                                @if (checkDiscount($product))
                                    <div class="discount-badge" style="position: absolute; top: 16px; right: 16px; background: linear-gradient(135deg, #ff6b6b, #ee5a52); color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; animation: pulse 2s infinite;">-{{ calculateDiscountPercent($product->rent_price_1_month, $product->offer_price) }}%</div>
                                @endif
                                <button class="wishlist-btn add_to_wishlist" data-id="{{ $product->id }}" style="position: absolute; bottom: 16px; right: 16px; width: 40px; height: 40px; background: white; border: none; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 10px rgba(0,0,0,0.15); color: #718096; transition: all 0.3s ease;">
                                    <i class="far fa-heart"></i>
                                </button>
                            </div>
                            <div class="product-content" style="padding: 24px;">
                                <div class="product-category" style="color: #667eea; font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin Ascendancy margin-bottom: 8px;">{{ $product->category->name }}</div>
                                  <a href="{{ route('product-detail', $product->slug) }}"> <h3 class="product-title" style="font-family: 'Poppins', sans-serif; font-size: 1.1rem; font-weight: 600; color: #1F2937; margin-bottom: 0.5rem; line-height: 1.3;"> {{ $product->name }}</h3></a>
                                
                                
                                <p class="product-description" style="color: #718096; font-size: 0.9rem; margin-bottom: 16px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $product->short_description }}</p>
                                
        

                                   <span><i class="fas fa-clock delivery-icon"></i>{{ $product->delivery_time ?? '2-4 days' }}</span>
                                <div class="rental-controls" style="background: #F9FAFB; border-radius: 8px; padding: 1rem; margin-top: 1rem;">
                                   
                          
                                        
                                
                                        
                                  

                                        <div class="pricing-section" style="display: flex; justify-content: space-between; align-items: center; ">
                                            <div class="price-display">
                                                <!-- <div class="total-price" style="font-family: 'Poppins', sans-serif; font-size: 1.25rem; font-weight: 700; color: #1F2937;">{{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month, 2) }}</div> -->
                                                <div class="price-per-month" style="font-family: 'Inter', sans-serif; font-size: 0.85rem; color: #6B7280; ">{{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month, 2) }}/month</div>
                                            </div>
                                           
                              
                                          
                                        </div>
                                  
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- List View (Placeholder for consistency) -->
         
        </div>

        @if ($products->isEmpty())
            <div class="empty-state" style="text-align: center; padding: 80px 20px; background: white; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <div class="empty-state-icon" style="width: 120px; height: 120px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; color: white; font-size: 3rem;">
                    <i class="fas fa-motorcycle"></i>
                </div>
                <h3 style="font-size: 1.5rem; font-weight: 600; color: #1a202c; margin-bottom: 12px;">No bikes available for rent!</h3>
                <p style="color: #718096; font-size: 1rem;">Check back later or try adjusting your filters.</p>
            </div>
        @endif

        <!-- Pagination -->
        <div class="custom-pagination" style="display: flex; justify-content: center; margin-top: 3rem;">
            @if ($products->hasPages())
                <nav aria-label="Page navigation">
                    {{ $products->withQueryString()->links('vendor.pagination.custom', ['pagination' => $products]) }}
                </nav>
            @endif
        </div>
    </div>

    <!-- Toast Container for Notifications -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
        <div id="toast" class="toast hide" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto">Notification</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body"></div>
        </div>
    </div>
    <!--============================
        BIKES ON RENT PAGE END
    ==============================-->
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1a202c;
            line-height: 1.6;
        }

        .filter-item select:focus,
        .filter-item input:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .view-controls .btn.active,
        .view-controls .btn:hover {
            background: #667eea;
            border-color: #667eea;
            color: white;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        .wishlist-btn:hover {
            background: #667eea;
            color: white;
            transform: scale(1.1);
        }

        .duration-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #667eea;
            border: 4px solid white;
            box-shadow: 0 2px 10px rgba(102, 126, 234, 0.3);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .duration-slider::-webkit-slider-thumb:hover {
            background: #5a67d8;
            transform: scale(1.2);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.5);
        }

        .duration-slider::-moz-range-thumb {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #667eea;
            border: 4px solid white;
            box-shadow: 0 2px 10px rgba(102, 126, 234, 0.3);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .duration-slider::-moz-range-thumb:hover {
            background: #5a67d8;
            transform: scale(1.2);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.5);
        }

        .rent-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .rent-btn:active {
            transform: translateY(0);
        }

        .rent-btn:disabled {
            background: #a0aec0;
            cursor: not-allowed;
            transform: none;
        }

        .loading-spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .product-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .filter-bar {
                margin: -40px 16px 24px;
                padding: 1rem;
            }

            .view-toggle-container {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .pricing-section {
                flex-direction: column;
                gap: 16px;
                align-items: stretch;
            }

            .rent-btn {
                justify-content: center;
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .product-content {
                padding: 16px;
            }

            .rental-controls {
                padding: 16px;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function(){
            // CSRF Token Setup
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // List view toggle
            $('.view-toggle').on('click', function(){
                let style = $(this).data('id');
                let view = $(this).data('view');
                $.ajax({
                    method: 'GET',
                    url: "{{ route('change-product-list-view') }}",
                    data: { style: style },
                    success: function(data){
                        $('.view-toggle').removeClass('active');
                        $(this).addClass('active');
                        const container = view === 'list' ? $('#productsContainerList') : $('#productsContainer');
                        if (view === 'list') {
                            container.css({ 'grid-template-columns': '1fr', 'gap': '16px' });
                            $('#productsContainer').hide();
                            $('#productsContainerList').show();
                        } else {
                            container.css({ 'grid-template-columns': 'repeat(auto-fill, minmax(380px, 1fr))', 'gap': '24px' });
                            $('#productsContainerList').hide();
                            $('#productsContainer').show();
                        }
                    }
                });
            });

            // Add to wishlist
            $('.add_to_wishlist').on('click', function(e) {
                e.preventDefault();
                let productId = $(this).data('id');
                let icon = $(this).find('i');
                $.ajax({
                    method: 'POST',
                    url: '{{ route("user.wishlist.store") }}',
                    data: { product_id: productId, _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        if (icon.hasClass('far')) {
                            icon.removeClass('far').addClass('fas').css('color', '#ff6b6b');
                            $('#toast').removeClass('hide bg-danger').addClass('show bg-success text-white');
                            $('#toast .toast-header strong').text('Success');
                            $('#toast .toast-body').text(response.message);
                            new bootstrap.Toast($('#toast')).show();
                            setTimeout(() => { new bootstrap.Toast($('#toast')).hide(); }, 3000);
                        } else {
                            icon.removeClass('fas').addClass('far').css('color', '#718096');
                            $('#toast').removeClass('hide bg-danger').addClass('show bg-success text-white');
                            $('#toast .toast-header strong').text('Success');
                            $('#toast .toast-body').text('Removed from wishlist!');
                            new bootstrap.Toast($('#toast')).show();
                            setTimeout(() => { new bootstrap.Toast($('#toast')).hide(); }, 3000);
                        }
                    },
                    error: function(xhr) {
                        $('#toast').removeClass('hide bg-success').addClass('show bg-danger text-white');
                        $('#toast .toast-header strong').text('Error');
                        $('#toast .toast-body').text(xhr.responseJSON?.message || 'Error adding to wishlist');
                        new bootstrap.Toast($('#toast')).show();
                        setTimeout(() => { new bootstrap.Toast($('#toast')).hide(); }, 3000);
                    }
                });
            });

            // Enhanced rental pricing calculation with progressive discounts
            function calculateRentalPrice(basePrice, duration) {
                let totalPrice = basePrice * duration;
                let discountPercent = 0;
                
                if (duration >= 24) {
                    discountPercent = 25;
                } else if (duration >= 12) {
                    discountPercent = 20;
                } else if (duration >= 6) {
                    discountPercent = 10;
                } else if (duration >= 3) {
                    discountPercent = 5;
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

            // Update slider background
            function updateSliderBackground(slider, value) {
                const percentage = ((value - 1) / (36 - 1)) * 100;
                slider.style.background = `linear-gradient(to right, #667eea 0%, #667eea ${percentage}%, #e2e8f0 ${percentage}%, #e2e8f0 100%)`;
            }

            // Initialize sliders
            $('.duration-slider').each(function() {
                updateSliderBackground(this, 1);
            });

            // Enhanced duration slider change handler
            $('.duration-slider').on('input', function() {
                const duration = parseInt($(this).val());
                const productId = $(this).data('product-id');
                const basePrice = parseFloat($(this).data('base-price'));
                
                updateSliderBackground(this, duration);
                
                const pricing = calculateRentalPrice(basePrice, duration);
                
                const durationText = duration + (duration == 1 ? ' Month' : ' Months');
                const sliderContainer = $(this).closest('.rental-controls');
                sliderContainer.find('.duration-text').text(durationText);
                
                const savingsDisplay = sliderContainer.find('.savings-text');
                if (pricing.discountPercent > 0) {
                    savingsDisplay.text(`Save ${pricing.discountPercent}% ({{ $settings->currency_icon }}${pricing.savings})`).show();
                } else {
                    savingsDisplay.hide();
                }
                
                const priceDisplay = sliderContainer.find('.price-display');
                priceDisplay.find('.total-price').text('{{ $settings->currency_icon }}' + pricing.totalPrice.toLocaleString());
                priceDisplay.find('.price-per-month').text('{{ $settings->currency_icon }}' + pricing.pricePerMonth.toLocaleString() + '/month');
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
                
                const submitBtn = form.find('.rent-btn');
                const originalHtml = submitBtn.html();
                
                submitBtn.prop('disabled', true)
                    .html('<span class="loading-spinner"></span> Adding to Cart...')
                    .css('cursor', 'not-allowed');
                
                $.ajax({
                    method: 'POST',
                    url: '{{ route("cart.add-to-cart") }}',
                    data: formData,
                    success: function(response) {
                        submitBtn.prop('disabled', false)
                            .html(originalHtml)
                            .css('cursor', 'pointer');
                        
                        const durationText = duration == 1 ? '1 month' : duration + ' months';
                        const message = response.message || `Added to cart for ${durationText} rental!`;
                        $('#toast').removeClass('hide bg-danger').addClass('show bg-success text-white');
                        $('#toast .toast-header strong').text('Success');
                        $('#toast .toast-body').text(message);
                        new bootstrap.Toast($('#toast')).show();
                        setTimeout(() => { new bootstrap.Toast($('#toast')).hide(); }, 3000);
                        
                        if (typeof updateCartCount === 'function') {
                            updateCartCount();
                        }
                        
                        $.ajax({
                            method: 'GET',
                            url: '{{ route("cart.get-count") }}',
                            success: function(data) {
                                $('.cart_count').text(data);
                            }
                        });
                    },
                    error: function(xhr) {
                        submitBtn.prop('disabled', false)
                            .html(originalHtml)
                            .css('cursor', 'pointer');
                        
                        let errorMessage = 'An error occurred. Please try again.';
                        
                        if (xhr.responseJSON) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.status === 404) {
                            errorMessage = 'Service temporarily unavailable. Please try again later.';
                        } else if (xhr.status === 422) {
                            errorMessage = 'Invalid rental duration selected.';
                        }
                        
                        $('#toast').removeClass('hide bg-success').addClass('show bg-danger text-white');
                        $('#toast .toast-header strong').text('Error');
                        $('#toast .toast-body').text(errorMessage);
                        new bootstrap.Toast($('#toast')).show();
                        setTimeout(() => { new bootstrap.Toast($('#toast')).hide(); }, 3000);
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
                    
                    let tooltip = $(this).siblings('.pricing-tooltip');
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
                        tooltip = $(this).siblings('.pricing-tooltip');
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

            $('.duration-slider').on('mouseleave', function() {
                $(this).siblings('.pricing-tooltip').hide();
            });

            // Product card animations
            $('.product-card').on('mouseenter', function() {
                $(this).css('transform', 'translateY(-8px)');
            }).on('mouseleave', function() {
                $(this).css('transform', 'translateY(0)');
            });

            // Filter change handling
            $('.filter-item select').on('change', function() {
                const container = $('#productsContainer, #productsContainerList');
                container.css('opacity', '0.5');
                const form = $(this).closest('form');
                setTimeout(() => {
                    container.css('opacity', '1');
                    $('#toast').removeClass('hide bg-danger').addClass('show bg-success text-white');
                    $('#toast .toast-header strong').text('Success');
                    $('#toast .toast-body').text('Filters applied!');
                    new bootstrap.Toast($('#toast')).show();
                    setTimeout(() => { new bootstrap.Toast($('#toast')).hide(); }, 3000);
                    form.submit();
                }, 1000);
            });

            // Smooth scrolling for pagination
            $('.pagination .page-link').on('click', function(e) {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
                // Trigger actual navigation after scroll
                setTimeout(() => {
                    window.location.href = $(this).attr('href');
                }, 500);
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
