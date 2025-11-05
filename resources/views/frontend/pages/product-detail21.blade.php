

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Swiper.js CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- Toastr CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        .swiper-thumbs .swiper-slide {
            opacity: 0.4;
            cursor: pointer;
            transition: opacity 0.3s ease;
        }
        .swiper-thumbs .swiper-slide:hover, .swiper-thumbs .swiper-slide-thumb-active {
            opacity: 1;
        }
        .tf-image-zoom:hover {
            transform: scale(1.05);
        }
        .variant-picker-label-value, .size-btn:hover, .size-btn.active {
            background: #2874f0;
            color: #fff;
            border-color: #2874f0;
        }
        .btn-onsurface, .buy_now {
            transition: background 0.3s ease, transform 0.2s ease;
        }
        .btn-onsurface:hover, .buy_now:hover {
            background: #fb641b !important;
            transform: scale(1.05);
        }
        .sticky-top {
            top: 20px;
        }
    </style>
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
    <section class="py-8">
      <div class="container mx-auto px-4">
          <div class="flex flex-col md:flex-row gap-6">
              <!-- Image Gallery -->
              <div class="md:w-1/2">
                  <div class="sticky-top">
                      <div class="thumbs-slider">
                          <!-- Main Swiper -->
                          <div class="swiper tf-product-media-main mb-4" id="gallery-swiper-started">
                              <div class="swiper-wrapper">
                                  <div class="swiper-slide">
                                      <a href="{{ asset($product->thumb_image) }}" target="_blank" class="block relative overflow-hidden rounded-lg">
                                          <img class="tf-image-zoom w-full h-96 object-contain transition-all duration-300 lazyload" 
                                               data-src="{{ asset($product->thumb_image) }}" 
                                               src="{{ asset($product->thumb_image) }}" 
                                               alt="{{ $product->name }}" />
                                      </a>
                                  </div>
                                  @foreach ($product->productImageGalleries as $productImage)
                                      <div class="swiper-slide">
                                          <a href="{{ asset($productImage->image) }}" target="_blank" class="block relative overflow-hidden rounded-lg">
                                              <img class="tf-image-zoom w-full h-96 object-contain transition-all duration-300 lazyload" 
                                                   data-src="{{ asset($productImage->image) }}" 
                                                   src="{{ asset($productImage->image) }}" 
                                                   alt="{{ $product->name }}" />
                                          </a>
                                      </div>
                                  @endforeach
                              </div>
                          </div>
                          <!-- Thumbs Swiper -->
                          <div class="swiper tf-product-media-thumbs" data-direction="horizontal">
                              <div class="swiper-wrapper">
                                  <div class="swiper-slide">
                                      <div class="item">
                                          <img class="w-full h-20 object-contain rounded-md lazyload" 
                                               data-src="{{ asset($product->thumb_image) }}" 
                                               src="{{ asset($product->thumb_image) }}" 
                                               alt="{{ $product->name }}" />
                                      </div>
                                  </div>
                                  @foreach ($product->productImageGalleries as $productImage)
                                      <div class="swiper-slide">
                                          <div class="item">
                                              <img class="w-full h-20 object-contain rounded-md lazyload" 
                                                   data-src="{{ asset($productImage->image) }}" 
                                                   src="{{ asset($productImage->image) }}" 
                                                   alt="{{ $product->name }}" />
                                          </div>
                                      </div>
                                  @endforeach
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
              <!-- Product Info -->
              <div class="md:w-1/2 bg-orange-50 rounded-lg p-6 sticky-top">
                  <div class="tf-product-info-wrap">
                      <div class="tf-product-info-list">
                          <div class="tf-product-info-heading">
                              <h4 class="text-2xl font-bold text-gray-800 mb-4">{{ $product->name }}</h4>
                              <div class="flex items-center gap-2 mb-3">
                                  @php
                                      $avgRating = $product->reviews()->avg('rating');
                                      $fullRating = round($avgRating);
                                  @endphp
                                  @for ($i = 1; $i <= 5; $i++)
                                      @if ($i <= $fullRating)
                                          <i class="fas fa-star text-yellow-400 text-sm"></i>
                                      @else
                                          <i class="far fa-star text-gray-300 text-sm"></i>
                                      @endif
                                  @endfor
                                  <a href="#reviews" class="text-sm text-blue-600 hover:underline">{{ count($product->reviews) }} ratings</a>
                              </div>
                              <div class="flex items-center gap-2 mb-4">
                                  <svg width="20" height="20" viewBox="0 0 20 20" fill="#DC9056">
                                      <path d="M16.7076 9.80077L7.95759 19.1758C7.86487 19.2747 7.74247 19.3408 7.60888 19.3641C7.47528 19.3874 7.33773 19.3666 7.21699 19.3049C7.09625 19.2432 6.99886 19.1438 6.93953 19.0219C6.88019 18.8999 6.86213 18.762 6.88806 18.6289L8.03338 12.9L3.53103 11.2094C3.43434 11.1732 3.34811 11.1136 3.28005 11.036C3.21199 10.9584 3.16422 10.8651 3.14101 10.7645C3.11779 10.6639 3.11986 10.5591 3.14702 10.4595C3.17418 10.3599 3.22559 10.2686 3.29666 10.1937L12.0467 0.818744C12.1394 0.719788 12.2618 0.653675 12.3954 0.630383C12.529 0.60709 12.6665 0.627882 12.7873 0.68962C12.908 0.751359 13.0054 0.850694 13.0647 0.972636C13.1241 1.09458 13.1421 1.23251 13.1162 1.36562L11.9677 7.10077L16.4701 8.78906C16.5661 8.82547 16.6516 8.88496 16.7191 8.96228C16.7867 9.0396 16.8341 9.13236 16.8573 9.23237C16.8805 9.33237 16.8786 9.43655 16.852 9.53569C16.8253 9.63482 16.7747 9.72587 16.7045 9.80077H16.7076Z"/>
                                  </svg>
                                  <span class="text-sm text-gray-600">{{ $product->sold ?? 0 }} sold in last 32 hours</span>
                              </div>
                          </div>
                          <div class="tf-product-info-desc mt-4">
                              <div class="flex items-center gap-3 mb-4">
                                  @if (checkDiscount($product))
                                      <span class="text-2xl font-bold text-red-600">{{ $settings->currency_icon }}{{ number_format($product->offer_price, 2) }}</span>
                                      <del class="text-sm text-gray-500">{{ $settings->currency_icon }}{{ number_format($product->price, 2) }}</del>
                                      <span class="text-xs text-red-600 font-bold">
                                          -{{ round(($product->price - $product->offer_price) / $product->price * 100) }}%
                                      </span>
                                  @else
                                      <span class="text-2xl font-bold text-gray-800">{{ $settings->currency_icon }}{{ number_format($product->price, 2) }}</span>
                                  @endif
                              </div>
                              <p class="text-sm text-gray-700 mb-4">{!! $product->short_description !!}</p>
                              @if ($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months)
                                  <p class="text-sm text-gray-600 mb-4">
                                      Rent:
                                      @if ($product->rent_price_1_month)
                                          <span class="mr-2">1 Month: {{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month, 2) }}</span>
                                      @endif
                                      @if ($product->rent_price_6_months)
                                          <span class="mr-2">6 Months: {{ $settings->currency_icon }}{{ number_format($product->rent_price_6_months, 2) }}</span>
                                      @endif
                                      @if ($product->rent_price_12_months)
                                          <span>12 Months: {{ $settings->currency_icon }}{{ number_format($product->rent_price_12_months, 2) }}</span>
                                      @endif
                                  </p>
                              @endif
                          </div>
                          <form class="shopping-cart-form space-y-4">
                              <input type="hidden" name="product_id" value="{{ $product->id }}">
                              <!-- Purchase Type -->
                              @if ($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months)
                                  <div class="variant-picker-item">
                                      <div class="text-sm font-semibold text-gray-700 mb-2">
                                          Purchase Type: <span class="variant-picker-label-value">Buy</span>
                                      </div>
                                      <div class="flex gap-3 flex-wrap">
                                          <input id="purchase-buy" type="radio" name="purchase_type" value="buy" checked class="hidden" />
                                          <label for="purchase-buy" class="size-btn px-4 py-2 border border-gray-300 rounded-md text-sm cursor-pointer hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all duration-200" data-value="Buy">
                                              Buy
                                          </label>
                                          <input id="purchase-rent" type="radio" name="purchase_type" value="rent" class="hidden" />
                                          <label for="purchase-rent" class="size-btn px-4 py-2 border border-gray-300 rounded-md text-sm cursor-pointer hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all duration-200" data-value="Rent">
                                              Rent
                                          </label>
                                      </div>
                                  </div>
                                  <!-- Rental Options -->
                                  <div class="variant-picker-item" id="rental_options" style="display: none;">
                                      <div class="text-sm font-semibold text-gray-700 mb-2">
                                          Rental Period: <span class="variant-picker-label-value">Select</span>
                                      </div>
                                      <div class="flex gap-3 flex-wrap">
                                          @if ($product->rent_price_1_month)
                                              <input type="radio" name="rental_period" id="rental-1-month" value="1_month" class="hidden" />
                                              <label for="rental-1-month" class="size-btn px-4 py-2 border border-gray-300 rounded-md text-sm cursor-pointer hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all duration-200" 
                                                     data-value="1 Month" data-price="{{ number_format($product->rent_price_1_month, 2) }}">
                                                  1 Month ({{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month, 2) }})
                                              </label>
                                          @endif
                                          @if ($product->rent_price_6_months)
                                              <input type="radio" name="rental_period" id="rental-6-months" value="6_months" class="hidden" />
                                              <label for="rental-6-months" class="size-btn px-4 py-2 border border-gray-300 rounded-md text-sm cursor-pointer hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all duration-200" 
                                                     data-value="6 Months" data-price="{{ number_format($product->rent_price_6_months, 2) }}">
                                                  6 Months ({{ $settings->currency_icon }}{{ number_format($product->rent_price_6_months, 2) }})
                                              </label>
                                          @endif
                                          @if ($product->rent_price_12_months)
                                              <input type="radio" name="rental_period" id="rental-12-months" value="12_months" class="hidden" />
                                              <label for="rental-12-months" class="size-btn px-4 py-2 border border-gray-300 rounded-md text-sm cursor-pointer hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all duration-200" 
                                                     data-value="12 Months" data-price="{{ number_format($product->rent_price_12_months, 2) }}">
                                                  12 Months ({{ $settings->currency_icon }}{{ number_format($product->rent_price_12_months, 2) }})
                                              </label>
                                          @endif
                                      </div>
                                      <div class="text-danger rental-error hidden text-xs mt-1">Please select a rental period.</div>
                                  </div>
                              @endif
                              <!-- Variants -->
                              @foreach ($product->variants as $variant)
                                  @if ($variant->status != 0)
                                      <div class="variant-picker-item">
                                          <div class="text-sm font-semibold text-gray-700 mb-2">
                                              {{ $variant->name }}: <span class="variant-picker-label-value">{{ $variant->productVariantItems->where('is_default', 1)->first()->name ?? 'Select' }}</span>
                                          </div>
                                          <div class="flex gap-3 flex-wrap">
                                              @foreach ($variant->productVariantItems as $variantItem)
                                                  @if ($variantItem->status != 0)
                                                      <input type="radio" name="variants_items[{{ $variant->id }}]" id="variant-{{ $variantItem->id }}" value="{{ $variantItem->id }}" {{ $variantItem->is_default == 1 ? 'checked' : '' }} class="hidden" />
                                                      <label for="variant-{{ $variantItem->id }}" class="size-btn px-4 py-2 border border-gray-300 rounded-md text-sm cursor-pointer hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all duration-200" 
                                                             data-value="{{ $variantItem->name }}" data-price="{{ number_format($variantItem->price, 2) }}">
                                                          {{ $variantItem->name }} (+{{ $settings->currency_icon }}{{ number_format($variantItem->price, 2) }})
                                                      </label>
                                                  @endif
                                              @endforeach
                                          </div>
                                      </div>
                                  @endif
                              @endforeach
                              <!-- Quantity -->
                              <div class="tf-product-info-quantity">
                                  <div class="text-sm font-semibold text-gray-700 mb-2">Quantity:</div>
                                  <div class="flex items-center gap-2">
                                      <span class="btn-quantity btn-decrease px-3 py-2 border border-gray-300 rounded-md cursor-pointer hover:bg-gray-200">-</span>
                                      <input class="quantity-product w-16 text-center border border-gray-300 rounded-md py-2 text-sm" type="text" name="qty" value="1" min="1" max="{{ $product->qty > 100 ? 100 : $product->qty }}" />
                                      <span class="btn-quantity btn-increase px-3 py-2 border border-gray-300 rounded-md cursor-pointer hover:bg-gray-200">+</span>
                                  </div>
                              </div>
                              <!-- Buttons -->
                              <div class="flex flex-col gap-3">
                                  <div class="flex items-center gap-3">
                                      <button type="submit" class="tf-btn btn-onsurface flex-grow py-3 rounded-full text-sm font-semibold text-gray-800 bg-yellow-400 border border-yellow-500 hover:bg-orange-500">
                                          <span>Add to Cart - </span>
                                          <span class="tf-qty-price total-price">{{ $settings->currency_icon }}{{ number_format(checkDiscount($product) ? $product->offer_price : $product->price, 2) }}</span>
                                      </button>
                                      <a href="javascript:;" class="add_to_wishlist p-2 rounded-full bg-white shadow-md flex items-center justify-center hover:bg-blue-600 hover:text-white" data-id="{{ $product->id }}">
                                          <i class="far fa-heart text-red-500 text-lg"></i>
                                      </a>
                                      <button type="button" class="p-2 rounded-full bg-white shadow-md flex items-center justify-center hover:bg-blue-600 hover:text-white" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                          <i class="far fa-question-circle text-blue-600 text-lg"></i>
                                      </button>
                                  </div>
                                  <button type="button" class="tf-btn btn-primary w-full py-3 rounded-full text-sm font-semibold text-gray-800 bg-yellow-300 border border-yellow-400 buy_now hover:bg-orange-500">Buy it Now</button>
                              </div>
                          </form>
                      </div>
                  </div>
              </div>
          </div>
          <!-- Sticky Add to Cart (Mobile) -->
          <div class="tf-sticky-btn-atc md:hidden fixed bottom-0 left-0 right-0 bg-orange-50 p-4 shadow-lg">
              <div class="container mx-auto">
                  <form class="form-sticky-atc shopping-cart-form">
                      <div class="flex items-center gap-4">
                          <div class="w-16">
                              <img class="lazyload rounded-md" data-src="{{ asset($product->thumb_image) }}" src="{{ asset($product->thumb_image) }}" alt="{{ $product->name }}" />
                          </div>
                          <div class="flex-grow">
                              <div class="text-base font-semibold text-gray-800">{{ $product->name }}</div>
                              <div class="text-sm text-gray-600">
                                  <span class="stock-status">{{ $product->qty > 0 ? 'In Stock' : 'Out of Stock' }}</span> 
                                  (<span class="stock-qty">{{ $product->qty }}</span> available)
                              </div>
                              <div class="text-base font-bold text-red-600 tf-qty-price total-price">
                                  {{ $settings->currency_icon }}{{ number_format(checkDiscount($product) ? $product->offer_price : $product->price, 2) }}
                              </div>
                          </div>
                      </div>
                      <div class="flex items-center gap-4 mt-4">
                          <div class="flex items-center gap-2">
                              <span class="text-sm font-semibold text-gray-700">Quantity:</span>
                              <div class="flex gap-2">
                                  <span class="btn-quantity minus-btn px-3 py-2 border border-gray-300 rounded-md cursor-pointer hover:bg-gray-200">-</span>
                                  <input type="text" name="qty" value="1" min="1" max="{{ $product->qty > 100 ? 100 : $product->qty }}" class="w-16 text-center border border-gray-300 rounded-md py-2 text-sm" />
                                  <span class="btn-quantity plus-btn px-3 py-2 border border-gray-300 rounded-md cursor-pointer hover:bg-gray-200">+</span>
                              </div>
                          </div>
                          <button type="submit" class="tf-btn btn-onsurface flex-grow py-3 rounded-lg text-sm font-semibold text-gray-800 bg-yellow-400 border border-yellow-500 hover:bg-orange-500">
                              Add To Cart
                          </button>
                      </div>
                      <input type="hidden" name="product_id" value="{{ $product->id }}">
                      <!-- Hidden Rental and Variant Fields -->
                      @if ($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months)
                          <input type="hidden" name="purchase_type" value="buy">
                          <input type="hidden" name="rental_period" id="rental_period_hidden">
                      @endif
                      @foreach ($product->variants as $variant)
                          @if ($variant->status != 0)
                              <select name="variants_items[{{ $variant->id }}]" class="hidden">
                                  @foreach ($variant->productVariantItems as $variantItem)
                                      @if ($variantItem->status != 0)
                                          <option value="{{ $variantItem->id }}" {{ $variantItem->is_default == 1 ? 'selected' : '' }}>
                                              {{ $variantItem->name }} ({{ $settings->currency_icon }}{{ $variantItem->price }})
                                          </option>
                                      @endif
                                  @endforeach
                              </select>
                          @endif
                      @endforeach
                  </form>
              </div>
          </div>
      </div>
  </section>
        <!--============================
    PRODUCT TABS START
