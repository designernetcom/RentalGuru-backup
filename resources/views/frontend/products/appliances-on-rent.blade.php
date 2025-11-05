
@extends('frontend.layouts.master')

@section('title')
    {{ $settings->site_name }} || Appliances on Rent
@endsection

@section('content')
    <!--============================
        APPLIANCES ON RENT PAGE START
    ==============================-->
    <!-- Breadcrumb -->
    <div class="custom-breadcrumb" style="background: #FFFFFF; padding: 1rem 0; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="font-family: 'Inter', sans-serif;">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" style="color: #3B82F6; text-decoration: none; font-weight: 500;"><i class="fas fa-home"></i> Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page" style="color: #1F2937; font-weight: 500;">Appliances on Rent</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Filter Bar -->


    <!-- Main Content -->
    <div class="container">
        <!-- View Toggle -->
        <div class="view-toggle-container" style="background: #FFFFFF; padding: 1rem 1.5rem; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
            <div class="results-count" style="font-family: 'Inter', sans-serif; font-size: 0.95rem; color: #6B7280; font-weight: 500;">
                <strong>{{ $products->total() }} Appliances</strong> available for rent
            </div>
            <div class="view-controls">
                <span class="text-muted me-2" style="font-family: 'Inter', sans-serif; font-size: 0.9rem;">View:</span>
                <button class="btn btn-sm view-toggle {{ session()->has('product_list_style') && session()->get('product_list_style') == 'grid' ? 'active' : '' }} {{ !session()->has('product_list_style') ? 'active' : '' }}" data-id="grid" data-view="grid" style="border: 2px solid #E5E7EB; background: #FFFFFF; color: #6B7280; border-radius: 8px; padding: 8px 12px; margin-left: 0.5rem; transition: all 0.3s ease;">
                    <i class="fas fa-th"></i>
                </button>
                <button class="btn btn-sm view-toggle {{ session()->has('product_list_style') && session()->get('product_list_style') == 'list' ? 'active' : '' }}" data-id="list" data-view="list" style="border: 2px solid #E5E7EB; background: #FFFFFF; color: #6B7280; border-radius: 8px; padding: 8px 12px; margin-left: 0.5rem; transition: all 0.3s ease;">
                    <i class="fas fa-list"></i>
                </button>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="tab-content" id="v-pills-tabContent">
            <!-- Grid View -->
            <div class="tab-pane fade {{ session()->has('product_list_style') && session()->get('product_list_style') == 'grid' ? 'show active' : '' }} {{ !session()->has('product_list_style') ? 'show active' : '' }}" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                <div class="product-grid" id="productsContainer" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
                    @foreach ($products as $product)
                        <div class="product-card" style="background: #FFFFFF; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); transition: transform 0.3s ease;">
                            <div class="product-image-container" style="position: relative; height: 200px; background: linear-gradient(135deg, #F9FAFB, #E5E7EB); display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                <a class="wsus__pro_link" href="{{ route('product-detail', $product->slug) }}">
                                    <img src="{{ asset($product->thumb_image) }}" alt="{{ $product->name }} thumbnail" class="product-image" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;" loading="lazy">
                                </a>
                                <div class="product-badge" style="position: absolute; top: 1rem; left: 1rem; background: linear-gradient(135deg, #3B82F6, #60A5FA); color: #FFFFFF; padding: 0.3rem 0.8rem; border-radius: 12px; font-family: 'Inter', sans-serif; font-size: 0.75rem; font-weight: 600; text-transform: uppercase;">{{ productType($product->product_type) }}</div>
                                @if (checkDiscount($product))
                                    <div class="discount-badge" style="position: absolute; top: 1rem; right: 1rem; background: linear-gradient(135deg, #EF4444, #F87171); color: #FFFFFF; padding: 0.3rem 0.8rem; border-radius: 12px; font-family: 'Inter', sans-serif; font-size: 0.75rem; font-weight: 700; animation: pulse 2s infinite;">-{{ calculateDiscountPercent($product->rent_price_1_month, $product->offer_price) }}%</div>
                                @endif
                                <button class="wishlist-btn add_to_wishlist" data-id="{{ $product->id }}" style="position: absolute; bottom: 1rem; right: 1rem; width: 36px; height: 36px; background: #FFFFFF; border: none; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 6px rgba(0,0,0,0.1); color: #3B82F6; transition: all 0.3s ease;">
                                    <i class="far fa-heart"></i>
                                </button>
                            </div>
                            <div class="product-content" style="padding: 1.5rem;">
                                <div class="product-category" style="font-family: 'Inter', sans-serif; font-size: 0.8rem; font-weight: 600; color: #3B82F6; text-transform: uppercase; margin-bottom: 0.5rem;">{{ $product->category->name }}</div>
                                
                                   <a href="{{ route('product-detail', $product->slug) }}"> <h3 class="product-title" style="font-family: 'Poppins', sans-serif; font-size: 1.1rem; font-weight: 600; color: #1F2937; margin-bottom: 0.5rem; line-height: 1.3;"> {{ $product->name }}</h3></a>
                                
                                <p class="product-description" style="font-family: 'Inter', sans-serif; font-size: 0.85rem; color: #6B7280; margin-bottom: 1rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $product->short_description }}</p>
                                
                                 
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

            <!-- List View -->
          
        </div>

        @if ($products->isEmpty())
            <div class="empty-state" style="text-align: center; padding: 4rem 1rem; background: #FFFFFF; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                <div class="empty-state-icon" style="width: 80px; height: 80px; background: linear-gradient(135deg, #3B82F6, #60A5FA); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; color: #FFFFFF; font-size: 2rem;">
                     <i class="fas fa-couch"></i>
                </div>
                <h3 style="font-family: 'Poppins', sans-serif; font-size: 1.5rem; font-weight: 600; color: #1F2937; margin-bottom: 0.75rem;">No Appliances available for rent!</h3>
                <p style="font-family: 'Inter', sans-serif; font-size: 0.9rem; color: #6B7280;">Check back later or try adjusting your filters.</p>
            </div>
        @endif

        <!-- Pagination -->
        <div class="custom-pagination" style="display: flex; justify-content: center; margin-top: 3rem;">
            @if ($products->hasPages())
                <nav aria-label="Page navigation">
                    {{ $products->withQueryString()->links('vendor.pagination.bootstrap-5') }}
                </nav>
            @endif
        </div>
    </div>

    <!-- Toast Container for Notifications -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
        <div id="toast" class="toast hide" role="alert" aria-live="assertive" aria-atomic="true" style="background: #FFFFFF; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <div class="toast-header" style="background: #F9FAFB; border-bottom: 1px solid #E5E7EB;">
                <strong class="me-auto" style="font-family: 'Inter', sans-serif; font-size: 0.9rem; color: #1F2937;">Notification</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body" style="font-family: 'Inter', sans-serif; font-size: 0.85rem; color: #1F2937;"></div>
        </div>
    </div>
    <!--============================
        APPLIANCES ON RENT PAGE END
    ==============================-->
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #F9FAFB;
            color: #1F2937;
            line-height: 1.6;
        }

        .filter-item select:focus,
        .filter-item input:focus {
            border-color: #3B82F6;
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .view-controls .btn.active,
        .view-controls .btn:hover {
            background: #3B82F6;
            border-color: #3B82F6;
            color: #FFFFFF;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        .wishlist-btn:hover {
            background: #3B82F6;
            color: #FFFFFF;
            transform: scale(1.1);
        }

        .duration-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #3B82F6;
            border: 3px solid #FFFFFF;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .duration-slider::-webkit-slider-thumb:hover {
            background: #2563EB;
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }

        .duration-slider::-moz-range-thumb {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #3B82F6;
            border: 3px solid #FFFFFF;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .duration-slider::-moz-range-thumb:hover {
            background: #2563EB;
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }

        .rent-btn:hover {
            background: linear-gradient(135deg, #2563EB, #3B82F6);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .rent-btn:active {
            transform: translateY(0);
            box-shadow: none;
        }

        .rent-btn:disabled {
            background: #9CA3AF !important;
            cursor: not-allowed;
            transform: none;
        }

        .loading-spinner {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid #FFFFFF;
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

        @media (max-width: 768px) {
            .product-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .filter-bar {
                margin: 1rem;
                padding: 1rem;
            }

            .view-toggle-container {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .pricing-section {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }

            .rent-btn {
                justify-content: center;
                width: 100%;
                padding: 0.75rem;
            }
        }

        @media (max-width: 480px) {
            .product-content {
                padding: 1rem;
            }

            .rental-controls {
                padding: 0.75rem;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                            $('#productsContainer').hide();
                            $('#productsContainerList').show();
                        } else {
                            $('#productsContainerList').hide();
                            $('#productsContainer').show();
                        }
                    },
                    error: function(xhr) {
                        $('#toast').removeClass('hide bg-success').addClass('show bg-danger text-white');
                        $('#toast .toast-header strong').text('Error');
                        $('#toast .toast-body').text('Failed to change view');
                        new bootstrap.Toast($('#toast')).show();
                        setTimeout(() => { new bootstrap.Toast($('#toast')).hide(); }, 3000);
                    }
                });
            });

            // Add to wishlist
            $('.add_to_wishlist').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                let productId = $(this).data('id');
                let icon = $(this).find('i');
                $.ajax({
                    method: 'POST',
                    url: '{{ route("user.wishlist.store") }}',
                    data: { product_id: productId, _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        if (icon.hasClass('far')) {
                            icon.removeClass('far').addClass('fas').css('color', '#EF4444');
                            $('#toast').removeClass('hide bg-danger').addClass('show bg-success text-white');
                            $('#toast .toast-header strong').text('Success');
                            $('#toast .toast-body').text(response.message);
                            new bootstrap.Toast($('#toast')).show();
                            setTimeout(() => { new bootstrap.Toast($('#toast')).hide(); }, 3000);
                        } else {
                            icon.removeClass('fas').addClass('far').css('color', '#3B82F6');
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
                    totalPrice: Math.round(totalPrice * 100) / 100,
                    discountPercent: discountPercent,
                    pricePerMonth: Math.round((totalPrice / duration) * 100) / 100,
                    originalTotal: basePrice * duration,
                    savings: Math.round((basePrice * duration - totalPrice) * 100) / 100
                };
            }

            // Update slider background
            function updateSliderBackground(slider, value) {
                const percentage = ((value - 1) / (36 - 1)) * 100;
                slider.style.background = `linear-gradient(to right, #3B82F6 0%, #3B82F6 ${percentage}%, #E5E7EB ${percentage}%, #E5E7EB 100%)`;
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
                    savingsDisplay.text(`Save ${pricing.discountPercent}% ({{ $settings->currency_icon }}${pricing.savings.toFixed(2)})`).show();
                } else {
                    savingsDisplay.hide();
                }
                
                const priceDisplay = sliderContainer.find('.price-display');
                priceDisplay.find('.total-price').text('{{ $settings->currency_icon }}' + pricing.totalPrice.toFixed(2));
                priceDisplay.find('.price-per-month').text('{{ $settings->currency_icon }}' + pricing.pricePerMonth.toFixed(2) + '/month');
            });

            // Enhanced rental form submission
            $('.rental-form').on('submit', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const form = $(this);
                const duration = form.find('.duration-slider').val();
                const productId = form.find('input[name="product_id"]').val();
                const qty = form.find('input[name="qty"]').val() || 1;
                const variants = form.find('select[name="variants_items[]"]').map(function() { return $(this).val(); }).get();
                
                const formData = {
                    product_id: productId,
                    rental_duration: parseInt(duration),
                    qty: parseInt(qty),
                    variants_items: variants,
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
                            errorMessage = 'Invalid rental duration or product data.';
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
                                background: #1F2937;
                                color: #FFFFFF;
                                padding: 6px 10px;
                                border-radius: 6px;
                                font-family: 'Inter', sans-serif;
                                font-size: 0.8rem;
                                z-index: 1000;
                                opacity: 0.95;
                                pointer-events: none;
                                white-space: nowrap;
                            ">
                                ${value} months: {{ $settings->currency_icon }}${pricing.totalPrice.toFixed(2)}
                                ${pricing.discountPercent > 0 ? ` (${pricing.discountPercent}% off)` : ''}
                            </div>
                        `);
                        tooltip = $(this).siblings('.pricing-tooltip');
                    } else {
                        tooltip.html(`
                            ${value} months: {{ $settings->currency_icon }}${pricing.totalPrice.toFixed(2)}
                            ${pricing.discountPercent > 0 ? ` (${pricing.discountPercent}% off)` : ''}
                        `);
                    }
                    
                    tooltip.css({
                        left: e.clientX - rect.left - (tooltip.outerWidth() / 2),
                        top: -tooltip.outerHeight() - 8
                    }).show();
                }
            });

            $('.duration-slider').on('mouseleave', function() {
                $(this).siblings('.pricing-tooltip').hide();
            });

            // Product card navigation
            $('.product-card').on('click', '.wsus__pro_link, .product-title', function(e) {
                e.preventDefault();
                window.location.href = $(this).attr('href');
            });

            // Prevent rental controls and wishlist button from triggering card navigation
            $('.rental-controls, .wishlist-btn').on('click', function(e) {
                e.stopPropagation();
            });

            // Filter change handling
            $('.filter-item select, #slider_range').on('change', function() {
                const container = $('#productsContainer, #productsContainerList');
                container.css('opacity', '0.5');
                setTimeout(() => {
                    $('#filterForm').submit();
                }, 500);
            });

            // Smooth scrolling for pagination
            $('.pagination .page-link').on('click', function(e) {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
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
