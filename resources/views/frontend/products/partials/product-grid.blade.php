{{-- Modern Furlenco Rental Product Grid --}}
<div class="furlenco-rental-product-grid" id="productGrid">
    @forelse ($products as $product)
        <article class="furlenco-rental-product-card" data-category="{{ $product->category->slug }}" data-product-id="{{ $product->id }}" tabindex="0">
            <!-- Product Image -->
            <div class="furlenco-rental-product-image">
                <a href="{{ route('product-detail', $product->slug) }}" class="d-block h-100">
                    <img src="{{ asset($product->thumb_image) }}" 
                         alt="{{ $product->name }}" 
                         loading="lazy"
                         onerror="this.src='{{ asset('frontend/assets/images/default-product.jpg') }}'"/>
                </a>
                
                <!-- Product Badge -->
                <!-- <span class="furlenco-rental-product-badge rent">
                    RENT
                </span> -->
                
                <!-- @if ($product->is_best_seller)
                    <span class="furlenco-rental-product-badge best-seller" style="top: 60px;">
                        Best Seller
                    </span>
                @endif
                
                @if ($product->is_featured)
                    <span class="furlenco-rental-product-badge featured" style="top: {{ $product->is_best_seller ? '100px' : '60px' }};">
                        Featured
                    </span>
                @endif -->
                
                <!-- Wishlist Button -->
                <!-- <button class="furlenco-rental-wishlist-btn" 
                        onclick="toggleWishlist(event, this, {{ $product->id }})" 
                        aria-label="Add to wishlist"
                        title="Add to wishlist">
                    <i class="far fa-heart" aria-hidden="true"></i>
                </button> -->
                
                @if (checkDiscount($product))
                    <!-- Discount Badge -->
                    <div class="furlenco-discount-badge" style="position: absolute;  right: 60px; background: linear-gradient(135deg, #EF4444, #DC2626); color: white;  border-radius: 12px; font-size: 11px; font-weight: 600; animation: pulse 2s infinite;">
                        {{ calculateDiscountPercent($product->rent_price_1_month, $product->offer_price) }}% OFF
                    </div>
                @endif
            </div>
            
            <!-- Product Info -->
            <div class="furlenco-rental-product-info">
                <div class="furlenco-rental-product-category furlenco-rental-body">
                    {{ $product->category->name ?? 'Furniture' }}
                </div>
                
                <h3 class="furlenco-rental-product-title furlenco-rental-heading">
                    <a href="{{ route('product-detail', $product->slug) }}" class="text-decoration-none" style="color: inherit;">
                        {{ limitText($product->name, 60) }}
                    </a>
                </h3>
         
            </div>
            
            <!-- Modern Rental Price Section -->
            <div class="furlenco-rental-price-section">
                <div class="furlenco-rental-product-type">
                    Rent
                </div>
                
                <div class="furlenco-rental-price-container">
                    <div class="furlenco-rental-price-main">
                        <span class="furlenco-rental-price-amount">
                            {{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month ?? $product->price, 0) }}
                        </span>
                        <span style="color:#000;">/month</span>
                    </div>
                    
                    <!-- @if (isset($product->rent_price_3_months) || isset($product->rent_price_6_months) || isset($product->rent_price_12_months))
                        <div class="furlenco-rental-duration-options">
                            @if ($product->rent_price_3_months)
                                <span class="furlenco-rental-duration-chip" title="3 months: {{ $settings->currency_icon }}{{ number_format($product->rent_price_3_months, 0) }}/mo">
                                    3M
                                </span>
                            @endif
                            @if ($product->rent_price_6_months)
                                <span class="furlenco-rental-duration-chip" title="6 months: {{ $settings->currency_icon }}{{ number_format($product->rent_price_6_months, 0) }}/mo">
                                    6M
                                </span>
                            @endif
                            @if ($product->rent_price_12_months)
                                <span class="furlenco-rental-duration-chip" title="12 months: {{ $settings->currency_icon }}{{ number_format($product->rent_price_12_months, 0) }}/mo">
                                    12M
                                </span>
                            @endif
                        </div>
                    @endif -->
                    
                    <div class="furlenco-rental-delivery-info">
                        <i class="fas fa-shipping-fast furlenco-rental-delivery-icon" aria-hidden="true"></i>
                        <span>{{ $product->delivery_time ?? '72 Hr' }}</span>
                    </div>
                </div>
            </div>
        </article>
    @empty
        <div class="col-12">
            <div class="furlenco-rental-empty-state">
                <div class="furlenco-rental-empty-icon">
                    <i class="fas fa-calendar-alt" aria-hidden="true"></i>
                </div>
                <h2 class="furlenco-rental-empty-title furlenco-rental-heading">No Rental Products Found</h2>
                <p class="furlenco-rental-empty-subtitle furlenco-rental-body">We couldn't find any furniture available for rent matching your criteria. Try adjusting your filters or browse our full rental collection.</p>
                <a href="{{ route('products.rent') }}" class="btn btn-primary mt-3" style="background: var(--rental-primary); border: none; padding: 12px 24px; border-radius: var(--border-radius-md); font-weight: 600;">Browse All Rentals</a>
            </div>
        </div>
    @endforelse
