  
      <!-- Tailwind CSS CDN -->
      <script src="https://cdn.tailwindcss.com"></script>
      <!-- Font Awesome CDN -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
      <!-- Swiper.js CDN -->
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
      <!-- Toastr CDN -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
  
  
  <!-- Flash Sale Section -->
    <section class="flat-spacing-5 py-16">
        <div class="container mx-auto px-4">
            <div class="flash-sale-bg">
                <div class="wsus__flash_coundown">
                    <span class="end_text">Flash Sale</span>
                    <div class="simply-countdown simply-countdown-one text-white text-lg"></div>
                    <a class="common-btn inline-flex items-center gap-2" href="{{ route('flash-sale') }}">
                        See More <i class="fas fa-caret-right"></i>
                    </a>
                </div>
            </div>
            <div class="relative">
                <div class="swiper tf-sw-collection" data-swiper>
                    <div class="swiper-wrapper">
                        @php
                            $flashProducts = \App\Models\Product::withAvg('reviews', 'rating')
                                ->withCount('reviews')
                                ->with(['variants', 'category', 'productImageGalleries'])
                                ->whereIn('id', $flashSaleItems)
                                ->where('status', 1)
                                ->where(function ($query) {
                                    $query->whereNotNull('rent_price_1_month')
                                          ->orWhereNotNull('rent_price_6_months')
                                          ->orWhereNotNull('rent_price_12_months');
                                })
                                ->get();
                        @endphp
                        @foreach ($flashProducts as $product)
                            <div class="swiper-slide">
                                <x-product-card :product="$product" />
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="swiper-button-next nav-next-collection"></div>
                <div class="swiper-button-prev nav-prev-collection"></div>
                <div class="swiper-pagination d-lg-none"></div>
            </div>
        </div>
    </section>

    <!-- Rent Now Section -->
    <section id="wsus__rent_section" class="py-16">
        <div class="container mx-auto px-4">
            <div class="section-header">
                <h3>Rent Now</h3>
                <a class="common-btn inline-flex items-center gap-2" href="{{ route('rent-products') }}">
                    See More <i class="fas fa-caret-right"></i>
                </a>
            </div>
            <div class="relative">
                <div class="swiper rent-slider" data-swiper>
                    <div class="swiper-wrapper">
                        @php
                            $rentProducts = \App\Models\Product::withAvg('reviews', 'rating')
                                ->withCount('reviews')
                                ->with(['variants', 'category', 'productImageGalleries'])
                                ->where('status', 1)
                                ->where(function ($query) {
                                    $query->whereNotNull('rent_price_1_month')
                                          ->orWhereNotNull('rent_price_6_months')
                                          ->orWhereNotNull('rent_price_12_months');
                                })
                                ->take(12)
                                ->get();
                        @endphp
                        @foreach ($rentProducts as $product)
                            <div class="swiper-slide">
                                <x-product-card :product="$product" />
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="swiper-button-next nav-next-rent"></div>
                <div class="swiper-button-prev nav-prev-rent"></div>
                <div class="swiper-pagination d-lg-none"></div>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section id="wsus__featured_section" class="py-16">
        <div class="container mx-auto px-4">
            <div class="section-header">
                <h3>Featured Products</h3>
                <a class="common-btn inline-flex items-center gap-2" href="{{ route('products.index') }}">
                    See More <i class="fas fa-caret-right"></i>
                </a>
            </div>
            <div class="relative">
                <div class="swiper featured-slider" data-swiper>
                    <div class="swiper-wrapper">
                        @php
                            $featuredProducts = \App\Models\Product::withAvg('reviews', 'rating')
                                ->withCount('reviews')
                                ->with(['variants', 'category', 'productImageGalleries'])
                                ->where('status', 1)
                                ->where('is_featured', 1)
                                ->take(12)
                                ->get();
                        @endphp
                        @foreach ($featuredProducts as $product)
                            <div class="swiper-slide">
                                <x-product-card :product="$product" />
                                @if ($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months)
                                    <div class="rent-prices">
                                        @if ($product->rent_price_1_month)
                                            <span>1 Month: {{ $settings->currency_icon }}{{ $product->rent_price_1_month }}</span>
                                        @endif
                                        @if ($product->rent_price_6_months)
                                            <span>6 Months: {{ $settings->currency_icon }}{{ $product->rent_price_6_months }}</span>
                                        @endif
                                        @if ($product->rent_price_12_months)
                                            <span>12 Months: {{ $settings->currency_icon }}{{ $product->rent_price_12_months }}</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="swiper-button-next nav-next-featured"></div>
                <div class="swiper-button-prev nav-prev-featured"></div>
                <div class="swiper-pagination d-lg-none"></div>
            </div>
        </div>
    </section>
    <style>
        .swiper-button-next, .swiper-button-prev {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            color: #2874f0;
            transition: background 0.3s ease, transform 0.2s ease;
        }
        .swiper-button-next:hover, .swiper-button-prev:hover {
            background: #2874f0;
            color: #fff;
            transform: scale(1.1);
        }
        .swiper-button-next::after, .swiper-button-prev::after {
            font-size: 16px;
        }
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .section-header h3 {
            font-size: 1.875rem;
            font-weight: 700;
            color: #222;
        }
        .common-btn {
            background: #ff9f00;
            color: #fff;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            font-weight: 600;
            transition: background 0.3s ease, transform 0.2s ease;
        }
        .common-btn:hover {
            background: #fb641b;
            transform: translateY(-2px);
        }
        .flash-sale-bg {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('{{ asset('frontend/images/flash_sell_bg.jpg') }}');
            background-size: cover;
            background-position: center;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            margin-bottom: 2rem;
        }
        .flash-sale-bg .end_text {
            font-size: 2rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 1rem;
            text-transform: uppercase;
        }
        .rent-prices {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 1rem;
            font-size: 0.9rem;
            color: #333;
        }
        .rent-prices span {
            background: #f1f1f1;
            padding: 0.5rem 1rem;
            border-radius: 6px;
        }
    </style>


