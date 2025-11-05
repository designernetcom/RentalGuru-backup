@extends('frontend.layouts.master')

@section('title')
{{ $settings->site_name }} || Flash Sale
@endsection

@section('content')
    <!--============================
            BREADCRUMB START
        ==============================-->
    <section id="wsus__breadcrumb">
        <div class="wsus_breadcrumb_overlay">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h4>Flash Sale</h4>
                        <ul>
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li><a href="javascript:;">Flash Sale</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
            BREADCRUMB END
        ==============================-->

    <!--============================
            DAILY DEALS DETAILS START
        ==============================-->
    <section id="wsus__daily_deals">
        <div class="container">
            <div class="wsus__offer_details_area">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="wsus__section_header rounded-0">
                            <h3>Flash Sale</h3>
                            <div class="wsus__offer_countdown">
                                <span class="end_text">Ends in:</span>
                                <div class="simply-countdown simply-countdown-one"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-9 col-lg-8">
                        <div class="row">
                            <div class="col-xl-12 d-none d-md-block mt-md-4 mt-lg-0">
                                <div class="wsus__product_topbar">
                                    <div class="wsus__product_topbar_left">
                                        <div class="nav nav-pills" id="v-pills-tab" role="tablist"
                                            aria-orientation="vertical">
                                            <button class="nav-link {{session()->has('product_list_style') && session()->get('product_list_style') == 'grid' ? 'active' : ''}} {{!session()->has('product_list_style') ? 'active' : ''}} list-view" data-id="grid" id="v-pills-home-tab" data-bs-toggle="pill"
                                                data-bs-target="#v-pills-home" type="button" role="tab"
                                                aria-controls="v-pills-home" aria-selected="true">
                                                <i class="fas fa-th"></i>
                                            </button>
                                            <button class="nav-link list-view {{session()->has('product_list_style') && session()->get('product_list_style') == 'list' ? 'active' : ''}}" data-id="list" id="v-pills-profile-tab" data-bs-toggle="pill"
                                                data-bs-target="#v-pills-profile" type="button" role="tab"
                                                aria-controls="v-pills-profile" aria-selected="false">
                                                <i class="fas fa-list-ul"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-content" id="v-pills-tabContent">
                                <div class="tab-pane fade {{session()->has('product_list_style') && session()->get('product_list_style') == 'grid' ? 'show active' : ''}} {{!session()->has('product_list_style') ? 'show active' : ''}}" id="v-pills-home" role="tabpanel"
                                    aria-labelledby="v-pills-home-tab">
                                    <div class="row">
                                        @foreach ($products as $product)
                                        <div class="col-xl-4 col-sm-6">
                                            <div class="wsus__product_item">
                                                <span class="wsus__new">{{productType($product->product_type)}}</span>
                                                @if(checkDiscount($product))
                                                    <span class="wsus__minus">-{{calculateDiscountPercent($product->price, $product->offer_price)}}%</span>
                                                @endif
                                                <a class="wsus__pro_link" href="{{route('product-detail', $product->slug)}}">
                                                    <img src="{{asset($product->thumb_image)}}" alt="product" class="img-fluid w-100 img_1" />
                                                    <img src="
                                                    @if(isset($product->productImageGalleries[0]->image))
                                                        {{asset($product->productImageGalleries[0]->image)}}
                                                    @else
                                                        {{asset($product->thumb_image)}}
                                                    @endif
                                                    " alt="product" class="img-fluid w-100 img_2" />
                                                </a>
                                                <ul class="wsus__single_pro_icon">
                                                    <li><a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal" class="show_product_modal" data-id="{{ $product->id }}"><i class="far fa-eye"></i></a></li>
                                                    <li><a href="#" class="add_to_wishlist" data-id="{{$product->id}}"><i class="far fa-heart"></i></a></li>
                                                </ul>
                                                <div class="wsus__product_details">
                                                    <a class="wsus__category" href="#">{{$product->category->name}}</a>
                                                    <p class="wsus__pro_rating">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            @if ($i <= $product->ratings_avg_review)
                                                            <i class="fas fa-star"></i>
                                                            @else
                                                            <i class="far fa-star"></i>
                                                            @endif
                                                        @endfor
                                                        <span>({{$product->reviews_count}} review)</span>
                                                    </p>
                                                    <a class="wsus__pro_name" href="{{route('product-detail', $product->slug)}}">{{limitText($product->name, 53)}}</a>
                                                    @if(checkDiscount($product))
                                                        <p class="wsus__price">Buy: {{$settings->currency_icon}}{{number_format($product->offer_price, 2)}} <del>{{$settings->currency_icon}}{{number_format($product->price, 2)}}</del></p>
                                                    @else
                                                        <p class="wsus__price">Buy: {{$settings->currency_icon}}{{number_format($product->price, 2)}}</p>
                                                    @endif
                                                    <!-- Rental Prices -->
                                                    @if($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months)
                                                        <p class="wsus__rent_price">
                                                            Rent:
                                                            @if($product->rent_price_1_month)
                                                                <span>1 Month: {{$settings->currency_icon}}{{number_format($product->rent_price_1_month, 2)}}</span>
                                                            @endif
                                                            @if($product->rent_price_6_months)
                                                                <span>6 Months: {{$settings->currency_icon}}{{number_format($product->rent_price_6_months, 2)}}</span>
                                                            @endif
                                                            @if($product->rent_price_12_months)
                                                                <span>12 Months: {{$settings->currency_icon}}{{number_format($product->rent_price_12_months, 2)}}</span>
                                                            @endif
                                                        </p>
                                                    @endif
                                                    <form class="shopping-cart-form">
                                                        <input type="hidden" name="product_id" value="{{$product->id}}">
                                                        @if($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months)
                                                            <select name="rental_period" class="form-select mb-2">
                                                                <option value="">Buy</option>
                                                                @if($product->rent_price_1_month)
                                                                    <option value="1_month">Rent (1 Month) - {{$settings->currency_icon}}{{number_format($product->rent_price_1_month, 2)}}</option>
                                                                @endif
                                                                @if($product->rent_price_6_months)
                                                                    <option value="6_months">Rent (6 Months) - {{$settings->currency_icon}}{{number_format($product->rent_price_6_months, 2)}}</option>
                                                                @endif
                                                                @if($product->rent_price_12_months)
                                                                    <option value="12_months">Rent (12 Months) - {{$settings->currency_icon}}{{number_format($product->rent_price_12_months, 2)}}</option>
                                                                @endif
                                                            </select>
                                                        @endif
                                                        @foreach ($product->variants as $variant)
                                                        @if ($variant->status != 0)
                                                            <select class="d-none" name="variants_items[]">
                                                                @foreach ($variant->productVariantItems as $variantItem)
                                                                    @if ($variantItem->status != 0)
                                                                        <option value="{{$variantItem->id}}" {{$variantItem->is_default == 1 ? 'selected' : ''}}>{{$variantItem->name}} (${{$variantItem->price}})</option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                        @endif
                                                        @endforeach
                                                        <input class="" name="qty" type="hidden" min="1" max="100" value="1" />
                                                        <button class="add_cart" type="submit">add to cart</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="tab-pane fade {{session()->has('product_list_style') && session()->get('product_list_style') == 'list' ? 'show active' : ''}}" id="v-pills-profile" role="tabpanel"
                                    aria-labelledby="v-pills-profile-tab">
                                    <div class="row">
                                        @foreach ($products as $product)
                                        <div class="col-xl-12">
                                            <div class="wsus__product_item wsus__list_view">
                                                <span class="wsus__new">{{productType($product->product_type)}}</span>
                                                @if(checkDiscount($product))
                                                <span class="wsus__minus">-{{calculateDiscountPercent($product->price, $product->offer_price)}}%</span>
                                                @endif
                                                <a class="wsus__pro_link" href="{{route('product-detail', $product->slug)}}">
                                                    <img src="{{asset($product->thumb_image)}}" alt="product"
                                                        class="img-fluid w-100 img_1" />
                                                    <img src="
                                                    @if(isset($product->productImageGalleries[0]->image))
                                                        {{asset($product->productImageGalleries[0]->image)}}
                                                    @else
                                                        {{asset($product->thumb_image)}}
                                                    @endif
                                                    " alt="product" class="img-fluid w-100 img_2" />
                                                </a>
                                                <div class="wsus__product_details">
                                                    <a class="wsus__category" href="#">{{@$product->category->name}}</a>
                                                    <p class="wsus__pro_rating">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            @if ($i <= $product->reviews_avg_rating)
                                                            <i class="fas fa-star"></i>
                                                            @else
                                                            <i class="far fa-star"></i>
                                                            @endif
                                                        @endfor
                                                        <span>({{$product->reviews_count}} review)</span>
                                                    </p>
                                                    <a class="wsus__pro_name" href="{{route('product-detail', $product->slug)}}">{{$product->name}}</a>
                                                    @if(checkDiscount($product))
                                                    <p class="wsus__price">Buy: {{$settings->currency_icon}}{{number_format($product->offer_price, 2)}} <del>{{$settings->currency_icon}}{{number_format($product->price, 2)}}</del></p>
                                                    @else
                                                        <p class="wsus__price">Buy: {{$settings->currency_icon}}{{number_format($product->price, 2)}}</p>
                                                    @endif
                                                    <!-- Rental Prices -->
                                                    @if($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months)
                                                        <p class="wsus__rent_price">
                                                            Rent:
                                                            @if($product->rent_price_1_month)
                                                                <span>1 Month: {{$settings->currency_icon}}{{number_format($product->rent_price_1_month, 2)}}</span>
                                                            @endif
                                                            @if($product->rent_price_6_months)
                                                                <span>6 Months: {{$settings->currency_icon}}{{number_format($product->rent_price_6_months, 2)}}</span>
                                                            @endif
                                                            @if($product->rent_price_12_months)
                                                                <span>12 Months: {{$settings->currency_icon}}{{number_format($product->rent_price_12_months, 2)}}</span>
                                                            @endif
                                                        </p>
                                                    @endif
                                                    <p class="list_description">{{$product->short_description}}</p>
                                                    <ul class="wsus__single_pro_icon">
                                                        <form class="shopping-cart-form">
                                                            <input type="hidden" name="product_id" value="{{$product->id}}">
                                                            @if($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months)
                                                                <select name="rental_period" class="form-select mb-2">
                                                                    <option value="">Buy</option>
                                                                    @if($product->rent_price_1_month)
                                                                        <option value="1_month">Rent (1 Month) - {{$settings->currency_icon}}{{number_format($product->rent_price_1_month, 2)}}</option>
                                                                    @endif
                                                                    @if($product->rent_price_6_months)
                                                                        <option value="6_months">Rent (6 Months) - {{$settings->currency_icon}}{{number_format($product->rent_price_6_months, 2)}}</option>
                                                                    @endif
                                                                    @if($product->rent_price_12_months)
                                                                        <option value="12_months">Rent (12 Months) - {{$settings->currency_icon}}{{number_format($product->rent_price_12_months, 2)}}</option>
                                                                    @endif
                                                                </select>
                                                            @endif
                                                            @foreach ($product->variants as $variant)
                                                            @if ($variant->status != 0)
                                                                <select class="d-none" name="variants_items[]">
                                                                    @foreach ($variant->productVariantItems as $variantItem)
                                                                        @if ($variantItem->status != 0)
                                                                            <option value="{{$variantItem->id}}" {{$variantItem->is_default == 1 ? 'selected' : ''}}>{{$variantItem->name}} (${{$variantItem->price}})</option>
                                                                        @endif
                                                                    @endforeach
                                                                </select>
                                                            @endif
                                                            @endforeach
                                                            <input class="" name="qty" type="hidden" min="1" max="100" value="1" />
                                                            <button class="add_cart_two mr-2" type="submit">add to cart</button>
                                                        </form>
                                                        <li><a href="#"><i class="far fa-heart"></i></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if (count($products) === 0)
                        <div class="text-center mt-5">
                            <div class="card">
                                <div class="card-body">
                                    <h2>Product not found!</h2>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
            DAILY DEALS DETAILS END
        ==============================-->
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // CSRF Token Setup
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Countdown Timer
        simplyCountdown('.simply-countdown-one', {
            year: {{ date('Y', strtotime($flashSaleDate->end_date)) }},
            month: {{ date('m', strtotime($flashSaleDate->end_date)) }},
            day: {{ date('d', strtotime($flashSaleDate->end_date)) }},
            hours: {{ date('H', strtotime($flashSaleDate->end_date)) }},
            minutes: {{ date('i', strtotime($flashSaleDate->end_date)) }},
            seconds: {{ date('s', strtotime($flashSaleDate->end_date)) }},
            enableUtc: false
        });

        // List/Grid View Toggle
        $('.list-view').on('click', function() {
            let view = $(this).data('id');
            $.ajax({
                method: 'POST',
                url: '{{ route("set-product-list-style") }}',
                data: { style: view },
                success: function(response) {
                    console.log('View style set to: ' + view);
                }
            });
        });

        // Add to Wishlist
        $('.add_to_wishlist').on('click', function(e) {
            e.preventDefault();
            let productId = $(this).data('id');
            $.ajax({
                method: 'POST',
                url: '{{ route("user.wishlist.store") }}',
                data: { product_id: productId },
                success: function(response) {
                    toastr.success(response.message);
                },
                error: function(xhr) {
                    if (xhr.status === 401) {
                        toastr.error('Please login to add products to your wishlist.');
                        window.location.href = '{{ route("login") }}';
                    } else {
                        toastr.error(xhr.responseJSON.message);
                    }
                }
            });
        });

        // Add to Cart
        $('.shopping-cart-form').on('submit', function(e) {
            e.preventDefault();
            let formData = $(this).serialize();
            $.ajax({
                method: 'POST',
                url: '{{ route("cart.add-to-cart") }}',
                data: formData,
                beforeSend: function() {
                    $('.add_cart, .add_cart_two').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...');
                },
                success: function(response) {
                    $('.add_cart, .add_cart_two').prop('disabled', false).html('add to cart');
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
                    $('.add_cart, .add_cart_two').prop('disabled', false).html('add to cart');
                    toastr.error(xhr.responseJSON.message);
                }
            });
        });

        // Product Modal
        $('.show_product_modal').on('click', function(e) {
            e.preventDefault();
            let productId = $(this).data('id');
            $.ajax({
                method: 'GET',
                url: '{{ route("product.modal") }}',
                data: { id: productId },
                success: function(response) {
                    $('#exampleModal .modal-content').html(response);
                    $('#exampleModal').modal('show');
                }
            });
        });
    });
</script>
@endpush