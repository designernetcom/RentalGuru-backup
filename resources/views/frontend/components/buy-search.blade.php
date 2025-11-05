{{-- Buy Products Search Component --}}
<div class="buy-search-container">
    {{-- Main Search Bar --}}
    <div class="search-wrapper">
        <form action="{{ route('products.buy') }}" method="GET" class="search-form">
            <div class="search-input-group">
                <i class="fas fa-search search-icon"></i>
                <input type="text" 
                       name="search" 
                       class="search-input" 
                       placeholder="Search for furniture, appliances..." 
                       value="{{ request('search') }}"
                       autocomplete="off">
                <button type="button" class="filters-toggle-btn" onclick="toggleBuyFilters()">
                    <i class="fas fa-filter"></i>
                    <span style="color:#fff;">Filters</span>
                </button>
          
            </div>

            {{-- Advanced Filters Panel --}}
            <div class="advanced-filters" id="buyAdvancedFilters" style="display: none;">
                <div class="filters-grid">
                    {{-- Category Filter --}}
                    <div class="filter-group">
                        <label class="filter-label">
                            <i class="fas fa-tags"></i> Category
                        </label>
                        <select name="category" class="filter-select">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Price Range Filter --}}
                    <div class="filter-group">
                        <label class="filter-label">
                            <i class="fas fa-rupee-sign"></i> Price Range
                        </label>
                        <div class="price-inputs">
                            <input type="number" 
                                   name="min_price" 
                                   placeholder="Min Price" 
                                   value="{{ request('min_price') }}"
                                   class="price-input">
                            <span class="price-separator">to</span>
                            <input type="number" 
                                   name="max_price" 
                                   placeholder="Max Price" 
                                   value="{{ request('max_price') }}"
                                   class="price-input">
                        </div>
                    </div>

                    {{-- Brand Filter --}}
                    <div class="filter-group">
                        <label class="filter-label">
                            <i class="fas fa-star"></i> Brand
                        </label>
                        <select name="brand" class="filter-select">
                            <option value="">All Brands</option>
                            @foreach($brands->take(20) as $brand)
                                <option value="{{ $brand->slug }}" {{ request('brand') == $brand->slug ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Sort Filter --}}
                    <div class="filter-group">
                        <label class="filter-label">
                            <i class="fas fa-sort"></i> Sort By
                        </label>
                        <select name="sort" class="filter-select">
                            <option value="relevance" {{ request('sort') == 'relevance' ? 'selected' : '' }}>Most Relevant</option>
                            <option value="price_low_high" {{ request('sort') == 'price_low_high' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_high_low" {{ request('sort') == 'price_high_low' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                        </select>
                    </div>

                    {{-- Condition Filter --}}
                    <div class="filter-group">
                        <label class="filter-label">
                            <i class="fas fa-certificate"></i> Product Type
                        </label>
                        <select name="product_type" class="filter-select">
                            <option value="">All Types</option>
                            <option value="new_arrival" {{ request('product_type') == 'new_arrival' ? 'selected' : '' }}>New Arrivals</option>
                            <option value="featured_product" {{ request('product_type') == 'featured_product' ? 'selected' : '' }}>Featured</option>
                            <option value="top_product" {{ request('product_type') == 'top_product' ? 'selected' : '' }}>Top Products</option>
                            <option value="best_product" {{ request('product_type') == 'best_product' ? 'selected' : '' }}>Best Products</option>
                        </select>
                    </div>

                    {{-- Availability Filter --}}
                    <div class="filter-group">
                        <label class="filter-label">
                            <i class="fas fa-check-circle"></i> Availability
                        </label>
                        <select name="availability" class="filter-select">
                            <option value="">All Items</option>
                            <option value="in_stock" {{ request('availability') == 'in_stock' ? 'selected' : '' }}>In Stock</option>
                            <option value="on_sale" {{ request('availability') == 'on_sale' ? 'selected' : '' }}>On Sale</option>
                        </select>
                    </div>
                </div>

                {{-- Filter Actions --}}
                <div class="filter-actions">
                    <button type="submit" class="apply-filters-btn">
                        <i class="fas fa-search"></i>
                        Apply Filters
                    </button>
                    <button type="button" class="clear-filters-btn" onclick="clearBuyFilters()">
                        <i class="fas fa-times"></i>
                        Clear All
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Active Filters Display --}}
    @if(request()->hasAny(['search', 'category', 'brand', 'min_price', 'max_price', 'sort', 'product_type', 'availability']))
        <div class="active-filters">
            <div class="active-filters-header">
                <span><i class="fas fa-filter"></i> Active Filters:</span>
                <a href="{{ route('products.buy') }}" class="clear-all-btn">Clear All</a>
            </div>
            <div class="filter-tags">
                @if(request('search'))
                    <span class="filter-tag">
                        Search: "{{ request('search') }}"
                        <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="remove-tag">×</a>
                    </span>
                @endif
                
                @if(request('category'))
                    <span class="filter-tag">
                        Category: {{ ucwords(str_replace('-', ' ', request('category'))) }}
                        <a href="{{ request()->fullUrlWithQuery(['category' => null]) }}" class="remove-tag">×</a>
                    </span>
                @endif
                
                @if(request('brand'))
                    <span class="filter-tag">
                        Brand: {{ ucwords(str_replace('-', ' ', request('brand'))) }}
                        <a href="{{ request()->fullUrlWithQuery(['brand' => null]) }}" class="remove-tag">×</a>
                    </span>
                @endif
                
                @if(request('min_price') || request('max_price'))
                    <span class="filter-tag">
                        Price: ₹{{ request('min_price', '0') }} - ₹{{ request('max_price', '∞') }}
                        <a href="{{ request()->fullUrlWithQuery(['min_price' => null, 'max_price' => null]) }}" class="remove-tag">×</a>
                    </span>
                @endif
                
                @if(request('product_type'))
                    <span class="filter-tag">
                        Type: {{ ucwords(str_replace('_', ' ', request('product_type'))) }}
                        <a href="{{ request()->fullUrlWithQuery(['product_type' => null]) }}" class="remove-tag">×</a>
                    </span>
                @endif
                
                @if(request('availability'))
                    <span class="filter-tag">
                        Availability: {{ ucwords(str_replace('_', ' ', request('availability'))) }}
                        <a href="{{ request()->fullUrlWithQuery(['availability' => null]) }}" class="remove-tag">×</a>
                    </span>
                @endif
            </div>
        </div>
    @endif

    {{-- Results Info --}}
    <div class="search-results-info">
        <div class="results-count">
            <strong>{{ $products->total() }}</strong> products found
            @if(request('search'))
                for <strong>"{{ request('search') }}"</strong>
            @endif
        </div>
    </div>
