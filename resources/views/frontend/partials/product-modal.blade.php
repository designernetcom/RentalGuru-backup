<!-- resources/views/frontend/partials/product-modal.blade.php -->
<div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">{{ $product->name }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
        <div class="flex flex-col md:flex-row gap-6">
            <!-- Product Image -->
            <div class="md:w-1/2">
                <img src="{{ asset($product->thumb_image) }}" alt="{{ $product->name }}" class="w-full h-64 object-contain rounded">
            </div>
            <!-- Product Details -->
            <div class="md:w-1/2">
                <h4 class="text-xl font-bold">{{ $product->name }}</h4>
                <div class="flex items-center gap-2 my-2">
                    @php
                        $avgRating = $product->reviews->avg('rating');
                        $fullRating = round($avgRating);
                    @endphp
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="{{ $i <= $fullRating ? 'fas' : 'far' }} fa-star text-yellow-400"></i>
                    @endfor
                    <span>{{ $product->reviews->count() }} reviews</span>
                </div>
                <p class="text-gray-600">{!! $product->short_description !!}</p>
                <div class="my-4">
                    @if (checkDiscount($product))
                        <span class="text-2xl font-bold text-red-600">{{ $settings->currency_icon }}{{ number_format($product->offer_price, 2) }}</span>
                        <del class="text-gray-500">{{ $settings->currency_icon }}{{ number_format($product->price, 2) }}</del>
                        <span class="text-xs text-red-600 font-bold">
                            -{{ round(($product->price - $product->offer_price) / $product->price * 100) }}%
                        </span>
                    @else
                        <span class="text-2xl font-bold">{{ $settings->currency_icon }}{{ number_format($product->price, 2) }}</span>
                    @endif
                </div>
                <!-- Stock Status -->
                <div class="text-sm text-gray-600 mb-4">
                    <span class="stock-status">{{ $product->qty > 0 ? 'In Stock' : 'Out of Stock' }}</span>
                    (<span class="stock-qty">{{ $product->qty }}</span> available)
                </div>
                <!-- Add to Cart Form -->
                <form class="shopping-cart-form" data-product-id="{{ $product->id }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <!-- Variants (if any) -->
                    @foreach ($product->variants as $variant)
                        @if ($variant->status != 0)
                            <div class="variant-picker-item mb-4">
                                <div class="text-sm font-semibold text-gray-700 mb-2">
                                    {{ $variant->name }}: <span class="variant-picker-label-value" data-variant-id="{{ $variant->id }}">{{ $variant->productVariantItems->where('is_default', 1)->first()->name ?? 'Select' }}</span>
                                </div>
                                <div class="flex gap-3 flex-wrap">
                                    @foreach ($variant->productVariantItems as $variantItem)
                                        @if ($variantItem->status != 0)
                                            <input type="radio" name="variants_items[{{ $variant->id }}]" id="variant-{{ $variantItem->id }}" value="{{ $variantItem->id }}"
                                                   {{ $variantItem->is_default ? 'checked' : '' }} class="hidden">
                                            <label for="variant-{{ $variantItem->id }}" class="size-btn px-4 py-2 border border-gray-300 rounded-md text-sm cursor-pointer hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all duration-200"
                                                   data-value="{{ $variantItem->name }}" data-price="{{ $variantItem->price }}">
                                                {{ $variantItem->name }} (+{{ $settings->currency_icon }}{{ number_format($variantItem->price, 2) }})
                                            </label>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                    <!-- Quantity -->
                    <div class="mb-4">
                        <label class="block text-sm font-semibold">Quantity:</label>
                        <div class="flex items-center gap-2">
                            <span class="btn-quantity btn-decrease px-3 py-2 border border-gray-300 rounded-md cursor-pointer hover:bg-gray-200">-</span>
                            <input type="number" name="qty" value="1" min="1" max="{{ $product->qty > 100 ? 100 : $product->qty }}" class="quantity-product w-20 border rounded p-1 text-center">
                            <span class="btn-quantity btn-increase px-3 py-2 border border-gray-300 rounded-md cursor-pointer hover:bg-gray-200">+</span>
                        </div>
                    </div>
                    <!-- Add to Cart Button -->
                    <button type="submit" class="btn btn-primary add-to-cart w-full py-3 rounded-lg text-sm font-semibold text-gray-800 bg-yellow-400 hover:bg-orange-500">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
    </div>
</div>