<!-- Dependencies -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simply-countdown@0.2.0/dist/simplyCountdown.min.js"></script>
@push('scripts')
<script>
    $(document).ready(function() {
        // CSRF Token Setup
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Flash Sale Countdown
        simplyCountdown('.simply-countdown-one', {
            year: {{ date('Y', strtotime($flashSaleDate->end_date)) }},
            month: {{ date('m', strtotime($flashSaleDate->end_date)) }},
            day: {{ date('d', strtotime($flashSaleDate->end_date)) }},
            hours: 0,
            minutes: 0,
            seconds: 0,
            inline: true,
            words: {
                days: { singular: 'day', plural: 'days' },
                hours: { singular: 'hour', plural: 'hours' },
                minutes: { singular: 'minute', plural: 'minutes' },
                seconds: { singular: 'second', plural: 'seconds' }
            }
        });

        // Add to Cart Functionality
        $('.tf-sw-collection, .rent-slider, .featured-slider').on('submit', '.shopping-cart-form', function(e) {
            e.preventDefault();
            let formData = $(this).serialize();
            let button = $(this).find('.add-to-cart');
            $.ajax({
                method: 'POST',
                url: '{{ route("cart.add-to-cart") }}',
                data: formData,
                beforeSend: function() {
                    button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...');
                },
                success: function(response) {
                    button.prop('disabled', false).html('<i class="fas fa-shopping-cart"></i> Add to Cart');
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
                    button.prop('disabled', false).html('<i class="fas fa-shopping-cart"></i> Add to Cart');
                    toastr.error(xhr.responseJSON.message);
                }
            });
        });

        // Initialize Swiper Sliders
        new Swiper('.tf-sw-collection', {
            slidesPerView: 1,
            spaceBetween: 15,
            loop: false,
            navigation: {
                nextEl: '.nav-next-collection',
                prevEl: '.nav-prev-collection',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                640: { slidesPerView: 2, spaceBetween: 15 },
                768: { slidesPerView: 3, spaceBetween: 20 },
                1200: { slidesPerView: 4, spaceBetween: 30 },
            }
        });

        new Swiper('.rent-slider', {
            slidesPerView: 1,
            spaceBetween: 15,
            loop: false,
            navigation: {
                nextEl: '.nav-next-rent',
                prevEl: '.nav-prev-rent',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                640: { slidesPerView: 2, spaceBetween: 15 },
                768: { slidesPerView: 3, spaceBetween: 20 },
                1200: { slidesPerView: 4, spaceBetween: 30 },
            }
        });

        new Swiper('.featured-slider', {
            slidesPerView: 1,
            spaceBetween: 15,
            loop: false,
            navigation: {
                nextEl: '.nav-next-featured',
                prevEl: '.nav-prev-featured',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                640: { slidesPerView: 2, spaceBetween: 15 },
                768: { slidesPerView: 3, spaceBetween: 20 },
                1200: { slidesPerView: 4, spaceBetween: 30 },
            }
        });
    });
</script>
@endpush