</div>

<style>
/* Buy Products Search Styles */
.buy-search-container {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.08);
    margin-bottom: 25px;
    overflow: hidden;
}

.search-wrapper {
    padding: 20px;
}

.search-form {
    width: 100%;
}

.search-input-group {
    display: flex;
    align-items: center;
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 25px;
    padding: 5px;
    transition: border-color 0.3s ease;
}

.search-input-group:focus-within {
    border-color: #1E3A8A;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
}

.search-icon {
    margin-left: 15px;
    margin-right: 10px;
    color: #6c757d;
    font-size: 18px;
}

.search-input {
    flex: 1;
    border: none;
    background: transparent;
    padding: 12px 10px;
    font-size: 16px;
    color: #495057;
}

.search-input:focus {
    outline: none;
}

.filters-toggle-btn, .search-btn {
    background: #1E3A8A;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 20px;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 5px;
    margin-left: 5px;
}

.filters-toggle-btn:hover, .search-btn:hover {
    background: #1E3A8A;
    transform: translateY(-1px);
}

.search-btn {
    background: linear-gradient(135deg, #1E3A8A 0%, #1E3A8A 100%);
    font-weight: 600;
}

.advanced-filters {
    margin-top: 20px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.filters-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.filter-group {
    display: flex;
    flex-direction: column;
}

.filter-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 8px;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.filter-label i {
    color: #1E3A8A;
}

.filter-select, .price-input {
    padding: 8px 12px;
    border: 1px solid #ced4da;
    border-radius: 6px;
    background: white;
    font-size: 14px;
    transition: border-color 0.3s ease;
}

.filter-select:focus, .price-input:focus {
    outline: none;
    border-color: #1E3A8A;
    box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.1);
}

.price-inputs {
    display: flex;
    align-items: center;
    gap: 10px;
}

.price-input {
    flex: 1;
}

.price-separator {
    color: #6c757d;
    font-weight: 500;
}

.filter-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
}

