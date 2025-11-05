<div class="max-w-sm mx-auto">
    <div class="product-card bg-white rounded-lg shadow-md p-5 relative overflow-hidden">
        <!-- Product Type Badge -->
        <span class="absolute top-4 left-4 bg-red-500 text-white text-xs font-bold uppercase px-3 py-1 rounded-full">
            {{ productType($product->product_type) }}
        </span>

        <!-- Discount Badge -->
        @if (checkDiscount($product))
            <span class="absolute top-4 right-4 bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full">
                -{{ calculateDiscountPercent($product->price, $product->offer_price) }}%
            </span>
        @endif

        <!-- Product Image -->
        <a href="{{ route('product-detail', $product->slug) }}" class="block relative overflow-hidden rounded-lg mb-4">
            <img src="{{ asset($product->thumb_image) }}" alt="{{ $product->name }}" 
                 class="product-img-1 w-full h-56 object-contain transition-all duration-300" />
            <img src="@if (isset($product->productImageGalleries[0]->image)) {{ asset($product->productImageGalleries[0]->image) }} @else {{ asset($product->thumb_image) }} @endif" 
                 alt="{{ $product->name }}" 
                 class="product-img-2 w-full h-56 object-contain absolute top-0 left-0 opacity-0 transition-all duration-300" />
        </a>

        <!-- Action Icons -->
        <ul class="action-icons absolute top-40 right-4 flex flex-col gap-3 opacity-0 transform translate-y-5 transition-all duration-300">
            <li>
                <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal" 
                   class="show_product_modal bg-white p-2 rounded-full shadow-md flex items-center justify-center transition-colors duration-200" 
                   data-id="{{ $product->id }}">
                    <i class="far fa-eye text-blue-600 text-lg"></i>
                </a>
            </li>
            <li>
                <a href="#" class="add_to_wishlist bg-white p-2 rounded-full shadow-md flex items-center justify-center transition-colors duration-200" 
                   data-id="{{ $product->id }}">
                    <i class="far fa-heart text-red-500 text-lg"></i>
                </a>
            </li>
        </ul>

        <!-- Product Details -->
        <div class="product-details">
            <!-- Category -->
            <a href="#" class="text-xs text-gray-500 uppercase tracking-wide block mb-2 hover:text-blue-600">
                {{ $product->category->name }}
            </a>

            <!-- Product Name -->
            <a href="{{ route('product-detail', $product->slug) }}" 
               class="text-lg font-bold text-gray-800 block mb-3 line-clamp-2 hover:text-blue-600">
                {{ limitText($product->name, 52) }}
            </a>

            <!-- Rating -->
            <div class="flex items-center gap-2 mb-3">
                @for ($i = 1; $i <= 5; $i++)
                    @if ($i <= $product->reviews_avg_rating)
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                    @else
                        <i class="far fa-star text-gray-300 text-sm"></i>
                    @endif
                @endfor
                <span class="text-xs text-gray-500">({{ $product->reviews_count }} reviews)</span>
            </div>

            <!-- Price -->
            <div class="price-display mb-4">
                @if (checkDiscount($product))
                    <div class="flex items-center gap-2">
                        <span class="text-xl font-bold text-blue-600">{{ $settings->currency_icon }}{{ $product->offer_price }}</span>
                        <del class="text-sm text-gray-500">{{ $settings->currency_icon }}{{ $product->price }}</del>
                    </div>
                @else
                    <div class="text-xl font-bold text-blue-600">{{ $settings->currency_icon }}{{ $product->price }}</div>
                @endif
            </div>

            <!-- Shopping Cart Form -->
            <form class="shopping-cart-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="purchase_type" value="buy" class="purchase-type">
                <input type="hidden" name="rental_period" class="rental-period">

                <!-- Variants -->
                @foreach ($product->variants as $variant)
                    @if ($variant->status != 0)
                        <select name="variants_items[{{ $variant->id }}]" class="hidden">
                            @foreach ($variant->productVariantItems as $variantItem)
                                @if ($variantItem->status != 0)
                                    <option value="{{ $variantItem->id }}" {{ $variantItem->is_default == 1 ? 'selected' : '' }} data-price="{{ $variantItem->price }}">
                                        {{ $variantItem->name }} ({{ $settings->currency_icon }}{{ $variantItem->price }})
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    @endif
                @endforeach
                <input name="qty" type="number" min="1" max="100" value="1" class="hidden" />

                <!-- Purchase Type Selection -->
                @if ($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months)
                    <div class="mb-4">
                        <label for="purchase_type_{{ $product->id }}" class="block text-sm font-semibold text-gray-700 mb-2">
                            Purchase Type:
                        </label>
                        <select name="purchase_type_select" id="purchase_type_{{ $product->id }}"
                                class="w-full p-3 border border-gray-300 rounded-lg text-sm text-gray-700 bg-white focus:outline-none focus:border-blue-600 transition-colors">
                            <option value="buy" selected>Buy</option>
                            <option value="rent">Rent</option>
                        </select>
                    </div>
                @endif

                <!-- Rental Options -->
                @if ($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months)
                    <div class="mb-4 rental-options hidden">
                        <label for="rent_duration_{{ $product->id }}" class="block text-sm font-semibold text-gray-700 mb-2">
                            Rent Duration:
                        </label>
                        <select name="rent_duration" id="rent_duration_{{ $product->id }}"
                                class="w-full p-3 border border-gray-300 rounded-lg text-sm text-gray-700 bg-white focus:outline-none focus:border-blue-600 transition-colors">
                            <option value="" disabled selected>Select Rental Duration</option>
                            @if ($product->rent_price_1_month)
                                <option value="1_month" data-price="{{ $product->rent_price_1_month }}">
                                    1 Month ({{ $settings->currency_icon }}{{ $product->rent_price_1_month }})
                                </option>
                            @endif
                            @if ($product->rent_price_6_months)
                                <option value="6_months" data-price="{{ $product->rent_price_6_months }}">
                                    6 Months ({{ $settings->currency_icon }}{{ $product->rent_price_6_months }})
                                </option>
                            @endif
                            @if ($product->rent_price_12_months)
                                <option value="12_months" data-price="{{ $product->rent_price_12_months }}">
                                    12 Months ({{ $settings->currency_icon }}{{ $product->rent_price_12_months }})
                                </option>
                            @endif
                        </select>
                        <div class="text-red-500 text-xs mt-1 rental-error hidden">Please select a rental duration.</div>
                    </div>
                @endif

                <!-- Add to Cart Button -->
                <button type="submit" class="add-to-cart w-full bg-orange-400 text-white py-3 rounded-lg font-semibold text-sm flex items-center justify-center gap-2 hover:bg-orange-500 transition-all duration-200">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
            </form>
        </div>
    </div>
</div>