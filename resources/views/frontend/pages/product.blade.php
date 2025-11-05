
@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || Discover Premium Furniture
@endsection

@section('content')
    <!-- Hero Section -->
    <!-- <section class="modern-hero-section">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1 class="hero-title">Discover Premium Furniture</h1>
                    <p class="hero-subtitle">Transform your space with our curated collection of modern furniture and appliances</p>
                </div>
                <div class="hero-tabs">
                    <div class="tab-container">
                        <button class="tab-btn active" data-tab="buy">
                            <i class="fas fa-shopping-cart"></i>
                            <span>Buy Furniture</span>
                        </button>
                        <button class="tab-btn" data-tab="rent">
                            <i class="fas fa-home"></i>
                            <span>Rent Furniture</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <!-- Category Showcase -->
    <!-- <section class="category-showcase">


        <div class="container">
            <div class="section-header">
                <h2>Shop by Category</h2>
                <p>Explore our premium collection</p>
            </div>
            <div class="category-grid">
                <div class="category-item" data-aos="fade-up" data-aos-delay="100">
                    <a href="{{ route('products.index', ['category' => 'sofa']) }}" class="category-link">
                        <div class="category-image">
                            <img src="{{ asset('frontend/assets/images/icon/Living Room.avif') }}" alt="Living Room">
                            <div class="category-overlay">
                                <i class="fas fa-couch"></i>
                            </div>
                        </div>
                        <h3>Living Room</h3>
                        <p>Comfortable sofas & seating</p>
                    </a>
                </div>
                
                <div class="category-item" data-aos="fade-up" data-aos-delay="200">
                    <a href="{{ route('products.index', ['category' => 'bed']) }}" class="category-link">
                        <div class="category-image">
                            <img src="{{ asset('frontend/assets/images/icon/Bedroom.avif') }}" alt="Bedroom">
                            <div class="category-overlay">
                                <i class="fas fa-bed"></i>
                            </div>
                        </div>
                        <h3>Bedroom</h3>
                        <p>Beds & bedroom furniture</p>
                    </a>
                </div>
                
                <div class="category-item" data-aos="fade-up" data-aos-delay="300">
                    <a href="{{ route('products.index', ['category' => 'dining-set']) }}" class="category-link">
                        <div class="category-image">
                            <img src="{{ asset('frontend/assets/images/icon/Dining.avif') }}" alt="Dining">
                            <div class="category-overlay">
                                <i class="fas fa-utensils"></i>
                            </div>
                        </div>
                        <h3>Dining</h3>
                        <p>Tables & dining sets</p>
                    </a>
                </div>
                
                <div class="category-item" data-aos="fade-up" data-aos-delay="400">
                    <a href="{{ route('products.index', ['category' => 'wardrobe']) }}" class="category-link">
                        <div class="category-image">
                            <img src="{{ asset('frontend/assets/images/icon/Storage.avif') }}" alt="Storage">
                            <div class="category-overlay">
                                <i class="fas fa-archive"></i>
                            </div>
                        </div>
                        <h3>Storage</h3>
                        <p>Wardrobes & storage solutions</p>
                    </a>
                </div>
                
                <div class="category-item" data-aos="fade-up" data-aos-delay="500">
                    <a href="{{ route('products.index', ['category' => 'chair']) }}" class="category-link">
                        <div class="category-image">
                            <img src="{{ asset('frontend/assets/images/icon/chair_icon_v5.avif') }}" alt="Office">
                            <div class="category-overlay">
                                <i class="fas fa-chair"></i>
                            </div>
                        </div>
                        <h3>Office & Study</h3>
                        <p>Chairs & work furniture</p>
                    </a>
                </div>
                
                <div class="category-item" data-aos="fade-up" data-aos-delay="600">
                    <a href="{{ route('products.index', ['category' => 'refrigerator']) }}" class="category-link">
                        <div class="category-image">
                            <img src="{{ asset('frontend/assets/images/icon/refrigarator.jpg') }}" alt="Appliances">
                            <div class="category-overlay">
                                <i class="fas fa-plug"></i>
                            </div>
                        </div>
                        <h3>Appliances</h3>
                        <p>Home & kitchen appliances</p>
                    </a>
                </div>
            </div>
        </div>
    </section> -->

            <div class="custom-breadcrumb" style="background: white; padding: 1rem 0; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" style="color: #7355b0; text-decoration: none; font-weight: 500;"><i class="fas fa-home"></i> Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Products</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Main Products Section -->
    <section class="modern-products-section">
        <div class="container">
            <div class="products-layout">
                <!-- Modern Sidebar -->
                <div class="modern-sidebar">
                    <div class="sidebar-header">
                        <h3><i class="fas fa-filter"></i> Filters</h3>
                        <button class="clear-all-filters" onclick="window.location.href='{{ route('products.index') }}'">
                            <i class="fas fa-times"></i> Clear All
                        </button>
                    </div>
                    
                    <div class="filter-section">
                        <h4>Categories</h4>
                        <div class="filter-options">
                            @foreach ($categories as $category)
                                <label class="filter-option">
                                    <input type="radio" name="category" value="{{ $category->slug }}" 
                                           {{ request('category') == $category->slug ? 'checked' : '' }}
                                           onchange="applyFilter('category', '{{ $category->slug }}')">
                                    <span class="checkmark"></span>
                                    <span class="option-text">{{ $category->name }}</span>
                                    <span class="option-count">({{ $category->products_count ?? 0 }})</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="filter-section">
                        <h4>Price Range</h4>
                        <div class="price-range-container">
                            <div class="price-inputs">
                                <input type="number" placeholder="Min" id="minPrice" value="{{ request('min_price') }}">
                                <span>to</span>
                                <input type="number" placeholder="Max" id="maxPrice" value="{{ request('max_price') }}">
                            </div>
                            <button class="apply-price-btn" onclick="applyPriceRange()">Apply</button>
                        </div>
                    </div>

                    <div class="filter-section">
                        <h4>Brands</h4>
                        <div class="filter-options">
                            @foreach ($brands->take(8) as $brand)
                                <label class="filter-option">
                                    <input type="radio" name="brand" value="{{ $brand->slug }}"
                                           {{ request('brand') == $brand->slug ? 'checked' : '' }}
                                           onchange="applyFilter('brand', '{{ $brand->slug }}')">
                                    <span class="checkmark"></span>
                                    <span class="option-text">{{ $brand->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="products-content">
                    <!-- Advanced Search Component -->
                    @include('frontend.components.general-search')
                    
                    <!-- Products Header -->
                    <div class="products-header">
                        <div class="products-info">
                            <h3>{{ $products->total() }} Products Found</h3>
                            @if(request('search'))
                                <p>Showing results for "<strong>{{ request('search') }}</strong>"</p>
                            @endif
                        </div>
                        
                        <div class="view-controls">
                            <div class="view-toggle">
                                <button class="view-btn {{session()->get('product_list_style') != 'list' ? 'active' : ''}} list-view" 
                                        data-id="grid" title="Grid View">
                                    <i class="fas fa-th"></i>
                                </button>
                                <button class="view-btn {{session()->get('product_list_style') == 'list' ? 'active' : ''}} list-view" 
                                        data-id="list" title="List View">
                                    <i class="fas fa-list"></i>
                                </button>
                            </div>
                            
                            <div class="sort-dropdown">
                                <select name="sort" onchange="applySort(this.value)">
                                    <option value="relevance" {{ request('sort') == 'relevance' ? 'selected' : '' }}>Most Relevant</option>
                                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                                    <option value="price_low_high" {{ request('sort') == 'price_low_high' ? 'selected' : '' }}>Price: Low to High</option>
                                    <option value="price_high_low" {{ request('sort') == 'price_high_low' ? 'selected' : '' }}>Price: High to Low</option>
                                    <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                                </select>
                            </div>
                        </div>
                    </div>
                        
                        <!-- Modern Product Grid -->
                        <div class="modern-products-grid" id="productsContainer">
                            <!-- Grid View -->
                            <div class="products-grid {{session()->get('product_list_style') != 'list' ? 'active' : ''}}" id="gridView">
                                @forelse ($products as $product)
                                    <div class="modern-product-card" data-aos="fade-up">
                                        <!-- Product Image -->
                                        <div class="product-image-container">
                                            <a href="{{ route('product-detail', $product->slug) }}" class="product-link">
                                                <img src="{{ asset($product->thumb_image) }}" 
                                                     alt="{{ $product->name }}" 
                                                     class="product-image primary">
                                                @if(isset($product->productImageGalleries[0]->image))
                                                    <img src="{{ asset($product->productImageGalleries[0]->image) }}" 
                                                         alt="{{ $product->name }}" 
                                                         class="product-image secondary">
                                                @endif
                                            </a>
                                            
                                            <!-- Product Badges -->
                                            <div class="product-badges">
                                                @if ($product->product_type)
                                                    <span class="badge badge-{{ $product->product_type }}">
                                                        {{ productType($product->product_type) }}
                                                    </span>
                                                @endif
                                                @if (checkDiscount($product))
                                                    <span class="badge badge-discount">
                                                        -{{ calculateDiscountPercent($product->price, $product->offer_price) }}% OFF
                                                    </span>
                                                @endif
                                            </div>
                                            
                                            <!-- Quick Actions -->
                                            <div class="product-actions">
                                                <button class="action-btn wishlist-btn" onclick="toggleWishlist({{ $product->id }})" title="Add to Wishlist">
                                                    <i class="far fa-heart"></i>
                                                </button>
                                                <button class="action-btn quick-view-btn" onclick="quickView({{ $product->id }})" title="Quick View">
                                                    <i class="far fa-eye"></i>
                                                </button>
                                                <button class="action-btn compare-btn" onclick="addToCompare({{ $product->id }})" title="Compare">
                                                    <i class="fas fa-exchange-alt"></i>
                                                </button>
                                            </div>
                                            
                                            <!-- Availability Tag -->
                                            <div class="availability-tag {{ $product->is_rentable ? 'rentable' : 'purchasable' }}">
                                                {{ $product->is_rentable ? 'For Rent' : 'For Sale' }}
                                            </div>
                                        </div>
                                        
                                        <!-- Product Info -->
                                        <div class="product-info">
                                            <div class="product-category">
                                                {{ $product->category->name }}
                                            </div>
                                            
                                            <h3 class="product-title">
                                                <a href="{{ route('product-detail', $product->slug) }}">
                                                    {{ limitText($product->name, 60) }}
                                                </a>
                                            </h3>
                                            
                                            <!-- Product Rating -->
                                            <div class="product-rating">
                                                <div class="stars">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <i class="{{ $i <= ($product->ratings_avg_review ?? 0) ? 'fas' : 'far' }} fa-star"></i>
                                                    @endfor
                                                </div>
                                                <span class="rating-text">({{ $product->reviews_count ?? 0 }} reviews)</span>
                                            </div>
                                            
                                            <!-- Product Price -->
                                            <div class="product-pricing">
                                                @if ($product->is_rentable && $product->rent_price_1_month)
                                                    <div class="rent-price">
                                                        <span class="price-value">{{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month) }}</span>
                                                        <span class="price-period">/month</span>
                                                    </div>
                                                @else
                                                    <div class="sale-price">
                                                        @if (checkDiscount($product))
                                                            <span class="current-price">{{ $settings->currency_icon }}{{ number_format($product->offer_price) }}</span>
                                                            <span class="original-price">{{ $settings->currency_icon }}{{ number_format($product->price) }}</span>
                                                        @else
                                                            <span class="current-price">{{ $settings->currency_icon }}{{ number_format($product->price) }}</span>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <!-- Add to Cart Button -->
                                            <div class="product-cart">
                                                <button class="add-to-cart-btn" onclick="addToCart({{ $product->id }})">
                                                    <i class="fas fa-shopping-cart"></i>
                                                    <span style="color:#fff;">{{ $product->is_rentable ? 'Rent Now' : 'Add to Cart' }}</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="no-products-found">
                                        <div class="no-products-content">
                                            <i class="fas fa-search no-products-icon"></i>
                                            <h3>No products found</h3>
                                            <p>Try adjusting your filters or search terms</p>
                                            <button class="reset-filters-btn" onclick="window.location.href='{{ route('products.index') }}'">
                                                <i class="fas fa-refresh"></i>
                                                Reset Filters
                                            </button>
                                        </div>
                                    </div>
                                @endforelse
                            
                            <!-- List View -->
                            <div class="products-list {{session()->get('product_list_style') == 'list' ? 'active' : ''}}" id="listView">
                                @forelse ($products as $product)
                                    <div class="modern-product-list-item" data-aos="fade-up">
                                        <!-- Product Image -->
                                        <div class="list-product-image">
                                            <a href="{{ route('product-detail', $product->slug) }}">
                                                <img src="{{ asset($product->thumb_image) }}" alt="{{ $product->name }}">
                                            </a>
                                            <div class="list-badges">
                                                @if ($product->product_type)
                                                    <span class="badge badge-{{ $product->product_type }}">
                                                        {{ productType($product->product_type) }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <!-- Product Details -->
                                        <div class="list-product-details">
                                            <div class="list-product-info">
                                                <div class="product-category">{{ $product->category->name }}</div>
                                                
                                                <h3 class="product-title">
                                                    <a href="{{ route('product-detail', $product->slug) }}">{{ $product->name }}</a>
                                                </h3>
                                                
                                                <div class="product-rating">
                                                    <div class="stars">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            <i class="{{ $i <= ($product->ratings_avg_review ?? 0) ? 'fas' : 'far' }} fa-star"></i>
                                                        @endfor
                                                    </div>
                                                    <span class="rating-text">({{ $product->reviews_count ?? 0 }} reviews)</span>
                                                </div>
                                                
                                                <p class="product-description">{{ limitText($product->short_description, 120) }}</p>
                                            </div>
                                            
                                            <div class="list-product-actions">
                                                <div class="product-pricing">
                                                    @if ($product->is_rentable && $product->rent_price_1_month)
                                                        <div class="rent-price">
                                                            <span class="price-value">{{ $settings->currency_icon }}{{ number_format($product->rent_price_1_month) }}</span>
                                                            <span class="price-period">/month</span>
                                                        </div>
                                                    @else
                                                        <div class="sale-price">
                                                            @if (checkDiscount($product))
                                                                <span class="current-price">{{ $settings->currency_icon }}{{ number_format($product->offer_price) }}</span>
                                                                <span class="original-price">{{ $settings->currency_icon }}{{ number_format($product->price) }}</span>
                                                            @else
                                                                <span class="current-price">{{ $settings->currency_icon }}{{ number_format($product->price) }}</span>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                                
                                                <div class="list-action-buttons">
                                                    <button class="add-to-cart-btn" onclick="addToCart({{ $product->id }})">
                                                        <i class="fas fa-shopping-cart"></i>
                                                        {{ $product->is_rentable ? 'Rent Now' : 'Add to Cart' }}
                                                    </button>
                                                    <button class="wishlist-btn" onclick="toggleWishlist({{ $product->id }})">
                                                        <i class="far fa-heart"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="no-products-found">
                                        <div class="no-products-content">
                                            <i class="fas fa-search no-products-icon"></i>
                                            <h3>No products found</h3>
                                            <p>Try adjusting your filters or search terms</p>
                                            <button class="reset-filters-btn" onclick="window.location.href='{{ route('products.index') }}'">
                                                <i class="fas fa-refresh"></i>
                                                Reset Filters
                                            </button>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                        
                        <!-- Modern Pagination -->
                        @if($products->hasPages())
                            <div class="modern-pagination">
                                <div class="pagination-info">
                                    <span>Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} results</span>
                                </div>
                                <div class="pagination-links">
                                    {{ $products->withQueryString()->links() }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

<style>
/* Modern Product Page Styles */
:root {
    --primary-color: #2c3e50;
    --secondary-color: #7355b0;
    --accent-color: #e74c3c;
    --success-color: #27ae60;
    --warning-color: #f39c12;
    --light-bg: #f8f9fa;
    --dark-text: #2c3e50;
    --light-text: #7f8c8d;
    --border-color: #e9ecef;
    --shadow-light: 0 2px 10px rgba(0,0,0,0.08);
    --shadow-medium: 0 4px 20px rgba(0,0,0,0.12);
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

body {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
}

/* Hero Section */
.modern-hero-section {
    position: relative;
    background: linear-gradient(135deg, #7355b0 0%, #7355b0 100%);
    padding: 80px 0 60px;
    overflow: hidden;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.3);
    z-index: 1;
}

.hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    color: white;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 20px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.hero-subtitle {
    font-size: 1.3rem;
    margin-bottom: 40px;
    opacity: 0.9;
}

.tab-container {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 40px;
}

.tab-btn {
    background: rgba(255,255,255,0.1);
    border: 2px solid rgba(255,255,255,0.3);
    color: white;
    padding: 15px 30px;
    border-radius: 50px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    backdrop-filter: blur(10px);
}

.tab-btn.active,
.tab-btn:hover {
    background: rgba(255,255,255,0.2);
    border-color: rgba(255,255,255,0.5);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.tab-btn i {
    margin-right: 10px;
}

/* Category Showcase */
.category-showcase {
    padding: 80px 0;
    background: white;
}

.section-header {
    text-align: center;
    margin-bottom: 60px;
}

.section-header h2 {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--dark-text);
    margin-bottom: 15px;
}

.section-header p {
    font-size: 1.2rem;
    color: var(--light-text);
}

.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}

.category-item {
    background: white;
    border-radius: 20px;
    padding: 30px 20px;
    text-align: center;
    box-shadow: var(--shadow-light);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.category-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.8), transparent);
    transition: var(--transition);
}