.apply-filters-btn, .clear-filters-btn {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 6px;
}

.apply-filters-btn {
    background: #1E3A8A;
    color: white;
}

.apply-filters-btn:hover {
    background: #0056b3;
    transform: translateY(-1px);
}

.clear-filters-btn {
    background: #6c757d;
    color: white;
}

.clear-filters-btn:hover {
    background: #5a6268;
    transform: translateY(-1px);
}

.active-filters {
    padding: 15px 20px;
    background: #d1ecf1;
    border-top: 1px solid #bee5eb;
}

.active-filters-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.active-filters-header span {
    font-weight: 600;
    color: #0c5460;
    display: flex;
    align-items: center;
    gap: 6px;
}

.clear-all-btn {
    color: #dc3545;
    text-decoration: none;
    font-size: 12px;
    padding: 4px 8px;
    border-radius: 4px;
    transition: background-color 0.3s ease;
}

.clear-all-btn:hover {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
    text-decoration: none;
}

.filter-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.filter-tag {
    background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
    color: #0c5460;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    display: flex;
    align-items: center;
    gap: 4px;
    border: 1px solid #bee5eb;
}

.remove-tag {
    color: #0c5460;
    text-decoration: none;
    font-weight: bold;
    margin-left: 4px;
    font-size: 14px;
    line-height: 1;
}

.remove-tag:hover {
    color: #062c33;
    text-decoration: none;
}

.search-results-info {
    padding: 15px 20px;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
}

.results-count {
    color: #495057;
    font-size: 14px;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .search-input-group {
        flex-direction: column;
        align-items: stretch;
        border-radius: 10px;
        padding: 10px;
    }

    .search-input {
        margin-bottom: 10px;
        padding: 12px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        background: white;
    }

    .filters-toggle-btn, .search-btn {
        margin-left: 0;
        margin-bottom: 5px;
        justify-content: center;
        border-radius: 6px;
    }

    .filters-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .filter-actions {
        flex-direction: column;
    }

    .price-inputs {
        flex-direction: column;
        gap: 8px;
    }

    .price-separator {
        display: none;
    }
}

/* Animation */
.advanced-filters.show {
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<script>
function toggleBuyFilters() {
    const filters = document.getElementById('buyAdvancedFilters');
    const isVisible = filters.style.display !== 'none';
    
    if (isVisible) {
        filters.style.display = 'none';
    } else {
        filters.style.display = 'block';
        filters.classList.add('show');
    }
}

function clearBuyFilters() {
    // Clear all form inputs
    document.querySelector('.search-form').reset();
    
    // Navigate to clean URL
    window.location.href = '{{ route("products.buy") }}';
}

// Auto-submit on filter change for better UX
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.search-form');
    const filters = form.querySelectorAll('select[name]:not([name="search"])');
    
    filters.forEach(filter => {
        filter.addEventListener('change', function() {
            // Optional: Auto-submit on change
            // form.submit();
        });
    });
});
</script>