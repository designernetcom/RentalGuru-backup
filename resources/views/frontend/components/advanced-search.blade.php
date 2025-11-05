{{-- Advanced Product Search Component --}}
<div class="advanced-search-container">
    {{-- Main Search Bar --}}
    <div class="main-search-wrapper">
        <div class="search-input-container">
            <i class="fas fa-search search-icon"></i>
            <input type="text" 
                   id="advancedSearchInput" 
                   class="advanced-search-input" 
                   placeholder="Search for furniture, appliances, bikes..." 
                   autocomplete="off"
                   value="{{ request('search') }}">
            <div class="search-suggestions" id="searchSuggestions"></div>
            <div class="search-filters-toggle" id="searchFiltersToggle">
                <i class="fas fa-sliders-h"></i>
                Filters
            </div>
        </div>
        <button class="search-btn" id="executeSearch">
            <span class="search-text">Search</span>
            <span class="search-spinner" style="display: none;">
                <i class="fas fa-spinner fa-spin"></i>
            </span>
        </button>
    </div>

    {{-- Advanced Filters Panel --}}
    <div class="advanced-filters-panel" id="advancedFiltersPanel">
        <div class="filters-header">
            <h3><i class="fas fa-filter"></i> Advanced Search Filters</h3>
            <button class="close-filters" id="closeFilters">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="filters-grid">
            {{-- Category Filter --}}
            <div class="filter-group">
                <label class="filter-label">
                    <i class="fas fa-tags"></i> Category
                </label>
                <select id="categoryFilter" class="filter-select" multiple>
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" 
                                {{ request('category') == $category->slug ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Price Range Filter --}}
            <div class="filter-group">
                <label class="filter-label">
                    <i class="fas fa-rupee-sign"></i> Price Range (Monthly)
                </label>
                <div class="price-range-inputs">
                    <input type="number" 
                           id="minPrice" 
                           class="price-input" 
                           placeholder="Min" 
                           value="{{ request('min_price') }}">
                    <span class="price-separator">to</span>
                    <input type="number" 
                           id="maxPrice" 
                           class="price-input" 
                           placeholder="Max" 
                           value="{{ request('max_price') }}">
                </div>
                <div class="price-slider-container">
                    <input type="range" 
                           id="priceSlider" 
                           class="price-slider" 
                           min="0" 
                           max="10000" 
                           step="100" 
                           value="{{ request('max_price', 5000) }}">
                    <div class="price-labels">
                        <span>₹0</span>
                        <span>₹10,000+</span>
                    </div>
                </div>
            </div>

            {{-- Brand Filter --}}
            <div class="filter-group">
                <label class="filter-label">
                    <i class="fas fa-star"></i> Brand
                </label>
                <div class="brand-search-wrapper">
                    <input type="text" 
                           id="brandSearchInput" 
                           class="brand-search-input" 
                           placeholder="Search brands...">
                    <div class="brand-list" id="brandList">
                        @foreach($brands->take(10) as $brand)
                            <label class="brand-item">
                                <input type="checkbox" 
                                       class="brand-checkbox" 
                                       value="{{ $brand->slug }}"
                                       {{ request('brand') == $brand->slug ? 'checked' : '' }}>
                                <span class="brand-name">{{ $brand->name }}</span>
                                <span class="product-count">({{ $brand->products_count ?? 0 }})</span>
                            </label>
                        @endforeach
                    </div>
                    <button class="show-more-brands" id="showMoreBrands" style="display: {{ $brands->count() > 10 ? 'block' : 'none' }}">
                        Show more brands
                    </button>
                </div>
            </div>

            {{-- Location Filter --}}
            <div class="filter-group">
                <label class="filter-label">
                    <i class="fas fa-map-marker-alt"></i> Delivery Location
                </label>
                <select id="locationFilter" class="filter-select">
                    <option value="">All Locations</option>
                    <option value="mumbai" {{ request('location') == 'mumbai' ? 'selected' : '' }}>Mumbai</option>
                    <option value="delhi" {{ request('location') == 'delhi' ? 'selected' : '' }}>Delhi</option>
                    <option value="bangalore" {{ request('location') == 'bangalore' ? 'selected' : '' }}>Bangalore</option>
                    <option value="hyderabad" {{ request('location') == 'hyderabad' ? 'selected' : '' }}>Hyderabad</option>
                    <option value="pune" {{ request('location') == 'pune' ? 'selected' : '' }}>Pune</option>
                    <option value="chennai" {{ request('location') == 'chennai' ? 'selected' : '' }}>Chennai</option>
                </select>
            </div>

            {{-- Rental Duration Filter --}}
            <div class="filter-group">
                <label class="filter-label">
                    <i class="fas fa-calendar-alt"></i> Rental Duration
                </label>
                <div class="duration-options">
                    <label class="duration-option">
                        <input type="radio" 
                               name="duration" 
                               value="1" 
                               {{ request('duration') == '1' ? 'checked' : '' }}>
                        <span>1 Month</span>
                    </label>
                    <label class="duration-option">
                        <input type="radio" 
                               name="duration" 
                               value="3" 
                               {{ request('duration') == '3' ? 'checked' : '' }}>
                        <span>3 Months</span>
                    </label>
                    <label class="duration-option">
                        <input type="radio" 
                               name="duration" 
                               value="6" 
                               {{ request('duration') == '6' ? 'checked' : '' }}>
                        <span>6 Months</span>
                    </label>
                    <label class="duration-option">
                        <input type="radio" 
                               name="duration" 
                               value="12" 
                               {{ request('duration') == '12' ? 'checked' : '' }}>
                        <span>12+ Months</span>
                    </label>
                </div>
            </div>

            {{-- Condition Filter --}}
            <div class="filter-group">
                <label class="filter-label">
                    <i class="fas fa-certificate"></i> Condition
                </label>
                <div class="condition-options">
                    <label class="condition-option">
                        <input type="checkbox" 
                               class="condition-checkbox" 
                               value="new" 
                               {{ request('condition') == 'new' ? 'checked' : '' }}>
                        <span>Brand New</span>
                    </label>
                    <label class="condition-option">
                        <input type="checkbox" 
                               class="condition-checkbox" 
                               value="like-new" 
                               {{ request('condition') == 'like-new' ? 'checked' : '' }}>
                        <span>Like New</span>
                    </label>
                    <label class="condition-option">
                        <input type="checkbox" 
                               class="condition-checkbox" 
                               value="good" 
                               {{ request('condition') == 'good' ? 'checked' : '' }}>
                        <span>Good</span>
                    </label>
                </div>
            </div>

            {{-- Availability Filter --}}
            <div class="filter-group">
                <label class="filter-label">
                    <i class="fas fa-truck"></i> Availability
                </label>
                <div class="availability-options">
                    <label class="availability-option">
                        <input type="checkbox" 
                               class="availability-checkbox" 
                               value="in_stock" 
                               {{ request('availability') == 'in_stock' ? 'checked' : '' }}>
                        <span>In Stock</span>
                    </label>
                    <label class="availability-option">
                        <input type="checkbox" 
                               class="availability-checkbox" 
                               value="fast_delivery" 
                               {{ request('availability') == 'fast_delivery' ? 'checked' : '' }}>
                        <span>Fast Delivery (24-48 hrs)</span>
                    </label>
                    <label class="availability-option">
                        <input type="checkbox" 
                               class="availability-checkbox" 
                               value="best_seller" 
                               {{ request('availability') == 'best_seller' ? 'checked' : '' }}>
                        <span>Best Sellers</span>
                    </label>
                </div>
            </div>

            {{-- Sorting Options --}}
            <div class="filter-group">
                <label class="filter-label">
                    <i class="fas fa-sort"></i> Sort By
                </label>
                <select id="sortFilter" class="filter-select">
                    <option value="relevance" {{ request('sort') == 'relevance' ? 'selected' : '' }}>Most Relevant</option>
                    <option value="price_low_high" {{ request('sort') == 'price_low_high' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high_low" {{ request('sort') == 'price_high_low' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                    <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                    <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Highest Rated</option>
                </select>
            </div>
        </div>

        {{-- Filter Actions --}}
        <div class="filter-actions">
            <button class="apply-filters-btn" id="applyFilters">
                <i class="fas fa-search"></i>
                Apply Filters
            </button>
            <button class="clear-filters-btn" id="clearFilters">
                <i class="fas fa-times"></i>
                Clear All
            </button>
        </div>
    </div>

    {{-- Active Filters Display --}}
    <div class="active-filters-display" id="activeFiltersDisplay" style="display: none;">
        <div class="active-filters-header">
            <span><i class="fas fa-filter"></i> Active Filters:</span>
            <button class="clear-all-filters" id="clearAllActiveFilters">Clear All</button>
        </div>
        <div class="active-filters-list" id="activeFiltersList"></div>
    </div>

    {{-- Search Results Info --}}
    <div class="search-results-info" id="searchResultsInfo">
        <div class="results-summary">
            <span id="resultsCount">{{ $products->total() ?? 0 }}</span> products found
            <span id="searchQuery">{{ request('search') ? 'for "' . request('search') . '"' : '' }}</span>
        </div>
        <div class="search-suggestions-info" id="searchSuggestionsInfo"></div>
    </div>
</div>

<style>
/* Advanced Search Styles */
.advanced-search-container {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    margin-bottom: 30px;
    overflow: hidden;
    position: relative;
}

.main-search-wrapper {
    display: flex;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #f0f0f0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.search-input-container {
    flex: 1;
    position: relative;
    margin-right: 15px;
}

.search-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 18px;
    z-index: 2;
}

.advanced-search-input {
    width: 100%;
    padding: 16px 50px 16px 50px;
    border: 2px solid #e9ecef;
    border-radius: 25px;
    font-size: 16px;
    background: white;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.advanced-search-input:focus {
    outline: none;
    border-color: #1E3A8A;
    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1), 0 4px 20px rgba(0,0,0,0.15);
}

.search-filters-toggle {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: #1E3A8A;
    color: white;
    padding: 8px 12px;
    border-radius: 20px;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 6px;
}

.search-filters-toggle:hover {
    background: #218838;
    transform: translateY(-50%) scale(1.05);
}

.search-btn {
    background: linear-gradient(135deg, #1E3A8A 0%, #20c997 100%);
    color: white;
    border: none;
    padding: 16px 30px;
    border-radius: 25px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
}

.search-btn:hover {
    background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 25px rgba(40, 167, 69, 0.4);
}

.search-suggestions {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #e9ecef;
    border-top: none;
    border-radius: 0 0 10px 10px;
    max-height: 300px;
    overflow-y: auto;
    z-index: 1000;
    display: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
}

.suggestion-item {
    padding: 12px 16px;
    cursor: pointer;
    border-bottom: 1px solid #f8f9fa;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
}

.suggestion-item:hover {
    background: #f8f9fa;
    color: #1E3A8A;
}

.suggestion-item:last-child {
    border-bottom: none;
}

.suggestion-icon {
    color: #6c757d;
    font-size: 14px;
}

.suggestion-text {
    flex: 1;
}

.suggestion-category {
    font-size: 12px;
    color: #6c757d;
    background: #e9ecef;
    padding: 2px 8px;
    border-radius: 10px;
}

.advanced-filters-panel {
    display: none;
    padding: 25px;
    border-top: 1px solid #f0f0f0;
    background: #fafbfc;
}

.filters-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e9ecef;
}

.filters-header h3 {
    color: #2c3e50;
    font-size: 20px;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.filters-header i {
    color: #1E3A8A;
}

.close-filters {
    background: #dc3545;
    color: white;
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.close-filters:hover {
    background: #c82333;
    transform: scale(1.1);
}

.filters-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin-bottom: 25px;
}

.filter-group {
    background: white;
    padding: 20px;
    border-radius: 10px;
    border: 1px solid #e9ecef;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

.filter-group:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.filter-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 15px;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.filter-label i {
    color: #1E3A8A;
    font-size: 16px;
}

.filter-select {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 14px;
    background: white;
    transition: all 0.3s ease;
}

.filter-select:focus {
    outline: none;
    border-color: #1E3A8A;
    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
}

.price-range-inputs {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
}

.price-input {
    flex: 1;
    padding: 10px 14px;
    border: 2px solid #e9ecef;
    border-radius: 6px;
    font-size: 14px;
    text-align: center;
    background: white;
    transition: all 0.3s ease;
}

.price-input:focus {
    outline: none;
    border-color: #1E3A8A;
    box-shadow: 0 0 0 2px rgba(40, 167, 69, 0.1);
}

.price-separator {
    color: #6c757d;
    font-weight: 600;
}

.price-slider-container {
    position: relative;
}

.price-slider {
    width: 100%;
    height: 6px;
    border-radius: 3px;
    background: #e9ecef;
    outline: none;
    -webkit-appearance: none;
    margin-bottom: 10px;
}

.price-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #1E3A8A;
    cursor: pointer;
    border: 2px solid white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.price-slider::-moz-range-thumb {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #1E3A8A;
    cursor: pointer;
    border: 2px solid white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.price-labels {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: #6c757d;
}

.brand-search-wrapper {
    position: relative;
}

.brand-search-input {
    width: 100%;
    padding: 10px 14px;
    border: 2px solid #e9ecef;
    border-radius: 6px;
    font-size: 14px;
    background: white;
    margin-bottom: 15px;
    transition: all 0.3s ease;
}

.brand-search-input:focus {
    outline: none;
    border-color: #1E3A8A;
    box-shadow: 0 0 0 2px rgba(40, 167, 69, 0.1);
}

.brand-list {
    max-height: 200px;
    overflow-y: auto;
    border: 1px solid #e9ecef;
    border-radius: 6px;
    background: white;
}

.brand-item {
    display: flex;
    align-items: center;
    padding: 10px 12px;
    cursor: pointer;
    border-bottom: 1px solid #f8f9fa;
    transition: all 0.3s ease;
}

.brand-item:hover {
    background: #f8f9fa;
}

.brand-item:last-child {
    border-bottom: none;
}

.brand-checkbox {
    margin-right: 10px;
    accent-color: #1E3A8A;
}

.brand-name {
    flex: 1;
    font-size: 14px;
    color: #2c3e50;
}

.product-count {
    font-size: 12px;
    color: #6c757d;
    background: #e9ecef;
    padding: 2px 8px;
    border-radius: 10px;
}

.show-more-brands {
    width: 100%;
    padding: 8px;
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-top: none;
    color: #1E3A8A;
    cursor: pointer;
    font-size: 12px;
    transition: all 0.3s ease;
}

.show-more-brands:hover {
    background: #e9ecef;
}

.duration-options, .condition-options, .availability-options {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 10px;
}

.duration-option, .condition-option, .availability-option {
    display: flex;
    align-items: center;
    padding: 8px 12px;
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 13px;
}

.duration-option:hover, .condition-option:hover, .availability-option:hover {
    background: #e9ecef;
    border-color: #1E3A8A;
}

.duration-option input, .condition-option input, .availability-option input {
    margin-right: 8px;
    accent-color: #1E3A8A;
}

.filter-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    padding-top: 20px;
    border-top: 2px solid #e9ecef;
}

.apply-filters-btn, .clear-filters-btn {
    padding: 15px 30px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.apply-filters-btn {
    background: linear-gradient(135deg, #1E3A8A 0%, #20c997 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
}

.apply-filters-btn:hover {
    background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
}

.clear-filters-btn {
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
}

.clear-filters-btn:hover {
    background: linear-gradient(135deg, #495057 0%, #343a40 100%);
    transform: translateY(-2px);
}

.active-filters-display {
    padding: 15px 20px;
    background: #e8f5e8;
    border-top: 1px solid #c3e6cb;
}

.active-filters-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.active-filters-header span {
    font-weight: 600;
    color: #155724;
    display: flex;
    align-items: center;
    gap: 8px;
}

.clear-all-filters {
    background: none;
    border: none;
    color: #dc3545;
    cursor: pointer;
    font-size: 12px;
    text-decoration: underline;
}

.active-filters-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.active-filter-tag {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    color: #155724;
    padding: 6px 12px;
    border-radius: 15px;
    font-size: 12px;
    display: flex;
    align-items: center;
    gap: 6px;
    border: 1px solid #c3e6cb;
}

.remove-filter {
    background: none;
    border: none;
    color: #155724;
    cursor: pointer;
    font-weight: bold;
    font-size: 14px;
    line-height: 1;
}

.search-results-info {
    padding: 15px 20px;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.results-summary {
    font-size: 16px;
    color: #2c3e50;
}

.results-summary span {
    font-weight: 600;
}

.search-suggestions-info {
    font-size: 14px;
    color: #6c757d;
}

/* Responsive Design */
@media (max-width: 768px) {
    .main-search-wrapper {
        flex-direction: column;
        gap: 15px;
    }
    
    .search-input-container {
        margin-right: 0;
    }
    
    .search-btn {
        width: 100%;
    }
    
    .filters-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .filter-actions {
        flex-direction: column;
    }
    
    .apply-filters-btn, .clear-filters-btn {
        width: 100%;
        justify-content: center;
    }
    
    .search-results-info {
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }
}

/* Loading States */
.search-loading .advanced-search-input {
    background-image: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

/* Animations */
.advanced-filters-panel.show {
    display: block;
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

.suggestion-item {
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Scrollbar Styling */
.brand-list::-webkit-scrollbar, .search-suggestions::-webkit-scrollbar {
    width: 6px;
}

.brand-list::-webkit-scrollbar-track, .search-suggestions::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.brand-list::-webkit-scrollbar-thumb, .search-suggestions::-webkit-scrollbar-thumb {
    background: #1E3A8A;
    border-radius: 3px;
}

.brand-list::-webkit-scrollbar-thumb:hover, .search-suggestions::-webkit-scrollbar-thumb:hover {
    background: #218838;
}
</style>

<script>
// Advanced Search Functionality
class AdvancedProductSearch {
    constructor() {
        this.searchInput = document.getElementById('advancedSearchInput');
        this.searchButton = document.getElementById('executeSearch');
        this.filtersToggle = document.getElementById('searchFiltersToggle');
        this.filtersPanel = document.getElementById('advancedFiltersPanel');
        this.closeFilters = document.getElementById('closeFilters');
        this.applyFilters = document.getElementById('applyFilters');
        this.clearFilters = document.getElementById('clearFilters');
        this.suggestions = document.getElementById('searchSuggestions');
        
        this.searchTimeout = null;
        this.currentFilters = {};
        
        this.init();
    }
    
    init() {
        this.setupEventListeners();
        this.initializeFilters();
        this.setupAutoComplete();
    }
    
    setupEventListeners() {
        // Search input events
        this.searchInput.addEventListener('input', (e) => {
            this.handleSearchInput(e.target.value);
        });
        
        this.searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                this.executeSearch();
            }
        });
        
        // Search button
        this.searchButton.addEventListener('click', () => {
            this.executeSearch();
        });
        
        // Filters toggle
        this.filtersToggle.addEventListener('click', () => {
            this.toggleFilters();
        });
        
        this.closeFilters.addEventListener('click', () => {
            this.hideFilters();
        });
        
        // Filter actions
        this.applyFilters.addEventListener('click', () => {
            this.executeSearch();
        });
        
        this.clearFilters.addEventListener('click', () => {
            this.clearAllFilters();
        });
        
        // Price range slider
        const priceSlider = document.getElementById('priceSlider');
        if (priceSlider) {
            priceSlider.addEventListener('input', (e) => {
                document.getElementById('maxPrice').value = e.target.value;
            });
        }
        
        // Price inputs
        const minPrice = document.getElementById('minPrice');
        const maxPrice = document.getElementById('maxPrice');
        
        if (minPrice) {
            minPrice.addEventListener('input', () => {
                this.validatePriceRange();
            });
        }
        
        if (maxPrice) {
            maxPrice.addEventListener('input', () => {
                this.validatePriceRange();
                if (priceSlider) {
                    priceSlider.value = maxPrice.value;
                }
            });
        }
        
        // Brand search
        const brandSearch = document.getElementById('brandSearchInput');
        if (brandSearch) {
            brandSearch.addEventListener('input', (e) => {
                this.filterBrands(e.target.value);
            });
        }
        
        // Filter change events
        this.setupFilterChangeEvents();
    }
    
    setupFilterChangeEvents() {
        // Category filter
        const categoryFilter = document.getElementById('categoryFilter');
        if (categoryFilter) {
            categoryFilter.addEventListener('change', () => {
                this.updateActiveFilters();
            });
        }
        
        // Brand checkboxes
        document.querySelectorAll('.brand-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                this.updateActiveFilters();
            });
        });
        
        // Duration options
        document.querySelectorAll('input[name="duration"]').forEach(radio => {
            radio.addEventListener('change', () => {
                this.updateActiveFilters();
            });
        });
        
        // Condition checkboxes
        document.querySelectorAll('.condition-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                this.updateActiveFilters();
            });
        });
        
        // Availability checkboxes
        document.querySelectorAll('.availability-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                this.updateActiveFilters();
            });
        });
        
        // Sort filter
        const sortFilter = document.getElementById('sortFilter');
        if (sortFilter) {
            sortFilter.addEventListener('change', () => {
                this.executeSearch();
            });
        }
        
        // Location filter
        const locationFilter = document.getElementById('locationFilter');
        if (locationFilter) {
            locationFilter.addEventListener('change', () => {
                this.updateActiveFilters();
            });
        }
    }
    
    handleSearchInput(value) {
        clearTimeout(this.searchTimeout);
        
        if (value.length >= 2) {
            this.searchTimeout = setTimeout(() => {
                this.showSuggestions(value);
            }, 300);
        } else {
            this.hideSuggestions();
        }
    }
    
    showSuggestions(query) {
        // Mock suggestions - replace with actual API call
        const mockSuggestions = [
            { text: 'Sofa set', category: 'Furniture', icon: 'fas fa-couch' },
            { text: 'Bed', category: 'Furniture', icon: 'fas fa-bed' },
            { text: 'Refrigerator', category: 'Appliances', icon: 'fas fa-snowflake' },
            { text: 'Washing machine', category: 'Appliances', icon: 'fas fa-tint' },
            { text: 'Dining table', category: 'Furniture', icon: 'fas fa-utensils' }
        ];
        
        const filteredSuggestions = mockSuggestions.filter(item => 
            item.text.toLowerCase().includes(query.toLowerCase())
        );
        
        this.renderSuggestions(filteredSuggestions);
    }
    
    renderSuggestions(suggestions) {
        if (suggestions.length === 0) {
            this.hideSuggestions();
            return;
        }
        
        const suggestionsHTML = suggestions.map(item => `
            <div class="suggestion-item" onclick="advancedSearch.selectSuggestion('${item.text}')">
                <i class="${item.icon} suggestion-icon"></i>
                <span class="suggestion-text">${item.text}</span>
                <span class="suggestion-category">${item.category}</span>
            </div>
        `).join('');
        
        this.suggestions.innerHTML = suggestionsHTML;
        this.suggestions.style.display = 'block';
    }
    
    selectSuggestion(text) {
        this.searchInput.value = text;
        this.hideSuggestions();
        this.executeSearch();
    }
    
    hideSuggestions() {
        this.suggestions.style.display = 'none';
    }
    
    toggleFilters() {
        if (this.filtersPanel.style.display === 'block') {
            this.hideFilters();
        } else {
            this.showFilters();
        }
    }
    
    showFilters() {
        this.filtersPanel.style.display = 'block';
        this.filtersPanel.classList.add('show');
    }
    
    hideFilters() {
        this.filtersPanel.style.display = 'none';
        this.filtersPanel.classList.remove('show');
    }
    
    executeSearch() {
        this.showLoading();
        
        // Collect all filter values
        const searchParams = this.collectSearchParams();
        
        // Build URL with parameters
        const url = new URL(window.location.origin + '{{ route("products.rent") }}');
        Object.keys(searchParams).forEach(key => {
            if (searchParams[key]) {
                url.searchParams.set(key, searchParams[key]);
            }
        });
        
        // Navigate to search results
        window.location.href = url.toString();
    }
    
    collectSearchParams() {
        const params = {};
        
        // Search query
        if (this.searchInput.value.trim()) {
            params.search = this.searchInput.value.trim();
        }
        
        // Category
        const category = document.getElementById('categoryFilter').value;
        if (category) {
            params.category = category;
        }
        
        // Price range
        const minPrice = document.getElementById('minPrice').value;
        const maxPrice = document.getElementById('maxPrice').value;
        if (minPrice) params.min_price = minPrice;
        if (maxPrice) params.max_price = maxPrice;
        
        // Brands
        const selectedBrands = Array.from(document.querySelectorAll('.brand-checkbox:checked'))
            .map(cb => cb.value);
        if (selectedBrands.length > 0) {
            params.brand = selectedBrands.join(',');
        }
        
        // Duration
        const duration = document.querySelector('input[name="duration"]:checked');
        if (duration) {
            params.duration = duration.value;
        }
        
        // Location
        const location = document.getElementById('locationFilter').value;
        if (location) {
            params.location = location;
        }
        
        // Condition
        const selectedConditions = Array.from(document.querySelectorAll('.condition-checkbox:checked'))
            .map(cb => cb.value);
        if (selectedConditions.length > 0) {
            params.condition = selectedConditions.join(',');
        }
        
        // Availability
        const selectedAvailability = Array.from(document.querySelectorAll('.availability-checkbox:checked'))
            .map(cb => cb.value);
        if (selectedAvailability.length > 0) {
            params.availability = selectedAvailability.join(',');
        }
        
        // Sort
        const sort = document.getElementById('sortFilter').value;
        if (sort && sort !== 'relevance') {
            params.sort = sort;
        }
        
        return params;
    }
    
    showLoading() {
        const searchText = this.searchButton.querySelector('.search-text');
        const searchSpinner = this.searchButton.querySelector('.search-spinner');
        
        searchText.style.display = 'none';
        searchSpinner.style.display = 'inline-block';
        
        this.searchButton.disabled = true;
        document.body.classList.add('search-loading');
    }
    
    validatePriceRange() {
        const minPrice = parseInt(document.getElementById('minPrice').value) || 0;
        const maxPrice = parseInt(document.getElementById('maxPrice').value) || 999999;
        
        if (minPrice > maxPrice) {
            document.getElementById('maxPrice').value = minPrice;
        }
    }
    
    filterBrands(query) {
        const brandItems = document.querySelectorAll('.brand-item');
        let visibleCount = 0;
        
        brandItems.forEach(item => {
            const brandName = item.querySelector('.brand-name').textContent.toLowerCase();
            const shouldShow = brandName.includes(query.toLowerCase());
            
            item.style.display = shouldShow ? 'flex' : 'none';
            if (shouldShow) visibleCount++;
        });
        
        // Show "no results" message if needed
        this.toggleBrandNoResults(visibleCount === 0 && query.length > 0);
    }
    
    toggleBrandNoResults(show) {
        const brandList = document.getElementById('brandList');
        let noResultsMsg = brandList.querySelector('.no-brands-message');
        
        if (show && !noResultsMsg) {
            noResultsMsg = document.createElement('div');
            noResultsMsg.className = 'no-brands-message';
            noResultsMsg.innerHTML = '<p style="text-align: center; padding: 20px; color: #6c757d;">No brands found</p>';
            brandList.appendChild(noResultsMsg);
        } else if (!show && noResultsMsg) {
            noResultsMsg.remove();
        }
    }
    
    updateActiveFilters() {
        const activeFilters = this.getActiveFilters();
        this.renderActiveFilters(activeFilters);
    }
    
    getActiveFilters() {
        const filters = [];
        
        // Category
        const category = document.getElementById('categoryFilter');
        if (category && category.value) {
            filters.push({
                type: 'category',
                label: 'Category',
                value: category.selectedOptions[0].text,
                key: 'category'
            });
        }
        
        // Price range
        const minPrice = document.getElementById('minPrice').value;
        const maxPrice = document.getElementById('maxPrice').value;
        if (minPrice || maxPrice) {
            const priceText = `₹${minPrice || '0'} - ₹${maxPrice || '∞'}`;
            filters.push({
                type: 'price',
                label: 'Price',
                value: priceText,
                key: 'price'
            });
        }
        
        // Brands
        const selectedBrands = Array.from(document.querySelectorAll('.brand-checkbox:checked'));
        selectedBrands.forEach(brand => {
            const label = brand.parentElement.querySelector('.brand-name').textContent;
            filters.push({
                type: 'brand',
                label: 'Brand',
                value: label,
                key: `brand-${brand.value}`
            });
        });
        
        // Duration
        const duration = document.querySelector('input[name="duration"]:checked');
        if (duration) {
            filters.push({
                type: 'duration',
                label: 'Duration',
                value: duration.parentElement.textContent.trim(),
                key: 'duration'
            });
        }
        
        // Add more filter types as needed...
        
        return filters;
    }
    
    renderActiveFilters(filters) {
        const activeFiltersDisplay = document.getElementById('activeFiltersDisplay');
        const activeFiltersList = document.getElementById('activeFiltersList');
        
        if (filters.length === 0) {
            activeFiltersDisplay.style.display = 'none';
            return;
        }
        
        const filtersHTML = filters.map(filter => `
            <div class="active-filter-tag" data-filter-key="${filter.key}">
                <span>${filter.label}: ${filter.value}</span>
                <button class="remove-filter" onclick="advancedSearch.removeFilter('${filter.key}')">&times;</button>
            </div>
        `).join('');
        
        activeFiltersList.innerHTML = filtersHTML;
        activeFiltersDisplay.style.display = 'block';
    }
    
    removeFilter(filterKey) {
        // Remove specific filter based on key
        if (filterKey === 'category') {
            document.getElementById('categoryFilter').value = '';
        } else if (filterKey === 'price') {
            document.getElementById('minPrice').value = '';
            document.getElementById('maxPrice').value = '';
            document.getElementById('priceSlider').value = 5000;
        } else if (filterKey.startsWith('brand-')) {
            const brandValue = filterKey.replace('brand-', '');
            const checkbox = document.querySelector(`.brand-checkbox[value="${brandValue}"]`);
            if (checkbox) checkbox.checked = false;
        } else if (filterKey === 'duration') {
            const checkedDuration = document.querySelector('input[name="duration"]:checked');
            if (checkedDuration) checkedDuration.checked = false;
        }
        
        this.updateActiveFilters();
    }
    
    clearAllFilters() {
        // Clear search input
        this.searchInput.value = '';
        
        // Clear all form elements
        document.getElementById('categoryFilter').value = '';
        document.getElementById('minPrice').value = '';
        document.getElementById('maxPrice').value = '';
        document.getElementById('priceSlider').value = 5000;
        document.getElementById('locationFilter').value = '';
        document.getElementById('sortFilter').value = 'relevance';
        
        // Clear checkboxes and radios
        document.querySelectorAll('.brand-checkbox').forEach(cb => cb.checked = false);
        document.querySelectorAll('.condition-checkbox').forEach(cb => cb.checked = false);
        document.querySelectorAll('.availability-checkbox').forEach(cb => cb.checked = false);
        document.querySelectorAll('input[name="duration"]').forEach(radio => radio.checked = false);
        
        // Clear brand search
        document.getElementById('brandSearchInput').value = '';
        this.filterBrands('');
        
        // Update active filters display
        this.updateActiveFilters();
    }
    
    initializeFilters() {
        // Initialize filters based on current URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        
        // Set category filter
        const category = urlParams.get('category');
        if (category) {
            const categorySelect = document.getElementById('categoryFilter');
            if (categorySelect) {
                categorySelect.value = category;
            }
        }
        
        // Set price filters
        const minPrice = urlParams.get('min_price');
        const maxPrice = urlParams.get('max_price');
        if (minPrice) document.getElementById('minPrice').value = minPrice;
        if (maxPrice) {
            document.getElementById('maxPrice').value = maxPrice;
            document.getElementById('priceSlider').value = maxPrice;
        }
        
        // Set brand filters
        const brands = urlParams.get('brand');
        if (brands) {
            brands.split(',').forEach(brand => {
                const checkbox = document.querySelector(`.brand-checkbox[value="${brand}"]`);
                if (checkbox) checkbox.checked = true;
            });
        }
        
        // Set duration filter
        const duration = urlParams.get('duration');
        if (duration) {
            const radio = document.querySelector(`input[name="duration"][value="${duration}"]`);
            if (radio) radio.checked = true;
        }
        
        // Update active filters display
        this.updateActiveFilters();
    }
    
    setupAutoComplete() {
        // Hide suggestions when clicking outside
        document.addEventListener('click', (e) => {
            if (!this.searchInput.contains(e.target) && !this.suggestions.contains(e.target)) {
                this.hideSuggestions();
            }
        });
    }
}

// Initialize advanced search when DOM is loaded
let advancedSearch;
document.addEventListener('DOMContentLoaded', function() {
    advancedSearch = new AdvancedProductSearch();
});
</script>