.category-item:hover::before {
    left: 100%;
}

.category-item:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow-medium);
}

.category-image {
    position: relative;
    width: 80px;
    height: 80px;
    margin: 0 auto 20px;
    border-radius: 50%;
    overflow: hidden;
    background: var(--light-bg);
}

.category-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.category-overlay {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: var(--secondary-color);
    font-size: 2rem;
    opacity: 0;
    transition: var(--transition);
}

.category-item:hover .category-overlay {
    opacity: 1;
}

.category-item h3 {
    font-size: 1.4rem;
    font-weight: 600;
    color: var(--dark-text);
    margin-bottom: 10px;
}

.category-item p {
    color: var(--light-text);
    font-size: 0.95rem;
}

.category-link {
    text-decoration: none;
    color: inherit;
    display: block;
}

/* Main Products Section */
.modern-products-section {
    padding: 60px 0 80px;
}

.products-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 40px;
}

/* Modern Sidebar */
.modern-sidebar {
    background: white;
    border-radius: 20px;
    padding: 30px;
    height: fit-content;
    box-shadow: var(--shadow-light);
    position: sticky;
    top: 20px;
}

.sidebar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid var(--light-bg);
}

.sidebar-header h3 {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--dark-text);
}

.clear-all-filters {
    background: none;
    border: none;
    color: var(--accent-color);
    font-size: 0.9rem;
    cursor: pointer;
    transition: var(--transition);
}

