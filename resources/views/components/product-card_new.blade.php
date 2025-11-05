<div class="col-xl-3 col-sm-6 col-lg-4 {{ @$key }}">
    <div class="wsus__product_item ">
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
         <p class="wsus__pro_type" style="background-color:#f1f1f1;padding: 5px;width: 30%;border-radius: 0px 10px 0px 10px;">
                 {{ $product->is_rentable ? 'Rent' : 'Buy' }}
            </p>
        <div class="wsus__product_details" >
                  
            <a class="wsus__category" href="#" style="font-size: 16px;color:#000">{{ $product->category->name }}</a>
            <!-- Conditional Product Type: Rent or Buy -->
              <a class="wsus__pro_name" href="{{ route('product-detail', $product->slug) }}">{{ limitText($product->name, 52) }}</a>
{{--      
            <p class="wsus__pro_rating" >
                @for ($i = 1; $i <= 5; $i++)
                    @if ($i <= $product->reviews_avg_rating)
                        <i class="fas fa-star"></i>
                    @else
                        <i class="far fa-star"></i>
                    @endif
                @endfor
                <span>({{ $product->reviews_count }} review)</span>
            </p> --}}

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
                
                <!-- Rental Duration Selector for Rentable Products -->
                @if ($product->is_rentable && $product->rent_price_1_month)
                    <div class="rent-duration-section mb-3">
                        <label class="rent-label" style="font-size: 14px; color: #333; margin-bottom: 8px; display: block;">
                            <i class="fas fa-calendar-alt"></i> Select Rental Duration:
                        </label>
                        <select name="rental_duration" class="rental-duration-select form-select" data-product-id="{{ $product->id }}" data-base-price="{{ $product->rent_price_1_month }}" required>
                            <option value="1" selected>1 Month - {{ $settings->currency_icon }}{{ $product->rent_price_1_month }}</option>
                            <option value="2">2 Months - {{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month * 2, 2) }}</option>
                            <option value="3">3 Months - {{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month * 3 * 0.95, 2) }} <span style="color: green;">(5% off)</span></option>
                            <option value="6">6 Months - {{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month * 6 * 0.90, 2) }} <span style="color: green;">(10% off)</span></option>
                            <option value="12">12 Months - {{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month * 12 * 0.80, 2) }} <span style="color: green;">(20% off)</span></option>
                            <option value="24">24 Months - {{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month * 24 * 0.75, 2) }} <span style="color: green;">(25% off)</span></option>
                        </select>
                        
                        <!-- Dynamic Price Display -->
                        <div class="pricing-breakdown" style="margin-top: 10px; padding: 8px; background: #f8f9fa; border-radius: 5px; font-size: 13px;">
                            <div class="monthly-cost">Monthly: <span class="monthly-price">{{ $settings->currency_icon }}{{ $product->rent_price_1_month }}</span></div>
                            <div class="total-cost" style="font-weight: bold; color: #007bff;">Total: <span class="total-price">{{ $settings->currency_icon }}{{ $product->rent_price_1_month }}</span></div>
                            <div class="savings" style="color: green; display: none;">You save: <span class="savings-amount"></span></div>
                        </div>
                    </div>
                    <button class="add_cart btn btn-primary w-100" type="submit" style="border-radius: 8px; font-weight: 600;">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                @else
                    <!-- Regular purchase button for non-rentable items -->
                    <button class="add_cart btn btn-success w-100" type="submit" style="border-radius: 8px; font-weight: 600;">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                @endif
            </form>
        </div>
                    <div style="background-color: yellow;border-radius:5px;padding:10px;">
            <!-- Conditional 1-Month Rent Price -->
            @if ($product->is_rentable && $product->rent_price_1_month)
                <p class="wsus__rent_price" style="font-size: 18px; color: #000; margin-bottom: 5px;line-height:22px;" >
                    {{ $settings->currency_icon }}{{ $product->rent_price_1_month }}/mo
                </p>
            @endif
          
            <!-- Conditional Price Section: Hidden if Rentable -->
            @if (!$product->is_rentable)
                @if (checkDiscount($product))
                    <p class="wsus__price" data-original-price="{{ $settings->currency_icon }}{{ $product->offer_price }} <del>{{ $settings->currency_icon }}{{ $product->price }}</del>">{{ $settings->currency_icon }}{{ $product->offer_price }} <del>{{ $settings->currency_icon }}{{ $product->price }}</del></p>
                @else
                    <p class="wsus__price" data-original-price="{{ $settings->currency_icon }}{{ $product->price }}">{{ $settings->currency_icon }}{{ $product->price }}</p>
                @endif
            @endif
            </div>
    </div>
