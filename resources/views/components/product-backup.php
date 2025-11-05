{{-- <div class="col-xl-3 col-sm-6 col-lg-4 {{ @$key }}">
    <div class="wsus__product_item">
        <span class="wsus__new">{{ productType($product->product_type) }}</span>
        @if (checkDiscount($product))
            <span class="wsus__minus">-{{ calculateDiscountPercent($product->price, $product->offer_price) }}%</span>
        @endif
        <a class="wsus__pro_link" href="{{ route('product-detail', $product->slug) }}">
            <img src="{{ asset($product->thumb_image) }}" alt="product" class="img-fluid w-100 img_1" />
            <img src="
            @if (isset($product->productImageGalleries[0]->image))
                {{ asset($product->productImageGalleries[0]->image) }}
            @else
                {{ asset($product->thumb_image) }}
            @endif
            " alt="product" class="img-fluid w-100 img_2" />
        </a>
        <ul class="wsus__single_pro_icon">
            <li><a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal" class="show_product_modal" data-id="{{ $product->id }}"><i class="far fa-eye"></i></a></li>
            <li><a href="" class="add_to_wishlist" data-id="{{ $product->id }}"><i class="far fa-heart"></i></a></li>
        </ul>
        <div class="wsus__product_details">
            <a class="wsus__category" href="#">{{ $product->category->name }}</a>
            <p class="wsus__pro_rating">
                @for ($i = 1; $i <= 5; $i++)
                    @if ($i <= $product->reviews_avg_rating)
                        <i class="fas fa-star"></i>
                    @else
                        <i class="far fa-star"></i>
                    @endif
                @endfor
                <span>({{ $product->reviews_count }} review)</span>
            </p>
            <a class="wsus__pro_name" href="{{ route('product-detail', $product->slug) }}">{{ limitText($product->name, 52) }}</a>
            @if (checkDiscount($product))
                <p class="wsus__price">{{ $settings->currency_icon }}{{ $product->offer_price }} <del>{{ $settings->currency_icon }}{{ $product->price }}</del></p>
            @else
                <p class="wsus__price">{{ $settings->currency_icon }}{{ $product->price }}</p>
            @endif
            <form class="shopping-cart-form">
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                @foreach ($product->variants as $variant)
                    @if ($variant->status != 0)
                        <select class="d-none" name="variants_items[]">
                            @foreach ($variant->productVariantItems as $variantItem)
                                @if ($variantItem->status != 0)
                                    <option value="{{ $variantItem->id }}" {{ $variantItem->is_default == 1 ? 'selected' : '' }}>{{ $variantItem->name }} ({{ $settings->currency_icon }}{{ $variantItem->price }})</option>
                                @endif
                            @endforeach
                        </select>
                    @endif
                @endforeach
                <input class="d-none" name="qty" type="number" min="1" max="100" value="1" />
                <!-- Redesigned Rent Price Selection -->
                @if ($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months)
                    <div class="rent-prices mb-2">
                        <label for="rent_duration_{{ $product->id }}" class="wsus__rent_label">Rent Option:</label>
                        <select name="rent_duration" id="rent_duration_{{ $product->id }}" class="form-select wsus__rent_select">
                            <option value="" disabled selected>Select Rental Duration</option>
                            @if ($product->rent_price_1_month)
                                <option value="1_month" data-price="{{ $product->rent_price_1_month }}">1 Month ({{ $settings->currency_icon }}{{ $product->rent_price_1_month }})</option>
                            @endif
                            @if ($product->rent_price_6_months)
                                <option value="6_months" data-price="{{ $product->rent_price_6_months }}">6 Months ({{ $settings->currency_icon }}{{ $product->rent_price_6_months }})</option>
                            @endif
                            @if ($product->rent_price_12_months)
                                <option value="12_months" data-price="{{ $product->rent_price_12_months }}">12 Months ({{ $settings->currency_icon }}{{ $product->rent_price_12_months }})</option>
                            @endif
                        </select>
                    </div>
                @endif
                <button class="add_cart" type="submit">Add to Cart</button>
            </form>
        </div>
    </div>
</div> --}}