.clear-all-filters:hover {
    color: #c0392b;
}

.filter-section {
    margin-bottom: 35px;
}

.filter-section h4 {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--dark-text);
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid var(--border-color);
}

.filter-option {
    display: flex;
    align-items: center;
    padding: 10px 0;
    cursor: pointer;
    transition: var(--transition);
    position: relative;
}

.filter-option:hover {
    background: var(--light-bg);
    border-radius: 8px;
    padding-left: 10px;
}

.filter-option input[type="radio"] {
    opacity: 0;
    position: absolute;
}

.checkmark {
    width: 18px;
    height: 18px;
    border: 2px solid var(--border-color);
    border-radius: 50%;
    margin-right: 12px;
    position: relative;
    transition: var(--transition);
}

.filter-option input:checked + .checkmark {
    border-color: var(--secondary-color);
    background: var(--secondary-color);
}

.filter-option input:checked + .checkmark::after {
    content: '';
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: white;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

.option-text {
    flex: 1;
    font-size: 0.95rem;
    color: var(--dark-text);
}

.option-count {
    font-size: 0.85rem;
    color: var(--light-text);
}

.price-range-container {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.price-inputs {
    display: flex;
    align-items: center;
    gap: 10px;
}

.price-inputs input {
    flex: 1;
    padding: 10px;
    border: 2px solid var(--border-color);
    border-radius: 10px;
    font-size: 0.9rem;
    transition: var(--transition);
}

.price-inputs input:focus {
    outline: none;
    border-color: var(--secondary-color);
}

.apply-price-btn {
    background: var(--secondary-color);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
}

.apply-price-btn:hover {
    background: #2980b9;
    transform: translateY(-1px);
}

/* Products Content */
.products-content {
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: var(--shadow-light);
}

.products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid var(--light-bg);
}

.products-info h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--dark-text);
    margin-bottom: 5px;
}

