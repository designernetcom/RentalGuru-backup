@extends('frontend.layouts.master')

@section('title')
{{ $settings->site_name }} | {{ $product->name }}
@endsection

@section('metas')
<meta property="og:title" content="{{ $product->name }}" />
<meta property="og:type" content="website" />
<meta property="og:url" content="{{ url()->current() }}" />
<meta property="og:image" content="{{ asset($product->thumb_image) }}" />
<meta name="description" content="{{ strip_tags($product->short_description) }}" />
@endsection

@section('content')
    <!--============================
        BREADCRUMB START
    ==============================-->
    <section id="wsus__breadcrumb" style="background: #f5f5f5; padding: 15px 0;">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="background: none; margin: 0; padding: 0; font-size: 14px;">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: #007185; text-decoration: none;">Home</a></li>
                    <li class="breadcrumb-item"><a href="" style="color: #007185; text-decoration: none;">Products</a></li>
                    <li class="breadcrumb-item active" aria-current="page" style="color: #555;">{{ $product->name }}</li>
                </ol>
            </nav>
        </div>
    </section>
    <!--============================
        BREADCRUMB END
    ==============================-->

    <!--============================
        PRODUCT DETAILS START
    ==============================-->
    <section id="wsus__product_details" style="padding: 20px 0;">
        <div class="container">
            <div class="row">
                <!-- Image Gallery -->
                <div class="col-xl-4 col-md-5 col-lg-5">
                    <div id="sticky_pro_zoom" style="position: sticky; top: 20px;">
                        <div class="exzoom hidden" id="exzoom" style="border: 1px solid #e8e8e8; border-radius: 4px; overflow: hidden; background: #fff;">
                            <div class="exzoom_img_box" style="position: relative;">
                                @if ($product->video_link)
                                    <a class="venobox wsus__pro_det_video" data-autoplay="true" data-vbtype="video" href="{{ $product->video_link }}"
                                       style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(0,0,0,0.7); color: #fff; padding: 15px; border-radius: 50%; z-index: 10;">
                                        <i class="fas fa-play" style="font-size: 20px;"></i>
                                    </a>
                                @endif
                                <ul class='exzoom_img_ul' style="margin: 0; padding: 0;">
                                    <li><img class="zoom img-fluid w-100" src="{{ asset($product->thumb_image) }}" alt="{{ $product->name }}" style="max-height: 400px; object-fit: contain;"></li>
                                    @foreach ($product->productImageGalleries as $productImage)
                                        <li><img class="zoom img-fluid w-100" src="{{ asset($productImage->image) }}" alt="{{ $product->name }}" style="max-height: 400px; object-fit: contain;"></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="exzoom_nav" style="margin-top: 10px; display: flex; justify-content: center; gap: 5px;">
                                <!-- Thumbnail carousel -->
                                @foreach ([$product->thumb_image, ...$product->productImageGalleries->pluck('image')] as $image)
                                    <img src="{{ asset($image) }}" alt="thumbnail" style="width: 60px; height: 60px; object-fit: contain; border: 1px solid #ddd; border-radius: 4px; cursor: pointer;">
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product Info -->
                <div class="col-xl-5 col-md-7 col-lg-4">
                    <div class="wsus__pro_details_text" style="padding: 20px 0;">
                        <h1 style="font-size: 24px; font-weight: 700; color: #0f1111; margin-bottom: 10px;">{{ $product->name }}</h1>
                        <p style="font-size: 14px; color: #565959; margin-bottom: 10px;">by <a href="" style="color: #007185;">{{ $product->vendor->shop_name }}</a></p>
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                            @php
                                $avgRating = $product->reviews()->avg('rating');
                                $fullRating = round($avgRating);
                            @endphp
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $fullRating)
                                    <i class="fas fa-star" style="color: #ffa41c; font-size: 14px;"></i>
                                @else
                                    <i class="far fa-star" style="color: #ffa41c; font-size: 14px;"></i>
                                @endif
                            @endfor
                            <a href="#reviews" style="color: #007185; font-size: 14px;">{{ count($product->reviews) }} ratings</a>
                        </div>
                        <hr style="border-top: 1px solid #e7e7e7; margin: 10px 0;">
                        <div style="margin-bottom: 15px;">
                            @if (checkDiscount($product))
                                <span style="font-size: 24px; font-weight: 700; color: #b12704;">
                                    {{ $settings->currency_icon }}{{ number_format($product->offer_price, 2) }}
                                </span>
                                <del style="font-size: 14px; color: #565959; margin-left: 10px;">
                                    {{ $settings->currency_icon }}{{ number_format($product->price, 2) }}
                                </del>
                                <span style="font-size: 12px; color: #b12704;">({{ round(($product->price - $product->offer_price) / $product->price * 100) }}% off)</span>
                            @else
                                <span style="font-size: 24px; font-weight: 700; color: #0f1111;">
                                    {{ $settings->currency_icon }}{{ number_format($product->price, 2) }}
                                </span>
                            @endif
                            @if ($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months)
                                <p style="font-size: 14px; color: #565959; margin-top: 10px;">
                                    Rent:
                                    @if ($product->rent_price_1_month)
                                        <span style="margin-right: 10px;">1 Month: {{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month, 2) }}</span>
                                    @endif
                                    @if ($product->rent_price_6_months)
                                        <span style="margin-right: 10px;">6 Months: {{ $settings->currency_icon }}{{ number_format($product->rent_price_6_months, 2) }}</span>
                                    @endif
                                    @if ($product->rent_price_12_months)
                                        <span>12 Months: {{ $settings->currency_icon }}{{ number_format($product->rent_price_12_months, 2) }}</span>
                                    @endif
                                </p>
                            @endif
                        </div>
                        <p style="font-size: 14px; color: #0f1111; margin-bottom: 10px;">
                            <span style="color: {{ $product->qty > 0 ? '#007600' : '#b12704' }};" class="stock-status">
                                {{ $product->qty > 0 ? 'In Stock' : 'Out of Stock' }}
                            </span>
                            <span class="stock-qty">({{ $product->qty }} available)</span>
                        </p>
                        <p style="font-size: 14px; color: #0f1111; margin-bottom: 10px;">
                            FREE delivery: <strong>{{ $estimatedDelivery ?? 'Not available' }}</strong>
                        </p>
                        <form class="shopping-cart-form" style="background: #fff; padding: 15px; border: 1px solid #e7e7e7; border-radius: 4px;">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            @if ($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months)
                                <div style="margin-bottom: 15px;">
                                    <label style="font-size: 14px; font-weight: 600; color: #0f1111;">Purchase Type:</label>
                                    <select name="purchase_type" id="purchase_type" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                                        <option value="buy">Buy</option>
                                        <option value="rent">Rent</option>
                                    </select>
                                </div>
                                <div id="rental_options" style="display: none; margin-bottom: 15px;">
                                    <label style="font-size: 14px; font-weight: 600; color: #0f1111;">Rental Period:</label>
                                    <select name="rental_period" id="rental_period" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                                        @if ($product->rent_price_1_month)
                                            <option value="1_month">1 Month - {{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month, 2) }}</option>
                                        @endif
                                        @if ($product->rent_price_6_months)
                                            <option value="6_months">6 Months - {{ $settings->currency_icon }}{{ number_format($product->rent_price_6_months, 2) }}</option>
                                        @endif
                                        @if ($product->rent_price_12_months)
                                            <option value="12_months">12 Months - {{ $settings->currency_icon }}{{ number_format($product->rent_price_12_months, 2) }}</option>
                                        @endif
                                    </select>
                                </div>
                            @endif
                            @foreach ($product->variants as $variant)
                                @if ($variant->status != 0)
                                    <div style="margin-bottom: 15px;">
                                        <label style="font-size: 14px; font-weight: 600; color: #0f1111;">{{ $variant->name }}:</label>
                                        <select name="variants_items[]" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                                            @foreach ($variant->productVariantItems as $variantItem)
                                                @if ($variantItem->status != 0)
                                                    <option value="{{ $variantItem->id }}" {{ $variantItem->is_default == 1 ? 'selected' : '' }}>
                                                        {{ $variantItem->name }} ({{ $settings->currency_icon }}{{ $variantItem->price }})
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                @endif
                            @endforeach
                            <div style="margin-bottom: 15px;">
                                <label style="font-size: 14px; font-weight: 600; color: #0f1111;">Quantity:</label>
                                <input type="number" name="qty" min="1" max="{{ $product->qty > 100 ? 100 : $product->qty }}" value="1" style="width: 80px; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 10px;">
                                <button type="submit" class="add_cart" style="background: #ffd814; border: 1px solid #f7ca00; color: #0f1111; padding: 10px; border-radius: 25px; font-size: 14px; font-weight: 600; cursor: pointer; text-align: center;">
                                    Add to Cart
                                </button>
                                <button type="button" class="buy_now" style="background: #f7ca00; border: 1px solid #f7ca00; color: #0f1111; padding: 10px; border-radius: 25px; font-size: 14px; font-weight: 600; cursor: pointer; text-align: center;">
                                    Buy Now
                                </button>
                                <div style="display: flex; gap: 10px; justify-content: center;">
                                    <a href="javascript:;" class="add_to_wishlist" data-id="{{ $product->id }}" style="color: #007185; font-size: 14px;">
                                        <i class="fas fa-heart" style="margin-right: 5px;"></i> Add to Wishlist
                                    </a>
                                    <button type="button" data-bs-toggle="modal" data-bs-target="#exampleModal" style="color: #007185; font-size: 14px; background: none; border: none;">
                                        <i class="far fa-comment-alt" style="margin-right: 5px;"></i> Contact Seller
                                    </button>
                                </div>
                            </div>
                        </form>
                        <p style="font-size: 14px; color: #565959; margin-top: 15px;">
                            <strong>Brand:</strong> {{ $product->brand->name }}
                        </p>
                    </div>
                </div>
                <!-- Purchase Box (Sticky) -->
                <div class="col-xl-3 col-lg-3 d-none d-lg-block">
                    <div class="wsus__pro_purchase_box" style="background: #fff; border: 1px solid #e7e7e7; border-radius: 8px; padding: 20px; position: sticky; top: 20px;">
                        <p style="font-size: 14px; color: #0f1111; margin-bottom: 10px;">
                            <span style="color: {{ $product->qty > 0 ? '#007600' : '#b12704' }};" class="stock-status">
                                {{ $product->qty > 0 ? 'In Stock' : 'Out of Stock' }}
                            </span>
                        </p>
                        <p style="font-size: 14px; color: #0f1111; margin-bottom: 10px;">
                            FREE delivery: <strong>{{ $estimatedDelivery ?? 'Not available' }}</strong>
                        </p>
                        <button type="button" class="add_cart" style="background: #ffd814; border: 1px solid #f7ca00; color: #0f1111; padding: 10px; border-radius: 25px; font-size: 14px; font-weight: 600; cursor: pointer; width: 100%; margin-bottom: 10px;">
                            Add to Cart
                        </button>
                        <button type="button" class="buy_now" style="background: #f7ca00; border: 1px solid #f7ca00; color: #0f1111; padding: 10px; border-radius: 25px; font-size: 14px; font-weight: 600; cursor: pointer; width: 100%;">
                            Buy Now
                        </button>
                    </div>
                </div>
            </div>
            <!-- Tabs Section -->
            <div class="row" style="margin-top: 30px;">
                <div class="col-xl-12">
                    <div class="wsus__pro_det_description" style="background: #fff; padding: 20px; border: 1px solid #e7e7e7; border-radius: 8px;">
                        <ul class="nav nav-tabs" id="pills-tab3" role="tablist" style="border-bottom: 1px solid #e7e7e7;">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-home-tab7" data-bs-toggle="tab" data-bs-target="#pills-home22" type="button" role="tab" style="font-size: 16px; font-weight: 600; color: #0f1111; padding: 10px 20px;">Product Description</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-contact-tab" data-bs-toggle="tab" data-bs-target="#pills-contact" type="button" role="tab" style="font-size: 16px; font-weight: 600; color: #0f1111; padding: 10px 20px;">About Seller</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-contact-tab2" data-bs-toggle="tab" data-bs-target="#pills-contact2" type="button" role="tab" style="font-size: 16px; font-weight: 600; color: #0f1111; padding: 10px 20px;">Customer Reviews</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="pills-tabContent4" style="padding: 20px 0;">
                            <!-- Description Tab -->
                            <div class="tab-pane fade show active" id="pills-home22" role="tabpanel">
                                <div class="wsus__description_area" style="font-size: 14px; color: #0f1111; line-height: 1.5;">
                                    <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 15px;">About This Item</h3>
                                    {!! $product->short_description !!}
                                    <hr style="border-top: 1px solid #e7e7e7; margin: 20px 0;">
                                    {!! $product->long_description !!}
                                </div>
                            </div>
                            <!-- Vendor Info Tab -->
                            <div class="tab-pane fade" id="pills-contact" role="tabpanel">
                                <div class="wsus__pro_det_vendor">
                                    <div class="row">
                                        <div class="col-xl-6 col-md-6">
                                            <img src="{{ asset($product->vendor->banner) }}" alt="vendor" class="img-fluid w-100" style="border-radius: 8px;">
                                        </div>
                                        <div class="col-xl-6 col-md-6 mt-4 mt-md-0">
                                            <h4 style="font-size: 18px; font-weight: 600; color: #0f1111; margin-bottom: 10px;">{{ $product->vendor->user->name }}</h4>
                                            <p style="font-size: 14px; color: #565959; margin-bottom: 10px;">
                                                <strong>Store Name:</strong> {{ $product->vendor->shop_name }}
                                            </p>
                                            <p style="font-size: 14px; color: #565959; margin-bottom: 10px;">
                                                <strong>Address:</strong> {{ $product->vendor->address }}
                                            </p>
                                            <p style="font-size: 14px; color: #565959; margin-bottom: 10px;">
                                                <strong>Phone:</strong> {{ $product->vendor->phone }}
                                            </p>
                                            <p style="font-size: 14px; color: #565959; margin-bottom: 10px;">
                                                <strong>Email:</strong> {{ $product->vendor->email }}
                                            </p>
                                            <a href="" style="color: #007185; font-size: 14px; font-weight: 600; text-decoration: none;">Visit Store</a>
                                        </div>
                                        <div class="col-xl-12 mt-4">
                                            <div style="font-size: 14px; color: #0f1111; line-height: 1.5;">
                                                {!! $product->vendor->description !!}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Reviews Tab -->
                            <div class="tab-pane fade" id="pills-contact2" role="tabpanel">
                                <div class="wsus__pro_det_review" id="reviews">
                                    <h3 style="font-size: 18px; font-weight: 600; color: #0f1111; margin-bottom: 20px;">Customer Reviews ({{ count($reviews) }})</h3>
                                    <div class="row">
                                        <div class="col-xl-8 col-lg-7">
                                            @foreach ($reviews as $review)
                                                <div class="wsus__main_comment" style="border-bottom: 1px solid #e7e7e7; padding: 15px 0;">
                                                    <div style="display: flex; gap: 15px;">
                                                        <img src="{{ asset($review->user->image) }}" alt="user" style="width: 40px; height: 40px; border-radius: 50%;">
                                                        <div>
                                                            <h6 style="font-size: 14px; font-weight: 600; color: #0f1111; margin-bottom: 5px;">
                                                                {{ $review->user->name }}
                                                                <span style="font-size: 12px; color: #ffa41c;">
                                                                    @for ($i = 1; $i <= 5; $i++)
                                                                        @if ($i <= $review->rating)
                                                                            <i class="fas fa-star"></i>
                                                                        @else
                                                                            <i class="far fa-star"></i>
                                                                        @endif
                                                                    @endfor
                                                                </span>
                                                            </h6>
                                                            <span style="font-size: 12px; color: #565959;">{{ date('d M Y', strtotime($review->created_at)) }}</span>
                                                            <p style="font-size: 14px; color: #0f1111; margin-top: 5px;">{{ $review->review }}</p>
                                                            @if (count($review->productReviewGalleries) > 0)
                                                                <div style="display: flex; gap: 10px; margin-top: 10px;">
                                                                    @foreach ($review->productReviewGalleries as $image)
                                                                        <img src="{{ asset($image->image) }}" alt="review image" style="max-width: 80px; border-radius: 4px;">
                                                                    @endforeach
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                            @if ($reviews->hasPages())
                                                <div style="margin-top: 20px;">
                                                    {{ $reviews->links('pagination::bootstrap-5') }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-xl-4 col-lg-5 mt-4 mt-lg-0">
                                            @auth
                                                @php
                                                    $isBrought = false;
                                                    $orders = \App\Models\Order::where(['user_id' => auth()->user()->id, 'order_status' => 'delivered'])->get();
                                                    foreach ($orders as $order) {
                                                        $existItem = $order->orderProducts()->where('product_id', $product->id)->first();
                                                        if ($existItem) {
                                                            $isBrought = true;
                                                        }
                                                    }
                                                @endphp
                                                @if ($isBrought)
                                                    <div class="wsus__post_comment" style="background: #fff; border: 1px solid #e7e7e7; border-radius: 8px; padding: 20px;">
                                                        <h4 style="font-size: 18px; font-weight: 600; color: #0f1111; margin-bottom: 15px;">Write a Review</h4>
                                                        <form action="{{ route('user.review.create') }}" enctype="multipart/form-data" method="POST">
                                                            @csrf
                                                            <div style="margin-bottom: 15px;">
                                                                <label style="font-size: 14px; font-weight: 600; color: #0f1111;">Rating:</label>
                                                                <select name="rating" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                                                                    <option value="">Select Rating</option>
                                                                    @for ($i = 1; $i <= 5; $i++)
                                                                        <option value="{{ $i }}">{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                                                                    @endfor
                                                                </select>
                                                            </div>
                                                            <div style="margin-bottom: 15px;">
                                                                <label style="font-size: 14px; font-weight: 600; color: #0f1111;">Your Review:</label>
                                                                <textarea name="review" required rows="4" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;"></textarea>
                                                            </div>
                                                            <div style="margin-bottom: 15px;">
                                                                <label style="font-size: 14px; font-weight: 600; color: #0f1111;">Upload Images (Optional):</label>
                                                                <input type="file" name="images[]" multiple accept="image/*" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                                                            </div>
                                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                            <input type="hidden" name="vendor_id" value="{{ $product->vendor_id }}">
                                                            <button type="submit" style="background: #ffd814; border: 1px solid #f7ca00; color: #0f1111; padding: 10px; border-radius: 25px; font-size: 14px; font-weight: 600; cursor: pointer; width: 100%;">Submit Review</button>
                                                        </form>
                                                    </div>
                                                @endif
                                            @endauth
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
        PRODUCT DETAILS END
    ==============================-->

    <!-- Modal for Contact Seller -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Contact Seller</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('user.send-message') }}" class="message_modal">
                        @csrf
                        <div class="mb-3">
                            <label for="message" class="form-label" style="font-size: 14px; font-weight: 600; color: #0f1111;">Message</label>
                            <textarea name="message" class="form-control message-box" rows="5" style="border: 1px solid #ddd; border-radius: 4px;"></textarea>
                            <input type="hidden" name="receiver_id" value="{{ $product->vendor->user_id }}">
                        </div>
                        <button type="submit" class="btn send-button" style="background: #ffd814; border: 1px solid #f7ca00; color: #0f1111; padding: 10px; border-radius: 25px; font-size: 14px; font-weight: 600; width: 100%;">Send</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function(){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Toggle rental options
            $('#purchase_type').on('change', function() {
                if ($(this).val() === 'rent') {
                    $('#rental_options').show();
                } else {
                    $('#rental_options').hide();
                }
            });

            // Add to cart
            $('.shopping-cart-form').on('submit', function(e) {
                e.preventDefault();
                let formData = $(this).serialize();
                $.ajax({
                    method: 'POST',
                    url: '{{ route("cart.add-to-cart") }}',
                    data: formData,
                    beforeSend: function() {
                        $('.add_cart').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...');
                    },
                    success: function(response) {
                        $('.add_cart').prop('disabled', false).html('Add to Cart');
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
                        $('.add_cart').prop('disabled', false).html('Add to Cart');
                        toastr.error(xhr.responseJSON.message);
                    }
                });
            });

            // Buy now (optional: redirect to checkout)
            $('.buy_now').on('click', function(e) {
                e.preventDefault();
                let formData = $('.shopping-cart-form').serialize();
                $.ajax({
                    method: 'POST',
                    url: '{{ route("cart.add-to-cart") }}',
                    data: formData,
                    success: function(response) {
                        window.location.href = '';
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON.message);
                    }
                });
            });

            // Send message
            $('.message_modal').on('submit', function(e) {
                e.preventDefault();
                let formData = $(this).serialize();
                $.ajax({
                    method: 'POST',
                    url: '{{ route("user.send-message") }}',
                    data: formData,
                    beforeSend: function() {
                        $('.send-button').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sending...').prop('disabled', true);
                    },
                    success: function(response) {
                        $('.message-box').val('');
                        $('.modal-body').append(`<div class="alert alert-success mt-2"><a href="{{ route('user.messages.index') }}" class="text-primary">Click here</a> to view messages.</div>`);
                        toastr.success(response.message);
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON.message);
                    },
                    complete: function() {
                        $('.send-button').html('Send').prop('disabled', false);
                    }
                });
            });

            // Update stock display based on rental period
            $('#rental_period').on('change', function() {
                let rentalPeriod = $(this).val();
                let productId = $('input[name="product_id"]').val();
                if (rentalPeriod) {
                    $.ajax({
                        method: 'GET',
                        url: '{{ route("product.get-stock") }}',
                        data: { product_id: productId, rental_period: rentalPeriod },
                        success: function(data) {
                            $('.stock-qty').text(`(${data.qty} available)`);
                            $('.stock-status').text(data.qty > 0 ? 'In Stock' : 'Out of Stock').css('color', data.qty > 0 ? '#007600' : '#b12704');
                        },
                        error: function() {
                            toastr.error('Unable to fetch stock information.');
                        }
                    });
                } else {
                    $('.stock-qty').text(`({{ $product->qty }} available)`);
                    $('.stock-status').text({{ $product->qty > 0 ? "'In Stock'" : "'Out of Stock'" }}).css('color', {{ $product->qty > 0 ? "'#007600'" : "'#b12704'" }});
                }
            });

            // Add to wishlist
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
                        toastr.error(xhr.responseJSON.message);
                    }
                });
            });
        });
    </script>
@endpush