</div>
@push('scripts')
<script>
    $(document).ready(function() {
        // Dynamic rental price calculation with RentoMojo-style pricing
        $('.rental-duration-select').on('change', function() {
            const select = $(this);
            const productId = select.data('product-id');
            const basePrice = parseFloat(select.data('base-price'));
            const duration = parseInt(select.val());
            const currencyIcon = '{{ $settings->currency_icon }}';
            
            // Calculate pricing based on duration with progressive discounts
            let discountPercent = 0;
            if (duration >= 24) {
                discountPercent = 25; // 25% off for 24+ months
            } else if (duration >= 12) {
                discountPercent = 20; // 20% off for 12+ months
            } else if (duration >= 6) {
                discountPercent = 10; // 10% off for 6+ months
            } else if (duration >= 3) {
                discountPercent = 5;  // 5% off for 3+ months
            }
            
            const originalTotal = basePrice * duration;
            const discountAmount = originalTotal * (discountPercent / 100);
            const finalTotal = originalTotal - discountAmount;
            const monthlyPrice = finalTotal / duration;
            
            // Update the pricing breakdown display
            const pricingBreakdown = select.closest('.rent-duration-section').find('.pricing-breakdown');
            pricingBreakdown.find('.monthly-price').text(currencyIcon + monthlyPrice.toFixed(2));
            pricingBreakdown.find('.total-price').text(currencyIcon + finalTotal.toFixed(2));
            
            // Show/hide savings information
            const savingsDiv = pricingBreakdown.find('.savings');
            if (discountPercent > 0) {
                savingsDiv.find('.savings-amount').text(currencyIcon + discountAmount.toFixed(2) + ' (' + discountPercent + '%)');
                savingsDiv.show();
            } else {
                savingsDiv.hide();
            }
            
            // Update the main price display in the yellow box
            const priceDisplay = select.closest('.wsus__product_item').find('.wsus__rent_price');
            if (priceDisplay.length > 0) {
                priceDisplay.text(currencyIcon + monthlyPrice.toFixed(2) + '/mo');
                
                // Add visual indication of discount
                if (discountPercent > 0) {
                    priceDisplay.html(currencyIcon + monthlyPrice.toFixed(2) + '/mo <small style="color: green;">(' + discountPercent + '% off)</small>');
                }
            }
        });
        
        // Validate and prepare form data before submission
        $('.shopping-cart-form').on('submit', function(e) {
            const form = $(this);
            const rentSelect = form.find('select[name="rental_duration"]');
            
            if (rentSelect.length > 0) {
                const duration = rentSelect.val();
                if (!duration) {
                    e.preventDefault();
                    toastr.error('Please select rental duration before adding to cart.');
                    return false;
                }
                
                // Ensure the rental_duration is sent with the form
                if (!form.find('input[name="rental_duration"]').length) {
                    form.append('<input type="hidden" name="rental_duration" value="' + duration + '">');
                } else {
                    form.find('input[name="rental_duration"]').val(duration);
                }
            }
        });
        
        // Initialize pricing display on page load
        $('.rental-duration-select').each(function() {
            $(this).trigger('change');
        });
    });
</script>
@endpush