<div class="swiper-slide" {{ @$key }} style="margin: 3px">
                      <div
                        class="card-product style-1 wow fadeInUp"
                        data-wow-delay="0s"
                      >
                        <div class="card-product-wrapper">
                          <a href="{{ route('product-detail', $product->slug) }}" class="image-wrap">
                            <img
                              class="lazyload img-product"
                              data-src="images/shop/product-11.png"
                              src="{{ asset($product->thumb_image) }}"
                              alt="image-product"
                            />
                            {{-- @if (isset($product->productImageGalleries[0]->image))
                            {{ asset($product->productImageGalleries[0]->image) }}
                        @else
                            {{ asset($product->thumb_image) }}
                        @endif --}}
                          </a>
                          <div class="on-sale-wrap">
                            <span class="wsus__new">{{ productType($product->product_type) }}</span>
                            @if (checkDiscount($product))
                                <span class="wsus__minus">-{{ calculateDiscountPercent($product->price, $product->offer_price) }}%</span>
                            @endif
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
                            
                          </div>   <form class="shopping-cart-form">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            @foreach ($product->variants as $variant)
                                @if ($variant->status != 0)
                                    <select class="d-none" name="variants_items[]">
                                        @foreach ($variant->productVariantItems as $variantItem)
                                            @if ($variantItem->status != 0)
                                                <option value="{{ $variantItem->id }}" {{ $variantItem->is_default == 1 ? 'selected' : '' }}>{{ $variantItem->name }} ({{ $settings->currency_icon }}{{ $variantItem->price }})</option>
                                            @endif
                                        @endforeach
                                    </select>
                                @endif
                            @endforeach
                            <input class="d-none" name="qty" type="number" min="1" max="100" value="1" />
                     
                        </form>
                               <p style="
  margin: 0 4px 5px;
  font-family: 'Recline';
  font-size: 18px;
  font-weight: 500;
  color: #222;
  padding-top: calc(25% - 24px);
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  min-height: 68px;
  line-height: 1.3;
"
>Double Standing Desk</p> 
                             <p style="background-color:#f1f1f1;padding: 5px;width: 30%;border-radius: 0px 10px 0px 10px;">Rent</p>
                         
                        </div>
                       
                        <div class="card-product-info" style="background-color:#ffdd4b;border-radius: 10px;padding: 25px;">
                          <a
                            href="product-rent-details.html"
                            class="text-title title link"
                            ></a
                          
                         
                          >
                          <div class="price text-body-default" style="font-size: 20px;font-weight: 600;">
                            <span class="text-caption-1 " style="font-size: 30px;font-weight: 700;">
                                @if (checkDiscount($product))
                                <p class="wsus__price">{{ $settings->currency_icon }}{{ $product->offer_price }} <del>{{ $settings->currency_icon }}{{ $product->price }}</del></p>
                            @else
                                <p class="wsus__price">{{ $settings->currency_icon }}{{ $product->price }}</p>
                            @endif</span
                            > Off   &nbsp; 
₹200/mo
                          </div>
                      
                        </div>
                      </div>
                    </div>

        
      



















@push('scripts')
<script>
    $(document).ready(function() {
    // Ensure rental duration is selected before adding to cart (optional)
    $('.shopping-cart-form').on('submit', function(e) {
        let rentSelect = $(this).find('select[name="rent_duration"]');
        if (rentSelect.length && !rentSelect.val()) {
            e.preventDefault();
            toastr.error('Please select a rental duration.');
            return false;
        }
    });

    // Optional: Display selected rental price dynamically
    $('.wsus__rent_select').on('change', function() {
        let selectedPrice = $(this).find('option:selected').data('price');
        let priceDisplay = $(this).closest('.wsus__product_details').find('.wsus__price');
        if (selectedPrice) {
            priceDisplay.html('{{ $settings->currency_icon }}' + selectedPrice);
        }
    });
});
</script>
@endpush