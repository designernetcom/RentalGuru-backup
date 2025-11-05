<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buy Furniture - Modern Design</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1a202c;
            line-height: 1.6;
        }

        /* Hero Banner Section */
        .hero-banner {
            position: relative;
            height: 400px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            overflow: hidden;
        }

        .hero-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="10" height="10" patternUnits="userSpaceOnUse"><circle cx="5" cy="5" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>') repeat;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .hero-subtitle {
            font-size: 1.25rem;
            opacity: 0.9;
            font-weight: 400;
        }

        /* Category Grid */
        .category-section {
            background: white;
            padding: 3rem 0;
            margin-top: -100px;
            position: relative;
            z-index: 3;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 20px;
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .category-item {
            background: white;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            border: 2px solid transparent;
        }

        .category-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
            border-color: #667eea;
            color: inherit;
            text-decoration: none;
        }

        .category-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .category-item:hover .category-icon {
            background: #667eea;
            color: white;
        }

        .category-icon img {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        .category-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: #4a5568;
            margin: 0;
        }

        /* Main Content */
        .main-content {
            padding: 2rem 0;
        }

        .content-wrapper {
            display: flex;
            gap: 30px;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Sidebar Filters */
        .filters-sidebar {
            flex: 0 0 280px;
            background: white;
            border-radius: 16px;
            padding: 24px;
            height: fit-content;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        .filter-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .filter-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a202c;
            margin: 0;
        }

        .clear-filters {
            color: #667eea;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .filter-group {
            margin-bottom: 24px;
        }

        .filter-group-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 12px;
        }

        .filter-options {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .filter-option {
            padding: 8px 0;
        }

        .filter-option a {
            color: #718096;
            text-decoration: none;
            font-size: 0.9rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 12px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .filter-option a:hover,
        .filter-option a.active {
            background: #667eea;
            color: white;
        }

        .price-range-slider {
            width: 100%;
            margin: 16px 0;
        }

        .price-inputs {
            display: flex;
            gap: 12px;
            margin-top: 12px;
        }

        .price-input {
            flex: 1;
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.85rem;
        }

        /* Products Section */
        .products-section {
            flex: 1;
        }

        .products-header {
            background: white;
            border-radius: 16px;
            padding: 20px 24px;
            margin-bottom: 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .results-info {
            font-size: 0.95rem;
            color: #718096;
        }

        .results-count {
            font-weight: 600;
            color: #1a202c;
        }

        .view-controls {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .view-toggle {
            background: #f7fafc;
            border: 1px solid #e2e8f0;
            color: #718096;
            border-radius: 8px;
            padding: 8px 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .view-toggle.active,
        .view-toggle:hover {
            background: #667eea;
            border-color: #667eea;
            color: white;
        }

        .sort-dropdown {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 12px;
            background: white;
            font-size: 0.9rem;
            color: #4a5568;
        }

        /* Product Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
        }

        .product-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            position: relative;
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }

        .product-image-container {
            position: relative;
            height: 220px;
            background: #f8fafc;
            overflow: hidden;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        .product-badges {
            position: absolute;
            top: 12px;
            left: 12px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .product-badge {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .discount-badge {
            background: linear-gradient(135deg, #48bb78, #38a169);
        }

        .bestseller-badge {
            background: linear-gradient(135deg, #ed8936, #dd6b20);
        }

        .wishlist-button {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 36px;
            height: 36px;
            background: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            color: #718096;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .wishlist-button:hover,
        .wishlist-button.active {
            background: #667eea;
            color: white;
            transform: scale(1.1);
        }

        .product-content {
            padding: 20px;
        }

        .product-category {
            color: #667eea;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .product-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1a202c;
            margin-bottom: 8px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            font-size: 0.85rem;
        }

        .stars {
            color: #ffd700;
        }

        .rating-count {
            color: #718096;
        }

        .product-pricing {
            margin-bottom: 16px;
        }

        .current-price {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1a202c;
        }

        .original-price {
            font-size: 1rem;
            color: #a0aec0;
            text-decoration: line-through;
            margin-left: 8px;
        }

        .discount-percent {
            background: #48bb78;
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 8px;
        }

        .delivery-info {
            display: flex;
            align-items: center;
            gap: 16px;
            font-size: 0.8rem;
            color: #718096;
            margin-bottom: 16px;
        }

        .delivery-item {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .delivery-icon {
            color: #48bb78;
        }

        .product-actions {
            display: flex;
            gap: 8px;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary-custom {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-secondary-custom:hover {
            background: #667eea;
            color: white;
        }

        /* List View Styles */
        .products-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .product-card-list {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            display: flex;
            gap: 20px;
            transition: all 0.3s ease;
        }

        .product-card-list:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.12);
        }

        .product-image-list {
            flex: 0 0 200px;
            height: 150px;
            border-radius: 12px;
            overflow: hidden;
            background: #f8fafc;
        }

        .product-content-list {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product-actions-list {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 16px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        .empty-state-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            color: white;
            font-size: 2.5rem;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1a202c;
            margin-bottom: 12px;
        }

        .empty-state p {
            color: #718096;
            font-size: 1rem;
        }

        /* Pagination */
        .pagination-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 3rem;
        }

        .pagination {
            background: white;
            border-radius: 12px;
            padding: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        .page-link {
            border: none;
            color: #718096;
            padding: 12px 16px;
            margin: 0 2px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .page-link:hover {
            background: #667eea;
            color: white;
        }

        .page-item.active .page-link {
            background: #667eea;
            color: white;
        }

        /* Loading States */
        .loading-spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .content-wrapper {
                flex-direction: column;
            }

            .filters-sidebar {
                flex: none;
                order: 2;
            }

            .products-section {
                order: 1;
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .category-grid {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
                gap: 12px;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: 16px;
            }

            .product-card-list {
                flex-direction: column;
                text-align: center;
            }

            .product-image-list {
                flex: none;
                height: 200px;
                margin: 0 auto;
            }

            .filters-sidebar {
                margin-top: 20px;
            }

            .products-header {
                flex-direction: column;
                gap: 16px;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .products-grid {
                grid-template-columns: 1fr;
            }

            .category-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .product-actions {
                flex-direction: column;
            }
        }

        /* Toast Notifications */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
        }

        .custom-toast {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
            border: none;
            padding: 16px 20px;
            margin-bottom: 12px;
        }

        .toast-success {
            border-left: 4px solid #48bb78;
        }

        .toast-error {
            border-left: 4px solid #f56565;
        }

        /* Floating Action Button */
        .fab {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 50%;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .fab:hover {
            transform: scale(1.1);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.6);
        }
    </style>
</head>
<body>
    <!-- Hero Banner -->
    <section class="hero-banner">
        <div class="hero-content">
            <h1 class="hero-title">Buy Furniture</h1>
            <p class="hero-subtitle">Premium furniture for your home at unbeatable prices</p>
        </div>
    </section>

    <!-- Category Section -->
    <section class="category-section">
        <div class="container">
            <div class="category-grid">
                <a href="#" class="category-item" data-category="sofa">
                    <div class="category-icon">
                        <i class="fas fa-couch"></i>
                    </div>
                    <p class="category-name">Sofa</p>
                </a>
                <a href="#" class="category-item" data-category="bed">
                    <div class="category-icon">
                        <i class="fas fa-bed"></i>
                    </div>
                    <p class="category-name">Bed</p>
                </a>
                <a href="#" class="category-item" data-category="table">
                    <div class="category-icon">
                        <i class="fas fa-table"></i>
                    </div>
                    <p class="category-name">Table</p>
                </a>
                <a href="#" class="category-item" data-category="wardrobe">
                    <div class="category-icon">
                        <i class="fas fa-door-open"></i>
                    </div>
                    <p class="category-name">Wardrobe</p>
                </a>
                <a href="#" class="category-item" data-category="study">
                    <div class="category-icon">
                        <i class="fas fa-laptop-house"></i>
                    </div>
                    <p class="category-name">Study</p>
                </a>
                <a href="#" class="category-item" data-category="dining">
                    <div class="category-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <p class="category-name">Dining Set</p>
                </a>
                <a href="#" class="category-item" data-category="refrigerator">
                    <div class="category-icon">
                        <i class="fas fa-snowflake"></i>
                    </div>
                    <p class="category-name">Refrigerator</p>
                </a>
                <a href="#" class="category-item" data-category="mattress">
                    <div class="category-icon">
                        <i class="fas fa-bed"></i>
                    </div>
                    <p class="category-name">Mattress</p>
                </a>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="main-content">
        <div class="content-wrapper">
            <!-- Filters Sidebar -->
            <aside class="filters-sidebar">
                <div class="filter-header">
                    <h3 class="filter-title">Filters</h3>
                    <a href="#" class="clear-filters">Clear All</a>
                </div>

                <div class="filter-group">
                    <h4 class="filter-group-title">Categories</h4>
                    <ul class="filter-options">
                        <li class="filter-option"><a href="#" class="active">All Categories <span class="badge bg-secondary">24</span></a></li>
                        <li class="filter-option"><a href="#">Living Room <span class="badge bg-secondary">8</span></a></li>
                        <li class="filter-option"><a href="#">Bedroom <span class="badge bg-secondary">6</span></a></li>
                        <li class="filter-option"><a href="#">Dining <span class="badge bg-secondary">4</span></a></li>
                        <li class="filter-option"><a href="#">Office <span class="badge bg-secondary">3</span></a></li>
                        <li class="filter-option"><a href="#">Appliances <span class="badge bg-secondary">3</span></a></li>
                    </ul>
                </div>

                <div class="filter-group">
                    <h4 class="filter-group-title">Price Range</h4>
                    <input type="range" class="price-range-slider" min="0" max="100000" value="50000">
                    <div class="price-inputs">
                        <input type="number" class="price-input" placeholder="Min" value="0">
                        <input type="number" class="price-input" placeholder="Max" value="100000">
                    </div>
                </div>

                <div class="filter-group">
                    <h4 class="filter-group-title">Brands</h4>
                    <ul class="filter-options">
                        <li class="filter-option"><a href="#">IKEA <span class="badge bg-secondary">8</span></a></li>
                        <li class="filter-option"><a href="#">Urban Ladder <span class="badge bg-secondary">6</span></a></li>
                        <li class="filter-option"><a href="#">Pepperfry <span class="badge bg-secondary">5</span></a></li>
                        <li class="filter-option"><a href="#">Godrej <span class="badge bg-secondary">3</span></a></li>
                        <li class="filter-option"><a href="#">Nilkamal <span class="badge bg-secondary">2</span></a></li>
                    </ul>
                </div>
            </aside>

            <!-- Products Section -->
            <main class="products-section">
                <!-- Products Header -->
                <div class="products-header">
                    <div class="results-info">
                        Showing <span class="results-count">24 products</span> out of 156 results
                    </div>
                    <div class="view-controls">
                        <select class="sort-dropdown">
                            <option>Sort by: Popularity</option>
                            <option>Price: Low to High</option>
                            <option>Price: High to Low</option>
                            <option>Newest First</option>
                            <option>Customer Rating</option>
                        </select>
                        <button class="view-toggle active" data-view="grid">
                            <i class="fas fa-th"></i>
                        </button>
                        <button class="view-toggle" data-view="list">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="products-grid" id="productsContainer">
                    <!-- Sample Product 1 -->
                    <div class="product-card">
                        <div class="product-image-container">
                            <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400&h=220&fit=crop" alt="Modern Sofa" class="product-image">
                            <div class="product-badges">
                                <span class="product-badge bestseller-badge">Bestseller</span>
                                <span class="product-badge discount-badge">20% Off</span>
                            </div>
                            <button class="wishlist-button add_to_wishlist" data-id="1">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                        <div class="product-content">
                            <div class="product-category">Living Room</div>
                            <h3 class="product-title">Modern 3-Seater Sofa with Premium Fabric</h3>
                            <div class="product-rating">
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                                <span class="rating-count">(127 reviews)</span>
                            </div>
                            <div class="product-pricing">
                                <span class="current-price">₹24,999</span>
                                <span class="original-price">₹31,249</span>
                                <span class="discount-percent">20% OFF</span>
                            </div>
                            <div class="delivery-info">
                                <div class="delivery-item">
                                    <i class="fas fa-truck delivery-icon"></i>
                                    <span>Free Delivery</span>
                                </div>
                                <div class="delivery-item">
                                    <i class="fas fa-shield-alt delivery-icon"></i>
                                    <span>1 Year Warranty</span>
                                </div>
                            </div>
                            <div class="product-actions">
                                <button class="btn-primary-custom add-to-cart" data-product-id="1">
                                    <i class="fas fa-shopping-cart"></i>
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Sample Product 2 -->
                    <div class="product-card">
                        <div class="product-image-container">
                            <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400&h=220&fit=crop" alt="King Size Bed" class="product-image">
                            <div class="product-badges">
                                <span class="product-badge">New Arrival</span>
                            </div>
                            <button class="wishlist-button add_to_wishlist" data-id="2">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                        <div class="product-content">
                            <div class="product-category">Bedroom</div>
                            <h3 class="product-title">Wooden King Size Bed with Storage</h3>
                            <div class="product-rating">
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <span class="rating-count">(89 reviews)</span>
                            </div>
                            <div class="product-pricing">
                                <span class="current-price">₹18,999</span>
                            </div>
                            <div class="delivery-info">
                                <div class="delivery-item">
                                    <i class="fas fa-truck delivery-icon"></i>
                                    <span>Free Assembly</span>
                                </div>
                                <div class="delivery-item">
                                    <i class="fas fa-clock delivery-icon"></i>
                                    <span>7 Days Delivery</span>
                                </div>
                            </div>
                            <div class="product-actions">
                                <button class="btn-primary-custom add-to-cart" data-product-id="2">
                                    <i class="fas fa-shopping-cart"></i>
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Sample Product 3 -->
                    <div class="product-card">
                        <div class="product-image-container">
                            <img src="https://images.unsplash.com/photo-1506439773649-6e0eb8cfb237?w=400&h=220&fit=crop" alt="Dining Table" class="product-image">
                            <div class="product-badges">
                                <span class="product-badge discount-badge">15% Off</span>
                            </div>
                            <button class="wishlist-button add_to_wishlist" data-id="3">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                        <div class="product-content">
                            <div class="product-category">Dining</div>
                            <h3 class="product-title">4-Seater Dining Table with Chairs</h3>
                            <div class="product-rating">
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                                <span class="rating-count">(156 reviews)</span>
                            </div>
                            <div class="product-pricing">
                                <span class="current-price">₹16,999</span>
                                <span class="original-price">₹19,999</span>
                                <span class="discount-percent">15% OFF</span>
                            </div>
                            <div class="delivery-info">
                                <div class="delivery-item">
                                    <i class="fas fa-truck delivery-icon"></i>
                                    <span>Free Delivery</span>
                                </div>
                                <div class="delivery-item">
                                    <i class="fas fa-tools delivery-icon"></i>
                                    <span>Easy Assembly</span>
                                </div>
                            </div>
                            <div class="product-actions">
                                <button class="btn-primary-custom add-to-cart" data-product-id="3">
                                    <i class="fas fa-shopping-cart"></i>
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Sample Product 4 -->
                    <div class="product-card">
                        <div class="product-image-container">
                            <img src="https://images.unsplash.com/photo-1549497538-303791108f95?w=400&h=220&fit=crop" alt="Office Chair" class="product-image">
                            <div class="product-badges">
                                <span class="product-badge bestseller-badge">Top Rated</span>
                            </div>
                            <button class="wishlist-button add_to_wishlist" data-id="4">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                        <div class="product-content">
                            <div class="product-category">Office</div>
                            <h3 class="product-title">Ergonomic Office Chair with Lumbar Support</h3>
                            <div class="product-rating">
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <span class="rating-count">(203 reviews)</span>
                            </div>
                            <div class="product-pricing">
                                <span class="current-price">₹8,999</span>
                            </div>
                            <div class="delivery-info">
                                <div class="delivery-item">
                                    <i class="fas fa-truck delivery-icon"></i>
                                    <span>Express Delivery</span>
                                </div>
                                <div class="delivery-item">
                                    <i class="fas fa-undo delivery-icon"></i>
                                    <span>30 Day Return</span>
                                </div>
                            </div>
                            <div class="product-actions">
                                <button class="btn-primary-custom add-to-cart" data-product-id="4">
                                    <i class="fas fa-shopping-cart"></i>
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Sample Product 5 -->
                    <div class="product-card">
                        <div class="product-image-container">
                            <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400&h=220&fit=crop" alt="Wardrobe" class="product-image">
                            <div class="product-badges">
                                <span class="product-badge discount-badge">25% Off</span>
                            </div>
                            <button class="wishlist-button add_to_wishlist" data-id="5">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                        <div class="product-content">
                            <div class="product-category">Storage</div>
                            <h3 class="product-title">3-Door Wardrobe with Mirror</h3>
                            <div class="product-rating">
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                                <span class="rating-count">(94 reviews)</span>
                            </div>
                            <div class="product-pricing">
                                <span class="current-price">₹22,499</span>
                                <span class="original-price">₹29,999</span>
                                <span class="discount-percent">25% OFF</span>
                            </div>
                            <div class="delivery-info">
                                <div class="delivery-item">
                                    <i class="fas fa-truck delivery-icon"></i>
                                    <span>Free Installation</span>
                                </div>
                                <div class="delivery-item">
                                    <i class="fas fa-medal delivery-icon"></i>
                                    <span>2 Year Warranty</span>
                                </div>
                            </div>
                            <div class="product-actions">
                                <button class="btn-primary-custom add-to-cart" data-product-id="5">
                                    <i class="fas fa-shopping-cart"></i>
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Sample Product 6 -->
                    <div class="product-card">
                        <div class="product-image-container">
                            <img src="https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?w=400&h=220&fit=crop" alt="Refrigerator" class="product-image">
                            <div class="product-badges">
                                <span class="product-badge">Energy Star</span>
                            </div>
                            <button class="wishlist-button add_to_wishlist" data-id="6">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                        <div class="product-content">
                            <div class="product-category">Appliances</div>
                            <h3 class="product-title">Double Door Refrigerator 250L</h3>
                            <div class="product-rating">
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <span class="rating-count">(78 reviews)</span>
                            </div>
                            <div class="product-pricing">
                                <span class="current-price">₹28,999</span>
                            </div>
                            <div class="delivery-info">
                                <div class="delivery-item">
                                    <i class="fas fa-truck delivery-icon"></i>
                                    <span>Free Delivery</span>
                                </div>
                                <div class="delivery-item">
                                    <i class="fas fa-leaf delivery-icon"></i>
                                    <span>5 Star Rating</span>
                                </div>
                            </div>
                            <div class="product-actions">
                                <button class="btn-primary-custom add-to-cart" data-product-id="6">
                                    <i class="fas fa-shopping-cart"></i>
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- List View Container (Hidden by default) -->
                <div class="products-list" id="productsListContainer" style="display: none;">
                    <!-- Sample List Item -->
                    <div class="product-card-list">
                        <div class="product-image-list">
                            <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=200&h=150&fit=crop" alt="Modern Sofa" class="product-image">
                        </div>
                        <div class="product-content-list">
                            <div>
                                <div class="product-category">Living Room</div>
                                <h3 class="product-title">Modern 3-Seater Sofa with Premium Fabric</h3>
                                <div class="product-rating">
                                    <div class="stars">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="far fa-star"></i>
                                    </div>
                                    <span class="rating-count">(127 reviews)</span>
                                </div>
                                <p style="color: #718096; font-size: 0.9rem; margin: 8px 0;">High-quality 3-seater sofa with premium fabric upholstery. Perfect for modern living rooms with excellent comfort and durability.</p>
                            </div>
                            <div>
                                <div class="product-pricing">
                                    <span class="current-price">₹24,999</span>
                                    <span class="original-price">₹31,249</span>
                                    <span class="discount-percent">20% OFF</span>
                                </div>
                                <div class="delivery-info">
                                    <div class="delivery-item">
                                        <i class="fas fa-truck delivery-icon"></i>
                                        <span>Free Delivery</span>
                                    </div>
                                    <div class="delivery-item">
                                        <i class="fas fa-shield-alt delivery-icon"></i>
                                        <span>1 Year Warranty</span>
                                    </div>
                                </div>
                                <div class="product-actions-list">
                                    <button class="btn-primary-custom add-to-cart" data-product-id="1">
                                        <i class="fas fa-shopping-cart"></i>
                                        Add to Cart
                                    </button>
                                    <button class="btn-secondary-custom add_to_wishlist" data-id="1">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State (Hidden by default) -->
                <div class="empty-state" style="display: none;" id="emptyState">
                    <div class="empty-state-icon">
                        <i class="fas fa-couch"></i>
                    </div>
                    <h3>No products found!</h3>
                    <p>Try adjusting your filters or search criteria to find the perfect furniture for your home.</p>
                </div>

                <!-- Pagination -->
                <div class="pagination-wrapper">
                    <nav aria-label="Page navigation">
                        <ul class="pagination">
                            <li class="page-item">
                                <a class="page-link" href="#" aria-label="Previous">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#">4</a></li>
                            <li class="page-item"><a class="page-link" href="#">5</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#" aria-label="Next">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </main>
        </div>
    </section>

    <!-- Toast Container -->
    <div class="toast-container"></div>

    <!-- Floating Action Button -->
    <button class="fab" onclick="scrollToTop()">
        <i class="fas fa-arrow-up"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toast notification function
        function showToast(message, type = 'success') {
            const toastContainer = document.querySelector('.toast-container');
            const toast = document.createElement('div');
            toast.className = `custom-toast toast-${type}`;
            toast.innerHTML = `
                <div class="d-flex align-items-center">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                    <span>${message}</span>
                    <button type="button" class="btn-close ms-auto" onclick="this.parentElement.parentElement.remove()"></button>
                </div>
            `;
            
            toastContainer.appendChild(toast);
            
            // Auto remove after 3 seconds
            setTimeout(() => {
                if (toast && toast.parentElement) {
                    toast.remove();
                }
            }, 3000);
        }

        // Scroll to top function
        function scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Show/hide FAB based on scroll position
        window.addEventListener('scroll', function() {
            const fab = document.querySelector('.fab');
            if (window.scrollY > 300) {
                fab.style.display = 'flex';
            } else {
                fab.style.display = 'none';
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            // View toggle functionality
            const viewToggles = document.querySelectorAll('.view-toggle');
            const gridContainer = document.getElementById('productsContainer');
            const listContainer = document.getElementById('productsListContainer');

            viewToggles.forEach(toggle => {
                toggle.addEventListener('click', function() {
                    const view = this.dataset.view;
                    
                    // Update active states
                    viewToggles.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Show/hide containers
                    if (view === 'grid') {
                        gridContainer.style.display = 'grid';
                        listContainer.style.display = 'none';
                    } else {
                        gridContainer.style.display = 'none';
                        listContainer.style.display = 'flex';
                    }
                    
                    showToast('View changed successfully!', 'success');
                });
            });

            // Add to cart functionality
            document.querySelectorAll('.add-to-cart').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.dataset.productId;
                    const originalHtml = this.innerHTML;
                    
                    // Show loading state
                    this.disabled = true;
                    this.innerHTML = '<span class="loading-spinner"></span> Adding...';
                    
                    // Simulate API call
                    setTimeout(() => {
                        // Reset button
                        this.disabled = false;
                        this.innerHTML = originalHtml;
                        
                        // Show success message
                        showToast('Product added to cart successfully!', 'success');
                        
                        // Update cart count (you can implement this based on your needs)
                        console.log(`Product ${productId} added to cart`);
                    }, 1500);
                });
            });

            // Add to wishlist functionality
            document.querySelectorAll('.add_to_wishlist').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const productId = this.dataset.id;
                    const icon = this.querySelector('i');
                    
                    // Toggle wishlist state
                    if (icon.classList.contains('far')) {
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                        this.classList.add('active');
                        showToast('Added to wishlist!', 'success');
                    } else {
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                        this.classList.remove('active');
                        showToast('Removed from wishlist!', 'success');
                    }
                });
            });

            // Category filter functionality
            document.querySelectorAll('.category-item').forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    const category = this.dataset.category;
                    
                    // Update active state
                    document.querySelectorAll('.category-item').forEach(c => c.classList.remove('active'));
                    this.classList.add('active');
                    
                    showToast(`Filtering by ${category}...`, 'success');
                    
                    // You can implement actual filtering logic here
                    console.log(`Filtering by category: ${category}`);
                });
            });

            // Filter options functionality
            document.querySelectorAll('.filter-option a').forEach(filter => {
                filter.addEventListener('click', function(e) {
                    e.preventDefault();
                    const parent = this.closest('.filter-group');
                    
                    // Remove active class from siblings
                    parent.querySelectorAll('.filter-option a').forEach(f => f.classList.remove('active'));
                    
                    // Add active class to current
                    this.classList.add('active');
                    
                    showToast('Filter applied!', 'success');
                });
            });

            // Price range slider
            const priceSlider = document.querySelector('.price-range-slider');
            const minInput = document.querySelector('.price-inputs input:first-child');
            const maxInput = document.querySelector('.price-inputs input:last-child');

            if (priceSlider) {
                priceSlider.addEventListener('input', function() {
                    maxInput.value = this.value;
                });
            }

            // Sort dropdown
            const sortDropdown = document.querySelector('.sort-dropdown');
            if (sortDropdown) {
                sortDropdown.addEventListener('change', function() {
                    const sortBy = this.value;
                    showToast(`Sorting by: ${sortBy}`, 'success');
                    
                    // Simulate loading state
                    gridContainer.style.opacity = '0.5';
                    setTimeout(() => {
                        gridContainer.style.opacity = '1';
                    }, 1000);
                });
            }

            // Clear filters functionality
            document.querySelector('.clear-filters')?.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Reset all filters
                document.querySelectorAll('.filter-option a').forEach(f => f.classList.remove('active'));
                document.querySelector('.filter-option a').classList.add('active');
                
                // Reset price inputs
                minInput.value = '0';
                maxInput.value = '100000';
                priceSlider.value = '50000';
                
                // Reset sort dropdown
                if (sortDropdown) {
                    sortDropdown.selectedIndex = 0;
                }
                
                showToast('All filters cleared!', 'success');
            });

            // Pagination
            document.querySelectorAll('.pagination .page-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Update active page
                    document.querySelectorAll('.page-item').forEach(item => item.classList.remove('active'));
                    this.parentElement.classList.add('active');
                    
                    // Scroll to top
                    scrollToTop();
                    
                    showToast('Page loaded!', 'success');
                });
            });

            // Smooth animations for cards
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Animate product cards on scroll
            document.querySelectorAll('.product-card').forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
                observer.observe(card);
            });

            // Initialize FAB visibility
            const fab = document.querySelector('.fab');
            fab.style.display = 'none';
        });
    </script>
</body>
</html>