.products-info p {
    color: var(--light-text);
    font-size: 0.95rem;
}

.view-controls {
    display: flex;
    align-items: center;
    gap: 20px;
}

.view-toggle {
    display: flex;
    background: var(--light-bg);
    border-radius: 12px;
    padding: 4px;
}

.view-btn {
    background: none;
    border: none;
    padding: 12px 16px;
    border-radius: 8px;
    cursor: pointer;
    transition: var(--transition);
    color: var(--light-text);
}

.view-btn.active {
    background: white;
    color: var(--secondary-color);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.sort-dropdown select {
    padding: 12px 15px;
    border: 2px solid var(--border-color);
    border-radius: 12px;
    background: white;
    color: var(--dark-text);
    font-size: 0.95rem;
    cursor: pointer;
    transition: var(--transition);
}

.sort-dropdown select:focus {
    outline: none;
    border-color: var(--secondary-color);
}

/* Modern Product Grid */
.products-grid {
    display: none;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}

.products-grid.active {
    display: grid;
}

.modern-product-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--shadow-light);
    transition: var(--transition);
    position: relative;
}

.modern-product-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-medium);
}

.product-image-container {
    position: relative;
    overflow: hidden;
    aspect-ratio: 4/3;
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.product-image.secondary {
    position: absolute;
    top: 0;
    left: 0;
    opacity: 0;
}

.modern-product-card:hover .product-image.primary {
    opacity: 0;
}

.modern-product-card:hover .product-image.secondary {
    opacity: 1;
}

.product-badges {
    position: absolute;
    top: 15px;
    left: 15px;
    z-index: 2;
}

.badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-right: 8px;
    margin-bottom: 8px;
}