</div>

<!-- Modern Rental Pagination -->
@if($products->hasPages())
    <div class="furlenco-rental-pagination-wrapper">
        <div class="furlenco-rental-pagination-info furlenco-rental-body">
            <span>Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} rental products</span>
        </div>
        <div class="furlenco-rental-pagination">
            {{ $products->links() }}
        </div>
    </div>
@endif

<style>
/* Modern Rental Pagination Styles */
.furlenco-rental-pagination-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: var(--spacing-2xl);
    padding: var(--spacing-lg) 0;
    border-top: 1px solid var(--border-light);
    background: var(--surface-white);
    border-radius: var(--border-radius-md);
    box-shadow: 0 2px 8px var(--shadow-light);
}

.furlenco-rental-pagination-info {
    color: var(--text-secondary);
    font-size: 14px;
    font-weight: 500;
}

.furlenco-rental-pagination .page-link {
    color: var(--rental-primary);
    border: 1px solid var(--border-light);
    border-radius: var(--border-radius-sm);
    padding: 10px 14px;
    margin: 0 2px;
    transition: var(--transition-smooth);
    text-decoration: none;
    font-weight: 500;
}

.furlenco-rental-pagination .page-link:hover {
    background: var(--rental-primary);
    color: white;
    border-color: var(--rental-primary);
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(139, 92, 246, 0.2);
}

.furlenco-rental-pagination .page-item.active .page-link {
    background: var(--rental-primary);
    color: white;
    border-color: var(--rental-primary);
    box-shadow: 0 2px 8px rgba(139, 92, 246, 0.3);
}

.furlenco-rental-pagination .page-item.disabled .page-link {
    color: #9CA3AF;
    cursor: not-allowed;
    border-color: var(--border-light);
}

/* Legacy styles for compatibility */
.no-products-found {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 400px;
    text-align: center;
}

.no-products-content {
    max-width: 400px;
    padding: 40px;
}

.no-products-icon {
    font-size: 80px;
    color: #e9ecef;
    margin-bottom: 20px;
}

.no-products-content h3 {
    color: #6c757d;
    font-size: 24px;
    margin-bottom: 10px;
}

.no-products-content p {
    color: #adb5bd;
    margin-bottom: 25px;
}

.pagination-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 30px;
    padding: 20px 0;
    border-top: 1px solid #e9ecef;
}

.pagination-info {
    color: #6c757d;
    font-size: 14px;
}

@media (max-width: 768px) {
    .furlenco-rental-pagination-wrapper {
        flex-direction: column;
        gap: var(--spacing-md);
        text-align: center;
    }
    
    .pagination-wrapper {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
}
</style>