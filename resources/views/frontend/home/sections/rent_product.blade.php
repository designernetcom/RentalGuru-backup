
        <!-- .top-sale -->
      <section class="flat-spacing-5 ">
        <div class="container">
          <div class="row">
            <div class="col-12">
              <div class="heading-section style-2">
                <div class="left">
                  <h3 class="wow fadeInUp" style="font-family: Recline;">
Deals of the day</h3>
                  <p
                    class="text-body-default text_secondary wow fadeInUp"
                    data-wow-delay="0s"
                  >
                    To Buy
                  </p>
                </div>
                <div class="right wow fadeInUp">
                  <a href="shop-default.html" class="btn-line">
                    <span>View All Products</span></a
                  >
                </div>
              </div>
              <div class="sw-button-over">
                <div
                  class="swiper tf-sw-collection"
                  data-preview="4"
                  data-tablet="3"
                  data-mobile-sm="2"
                  data-mobile="1"
                  data-space-lg="30"
                  data-space-md="20"
                  data-space="15"
                  data-loop="false"
                >
                  <div class="swiper-wrapper ">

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
                <x-product-card :product="$product" />
            @endforeach

            
                  </div>
                     <div class="wrap-pagination d-lg-none d-block">
                    <div class="container">
                      <div class="row">
                        <div class="col-12">
                          <div
                            class="sw-pagination-collection sw-dots type-circle d-flex justify-content-center"
                          ></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div
                  class="sw-button swiper-button-next nav-next-collection has-border d_lg_none"
                ></div>
                <div
                  class="sw-button swiper-button-prev nav-prev-collection has-border d_lg_none"
                ></div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- .top-sale -->  
<section id="wsus__rent_section" class="wsus__rent_section">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="wsus__section_header">
                    <h3>Rent</h3>
                </div>
            </div>
        </div>
        <div class="row flash_sell_slider">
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
                <x-product-card :product="$product" />
                
            @endforeach
        </div>
    </div>
</section>

{{-- <section id="wsus__featured_section" class="wsus__featured_section">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="wsus__section_header">
                    <h3>Featured Products</h3>
                    <a class="common_btn" href="{{ route('products.index') }}">see more <i class="fas fa-caret-right"></i></a>
                </div>
            </div>
        </div>
        <div class="row featured_slider">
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
                <x-product-card :product="$product" />
            @endforeach
            @if($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months)
            <div class="rent-prices" >
                @if($product->rent_price_1_month)
                    <span>1 Month: ₹{{ $product->rent_price_1_month }}</span>
                @endif
                @if($product->rent_price_6_months)
                    <span>6 Months: ₹{{ $product->rent_price_6_months }}</span>
                @endif
                @if($product->rent_price_12_months)
                    <span>12 Months: ₹{{ $product->rent_price_12_months }}</span>
                @endif
            </div>
        @endif
        </div>

    </div>
</section> --}}

@push('scripts')
<script>
    $(document).ready(function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Flash sale countdown
        simplyCountdown('.simply-countdown-one', {
            year: {{ date('Y', strtotime($flashSaleDate->end_date)) }},
            month: {{ date('m', strtotime($flashSaleDate->end_date)) }},
            day: {{ date('d', strtotime($flashSaleDate->end_date)) }},
        });

        // Add to cart for flash sale, rent, and featured sections
        $('.flash_sell_slider, .rent_slider, .featured_slider').on('submit', '.shopping-cart-form', function(e) {
            e.preventDefault();
            let formData = $(this).serialize();
            let button = $(this).find('.add_cart');
            $.ajax({
                method: 'POST',
                url: '{{ route("cart.add-to-cart") }}',
                data: formData,
                beforeSend: function() {
                    button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...');
                },
                success: function(response) {
                    button.prop('disabled', false).html('add to cart');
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
                    button.prop('disabled', false).html('add to cart');
                    toastr.error(xhr.responseJSON.message);
                }
            });
        });

        // Initialize sliders (assuming Slick Slider)
        $('.flash_sell_slider').slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3000,
            arrows: true,
            dots: false,
            responsive: [
                { breakpoint: 1200, settings: { slidesToShow: 3 } },
                { breakpoint: 992, settings: { slidesToShow: 2 } },
                { breakpoint: 576, settings: { slidesToShow: 1 } }
            ]
        });

        $('.rent_slider').slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3000,
            arrows: true,
            dots: false,
            responsive: [
                { breakpoint: 1200, settings: { slidesToShow: 3 } },
                { breakpoint: 992, settings: { slidesToShow: 2 } },
                { breakpoint: 576, settings: { slidesToShow: 1 } }
            ]
        });

        $('.featured_slider').slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3000,
            arrows: true,
            dots: false,
            responsive: [
                { breakpoint: 1200, settings: { slidesToShow: 3 } },
                { breakpoint: 992, settings: { slidesToShow: 2 } },
                { breakpoint: 576, settings: { slidesToShow: 1 } }
            ]
        });
    });
</script>
@endpush