=============================-->
<section class="flat-spacing" style="padding: 20px 0;">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="widget-tabs style-1" style="background: #fff; border: 1px solid #e7e7e7; border-radius: 8px; padding: 20px;">
                    <ul class="widget-menu-tab" style="display: flex; border-bottom: 1px solid #e7e7e7; margin-bottom: 20px;">
                        <li class="item-title active">
                            <span class="inner" style="font-size: 16px; font-weight: 600; color: #0f1111; padding: 10px 20px; cursor: pointer;">Description</span>
                        </li>
                        <li class="item-title">
                            <span class="inner" style="font-size: 16px; font-weight: 600; color: #0f1111; padding: 10px 20px; cursor: pointer;">Vendor Info</span>
                        </li>
                        <li class="item-title">
                            <span class="inner" style="font-size: 16px; font-weight: 600; color: #0f1111; padding: 10px 20px; cursor: pointer;">Customer Reviews</span>
                        </li>
                        <li class="item-title">
                            <span class="inner" style="font-size: 16px; font-weight: 600; color: #0f1111; padding: 10px 20px; cursor: pointer;">Shipping & Returns</span>
                        </li>
                        <li class="item-title">
                            <span class="inner" style="font-size: 16px; font-weight: 600; color: #0f1111; padding: 10px 20px; cursor: pointer;">Return Policies</span>
                        </li>
                    </ul>
                    <div class="widget-content-tab">
                        <!-- Description Tab -->
                        <div class="widget-content-inner active">
                            <div class="tab-description" style="font-size: 14px; color: #0f1111; line-height: 1.5;">
                                <div class="right">
                                    <h6 class="mb_12" style="font-size: 18px; font-weight: 600; margin-bottom: 15px;">About This Item</h6>
                                    {!! $product->short_description !!}
                                </div>
                                <div class="left" style="margin-top: 20px;">
                                    <h6 class="mb_12" style="font-size: 18px; font-weight: 600; margin-bottom: 15px;">Product Details</h6>
                                    {!! $product->long_description !!}
                                </div>
                            </div>
                        </div>
                        <!-- Vendor Info Tab -->
                        <div class="widget-content-inner">
                            <div class="tab-vendor">
                                <div class="row">
                                    <div class="col-xl-6 col-md-6">
                                        <img src="{{ asset($product->vendor->banner) }}" alt="vendor" class="img-fluid w-100" style="border-radius: 8px;">
                                    </div>
                                    <div class="col-xl-6 col-md-6 mt-4 mt-md-0">
                                        <h6 class="mb_12" style="font-size: 18px; font-weight: 600; color: #0f1111;">{{ $product->vendor->user->name }}</h6>
                                        <ul class="list-text" style="list-style: none; padding: 0;">
                                            <li class="text-body-default mb_8" style="font-size: 14px; color: #565959;">
                                                Store Name: <span class="text_secondary" style="color: #0f1111;">{{ $product->vendor->shop_name }}</span>
                                            </li>
                                            <li class="text-body-default mb_8" style="font-size: 14px; color: #565959;">
                                                Address: <span class="text_secondary" style="color: #0f1111;">{{ $product->vendor->address }}</span>
                                            </li>
                                            <li class="text-body-default mb_8" style="font-size: 14px; color: #565959;">
                                                Phone: <span class="text_secondary" style="color: #0f1111;">{{ $product->vendor->phone }}</span>
                                            </li>
                                            <li class="text-body-default mb_8" style="font-size: 14px; color: #565959;">
                                                Email: <span class="text_secondary" style="color: #0f1111;">{{ $product->vendor->email }}</span>
                                            </li>
                                        </ul>
                                        <a href="" class="link text-secondary text-decoration-underline" style="color: #007185; font-size: 14px; font-weight: 600;">Visit Store</a>
                                    </div>
                                    <div class="col-xl-12 mt-4">
                                        <p class="text_secondary" style="font-size: 14px; color: #0f1111; line-height: 1.5;">
                                            {!! $product->vendor->description !!}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Customer Reviews Tab -->
                        <div class="widget-content-inner">
                            <div class="tab-reviews write-cancel-review-wrap">
                                <div class="tab-reviews-heading">
                                    <div class="top">
                                        <div class="text-center">
                                            @php
                                                $avgRating = $product->reviews()->avg('rating') ?? 0;
                                                $ratingCounts = $product->reviews()->groupBy('rating')->selectRaw('rating, count(*) as count')->pluck('count', 'rating')->toArray();
                                                $totalReviews = count($reviews);
                                            @endphp
                                            <div class="number text-display" style="font-size: 24px; font-weight: 700; color: #0f1111;">{{ number_format($avgRating, 1) }}</div>
                                            <div class="list-star" style="color: #ffa41c; font-size: 14px;">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= round($avgRating))
                                                        <i class="fas fa-star"></i>
                                                    @else
                                                        <i class="far fa-star"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                            <p style="font-size: 14px; color: #565959;">({{ $totalReviews }} Ratings)</p>
                                        </div>
                                        <div class="rating-score" style="margin-top: 15px;">
                                            @for ($i = 5; $i >= 1; $i--)
                                                @php
                                                    $count = $ratingCounts[$i] ?? 0;
                                                    $percentage = $totalReviews > 0 ? ($count / $totalReviews * 100) : 0;
                                                @endphp
                                                <div class="item" style="display: flex; align-items: center; gap: 10px; margin-bottom: 5px;">
                                                    <div class="number-1 text-caption-1" style="font-size: 14px;">{{ $i }}</div>
                                                    <i class="fas fa-star" style="color: #ffa41c; font-size: 12px;"></i>
                                                    <div class="line-bg" style="width: 100px; height: 8px; background: #e7e7e7; border-radius: 4px;">
                                                        <div style="width: {{ $percentage }}%; height: 100%; background: #ffa41c; border-radius: 4px;"></div>
                                                    </div>
                                                    <div class="number-2 text-caption-1" style="font-size: 14px;">{{ $count }}</div>
                                                </div>
                                            @endfor
                                        </div>
                                    </div>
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
                                            <div style="margin-top: 15px;">
                                                <button class="tf-btn btn-white has-border radius-4 btn-write-review" style="border: 1px solid #ddd; padding: 8px 16px; font-size: 14px; color: #0f1111; background: #fff; border-radius: 25px;">Write a review</button>
                                            </div>
                                        @endif
                                    @endauth
                                </div>
                                <div class="reply-comment style-1 cancel-review-wrap" style="margin-top: 20px;">
                                    <div class="d-flex mb_24 gap-20 align-items-center justify-content-between flex-wrap">
                                        <h4 style="font-size: 18px; font-weight: 600; color: #0f1111;">{{ count($reviews) }} Comments</h4>
                                        <div class="d-flex align-items-center gap-12">
                                            <div class="text-caption-1" style="font-size: 14px; color: #565959;">Sort by:</div>
                                            <div class="tf-dropdown-sort" data-bs-toggle="dropdown">
                                                <div class="btn-select" style="border: 1px solid #ddd; padding: 5px 10px; border-radius: 4px;">
                                                    <span class="text-sort-value" style="font-size: 14px;">Most Recent</span>
                                                    <span class="icon icon-down"></span>
                                                </div>
                                                <div class="dropdown-menu">
                                                    <div class="select-item active">
                                                        <span class="text-value-item">Most Recent</span>
                                                    </div>
                                                    <div class="select-item">
                                                        <span class="text-value-item">Oldest</span>
                                                    </div>
                                                    <div class="select-item">
                                                        <span class="text-value-item">Most Popular</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="reply-comment-wrap">
                                        @foreach ($reviews as $review)
                                            <div class="reply-comment-item" style="margin-bottom: 20px;">
                                                <div class="user" style="display: flex; gap: 15px;">
                                                    <div class="image">
                                                        <img src="{{ asset($review->user->image) }}" alt="user" style="width: 40px; height: 40px; border-radius: 50%;">
                                                    </div>
                                                    <div>
                                                        <h6 style="font-size: 14px; font-weight: 600; color: #0f1111;">
                                                            <a href="#" class="link" style="color: #0f1111; text-decoration: none;">{{ $review->user->name }}</a>
                                                        </h6>
                                                        <div class="day text-secondary-2 text-caption-1" style="font-size: 12px; color: #565959;">
                                                            {{ date('d M Y', strtotime($review->created_at)) }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="list-star" style="color: #ffa41c; font-size: 12px; margin-top: 5px;">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        @if ($i <= $review->rating)
                                                            <i class="fas fa-star"></i>
                                                        @else
                                                            <i class="far fa-star"></i>
                                                        @endif
                                                    @endfor
                                                </div>
                                                <p class="text-secondary" style="font-size: 14px; color: #0f1111; margin-top: 5px;">{{ $review->review }}</p>
                                                @if (count($review->productReviewGalleries) > 0)
                                                    <div style="display: flex; gap: 10px; margin-top: 10px;">
                                                        @foreach ($review->productReviewGalleries as $image)
                                                            <img src="{{ asset($image->image) }}" alt="review image" style="max-width: 80px; border-radius: 4px;">
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                        @if ($reviews->hasPages())
                                            <div style="margin-top: 20px;">
                                                {{ $reviews->links('pagination::bootstrap-5') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                @auth
                                    @if ($isBrought)
                                        <form class="form-write-review write-review-wrap" action="{{ route('user.review.create') }}" enctype="multipart/form-data" method="POST" style="margin-top: 20px; display: none;">
                                            @csrf
                                            <div class="heading" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                                                <h4 style="font-size: 18px; font-weight: 600; color: #0f1111;">Write a review:</h4>
                                                <div class="list-rating-check" style="display: flex; gap: 5px;">
                                                    @for ($i = 5; $i >= 1; $i--)
                                                        <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" required />
                                                        <label for="star{{ $i }}" title="{{ $i }} stars" style="cursor: pointer; color: #ffa41c; font-size: 16px;">
                                                            <i class="fas fa-star"></i>
                                                        </label>
                                                    @endfor
                                                </div>
                                            </div>
                                            <div class="mb_32">
                                                <div class="mb_8" style="font-size: 14px; font-weight: 600; color: #0f1111;">Review Title</div>
                                                <fieldset class="mb_20">
                                                    <input class="form-control" type="text" placeholder="Give your review a title" name="title" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;" />
                                                </fieldset>
                                                <div class="mb_8" style="font-size: 14px; font-weight: 600; color: #0f1111;">Review</div>
                                                <fieldset class="d-flex mb_20">
                                                    <textarea class="form-control" rows="4" placeholder="Write your comment here" name="review" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;"></textarea>
                                                </fieldset>
                                                <div class="mb_20">
                                                    <div class="mb_8" style="font-size: 14px; font-weight: 600; color: #0f1111;">Upload Images (Optional):</div>
                                                    <input type="file" name="images[]" multiple accept="image/*" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
                                                </div>
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="vendor_id" value="{{ $product->vendor_id }}">
                                            </div>
                                            <div class="button-submit">
                                                <button class="tf-btn btn-onsurface radius-4" type="submit" style="background: #ffd814; border: 1px solid #f7ca00; color: #0f1111; padding: 10px 20px; border-radius: 25px; font-size: 14px; font-weight: 600;">Submit Review</button>
                                            </div>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                        <!-- Shipping & Returns Tab -->
                        <div class="widget-content-inner">
                            <div class="tab-shipping">
                                <div class="w-100" style="margin-bottom: 20px;">
                                    <h6 class="text-btn-uppercase mb_12" style="font-size: 16px; font-weight: 600; color: #0f1111;">We've got your back</h6>
                                    <p class="mb_12" style="font-size: 14px; color: #0f1111;">One delivery fee to most locations (check our Orders & Delivery page)</p>
                                    <p style="font-size: 14px; color: #0f1111;">Free returns within 14 days (excludes final sale and made-to-order items, face masks, and certain products containing hazardous or flammable materials, such as fragrances and aerosols)</p>
                                </div>
                                <div class="w-100" style="margin-bottom: 20px;">
                                    <h6 class="text-btn-uppercase mb_12" style="font-size: 16px; font-weight: 600; color: #0f1111;">Estimated delivery</h6>
                                    <p class="mb_6 font-2" style="font-size: 14px; color: #0f1111;">Express: {{ $estimatedDelivery ?? 'Not available' }}</p>
                                    <p class="font-2" style="font-size: 14px; color: #0f1111;">Sending from {{ $product->vendor->address ?? 'Vendor Location' }}</p>
                                </div>
                                <div class="w-100">
                                    <h6 class="text-btn-uppercase mb_12" style="font-size: 16px; font-weight: 600; color: #0f1111;">Need more information?</h6>
                                    <div>
                                        <a href="#" class="link text-secondary text-decoration-underline mb_6" style="font-size: 14px; color: #007185;">Orders & delivery</a>
                                    </div>
                                    <div>
                                        <a href="#" class="link text-secondary text-decoration-underline mb_6" style="font-size: 14px; color: #007185;">Returns & refunds</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Return Policies Tab -->
                        <div class="widget-content-inner">
                            <div class="tab-policies">
                                <h6 class="mb_12" style="font-size: 16px; font-weight: 600; color: #0f1111;">Return Policies</h6>
                                <p class="mb_12 text_secondary" style="font-size: 14px; color: #0f1111;">
                                    At {{ $settings->site_name ?? 'Rental Guru' }}, we stand behind the quality of our products. If you're not completely satisfied with your purchase, we offer hassle-free returns within 45 days of delivery.
                                </p>
                                <h6 class="mb_12" style="font-size: 16px; font-weight: 600; color: #0f1111;">Easy Exchanges or Refunds</h6>
                                <ul class="list-text type-disc mb_12 gap-6" style="list-style: disc; padding-left: 20px;">
                                    <li class="text_secondary" style="font-size: 14px; color: #0f1111;">Exchange your item for a different size, color, or style, or receive a full refund.</li>
                                    <li class="text_secondary" style="font-size: 14px; color: #0f1111;">All returned items must be unworn, in their original packaging, and with tags attached.</li>
                                </ul>
                                <h6 class="mb_12" style="font-size: 16px; font-weight: 600; color: #0f1111;">Simple Process</h6>
                                <ul class="list-text type-number" style="list-style: decimal; padding-left: 20px;">
                                    <li class="text_secondary" style="font-size: 14px; color: #0f1111;">Initiate your return online or contact our customer service team for assistance.</li>
                                    <li class="text_secondary" style="font-size: 14px; color: #0f1111;">Pack your item securely and include the original packing slip.</li>
                                    <li class="text_secondary" style="font-size: 14px; color: #0f1111;">Ship your return back to us using our prepaid shipping label.</li>
                                    <li class="text_secondary" style="font-size: 14px; color: #0f1111;">Once received, your refund will be processed promptly.</li>
                                </ul>
                                <p class="text_secondary" style="font-size: 14px; color: #0f1111;">
                                    For any questions or concerns regarding returns, don't hesitate to reach out to our dedicated customer service team. Your satisfaction is our priority.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--============================
    PRODUCT TABS END
=============================-->
        </div>
    </section>
         <!-- Related Products -->
         <section class="flat-spacing-7">
            <div class="container flat-animate-tab">
              <ul
                class="tab-product justify-content-center wow fadeInUp"
                data-wow-delay="0s"
                role="tablist"
              >
                <li class="nav-tab-item" role="presentation">
                  <a href="#relatedProducts" class="active h4" data-bs-toggle="tab"
                    >Related Products</a
                  >
                </li>
                <li class="nav-tab-item" role="presentation">
                  <a href="#recentlyViewed" class="h4" data-bs-toggle="tab"
                    >Recently Viewed</a
                  >
                </li>
              </ul>
              <div class="tab-content">
                <div
                  class="tab-pane active show"
                  id="relatedProducts"
                  role="tabpanel"
                >
                  <div
                    dir="ltr"
                    class="swiper tf-sw-latest"
                    data-preview="4"
                    data-tablet="3"
                    data-mobile="2"
                    data-space-lg="30"
                    data-space-md="30"
                    data-space="15"
                    data-pagination="1"
                    data-pagination-md="1"
                    data-pagination-lg="1"
                  >
                    <div class="swiper-wrapper">
                      <div class="swiper-slide">
                        <div class="card-product style-1">
                          <div class="card-product-wrapper">
                            <a href="product-detail.html" class="image-wrap">
                              <img
                                class="lazyload img-product"
                                data-src="images/shop/product-1.jpg"
                                src="images/shop/product-1.jpg"
                                alt="image-product"
                              />
                              <img
                                class="lazyload img-hover"
                                data-src="images/shop/product-1.1.jpg"
                                src="images/shop/product-1.1.jpg"
                                alt="image-product"
                              />
                            </a>
                            <div class="list-product-btn">
                              <a
                                href="javascript:void(0);"
                                class="box-icon wishlist btn-icon-action"
                              >
                                <span class="icon icon-heart"></span>
                                <span class="tooltip">Wishlist</span>
                              </a>
                              <a
                                href="#compare"
                                data-bs-toggle="modal"
                                aria-controls="compare"
                                class="box-icon compare"
                              >
                                <span class="icon icon-compare"></span>
                                <span class="tooltip">Compare</span>
                              </a>
                              <a
                                href="#quickView"
                                data-bs-toggle="modal"
                                class="box-icon quickview tf-btn-loading"
                              >
                                <span class="icon icon-eye"></span>
                                <span class="tooltip">Quick View</span>
                              </a>
                            </div>
                            <div class="list-btn-main">
                              <a
                                href="#shoppingCart"
                                data-bs-toggle="modal"
                                class="btn-main-product"
                                >Add To cart</a
                              >
                            </div>
                          </div>
                          <div class="card-product-info mt-2">
                            <a
                              href="product-detail.html"
                              class="title link line-clamp-1"
                              >Ergonomic Chair Pro</a
                            >
                            <div class="price text-body-default">
                              <span class="text-caption-1 old-price">₹98.00</span
                              >₹79.99
                            </div>
                            <ul class="list-color-product">
                              <li class="list-color-item color-swatch active">
                                <span class="d-none text-capitalize color-filter"
                                  >Light Blue</span
                                >
                                <span class="swatch-value bg-light-blue"></span>
                                <img
                                  class="lazyload"
                                  data-src="images/shop/product-1.2.jpg"
                                  src="images/shop/product-1.2.jpg"
                                  alt="image-product"
                                />
                              </li>
                              <li class="list-color-item color-swatch">
                                <span class="d-none text-capitalize color-filter"
                                  >Light Blue</span
                                >
                                <span class="swatch-value bg-light-blue-2"></span>
                                <img
                                  class="lazyload"
                                  data-src="images/shop/product-1.3.jpg"
                                  src="images/shop/product-1.3.jpg"
                                  alt="image-product"
                                />
                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="card-product style-1">
                          <div class="card-product-wrapper">
                            <a href="product-detail.html" class="image-wrap">
                              <img
                                class="lazyload img-product"
                                data-src="images/shop/product-2.jpg"
                                src="images/shop/product-2.jpg"
                                alt="image-product"
                              />
                              <img
                                class="lazyload img-hover"
                                data-src="images/shop/product-2.1.jpg"
                                src="images/shop/product-2.1.jpg"
                                alt="image-product"
                              />
                            </a>
                            <div class="on-sale-wrap">
                              <span class="on-sale-item">-25%</span>
                            </div>
                            <div class="list-product-btn">
                              <a
                                href="wish-list.html"
                                class="box-icon wishlist btn-icon-action"
                              >
                                <span class="icon icon-heart"></span>
                                <span class="tooltip">Wishlist</span>
                              </a>
                              <a
                                href="#compare"
                                data-bs-toggle="modal"
                                aria-controls="compare"
                                class="box-icon compare"
                              >
                                <span class="icon icon-compare"></span>
                                <span class="tooltip">Compare</span>
                              </a>
                              <a
                                href="#quickView"
                                data-bs-toggle="modal"
                                class="box-icon quickview tf-btn-loading"
                              >
                                <span class="icon icon-eye"></span>
                                <span class="tooltip">Quick View</span>
                              </a>
                            </div>
                            <div class="list-btn-main">
                              <a
                                href="#shoppingCart"
                                data-bs-toggle="modal"
                                class="btn-main-product"
                                >Add To cart</a
                              >
                            </div>
                          </div>
                          <div class="card-product-info mt-2">
                            <a
                              href="product-detail.html"
                              class="title link line-clamp-1"
                              >Open Box - Adjustable Laptop Stand</a
                            >
                            <div class="price text-body-default">
                              <span class="text-caption-1 old-price">₹98.00</span
                              >₹79.99
                            </div>
                            <ul class="list-color-product">
                              <li class="list-color-item color-swatch active">
                                <span class="d-none text-capitalize color-filter"
                                  >Light Blue</span
                                >
                                <span class="swatch-value bg-light-blue"></span>
                                <img
                                  class="lazyload"
                                  data-src="images/shop/product-2.jpg"
                                  src="images/shop/product-2.jpg"
                                  alt="image-product"
                                />
                              </li>
                              <li class="list-color-item color-swatch">
                                <span class="d-none text-capitalize color-filter"
                                  >Light Blue</span
                                >
                                <span class="swatch-value bg-light-blue-2"></span>
                                <img
                                  class="lazyload"
                                  data-src="images/shop/product-2.2.jpg"
                                  src="images/shop/product-2.2.jpg"
                                  alt="image-product"
                                />
                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="card-product style-1">
                          <div class="card-product-wrapper">
                            <a href="product-detail.html" class="image-wrap">
                              <img
                                class="lazyload img-product"
                                data-src="images/shop/product-3.jpg"
                                src="images/shop/product-3.jpg"
                                alt="image-product"
                              />
                              <img
                                class="lazyload img-hover"
                                data-src="images/shop/product-3.1.jpg"
                                src="images/shop/product-3.1.jpg"
                                alt="image-product"
                              />
                            </a>
                            <div class="on-sale-wrap">
                              <span class="on-sale-item">-25%</span>
                            </div>
                            <div class="list-product-btn">
                              <a
                                href="javascript:void(0);"
                                class="box-icon wishlist btn-icon-action"
                              >
                                <span class="icon icon-heart"></span>
                                <span class="tooltip">Wishlist</span>
                              </a>
                              <a
                                href="#compare"
                                data-bs-toggle="modal"
                                aria-controls="compare"
                                class="box-icon compare"
                              >
                                <span class="icon icon-compare"></span>
                                <span class="tooltip">Compare</span>
                              </a>
                              <a
                                href="#quickView"
                                data-bs-toggle="modal"
                                class="box-icon quickview tf-btn-loading"
                              >
                                <span class="icon icon-eye"></span>
                                <span class="tooltip">Quick View</span>
                              </a>
                            </div>
                            <div class="list-btn-main">
                              <a
                                href="#shoppingCart"
                                data-bs-toggle="modal"
                                class="btn-main-product"
                                >Add To cart</a
                              >
                            </div>
                          </div>
                          <div class="card-product-info mt-2">
                            <a
                              href="product-detail.html"
                              class="title link line-clamp-1"
                              >Laptop Stand</a
                            >
                            <div class="price text-body-default">
                              <span class="text-caption-1 old-price">₹98.00</span
                              >₹89.99
                            </div>
                            <ul class="list-color-product">
                              <li class="list-color-item color-swatch active">
                                <span class="d-none text-capitalize color-filter"
                                  >Light Orange</span
                                >
                                <span class="swatch-value bg-light-orange"></span>
                                <img
                                  class="lazyload"
                                  data-src="images/shop/product-3.2.jpg"
                                  src="images/shop/product-3.2.jpg"
                                  alt="image-product"
                                />
                              </li>
                              <li class="list-color-item color-swatch">
                                <span class="d-none text-capitalize color-filter"
                                  >Light Grey</span
                                >
                                <span class="swatch-value bg-light-grey"></span>
                                <img
                                  class="lazyload"
                                  data-src="images/shop/product-3.3.jpg"
                                  src="images/shop/product-3.3.jpg"
                                  alt="image-product"
                                />
                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="card-product style-1">
                          <div class="card-product-wrapper">
                            <a href="product-detail.html" class="image-wrap">
                              <img
                                class="lazyload img-product"
                                data-src="images/shop/product-4.jpg"
                                src="images/shop/product-4.jpg"
                                alt="image-product"
                              />
                              <img
                                class="lazyload img-hover"
                                data-src="images/shop/product-4.1.jpg"
                                src="images/shop/product-4.1.jpg"
                                alt="image-product"
                              />
                            </a>
                            <div class="list-product-btn">
                              <a
                                href="javascript:void(0);"
                                class="box-icon wishlist btn-icon-action"
                              >
                                <span class="icon icon-heart"></span>
                                <span class="tooltip">Wishlist</span>
                              </a>
                              <a
                                href="#compare"
                                data-bs-toggle="modal"
                                aria-controls="compare"
                                class="box-icon compare"
                              >
                                <span class="icon icon-compare"></span>
                                <span class="tooltip">Compare</span>
                              </a>
                              <a
                                href="#quickView"
                                data-bs-toggle="modal"
                                class="box-icon quickview tf-btn-loading"
                              >
                                <span class="icon icon-eye"></span>
                                <span class="tooltip">Quick View</span>
                              </a>
                            </div>
                            <div class="list-btn-main">
                              <a
                                href="#shoppingCart"
                                data-bs-toggle="modal"
                                class="btn-main-product"
                                >Add To cart</a
                              >
                            </div>
                          </div>
                          <div class="card-product-info mt-2">
                            <a
                              href="product-detail.html"
                              class="title link line-clamp-1"
                              >Double Standing Desk</a
                            >
                            <div class="price text-body-default">₹69.99</div>
                            <ul class="list-color-product">
                              <li class="list-color-item color-swatch active">
                                <span class="d-none text-capitalize color-filter"
                                  >Light Brown</span
                                >
                                <span class="swatch-value bg-light-brown"></span>
                                <img
                                  class="lazyload"
                                  data-src="images/shop/product-4.2.jpg"
                                  src="images/shop/product-4.2.jpg"
                                  alt="image-product"
                                />
                              </li>
                              <li class="list-color-item color-swatch">
                                <span class="d-none text-capitalize color-filter"
                                  >Light Bink</span
                                >
                                <span class="swatch-value bg-light-pink"></span>
                                <img
                                  class="lazyload"
                                  data-src="images/shop/product-4.3.jpg"
                                  src="images/shop/product-4.3.jpg"
                                  alt="image-product"
                                />
                              </li>
                              <li class="list-color-item color-swatch">
                                <span class="d-none text-capitalize color-filter"
                                  >Light Grey</span
                                >
                                <span class="swatch-value bg-dark-grey-2"></span>
                                <img
                                  class="lazyload"
                                  data-src="images/shop/product-4.4.jpg"
                                  src="images/shop/product-4.4.jpg"
                                  alt="image-product"
                                />
                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div
                      class="sw-pagination-latest sw-dots type-circle justify-content-center"
                    ></div>
                  </div>
                </div>
                <div class="tab-pane" id="recentlyViewed" role="tabpanel">
                  <div
                    dir="ltr"
                    class="swiper tf-sw-recent"
                    data-preview="4"
                    data-tablet="3"
                    data-mobile="2"
                    data-space-lg="30"
                    data-space-md="30"
                    data-space="15"
                    data-pagination="1"
                    data-pagination-md="1"
                    data-pagination-lg="1"
                  >
                    <div class="swiper-wrapper">
                      <div class="swiper-slide">
                        <div class="card-product style-1">
                          <div class="card-product-wrapper">
                            <a href="product-detail.html" class="image-wrap">
                              <img
                                class="lazyload img-product"
                                data-src="images/shop/product-5.jpg"
                                src="images/shop/product-5.jpg"
                                alt="image-product"
                              />
                              <img
                                class="lazyload img-hover"
                                data-src="images/shop/product-5.1.jpg"
                                src="images/shop/product-5.1.jpg"
                                alt="image-product"
                              />
                            </a>
                            <div class="on-sale-wrap">
                              <span class="on-sale-item">-25%</span>
                            </div>
                            <div class="list-product-btn">
                              <a
                                href="javascript:void(0);"
                                class="box-icon wishlist btn-icon-action"
                              >
                                <span class="icon icon-heart"></span>
                                <span class="tooltip">Wishlist</span>
                              </a>
                              <a
                                href="#compare"
                                data-bs-toggle="modal"
                                aria-controls="compare"
                                class="box-icon compare"
                              >
                                <span class="icon icon-compare"></span>
                                <span class="tooltip">Compare</span>
                              </a>
                              <a
                                href="#"
                                data-bs-toggle="modal"
                                class="box-icon quickview tf-btn-loading"
                              >
                                <span class="icon icon-eye"></span>
                                <span class="tooltip">Quick View</span>
                              </a>
                            </div>
                            <div class="list-btn-main">
                              <a
                                href="#shoppingCart"
                                data-bs-toggle="modal"
                                class="btn-main-product"
                                >Add To cart</a
                              >
                            </div>
                          </div>
                          <div class="card-product-info mt-2">
                            <a
                              href="product-detail.html"
                              class="title link line-clamp-1"
                              >Wireless Charging Dock</a
                            >
                            <div class="price text-body-default">
                              <span class="text-caption-1 old-price">₹98.00</span
                              >₹89.99
                            </div>
                            <ul class="list-color-product">
                              <li class="list-color-item color-swatch active">
                                <span class="d-none text-capitalize color-filter"
                                  >Light Orange</span
                                >
                                <span class="swatch-value bg-light-orange"></span>
                                <img
                                  class="lazyload"
                                  data-src="images/shop/product-5.2.jpg"
                                  src="images/shop/product-5.2.jpg"
                                  alt="image-product"
                                />
                              </li>
                              <li class="list-color-item color-swatch">
                                <span class="d-none text-capitalize color-filter"
                                  >Light Grey</span
                                >
                                <span class="swatch-value bg-light-grey"></span>
                                <img
                                  class="lazyload"
                                  data-src="images/shop/product-5.3.jpg"
                                  src="images/shop/product-5.3.jpg"
                                  alt="image-product"
                                />
                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="card-product style-1">
                          <div class="card-product-wrapper">
                            <a href="product-detail.html" class="image-wrap">
                              <img
                                class="lazyload img-product"
                                data-src="images/shop/product-6.jpg"
                                src="images/shop/product-6.jpg"
                                alt="image-product"
                              />
                              <img
                                class="lazyload img-hover"
                                data-src="images/shop/product-6.1.jpg"
                                src="images/shop/product-6.1.jpg"
                                alt="image-product"
                              />
                            </a>
                            <div class="list-product-btn">
                              <a
                                href="javascript:void(0);"
                                class="box-icon wishlist btn-icon-action"
                              >
                                <span class="icon icon-heart"></span>
                                <span class="tooltip">Wishlist</span>
                              </a>
                              <a
                                href="#compare"
                                data-bs-toggle="modal"
                                aria-controls="compare"
                                class="box-icon compare"
                              >
                                <span class="icon icon-compare"></span>
                                <span class="tooltip">Compare</span>
                              </a>
                              <a
                                href="#"
                                data-bs-toggle="modal"
                                class="box-icon quickview tf-btn-loading"
                              >
                                <span class="icon icon-eye"></span>
                                <span class="tooltip">Quick View</span>
                              </a>
                            </div>
                            <div class="list-btn-main">
                              <a
                                href="#shoppingCart"
                                data-bs-toggle="modal"
                                class="btn-main-product"
                                >Add To cart</a
                              >
                            </div>
                          </div>
                          <div class="card-product-info mt-2">
                            <a
                              href="product-detail.html"
                              class="title link line-clamp-1"
                              >Ergonomic Headrest</a
                            >
                            <div class="price text-body-default">
                              <span class="text-caption-1 old-price">₹98.00</span
                              >₹79.99
                            </div>
                            <ul class="list-color-product">
                              <li class="list-color-item color-swatch active">
                                <span class="d-none text-capitalize color-filter"
                                  >Light Blue</span
                                >
                                <span class="swatch-value bg-light-blue"></span>
                                <img
                                  class="lazyload"
                                  data-src="images/shop/product-6.jpg"
                                  src="images/shop/product-6.jpg"
                                  alt="image-product"
                                />
                              </li>
                              <li class="list-color-item color-swatch">
                                <span class="d-none text-capitalize color-filter"
                                  >Light Blue</span
                                >
                                <span class="swatch-value bg-light-blue-2"></span>
                                <img
                                  class="lazyload"
                                  data-src="images/shop/product-6.2.jpg"
                                  src="images/shop/product-6.2.jpg"
                                  alt="image-product"
                                />
                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="card-product style-1">
                          <div class="card-product-wrapper">
                            <a href="product-detail.html" class="image-wrap">
                              <img
                                class="lazyload img-product"
                                data-src="images/shop/product-7.jpg"
                                src="images/shop/product-7.jpg"
                                alt="image-product"
                              />
                              <img
                                class="lazyload img-hover"
                                data-src="images/shop/product-7.1.jpg"
                                src="images/shop/product-7.1.jpg"
                                alt="image-product"
                              />
                            </a>
                            <div class="on-sale-wrap">
                              <span class="on-sale-item">-25%</span>
                            </div>
                            <div class="list-product-btn">
                              <a
                                href="javascript:void(0);"
                                class="box-icon wishlist btn-icon-action"
                              >
                                <span class="icon icon-heart"></span>
                                <span class="tooltip">Wishlist</span>
                              </a>
                              <a
                                href="#compare"
                                data-bs-toggle="modal"
                                aria-controls="compare"
                                class="box-icon compare"
                              >
                                <span class="icon icon-compare"></span>
                                <span class="tooltip">Compare</span>
                              </a>
                              <a
                                href="#"
                                data-bs-toggle="modal"
                                class="box-icon quickview tf-btn-loading"
                              >
                                <span class="icon icon-eye"></span>
                                <span class="tooltip">Quick View</span>
                              </a>
                            </div>
                            <div class="list-btn-main">
                              <a
                                href="#shoppingCart"
                                data-bs-toggle="modal"
                                class="btn-main-product"
                                >Add To cart</a
                              >
                            </div>
                          </div>
                          <div class="card-product-info mt-2">
                            <a
                              href="product-detail.html"
                              class="title link line-clamp-1"
                              >Hybrid Laptop Sleeve</a
                            >
                            <div class="price text-body-default">
                              <span class="text-caption-1 old-price">₹98.00</span
                              >₹79.99
                            </div>
                            <ul class="list-color-product">
                              <li class="list-color-item color-swatch active">
                                <span class="d-none text-capitalize color-filter"
                                  >Light Blue</span
                                >
                                <span class="swatch-value bg-light-blue"></span>
                                <img
                                  class="lazyload"
                                  data-src="images/shop/product-7.2.jpg"
                                  src="images/shop/product-7.2.jpg"
                                  alt="image-product"
                                />
                              </li>
                              <li class="list-color-item color-swatch">
                                <span class="d-none text-capitalize color-filter"
                                  >Light Blue</span
                                >
                                <span class="swatch-value bg-light-blue-2"></span>
                                <img
                                  class="lazyload"
                                  data-src="images/shop/product-7.3.jpg"
                                  src="images/shop/product-7.3.jpg"
                                  alt="image-product"
                                />
                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="swiper-slide">
                        <div class="card-product style-1">
                          <div class="card-product-wrapper">
                            <a href="product-detail.html" class="image-wrap">
                              <img
                                class="lazyload img-product"
                                data-src="images/shop/product-8.jpg"
                                src="images/shop/product-8.jpg"
                                alt="image-product"
                              />
                              <img
                                class="lazyload img-hover"
                                data-src="images/shop/product-8.1.jpg"
                                src="images/shop/product-8.1.jpg"
                                alt="image-product"
                              />
                            </a>
                            <div class="list-product-btn">
                              <a
                                href="javascript:void(0);"
                                class="box-icon wishlist btn-icon-action"
                              >
                                <span class="icon icon-heart"></span>
                                <span class="tooltip">Wishlist</span>
                              </a>
                              <a
                                href="#compare"
                                data-bs-toggle="modal"
                                aria-controls="compare"
                                class="box-icon compare"
                              >
                                <span class="icon icon-compare"></span>
                                <span class="tooltip">Compare</span>
                              </a>
                              <a
                                href="#"
                                data-bs-toggle="modal"
                                class="box-icon quickview tf-btn-loading"
                              >
                                <span class="icon icon-eye"></span>
                                <span class="tooltip">Quick View</span>
                              </a>
                            </div>
                            <div class="list-btn-main">
                              <a
                                href="#shoppingCart"
                                data-bs-toggle="modal"
                                class="btn-main-product"
                                >Add To cart</a
                              >
                            </div>
                          </div>
                          <div class="card-product-info mt-2">
                            <a
                              href="product-detail.html"
                              class="title link line-clamp-1"
                              >Wireless Charging Tray</a
                            >
                            <div class="price text-body-default">₹69.99</div>
                            <ul class="list-color-product">
                              <li class="list-color-item color-swatch active">
                                <span class="d-none text-capitalize color-filter"
                                  >Light Brown</span
                                >
                                <span class="swatch-value bg-light-brown"></span>
                                <img
                                  class="lazyload"
                                  data-src="images/shop/product-8.2.jpg"
                                  src="images/shop/product-8.2.jpg"
                                  alt="image-product"
                                />
                              </li>
                              <li class="list-color-item color-swatch">
                                <span class="d-none text-capitalize color-filter"
                                  >Light Bink</span
                                >
                                <span class="swatch-value bg-light-pink"></span>
                                <img
                                  class="lazyload"
                                  data-src="images/shop/product-8.3.jpg"
                                  src="images/shop/product-8.3.jpg"
                                  alt="image-product"
                                />
                              </li>
                              <li class="list-color-item color-swatch">
                                <span class="d-none text-capitalize color-filter"
                                  >Light Grey</span
                                >
                                <span class="swatch-value bg-dark-grey-2"></span>
                                <img
                                  class="lazyload"
                                  data-src="images/shop/product-8.4.jpg"
                                  src="images/shop/product-8.4.jpg"
                                  alt="image-product"
                                />
                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div
                      class="sw-pagination-recent sw-dots type-circle justify-content-center"
                    ></div>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <!-- /Related Products -->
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

    // Initialize Swiper
    var thumbsSwiper = new Swiper('.tf-product-media-thumbs', {
        direction: 'vertical',
        slidesPerView: 4,
        spaceBetween: 10,
        watchSlidesProgress: true,
    });

    var mainSwiper = new Swiper('.tf-product-media-main', {
        slidesPerView: 1,
        spaceBetween: 10,
        thumbs: {
            swiper: thumbsSwiper,
        },
    });

    // Toggle rental options
    $('input[name="purchase_type"]').on('change', function() {
        let purchaseType = $(this).val();
        $('.value-currentPurchase').text($(this).siblings('label').data('value'));
        if (purchaseType === 'rent') {
            $('#rental_options').show();
            if (!$('input[name="rental_period"]').is(':checked')) {
                $('.value-currentRental').text('Select');
            }
        } else {
            $('#rental_options').hide();
            $('.value-currentRental').text('');
            $('.rental-error').hide();
        }
        updateTotalPrice();
    });

    // Update variant and rental labels
    $('input[name^="variants_items"]').on('change', function() {
        let label = $(this).siblings('label').data('value');
        let variantId = $(this).attr('name').match(/\d+/)[0];
        $('.value-currentVariant-' + variantId).text(label);
        updateTotalPrice();
    });

    $('input[name="rental_period"]').on('change', function() {
        let label = $(this).siblings('label').data('value');
        $('.value-currentRental').text(label);
        $('.rental-error').hide();
        updateTotalPrice();
        updateStock();
    });

    // Quantity controls
    $('.btn-increase').on('click', function() {
        let input = $(this).siblings('input');
        let max = parseInt(input.attr('max'));
        let value = parseInt(input.val());
        if (value < max) {
            input.val(value + 1);
            updateTotalPrice();
        }
    });

    $('.btn-decrease').on('click', function() {
        let input = $(this).siblings('input');
        let value = parseInt(input.val());
        if (value > 1) {
            input.val(value - 1);
            updateTotalPrice();
        }
    });

    // Update total price
    function updateTotalPrice() {
        let basePrice = {{ checkDiscount($product) ? $product->offer_price : $product->price }};
        let purchaseType = $('input[name="purchase_type"]:checked').val();
        let rentalPrice = 0;
        let variantPrice = 0;
        let quantity = parseInt($('.quantity-product').val()) || 1;

        if (purchaseType === 'rent') {
            let selectedRental = $('input[name="rental_period"]:checked').siblings('label').data('price');
            if (selectedRental) {
                rentalPrice = parseFloat(selectedRental);
            }
        }

        $('input[name^="variants_items"]:checked').each(function() {
            let price = parseFloat($(this).siblings('label').data('price')) || 0;
            variantPrice += price;
        });

        let totalPrice = (purchaseType === 'rent' ? rentalPrice : basePrice + variantPrice) * quantity;
        if (purchaseType === 'rent' && rentalPrice === 0) {
            totalPrice = 0; // Prevent showing invalid price if no rental period is selected
        }
        $('.total-price').text('{{ $settings->currency_icon }}' + totalPrice.toFixed(2));
    }

    // Update stock based on rental period
    function updateStock() {
        let rentalPeriod = $('input[name="rental_period"]:checked').val();
        let productId = $('input[name="product_id"]').val();
        if (rentalPeriod) {
            $.ajax({
                method: 'GET',
                url: '{{ route("product.get-stock") }}',
                data: { product_id: productId, rental_period: rentalPeriod },
                success: function(data) {
                    $('.stock-qty').text(data.qty);
                    $('.stock-status').text(data.qty > 0 ? 'In Stock' : 'Out of Stock').css('color', data.qty > 0 ? '#007600' : '#b12704');
                    $('.quantity-product').attr('max', data.qty > 100 ? 100 : data.qty);
                    if (parseInt($('.quantity-product').val()) > data.qty) {
                        $('.quantity-product').val(data.qty || 1);
                        updateTotalPrice();
                    }
                },
                error: function() {
                    toastr.error('Unable to fetch stock information.');
                }
            });
        } else {
            $('.stock-qty').text({{ $product->qty }});
            $('.stock-status').text({{ $product->qty > 0 ? "'In Stock'" : "'Out of Stock'" }}).css('color', {{ $product->qty > 0 ? "'#007600'" : "'#b12704'" }});
            $('.quantity-product').attr('max', {{ $product->qty > 100 ? 100 : $product->qty }});
        }
    }

    // Add to cart
    $('.shopping-cart-form').on('submit', function(e) {
        e.preventDefault();
        let purchaseType = $('input[name="purchase_type"]:checked').val();
        if (purchaseType === 'rent' && !$('input[name="rental_period"]').is(':checked')) {
            $('.rental-error').show();
            return;
        }
        let formData = $(this).serialize();
        $.ajax({
            method: 'POST',
            url: '{{ route("cart.add-to-cart") }}',
            data: formData,
            beforeSend: function() {
                $('.add_cart').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...');
            },
            success: function(response) {
                $('.add_cart').prop('disabled', false).html('<span>Add to Cart - </span><span class="tf-qty-price total-price">{{ $settings->currency_icon }}' + updateTotalPrice().toFixed(2) + '</span>');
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
                $('.add_cart').prop('disabled', false).html('<span>Add to Cart - </span><span class="tf-qty-price total-price">{{ $settings->currency_icon }}' + updateTotalPrice().toFixed(2) + '</span>');
                toastr.error(xhr.responseJSON.message || 'Failed to add to cart.');
            }
        });
    });

    // Buy now
    $('.buy_now').on('click', function(e) {
        e.preventDefault();
        let purchaseType = $('input[name="purchase_type"]:checked').val();
        if (purchaseType === 'rent' && !$('input[name="rental_period"]').is(':checked')) {
            $('.rental-error').show();
            return;
        }
        let formData = $('.shopping-cart-form').serialize();
        $.ajax({
            method: 'POST',
            url: '{{ route("cart.add-to-cart") }}',
            data: formData,
            success: function(response) {
                window.location.href = ''; // Redirect to cart or checkout
            },
            error: function(xhr) {
                toastr.error(xhr.responseJSON.message || 'Failed to add to cart.');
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
                toastr.error(xhr.responseJSON.message || 'Failed to send message.');
            },
            complete: function() {
                $('.send-button').html('Send').prop('disabled', false);
            }
        });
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
                toastr.error(xhr.responseJSON.message || 'Failed to add to wishlist.');
            }
        });
    });

    // Initialize variant labels
    $('input[name^="variants_items"]:checked').each(function() {
        let label = $(this).siblings('label').data('value');
        let variantId = $(this).attr('name').match(/\d+/)[0];
        $('.value-currentVariant-' + variantId).text(label);
    });
});
    </script>