.badge-new_arrival {
    background: var(--success-color);
    color: white;
}

.badge-featured_product {
    background: var(--warning-color);
    color: white;
}

.badge-discount {
    background: var(--accent-color);
    color: white;
}

.product-actions {
    position: absolute;
    top: 15px;
    right: 15px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    opacity: 0;
    transform: translateX(20px);
    transition: var(--transition);
}

.modern-product-card:hover .product-actions {
    opacity: 1;
    transform: translateX(0);
}

.action-btn {
    width: 45px;
    height: 45px;
    background: white;
    border: none;
    border-radius: 50%;
    color: var(--dark-text);
    cursor: pointer;
    transition: var(--transition);
    box-shadow: var(--shadow-light);
}

.action-btn:hover {
    background: var(--secondary-color);
    color: white;
    transform: scale(1.1);
}

.availability-tag {
    position: absolute;
    bottom: 15px;
    left: 15px;
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    z-index: 2;
}

.availability-tag.rentable {
    background: rgba(39, 174, 96, 0.9);
    color: white;
}

.availability-tag.purchasable {
    background: rgba(52, 152, 219, 0.9);
    color: white;
}

.product-info {
    padding: 25px;
}

.product-category {
    font-size: 0.85rem;
    color: var(--light-text);
    text-transform: uppercase;
    font-weight: 600;
    margin-bottom: 8px;
}

