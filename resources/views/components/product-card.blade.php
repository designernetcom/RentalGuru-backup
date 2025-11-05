
<!-- Modern Ecommerce Product Card - Inspired by Flipkart, Amazon, RentoMojo -->
<div class=" {{ @$key }}" style="padding: 8px;">
 <div class="tab-pane fade {{ session()->has('product_list_style') && session()->get('product_list_style') == 'grid' ? 'show active' : '' }} {{ !session()->has('product_list_style') ? 'show active' : '' }}" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
    <div class="product-grid" id="productsContainer" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 4px; margin-bottom: 1rem;">
        
            <div class="modern-ecommerce-card" data-product-id="{{ $product->id }}" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid rgba(226, 232, 240, 0.8);">
                
                <!-- Image Container -->
                <div class="card-image-wrapper" style="position: relative; height: 240px; background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%); display: flex; align-items: center; justify-content: center; overflow: hidden;">
                    <a href="{{ route('product-detail', $product->slug) }}" class="image-link">
                        <div class="image-container" style="width: 100%; height: 100%; position: relative;">
                            <img src="{{ asset($product->thumb_image) }}" 
                                 alt="{{ $product->name }}" 
                                 class="primary-image" 
                                 style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;"
                                 loading="lazy">
                            @if(isset($product->productImageGalleries[0]->image))
                                <img src="{{ asset($product->productImageGalleries[0]->image) }}" 
                                     alt="{{ $product->name }}" 
                                     class="hover-image" 
                                     style="width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0; opacity: 0; transition: opacity 0.3s ease;"
                                     loading="lazy">
                            @endif
                        </div>
                    </a>
                    
                    <!-- Product Type Badge -->
                    <!-- <div class="product-badge" style="position: absolute; top: 16px; left: 16px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                        {{ productType($product->product_type) }}
                    </div> -->
                    
                    <!-- Discount Badge -->
                    @if(checkDiscount($product))
                        <div class="discount-badge" style="position: absolute; top: 16px; right: 16px; background: linear-gradient(135deg, #ff6b6b, #ee5a52); color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; animation: pulse 120s infinite;">
                            -{{ calculateDiscountPercent($product->price, $product->offer_price) }}%
                        </div>
                    @endif
                    
                    <!-- Wishlist Button -->
                    <!-- <button class="wishlist-btn add_to_wishlist" data-id="{{ $product->id }}" style="position: absolute; bottom: 16px; right: 16px; width: 40px; height: 40px; background: white; border: none; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 10px rgba(0,0,0,0.15); color: #718096; transition: all 0.3s ease; cursor: pointer;">
                        <i class="far fa-heart"></i>
                    </button> -->
                    
                    <!-- Product Type Indicator -->
                    <div class="product-type-indicator" style="position: absolute; bottom: 16px; left: 16px; padding: 4px 8px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; {{ $product->is_rentable ? 'background: rgba(52, 152, 219, 0.9); color: white;' : 'background: rgba(39, 174, 96, 0.9); color: white;' }}">
                        {{ $product->is_rentable ? 'RENT' : 'BUY' }}
                    </div>
                </div>
                
                <!-- Card Content -->
                <div class="card-content" style="padding: 24px;">
                    <!-- Brand/Category -->
                    <div class="product-category" style="color: #667eea; font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                        {{ $product->category->name }}
                    </div>
                    
                    <!-- Product Title -->
                    <h3 class="product-name" style="margin-bottom: 0.5rem;">
                        <a href="{{ route('product-detail', $product->slug) }}" style="font-family: 'Poppins', sans-serif; font-size: 1.1rem; font-weight: 600; color: #1F2937; line-height: 1.3; text-decoration: none;">
                            {{ limitText($product->name, 45) }}
                        </a>
                    </h3>
                    
                    <!-- Product Description -->
                    <!-- <p class="product-description" style="color: #718096; font-size: 0.9rem; margin-bottom: 16px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $product->short_description }}
                    </p> -->
                    
                    <!-- Rating and Reviews -->
                    <!-- @if(isset($product->reviews_avg_rating) && $product->reviews_count > 0)
                        <div class="rating-section" style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px;">
                            <div class="rating-badge" style="background: linear-gradient(135deg, #fbbf24, #f59e0b); color: white; padding: 4px 8px; border-radius: 12px; display: flex; align-items: center; gap: 4px; font-size: 0.8rem; font-weight: 600;">
                                <span class="rating-value">{{ number_format($product->reviews_avg_rating, 1) }}</span>
                                <i class="fas fa-star" style="font-size: 0.7rem;"></i>
                            </div>
                            <span class="review-count" style="color: #6B7280; font-size: 0.85rem;">({{ number_format($product->reviews_count) }})</span>
                        </div>
                    @endif -->
                    
                    <!-- Price Section -->
                    <div class="rental-controls" style="background: #F9FAFB; border-radius: 8px; padding: 1rem; margin-top: 1rem;">
                        <div class="pricing-section" style="display: flex; justify-content: space-between; align-items: center;">
                            <div class="price-display">
                                @if($product->is_rentable && $product->rent_price_1_month)
                                    <!-- Rental Price -->
                                    <div class="price-per-month" style="font-family: 'Inter', sans-serif; font-size: 1.1rem; font-weight: 600; color: #1F2937;">
                                        {{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month, 2) }}<span style="font-size: 0.85rem; color: #6B7280; font-weight: 400;">/month</span>
                                    </div>
                                    <!-- @if($product->rent_price_6_months)
                                        <div class="rental-options-preview" style="margin-top: 4px; display: flex; gap: 8px; font-size: 0.75rem; color: #6B7280;">
                                            <span class="rental-option">6mo: {{ $settings->currency_icon }}{{ number_format($product->rent_price_6_months) }}</span>
                                            @if($product->rent_price_12_months)
                                                <span class="rental-option">12mo: {{ $settings->currency_icon }}{{ number_format($product->rent_price_12_months) }}</span>
                                            @endif
                                        </div>
                                    @endif -->
                                @else
                                    <!-- Purchase Price -->
                                    <div class="price-row" style="display: flex; align-items: center; gap: 8px;">
                                        @if(checkDiscount($product))
                                            <span class="current-price" style="font-family: 'Inter', sans-serif; font-size: 1.1rem; font-weight: 600; color: #1F2937;">{{ $settings->currency_icon }}{{ number_format($product->offer_price) }}</span>
                                            <span class="original-price" style="font-size: 0.9rem; color: #9CA3AF; text-decoration: line-through;">{{ $settings->currency_icon }}{{ number_format($product->price) }}</span>
                                        @else
                                            <span class="current-price" style="font-family: 'Inter', sans-serif; font-size: 1.1rem; font-weight: 600; color: #1F2937;">{{ $settings->currency_icon }}{{ number_format($product->price) }}</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Delivery Info -->
                        <div class="delivery-info" style="margin-top: 8px; display: flex; align-items: center; gap: 6px; font-size: 0.8rem; color: #059669;">
                            <i class="fas fa-truck" style="font-size: 0.75rem;"></i>
                            <span>{{ $product->delivery_time ?? 'Free Delivery' }}</span>
                        </div>
                    </div>
                    
                    <!-- Stock Status -->
                    <!-- @if($product->qty <= 5 && $product->qty > 0)
                        <div class="stock-status" style="margin-top: 12px; padding: 8px 12px; background: rgba(251, 191, 36, 0.1); color: #D97706; border-radius: 8px; font-size: 0.8rem; font-weight: 600; display: flex; align-items: center; gap: 6px;">
                            <i class="fas fa-exclamation-triangle"></i>
                            Only {{ $product->qty }} left
                        </div>
                    @elseif($product->qty == 0)
                        <div class="stock-status" style="margin-top: 12px; padding: 8px 12px; background: rgba(239, 68, 68, 0.1); color: #DC2626; border-radius: 8px; font-size: 0.8rem; font-weight: 600; display: flex; align-items: center; gap: 6px;">
                            <i class="fas fa-times-circle"></i>
                            Out of Stock
                        </div>
                    @endif -->
                </div>
                
                <!-- Action Buttons -->
                <!-- <div class="card-actions" style="padding: 0 24px 24px 24px; display: flex; gap: 12px;">
                    @if($product->qty > 0)
                        <form class="cart-form" data-product-type="{{ $product->is_rentable ? 'rental' : 'purchase' }}" style="flex: 1;">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="qty" value="1">
                            
                            @foreach($product->variants as $variant)
                                @if($variant->status != 0)
                                    <select name="variants_items[]" style="display: none;">
                                        @foreach($variant->productVariantItems as $variantItem)
                                            @if($variantItem->status != 0)
                                                <option value="{{ $variantItem->id }}" {{ $variantItem->is_default == 1 ? 'selected' : '' }}>
                                                    {{ $variantItem->name }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                @endif
                            @endforeach
                            
                            <button type="button" class="btn-primary add-to-cart-main" onclick="window.location.href='{{ route('product-detail', $product->slug) }}'" style="width: 100%; background: linear-gradient(135deg, #667eea, #764ba2); color: white; border: none; padding: 12px 20px; border-radius: 12px; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.3s ease; cursor: pointer;">
                                <i class="fas fa-{{ $product->is_rentable ? 'home' : 'shopping-cart' }}"></i>
                                {{ $product->is_rentable ? 'Rent Now' : 'Add to Cart' }}
                            </button>
                        </form>
                    @else
                        <button class="btn-disabled" disabled style="width: 100%; background: #E5E7EB; color: #9CA3AF; border: none; padding: 12px 20px; border-radius: 12px; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; justify-content: center; gap: 8px; cursor: not-allowed;">
                            <i class="fas fa-ban"></i>
                            Out of Stock
                        </button>
                    @endif
                    
                    <button class="btn-secondary show_product_modal" 
                            data-bs-toggle="modal" 
                            data-bs-target="#exampleModal" 
                            data-id="{{ $product->id }}"
                            style="background: white; color: #667eea; border: 2px solid #667eea; padding: 12px; border-radius: 12px; font-weight: 600; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease; cursor: pointer; min-width: 48px;">
                        <i class="far fa-eye"></i>
                    </button>
                </div> -->
            </div>
      
    </div>
</div>

<style>
/* Hover Effects */
.modern-ecommerce-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12) !important;
}