@endpush

<style>
    /* Rental Section Styles */
.variant-picker-values .size-btn {
    background: #fff;
    color: #0f1111;
}
.variant-picker-values .size-btn:hover {
    border-color: #2874f0;
    background: #f5f9ff;
}
.variant-picker-values input:checked + .size-btn {
    border-color: #2874f0;
    background: #e6f0ff;
    color: #2874f0;
    box-shadow: 0 0 5px rgba(40, 116, 240, 0.3);
}
.rental-error {
    color: #b12704;
}
.tf-product-info-quantity .wg-quantity {
    display: flex;
    align-items: center;
    gap: 10px;
}
.tf-product-info-quantity .btn-quantity {
    background: #f5f5f5;
    border: 1px solid #ddd;
    padding: 8px 12px;
    cursor: pointer;
    border-radius: 4px;
    font-size: 16px;
}
.tf-product-info-quantity .btn-quantity:hover {
    background: #e0e0e0;
}
@media (max-width: 767px) {
    .variant-picker-values {
        flex-direction: column;
        align-items: flex-start;
    }
    .variant-picker-values .size-btn {
        width: 100%;
        text-align: center;
    }
    .tf-product-info-quantity .wg-quantity {
        justify-content: flex-start;
    }
}
</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize Swiper
            const thumbSwiper = new Swiper('.tf-product-media-thumbs', {
                slidesPerView: 4,
                spaceBetween: 10,
                freeMode: true,
                watchSlidesProgress: true,
            });

            const mainSwiper = new Swiper('.tf-product-media-main', {
                slidesPerView: 1,
                spaceBetween: 10,
                thumbs: {
                    swiper: thumbSwiper,
                },
            });

            // CSRF Token Setup
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Purchase Type Toggle
            $('input[name="purchase_type"]').on('change', function() {
                const purchaseType = $(this).val();
                $('.variant-picker-label-value').first().text($(this).next('label').data('value'));
                if (purchaseType === 'rent') {
                    $('#rental_options').show();
                } else {
                    $('#rental_options').hide();
                    $('.rental-error').hide();
                    // Reset price to buy price
                    const price = {{ checkDiscount($product) ? $product->offer_price : $product->price }};
                    $('.total-price').text('{{ $settings->currency_icon }}' + price.toFixed(2));
                }
            });

            // Rental Period Selection
            $('input[name="rental_period"]').on('change', function() {
                const selectedPrice = $(this).next('label').data('price');
                $('.variant-picker-label-value').eq(1).text($(this).next('label').data('value'));
                $('.total-price').text('{{ $settings->currency_icon }}' + selectedPrice);
                $('#rental_period_hidden').val($(this).val());
                $('.rental-error').hide();
            });

            // Variant Selection
            $('input[name^="variants_items"]').on('change', function() {
                const variantName = $(this).next('label').data('value');
                const variantId = $(this).attr('name').match(/\d+/)[0];
                $(this).closest('.variant-picker-item').find('.variant-picker-label-value').text(variantName);
            });

            // Quantity Controls
            $('.btn-increase, .btn-decrease').on('click', function() {
                const input = $(this).siblings('.quantity-product');
                let qty = parseInt(input.val());
                const max = parseInt(input.attr('max'));
                if ($(this).hasClass('btn-increase') && qty < max) {
                    input.val(qty + 1);
                } else if ($(this).hasClass('btn-decrease') && qty > 1) {
                    input.val(qty - 1);
                }
                updateTotalPrice();
            });

            $('.quantity-product').on('input', function() {
                let qty = parseInt($(this).val());
                const max = parseInt($(this).attr('max'));
                if (qty < 1) $(this).val(1);
                if (qty > max) $(this).val(max);
                updateTotalPrice();
            });

            function updateTotalPrice() {
                let basePrice = {{ checkDiscount($product) ? $product->offer_price : $product->price }};
                const purchaseType = $('input[name="purchase_type"]:checked').val();
                if (purchaseType === 'rent') {
                    const rentalPrice = $('input[name="rental_period"]:checked').next('label').data('price') || 0;
                    basePrice = parseFloat(rentalPrice);
                }
                let variantTotal = 0;
                $('input[name^="variants_items"]:checked').each(function() {
                    variantTotal += parseFloat($(this).next('label').data('price') || 0);
                });
                const qty = parseInt($('.quantity-product').val()) || 1;
                const totalPrice = (basePrice + variantTotal) * qty;
                $('.total-price').text('{{ $settings->currency_icon }}' + totalPrice.toFixed(2));
            }

            // Form Submission Validation
            $('.shopping-cart-form').on('submit', function(e) {
                const purchaseType = $('input[name="purchase_type"]:checked').val();
                if (purchaseType === 'rent' && !$('input[name="rental_period"]:checked').length) {
                    e.preventDefault();
                    $('.rental-error').show();
                    toastr.error('Please select a rental period.');
                    return false;
                }
                // AJAX for Add to Cart
                const formData = $(this).serialize();
                const button = $(this).find('.btn-onsurface');
                $.ajax({
                    method: 'POST',
                    url: '{{ route("cart.add-to-cart") }}',
                    data: formData,
                    beforeSend: function() {
                        button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...');
                    },
                    success: function(response) {
                        button.prop('disabled', false).html('<span>Add to Cart - </span><span class="tf-qty-price total-price">{{ $settings->currency_icon }}' + $('.total-price').text().replace('{{ $settings->currency_icon }}', '') + '</span>');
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
                        button.prop('disabled', false).html('<span>Add to Cart - </span><span class="tf-qty-price total-price">{{ $settings->currency_icon }}' + $('.total-price').text().replace('{{ $settings->currency_icon }}', '') + '</span>');
                        toastr.error(xhr.responseJSON.message);
                    }
                });
            });

            // Buy Now Button
            $('.buy_now').on('click', function() {
                const purchaseType = $('input[name="purchase_type"]:checked').val();
                if (purchaseType === 'rent' && !$('input[name="rental_period"]:checked').length) {
                    $('.rental-error').show();
                    toastr.error('Please select a rental period.');
                    return false;
                }
                // Implement Buy Now logic (e.g., redirect to checkout)
                window.location.href = ''; // Adjust route as needed
            });

            // Wishlist
            $('.add_to_wishlist').on('click', function(e) {
                e.preventDefault();
                const productId = $(this).data('id');
                $.ajax({
                    method: 'POST',
                    url: '', // Adjust route as needed
                    data: { product_id: productId },
                    success: function(response) {
                        toastr.success('Added to wishlist');
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON.message);
                    }
                });
            });
        });
    </script>