.product-title {
    margin-bottom: 15px;
}

.product-title a {
    color: var(--dark-text);
    text-decoration: none;
    font-size: 1.1rem;
    font-weight: 600;
    line-height: 1.4;
    transition: var(--transition);
}

.product-title a:hover {
    color: var(--secondary-color);
}

.product-rating {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}

.stars {
    display: flex;
    gap: 2px;
}

.stars i {
    font-size: 0.9rem;
    color: var(--warning-color);
}

.stars i.far {
    color: var(--border-color);
}

.rating-text {
    font-size: 0.85rem;
    color: var(--light-text);
}

.product-pricing {
    margin-bottom: 20px;
}

.rent-price {
    display: flex;
    align-items: baseline;
    gap: 5px;
}

.price-value {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--success-color);
}

.price-period {
    font-size: 0.9rem;
    color: var(--light-text);
}

.sale-price {
    display: flex;
    align-items: center;
    gap: 10px;
}

.current-price {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--dark-text);
}

.original-price {
    font-size: 1rem;
    color: var(--light-text);
    text-decoration: line-through;
}

.add-to-cart-btn {
    width: 100%;
    background: linear-gradient(135deg, var(--secondary-color) 0%, #2980b9 100%);
    color: white;
    border: none;
    padding: 15px;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.add-to-cart-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(52, 152, 219, 0.3);
}

/* List View */
.products-list {
    display: none;
    flex-direction: column;
    gap: 25px;
}

.products-list.active {
    display: flex;
}

.modern-product-list-item {
    display: flex;
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--shadow-light);
    transition: var(--transition);
}