.modern-ecommerce-card:hover .primary-image {
    transform: scale(1.05);
}

.modern-ecommerce-card:hover .hover-image {
    opacity: 1;
}

.wishlist-btn:hover {
    background: #667eea !important;
    color: white !important;
    transform: scale(1.1);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #5a67d8, #6b46c1) !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.btn-secondary:hover {
    background: #667eea !important;
    color: white !important;
}

/* Pulse Animation for Discount Badge */
@keyframes pulse {
    0%, 100% { 
        transform: scale(1); 
    }
    50% { 
        transform: scale(1.05); 
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .product-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)) !important;
        gap: 16px !important;
    }
    
    .card-content {
        padding: 16px !important;
    }
    
    .card-actions {
        padding: 0 16px 16px 16px !important;
        flex-direction: column;
    }
    
    .btn-secondary {
        min-width: auto !important;
        width: 100%;
    }
}

@media (max-width: 480px) {
    .product-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>
</div>

<!-- Enhanced CSS Styles -->


@push('scripts')
<script>
// Modern Ecommerce Card JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Add to cart functionality
    document.querySelectorAll('.add-to-cart-main').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const form = this.closest('.cart-form');
            const productId = form.querySelector('input[name="product_id"]').value;
            const productType = form.getAttribute('data-product-type');
            
            // Add loading state
            this.classList.add('loading');
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
            
            // Simulate AJAX request (replace with actual endpoint)
            setTimeout(() => {
                this.classList.remove('loading');
                this.classList.add('success');
                this.innerHTML = '<i class="fas fa-check"></i> Added!';
                
                showEcomNotification(
                    `Product ${productType === 'rental' ? 'added to rental cart' : 'added to cart'} successfully!`, 
                    'success'
                );
                
                // Reset after delay
                setTimeout(() => {
                    this.classList.remove('success');
                    this.innerHTML = originalText;
                }, 2000);
                
            }, 1000);
        });
    });
    
    // Enhanced wishlist functionality
    document.querySelectorAll('.add_to_wishlist').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const icon = this.querySelector('i');
            const productId = this.getAttribute('data-id');
            const isActive = this.classList.contains('active');
            
            if (!isActive) {
                // Add to wishlist
                icon.classList.remove('far');
                icon.classList.add('fas');
                this.classList.add('active');
                showEcomNotification('Added to wishlist!', 'success');
                
                // Animate button
                this.style.transform = 'scale(1.2)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 200);
                
            } else {
                // Remove from wishlist
                icon.classList.remove('fas');
                icon.classList.add('far');
                this.classList.remove('active');
                showEcomNotification('Removed from wishlist', 'info');
            }
            
            // Simulate AJAX call (replace with actual endpoint)
            fetch('/wishlist/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                },
                body: JSON.stringify({ product_id: productId })
            }).catch(error => {
                console.log('Wishlist action simulated');
            });
        });
    });
    
    // Quick view functionality
    document.querySelectorAll('.show_product_modal').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const productId = this.getAttribute('data-id');
            showEcomNotification('Loading product details...', 'info');
            
            // Simulate loading (replace with actual modal loading)
            setTimeout(() => {
                showEcomNotification('Quick view loaded!', 'success');
            }, 500);
        });
    });
    
    // Enhanced card hover effects with 3D transforms
    document.querySelectorAll('.modern-ecommerce-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
            this.style.zIndex = '10';
            
            // Add subtle rotation based on mouse position
            this.addEventListener('mousemove', handleMouseMove);
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1) rotateX(0) rotateY(0)';
            this.style.zIndex = '1';
            this.removeEventListener('mousemove', handleMouseMove);
        });
        
        function handleMouseMove(e) {
            const card = e.currentTarget;
            const cardRect = card.getBoundingClientRect();
            const cardCenterX = cardRect.left + cardRect.width / 2;
            const cardCenterY = cardRect.top + cardRect.height / 2;
            
            const mouseX = e.clientX;
            const mouseY = e.clientY;
            
            const rotateX = (mouseY - cardCenterY) / 10;
            const rotateY = (cardCenterX - mouseX) / 10;
            
            card.style.transform = `translateY(-5px) scale(1.02) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        }
    });
    
    // Lazy loading for images
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src || img.src;
                img.classList.remove('lazy');
                observer.unobserve(img);
            }
        });
    });
    
    document.querySelectorAll('img[loading="lazy"]').forEach(img => {
        imageObserver.observe(img);
    });
    
    // Enhanced button interactions
    document.querySelectorAll('.btn-primary, .btn-secondary').forEach(btn => {
        btn.addEventListener('click', function(e) {
            // Create ripple effect
            const ripple = document.createElement('span');
            ripple.classList.add('ripple-effect');
            
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
    
    // Image loading effect
    document.querySelectorAll('.primary-image, .hover-image').forEach(img => {
        img.addEventListener('load', function() {
            this.style.opacity = '1';
            this.style.transform = 'scale(1)';
        });
        
        // Set initial state
        img.style.opacity = '0';
        img.style.transform = 'scale(1.1)';
        img.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    });
});

// Enhanced notification system
function showEcomNotification(message, type = 'success') {
    // Remove existing notifications
    document.querySelectorAll('.ecom-notification').forEach(n => n.remove());
    
    const notification = document.createElement('div');
    notification.className = `ecom-notification ecom-notification-${type}`;
    
    const iconClass = {
        'success': 'fas fa-check-circle',
        'error': 'fas fa-exclamation-circle',
        'info': 'fas fa-info-circle',
        'warning': 'fas fa-exclamation-triangle'
    }[type] || 'fas fa-info-circle';
    
    notification.innerHTML = `
        <div class="notification-content">
            <i class="${iconClass}"></i>
            <span>${message}</span>
            <button class="notification-close" onclick="this.parentElement.parentElement.remove()">×</button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => notification.classList.add('show'), 100);
    
    // Auto remove
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// CSS for notifications
if (!document.getElementById('ecom-notification-styles')) {
    const notificationStyles = document.createElement('style');
    notificationStyles.id = 'ecom-notification-styles';
    notificationStyles.innerHTML = `
        .ecom-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 300px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transform: translateX(320px);
            transition: transform 0.3s ease;
        }
        
        .ecom-notification.show {
            transform: translateX(0);
        }
        
        .notification-content {
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .ecom-notification-success { border-left: 4px solid var(--ecom-success); }
        .ecom-notification-error { border-left: 4px solid var(--ecom-danger); }
        .ecom-notification-info { border-left: 4px solid var(--ecom-secondary); }
        .ecom-notification-warning { border-left: 4px solid var(--ecom-warning); }
        
        .ecom-notification i {
            font-size: 16px;
        }
        
        .ecom-notification-success i { color: var(--ecom-success); }
        .ecom-notification-error i { color: var(--ecom-danger); }
        .ecom-notification-info i { color: var(--ecom-secondary); }
        .ecom-notification-warning i { color: var(--ecom-warning); }
        
        .notification-close {
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            color: var(--ecom-gray);
            margin-left: auto;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
        
        .notification-close:hover {
            background: var(--ecom-light-gray);
        }
        
        @media (max-width: 768px) {
            .ecom-notification {
                right: 10px;
                left: 10px;
                max-width: none;
                transform: translateY(-100px);
            }
            
            .ecom-notification.show {
                transform: translateY(0);
            }
        }
    `;
    document.head.appendChild(notificationStyles);
}
</script>
@endpush