.modern-product-list-item:hover {
    box-shadow: var(--shadow-medium);
    transform: translateY(-2px);
}

.list-product-image {
    width: 250px;
    height: 200px;
    position: relative;
    overflow: hidden;
}

.list-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.list-badges {
    position: absolute;
    top: 15px;
    left: 15px;
}

.list-product-details {
    flex: 1;
    display: flex;
    justify-content: space-between;
    padding: 25px;
}

.list-product-info {
    flex: 1;
}

.product-description {
    color: var(--light-text);
    line-height: 1.6;
    margin-top: 15px;
}

.list-product-actions {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: flex-end;
    min-width: 200px;
}

.list-action-buttons {
    display: flex;
    gap: 10px;
}

.wishlist-btn {
    width: 45px;
    height: 45px;
    background: var(--light-bg);
    border: none;
    border-radius: 12px;
    color: var(--light-text);
    cursor: pointer;
    transition: var(--transition);
}

.wishlist-btn:hover {
    background: var(--accent-color);
    color: white;
}

/* No Products Found */
.no-products-found {
    grid-column: 1 / -1;
    text-align: center;
    padding: 80px 20px;
}

.no-products-content {
    max-width: 400px;
    margin: 0 auto;
}

.no-products-icon {
    font-size: 5rem;
    color: var(--border-color);
    margin-bottom: 25px;
}

.no-products-content h3 {
    font-size: 1.8rem;
    color: var(--dark-text);
    margin-bottom: 15px;
}

.no-products-content p {
    color: var(--light-text);
    margin-bottom: 30px;
    font-size: 1.1rem;
}

.reset-filters-btn {
    background: var(--secondary-color);
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
}

.reset-filters-btn:hover {
    background: #2980b9;
    transform: translateY(-2px);
}

/* Modern Pagination */
.modern-pagination {
    margin-top: 50px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 0;
    border-top: 2px solid var(--light-bg);
}

.pagination-info {
    color: var(--light-text);
    font-size: 0.95rem;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .products-layout {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .modern-sidebar {
        position: static;
        order: 2;
    }
    
    .products-content {
        order: 1;
    }
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .hero-subtitle {
        font-size: 1.1rem;
    }
    
    .tab-container {
        flex-direction: column;
        align-items: center;
        gap: 15px;
    }
    
    .category-grid {
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
    }
    
    .products-grid {
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
    }
    
    .products-header {
        flex-direction: column;
        gap: 20px;
        align-items: stretch;
    }
    
    .view-controls {
        justify-content: space-between;
    }
    
    .modern-product-list-item {
        flex-direction: column;
    }
    
    .list-product-image {
        width: 100%;
        height: 200px;
    }
    
    .list-product-details {
        flex-direction: column;
        gap: 20px;
    }
    
    .list-product-actions {
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        min-width: auto;
    }
    
    .modern-pagination {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
}

@media (max-width: 480px) {
    .hero-title {
        font-size: 2rem;
    }
    
    .section-header h2 {
        font-size: 2rem;
    }
    
    .products-grid {
        grid-template-columns: 1fr;
    }
    
    .category-grid {
        grid-template-columns: 1fr;
    }
}

/* Animation Classes */
[data-aos] {
    opacity: 0;
    transition: opacity 0.6s ease, transform 0.6s ease;
}

[data-aos].aos-animate {
    opacity: 1;
}

[data-aos="fade-up"] {
    transform: translateY(50px);
}

[data-aos="fade-up"].aos-animate {
    transform: translateY(0);
}
</style>
    <!--============================
        PRODUCT SELECTION PAGE END
    ==============================-->
@endsection

@push('scripts')
    <!-- AOS Animation Library -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS animations
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });

        // Modern JavaScript functionality
        document.addEventListener('DOMContentLoaded', function() {
            // View toggle functionality
            const viewBtns = document.querySelectorAll('.view-btn');
            const gridView = document.getElementById('gridView');
            const listView = document.getElementById('listView');

            viewBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const viewType = this.dataset.id;
                    
                    // Update button states
                    viewBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Switch views
                    if (viewType === 'grid') {
                        gridView.classList.add('active');
                        listView.classList.remove('active');
                    } else {
                        listView.classList.add('active');
                        gridView.classList.remove('active');
                    }

                    // Save preference
                    $.ajax({
                        method: 'GET',
                        url: "{{route('change-product-list-view')}}",
                        data: {style: viewType}
                    });
                });
            });

            // Hero tab functionality
            const heroTabs = document.querySelectorAll('.tab-btn');
            heroTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    heroTabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    
                    const tabType = this.dataset.tab;
                    if (tabType === 'rent') {
                        window.location.href = '{{ route("products.rent") }}';
                    } else if (tabType === 'buy') {
                        window.location.href = '{{ route("products.buy") }}';
                    }
                });
            });
        });

        // Filter functions
        function applyFilter(type, value) {
            const url = new URL(window.location);
            url.searchParams.set(type, value);
            window.location.href = url.toString();
        }

        function applyPriceRange() {
            const minPrice = document.getElementById('minPrice').value;
            const maxPrice = document.getElementById('maxPrice').value;
            
            const url = new URL(window.location);
            if (minPrice) url.searchParams.set('min_price', minPrice);
            if (maxPrice) url.searchParams.set('max_price', maxPrice);
            
            window.location.href = url.toString();
        }

        function applySort(sortValue) {
            const url = new URL(window.location);
            url.searchParams.set('sort', sortValue);
            window.location.href = url.toString();
        }

        // Product action functions
        function toggleWishlist(productId) {
            // Add wishlist functionality here
            console.log('Toggle wishlist for product:', productId);
            // You can implement AJAX call to add/remove from wishlist
        }

        function quickView(productId) {
            // Add quick view functionality here
            console.log('Quick view for product:', productId);
            // You can implement modal popup for quick product view
        }

        function addToCompare(productId) {
            // Add compare functionality here
            console.log('Add to compare for product:', productId);
            // You can implement product comparison feature
        }

        function addToCart(productId) {
            // Add to cart functionality here
            console.log('Add to cart for product:', productId);
            // You can implement AJAX call to add product to cart
        }

        // Smooth scrolling for category links
        document.querySelectorAll('.category-link').forEach(link => {
            link.addEventListener('click', function(e) {
                // Add smooth transition effect
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 150);
            });
        });

        // Add loading animation for filter changes
        function showLoading() {
            const overlay = document.createElement('div');
            overlay.className = 'loading-overlay';
            overlay.innerHTML = `
                <div class="loading-spinner">
                    <div class="spinner"></div>
                    <p>Loading products...</p>
                </div>
            `;
            document.body.appendChild(overlay);
        }

        // Enhanced filter functionality with loading states
        const originalApplyFilter = applyFilter;
        applyFilter = function(type, value) {
            showLoading();
            originalApplyFilter(type, value);
        };

        const originalApplyPriceRange = applyPriceRange;
        applyPriceRange = function() {
            showLoading();
            originalApplyPriceRange();
        };

        const originalApplySort = applySort;
        applySort = function(sortValue) {
            showLoading();
            originalApplySort(sortValue);
        };

        // Add hover effects for product cards
        document.querySelectorAll('.modern-product-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px) scale(1.02)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Legacy slider support (keeping for compatibility)
        @php
            if(request()->has('range') && request()->range != ''){
                $price = explode(';', request()->range);
                $from = $price[0];
                $to = $price[1];
            } else {
                $from = 0;
                $to = 8000;
            }
        @endphp
        
        // Initialize price slider if library exists
        if (typeof jQuery !== 'undefined' && jQuery.fn.flatslider) {
            jQuery(function () {
                jQuery("#slider_range").flatslider({
                    min: 0, max: 10000,
                    step: 100,
                    values: [{{$from}}, {{$to}}],
                    range: true,
                    einheit: '{{$settings->currency_icon}}'
                });
            });
        }
    </script>

    <style>
        /* Loading overlay styles */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            backdrop-filter: blur(5px);
        }

        .loading-spinner {
            text-align: center;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading-spinner p {
            color: #666;
            font-size: 1.1rem;
            font-weight: 500;
        }

        /* Smooth transitions */
        * {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Enhanced button hover effects */
        .add-to-cart-btn,
        .apply-price-btn,
        .reset-filters-btn {
            position: relative;
            overflow: hidden;
        }

        .add-to-cart-btn::before,
        .apply-price-btn::before,
        .reset-filters-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .add-to-cart-btn:hover::before,
        .apply-price-btn:hover::before,
        .reset-filters-btn:hover::before {
            width: 300px;
            height: 300px;
        }
    </style>
@endpush
