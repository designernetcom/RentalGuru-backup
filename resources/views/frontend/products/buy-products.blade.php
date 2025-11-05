@extends('frontend.layouts.master')

@section('title')
    {{$settings->site_name}} || Buy Products
@endsection
<style>
/* Furlenco-inspired Modern Design System */
:root {
    --primary-orange:#FF6B35;
    --primary-dark: #1A1A1A;
    --secondary-beige: #F7F3E9;
    --accent-gold: #FF6B35;
    --text-primary: #2C2C2C;
    --text-secondary: #6B6B6B;
    --surface-white: #FFFFFF;
    --surface-light: #FAFAFA;
    --border-light: #E8E8E8;
    --shadow-light: rgba(0, 0, 0, 0.06);
    --shadow-medium: rgba(0, 0, 0, 0.12);
    --shadow-heavy: rgba(0, 0, 0, 0.20);
    --border-radius-sm: 8px;
    --border-radius-md: 12px;
    --border-radius-lg: 16px;
    --border-radius-xl: 20px;
    --transition-fast: 0.2s ease;
    --transition-smooth: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    --spacing-xs: 4px;
    --spacing-sm: 8px;
    --spacing-md: 16px;
    --spacing-lg: 24px;
    --spacing-xl: 32px;
    --spacing-2xl: 48px;
}

/* Modern Typography */
.furlenco-heading {
    /* font-family: 'Inter', 'Segoe UI', sans-serif; */
    font-weight: 700;
    letter-spacing: -0.02em;
    line-height: 1.2;
}

.furlenco-body {
    /* font-family: 'Inter', 'Segoe UI', sans-serif; */
    font-weight: 400;
    line-height: 1.5;
}

/* Modern Background with Gradient */
.furlenco-page-bg {
    background: linear-gradient(135deg, #fff 0%, #fff 50%, #fff 100%);
    min-height: 100vh;
    position: relative;
}

.furlenco-page-bg::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 300px;
    background: linear-gradient(135deg, rgba(255, 107, 53, 0.05) 0%, rgba(212, 175, 55, 0.03) 100%);
    pointer-events: none;
}

/* Modern Header Styling */
.furlenco-header {
    background: var(--surface-white);
    backdrop-filter: blur(20px);
    box-shadow: 0 4px 20px var(--shadow-light);
    position: sticky;
    top: 0;
    z-index: 100;
    border-bottom: 1px solid var(--border-light);
}

.furlenco-breadcrumb {
    background: var(--surface-white);
    padding: var(--spacing-md) 0;
    border-bottom: 1px solid var(--border-light);
}

.furlenco-breadcrumb .breadcrumb-item a {
    color: var(--text-secondary);
    text-decoration: none;
    font-weight: 500;
    transition: var(--transition-fast);
}

.furlenco-breadcrumb .breadcrumb-item a:hover {
    color: var(--primary-orange);
}

.furlenco-breadcrumb .breadcrumb-item.active {
    color: var(--text-primary);
    font-weight: 600;
}

/* Modern Product Grid */
.furlenco-products-section {
    padding: var(--spacing-2xl) 0;
    position: relative;
}

.furlenco-product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: var(--spacing-xl);
    margin-top: var(--spacing-xl);
}

/* Modern Product Card */
.furlenco-product-card {
    background: var(--surface-white);
    border-radius: var(--border-radius-lg);
    overflow: hidden;
    box-shadow: 0 4px 20px var(--shadow-light);
    transition: var(--transition-smooth);
    position: relative;
    border: 1px solid var(--border-light);
    cursor: pointer;
    group: product-card;
}

.furlenco-product-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px var(--shadow-medium);
    border-color: transparent;
}

.furlenco-product-card::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: var(--border-radius-lg);
    background: linear-gradient(135deg, transparent 0%, rgba(255, 107, 53, 0.05) 100%);
    opacity: 0;
    transition: var(--transition-smooth);
    pointer-events: none;
}

.furlenco-product-card:hover::after {
    opacity: 1;
}

/* Modern Product Image */
.furlenco-product-image {
    position: relative;
    overflow: hidden;
    aspect-ratio: 4/3;
    background: var(--surface-light);
}

.furlenco-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition-smooth);
}

.furlenco-product-card:hover .furlenco-product-image img {
    transform: scale(1.08);
}

/* Modern Product Badges */
.furlenco-product-badge {
    position: absolute;
    top: var(--spacing-md);
    left: var(--spacing-md);
    background: var(--primary-orange);
    color: white;
    padding: var(--spacing-xs) var(--spacing-sm);
    border-radius: var(--border-radius-sm);
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    backdrop-filter: blur(10px);
    box-shadow: 0 2px 8px rgba(255, 107, 53, 0.3);
}

.furlenco-product-badge.new {
    background: linear-gradient(135deg, #4CAF50, #45a049);
}

.furlenco-product-badge.featured {
    background: linear-gradient(135deg, var(--accent-gold), #B8860B);
}

.furlenco-product-badge.sale {
    background: linear-gradient(135deg, #ed3223, #ed3223);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

/* Modern Wishlist Button */
.furlenco-wishlist-btn {
    position: absolute;
    top: var(--spacing-md);
    right: var(--spacing-md);
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border: none;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: var(--transition-smooth);
    z-index: 10;
    color: var(--text-secondary);
    font-size: 16px;
}

.furlenco-wishlist-btn:hover {
    background: var(--primary-orange);
    color: white;
    transform: scale(1.1);
    box-shadow: 0 4px 16px rgba(255, 107, 53, 0.3);
}

/* Modern Product Info */
.furlenco-product-info {
    padding: 2px;
}

.furlenco-product-category {
    color: var(--text-secondary);
    font-size: 12px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: var(--spacing-xs);
}

.furlenco-product-title {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-primary);
    line-height: 1.4;
    margin-bottom: var(--spacing-sm);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.furlenco-product-rating {
    display: flex;
    align-items: center;
    gap: var(--spacing-xs);
    margin-bottom: var(--spacing-md);
}

.furlenco-product-rating .stars {
    display: flex;
    gap: 2px;
}

.furlenco-product-rating .star {
    color: #FFD700;
    font-size: 12px;
}

.furlenco-product-rating .star.empty {
    color: var(--border-light);
}

.furlenco-product-rating .review-count {
    color: var(--text-secondary);
    font-size: 12px;
    margin-left: var(--spacing-xs);
}

/* Modern Price Section */
.furlenco-price-section {
    /* background: linear-gradient(135deg, var(--secondary-beige), rgba(247, 243, 233, 0.5)); */
    margin: 3px;
    margin-top: 4px;
    padding-left: 15px;
    padding-bottom:20px;
    border-top: 1px solid var(--border-light);
}

.furlenco-product-type {
    background: var(--primary-orange);
    color: white;
    padding: var(--spacing-xs) var(--spacing-md);
    border-radius: 0 var(--border-radius-md) var(--border-radius-md) 0;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    position: absolute;
    top: -1px;
    left: 0;
    z-index: 5;
}

.furlenco-price-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: var(--spacing-sm);
}

.furlenco-price-main {
    font-size: 24px;
    font-weight: 700;
    color: var(--text-primary);
}

.furlenco-price-original {
    color: var(--text-secondary);
    text-decoration: line-through;
    font-size: 16px;
    margin-left: var(--spacing-sm);
}

.furlenco-discount-badge {
    background: linear-gradient(135deg, #E53E3E, #C53030);
    color: white;
    padding: var(--spacing-xs) var(--spacing-sm);
    border-radius: var(--border-radius-sm);
    font-size: 12px;
    font-weight: 600;
    animation: shake 0.5s ease-in-out;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-2px); }
    75% { transform: translateX(2px); }
}

/* Modern View Toggle */
.furlenco-view-toggle {
    display: flex;
    background: var(--surface-white);
    border-radius: var(--border-radius-md);
    padding: var(--spacing-xs);
    box-shadow: 0 2px 12px var(--shadow-light);
    border: 1px solid var(--border-light);
}

.furlenco-view-btn {
    background: none;
    border: none;
    padding: var(--spacing-sm) var(--spacing-md);
    border-radius: var(--border-radius-sm);
    cursor: pointer;
    transition: var(--transition-fast);
    color: var(--text-secondary);
    font-size: 16px;
}

.furlenco-view-btn.active {
    background: var(--primary-orange);
    color: white;
    box-shadow: 0 2px 8px rgba(255, 107, 53, 0.2);
}

.furlenco-view-btn:not(.active):hover {
    background: var(--surface-light);
    color: var(--text-primary);
}

/* Modern List View */
.furlenco-product-card.list-view {
    display: flex;
    max-width: none;
    margin: 0;
}

.furlenco-product-card.list-view .furlenco-product-image {
    flex: 0 0 300px;
    aspect-ratio: 1;
}

.furlenco-product-card.list-view .furlenco-product-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

/* Modern Loading States */
.furlenco-loading {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
}

.furlenco-spinner {
    width: 24px;
    height: 24px;
    border: 2px solid var(--border-light);
    border-top: 2px solid var(--primary-orange);
    border-radius: 50%;
    animation: furlenco-spin 1s linear infinite;
}

@keyframes furlenco-spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Modern Empty State */
.furlenco-empty-state {
    text-align: center;
    padding: var(--spacing-2xl);
    background: var(--surface-white);
    border-radius: var(--border-radius-lg);
    box-shadow: 0 4px 20px var(--shadow-light);
    margin: var(--spacing-2xl) 0;
}

.furlenco-empty-icon {
    font-size: 48px;
    color: var(--text-secondary);
    margin-bottom: var(--spacing-md);
}

.furlenco-empty-title {
    font-size: 24px;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: var(--spacing-sm);
}

.furlenco-empty-subtitle {
    color: var(--text-secondary);
    font-size: 16px;
}

/* Modern Responsive Design */
@media (max-width: 1200px) {
    .furlenco-product-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: var(--spacing-lg);
    }
}

@media (max-width: 768px) {
    :root {
        --spacing-xs: 3px;
        --spacing-sm: 6px;
        --spacing-md: 12px;
        --spacing-lg: 18px;
        --spacing-xl: 24px;
        --spacing-2xl: 36px;
    }
    
    .furlenco-product-grid {
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: var(--spacing-md);
        padding: 0 var(--spacing-md);
    }
    
    .furlenco-product-card.list-view {
        flex-direction: column;
    }
    
    .furlenco-product-card.list-view .furlenco-product-image {
        flex: none;
        aspect-ratio: 4/3;
    }
}

@media (max-width: 480px) {
    .furlenco-product-grid {
        grid-template-columns: 1fr;
        gap: var(--spacing-md);
    }
}

/* Modern Scroll Enhancement */
.furlenco-products-section {
    scroll-behavior: smooth;
}

/* Modern Focus States */
.furlenco-product-card:focus-visible {
    outline: 2px solid var(--primary-orange);
    outline-offset: 2px;
}

.furlenco-wishlist-btn:focus-visible {
    outline: 2px solid var(--primary-orange);
    outline-offset: 2px;
}

/* Modern Accessibility */
@media (prefers-reduced-motion: reduce) {
    * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}

/* Modern Dark Mode Support */
@media (prefers-color-scheme: dark) {
    :root {
        --text-primary: #FFFFFF;
        --text-secondary: #B3B3B3;
        --surface-white: #1A1A1A;
        --surface-light: #2A2A2A;
        --border-light: #333333;
        --shadow-light: rgba(0, 0, 0, 0.3);
        --shadow-medium: rgba(0, 0, 0, 0.5);
    }
    
    /* .furlenco-page-bg {
        background: linear-gradient(135deg, #1A1A1A 0%, #2A2A2A 50%, #1A1A1A 100%);
    } */
}
</style>
    {{-- Enhanced Amazon/Flipkart Style Filter Design with Stunning Gradients & Animations --}}

<style>
/* Enhanced Modern Filter Styles with Attractive Gradients */
.amazon-filter-container {
    background: linear-gradient(145deg, #ffffff 0%, #f8fafe 50%, #fff 100%);
    border: 1px solid transparent;
    border-radius: 20px;
    box-shadow: 
        0 10px 30px rgba(0,113,133,0.1),
        0 4px 15px rgba(255,153,0,0.05),
        inset 0 1px 0 rgba(255,255,255,0.8);
    margin-bottom: 24px;
    overflow: hidden;
    transition: all 0.4s ease;
    position: relative;
    backdrop-filter: blur(10px);
}

.amazon-filter-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(145deg, 
        rgba(0,113,133,0.02) 0%, 
        rgba(255,153,0,0.02) 50%, 
        rgba(0,113,133,0.02) 100%
    );
    opacity: 0;
    transition: opacity 0.3s ease;
    pointer-events: none;
}

.amazon-filter-container:hover {
    box-shadow: 
        0 20px 40px rgba(0,113,133,0.15),
        0 8px 25px rgba(255,153,0,0.1),
        inset 0 1px 0 rgba(255,255,255,0.9);
    transform: translateY(-2px);
    border: 1px solid rgba(0,113,133,0.1);
}

.amazon-filter-container:hover::before {
    opacity: 1;
}

.filter-header {

    border-bottom: 1px solid rgba(255,255,255,0.2);
    padding: 20px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
}

.filter-header::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    height: 100%;
    width: 6px;
    background: linear-gradient(to bottom, 
        #161212ff 0%, 
        #1f1f1fff 25%, 
        #101b1eff 50%, 
        #190216ff 75%, 
        #54a0ff 100%
    );
    box-shadow: 0 0 20px rgba(255,107,107,0.5);
    animation: glowPulse 3s ease-in-out infinite;
}

.filter-header::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, 
        rgba(255,255,255,0.1) 0%, 
        transparent 50%, 
        rgba(255,255,255,0.1) 100%
    );
    opacity: 0;
    transition: opacity 0.3s ease;
    pointer-events: none;
}

.filter-header:hover::after {
    opacity: 1;
    animation: shimmer 1.5s ease-in-out;
}

.filter-title {
    font-size: 18px;
    font-weight: 700;
    color: #232f3e;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
    letter-spacing: 0.5px;
}

.filter-title i {
    color: #007185;
    font-size: 16px;
}

.filter-toggle {
    background: rgba(0, 113, 133, 0.1);
    border: 1px solid rgba(0, 113, 133, 0.2);
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    color: #007185;
}

.filter-toggle:hover {
    background: #007185;
    color: white;
    transform: scale(1.05);
}

.filter-sections {
    padding: 0;
}

.filter-section {
    border-bottom: 1px solid #f0f0f0;
    transition: all 0.3s ease;
}

.filter-section:last-child {
    border-bottom: none;
}

.filter-section:hover {
    background-color: #fafbfc;
}

.section-header {
    background: none;
    border: none;
    width: 100%;
    padding: 18px 24px;
    text-align: left;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: all 0.3s ease;
    position: relative;
}

.section-header::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 3px;
    height: 0;
    background: #007185;
    transition: height 0.3s ease;
}

.section-header:hover::before,
.section-header.expanded::before {
    height: 60%;
}

.section-header:hover {
    background-color: #f7f8f9;
    color: #007185;
}

.section-title {
    font-size: 15px !important;
    font-weight: 600;
    color: #232f3e;
    margin: 0;
    transition: color 0.3s ease;
}

.section-header:hover .section-title {
    color: #007185;
}

.section-toggle {
    font-size: 14px;
    color: #6c757d;
    transition: all 0.3s ease;
    background: #f8f9fa;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.section-header.expanded .section-toggle {
    transform: rotate(180deg);
    background: #007185;
    color: white;
}

.filter-content {
    padding: 0 24px 20px;
    display: none;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.filter-content.show {
    display: block;
}

.categories-list {
    list-style: none;
    margin: 0;
    padding: 0;
}

.category-item {
    margin-bottom: 2px;
}

.category-link {
    display: flex;
    align-items: center;
    padding: 10px 12px;
    color: #495057;
    text-decoration: none;
    font-size: 14px;
    border-radius: 8px;
    transition: all 0.3s ease;
    border: 1px solid transparent;
    position: relative;
}

.category-link::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 3px;
    height: 0;
    background: #007185;
    transition: height 0.3s ease;
    border-radius: 0 2px 2px 0;
}

.category-link:hover {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    color: #1976d2;
    text-decoration: none;
    border-color: #e3f2fd;
    transform: translateX(4px);
}

.category-link:hover::before {
    height: 70%;
}

.category-link.active {
    background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
    color: #f57c00;
    font-weight: 600;
    border-color: #ffcc02;
    box-shadow: 0 2px 8px rgba(245, 124, 0, 0.2);
}

.category-link.active::before {
    height: 80%;
    background: #f57c00;
}

.category-count {
    margin-left: auto;
    background: #e9ecef;
    color: #6c757d;
    font-size: 11px;
    padding: 2px 8px;
    border-radius: 12px;
    font-weight: 500;
    min-width: 20px;
    text-align: center;
}

.category-link:hover .category-count {
    background: #1976d2;
    color: white;
}

.category-link.active .category-count {
    background: #f57c00;
    color: white;
}

.price-filter {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 16px;
    margin-bottom: 16px;
    border: 1px solid #e9ecef;
}

.price-inputs {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 14px 0;
}

.price-input {
    flex: 1;
    padding: 10px 14px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 14px;
    text-align: center;
    transition: all 0.3s ease;
    background: white;
}

.price-input:focus {
    outline: none;
    border-color: #007185;
    box-shadow: 0 0 0 3px rgba(0, 113, 133, 0.1);
    transform: scale(1.02);
}

.price-separator {
    color: #6c757d;
    font-size: 14px;
    font-weight: 500;
    padding: 0 4px;
}

.price-apply-btn {
    background: linear-gradient(135deg, #ff9900 0%, #ff8c00 100%);
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
    margin-top: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 8px rgba(255, 153, 0, 0.3);
}

.price-apply-btn:hover {
    background: linear-gradient(135deg, #ff8c00 0%, #ff7300 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(255, 153, 0, 0.4);
}

.price-apply-btn:active {
    transform: translateY(0);
}

.brand-search {
    margin-bottom: 16px;
    position: relative;
}

.brand-search-input {
    width: 100%;
    padding: 12px 16px 12px 44px;
    border: 2px solid #e9ecef;
    border-radius: 25px;
    font-size: 14px;
    background: white;
    transition: all 0.3s ease;
}

.brand-search::before {
    content: '\f002';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 14px;
}

.brand-search-input:focus {
    outline: none;
    border-color: #007185;
    box-shadow: 0 0 0 3px rgba(0, 113, 133, 0.1);
    background: #fafbfc;
}

.brand-list {
    max-height: 220px;
    overflow-y: auto;
    padding-right: 4px;
}

.brand-item {
    display: flex;
    align-items: center;
    padding: 8px 12px;
    cursor: pointer;
    border-radius: 6px;
    transition: all 0.3s ease;
    margin-bottom: 2px;
}

.brand-item:hover {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    transform: translateX(2px);
}

.brand-checkbox {
    margin-right: 12px;
    accent-color: #007185;
    transform: scale(1.1);
    cursor: pointer;
}

.brand-label {
    font-size: 14px;
    color: #343a40;
    cursor: pointer;
    flex: 1;
    font-weight: 500;
    transition: color 0.3s ease;
}

.brand-item:hover .brand-label {
    color: #007185;
}

.brand-count {
    background: #e9ecef;
    color: #6c757d;
    font-size: 11px;
    padding: 2px 8px;
    border-radius: 12px;
    font-weight: 500;
    min-width: 20px;
    text-align: center;
}

.brand-item:hover .brand-count {
    background: #007185;
    color: white;
}

.show-more-btn {
    background: none;
    border: 2px dashed #007185;
    color: #007185;
    font-size: 13px;
    cursor: pointer;
    padding: 10px 16px;
    text-decoration: none;
    border-radius: 6px;
    transition: all 0.3s ease;
    width: 100%;
    margin-top: 8px;
    font-weight: 500;
}

.show-more-btn:hover {
    background: #007185;
    color: white;
    text-decoration: none;
    border-style: solid;
}

.clear-filters {
    padding: 20px 24px;
    border-top: 1px solid #e9ecef;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.clear-filters-btn {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    border: none;
    color: white;
    padding: 12px 20px;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
}

.clear-filters-btn:hover {
    background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(220, 53, 69, 0.4);
}

.clear-filters-btn:active {
    transform: translateY(0);
}

.active-filters {
    background: white;
    border: 1px solid #007185;
    border-radius: 12px;
    padding: 18px 24px;
    margin-bottom: 20px;
    display: none;
    box-shadow: 0 2px 8px rgba(0, 113, 133, 0.1);
}

.active-filters-title {
    font-size: 16px;
    font-weight: 700;
    color: #007185;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.active-filters-title::before {
    content: '\f0b0';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    font-size: 14px;
}

.filter-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.filter-tag {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    border: 1px solid #1976d2;
    color: #1976d2;
    padding: 8px 12px;
    border-radius: 20px;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
    cursor: default;
}

.filter-tag:hover {
    background: linear-gradient(135deg, #bbdefb 0%, #90caf9 100%);
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(25, 118, 210, 0.2);
}

.filter-tag-remove {
    background: rgba(25, 118, 210, 0.1);
    border: none;
    color: #1976d2;
    cursor: pointer;
    font-size: 16px;
    padding: 2px;
    line-height: 1;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.filter-tag-remove:hover {
    background: #d32f2f;
    color: white;
    transform: scale(1.1);
}

@media (max-width: 768px) {
    .amazon-filter-container {
        margin: 0 -15px;
        border-radius: 0;
        border-left: none;
        border-right: none;
    }
    
    .filter-header {
        padding: 16px 20px;
    }
    
    .section-header {
        padding: 16px 20px;
    }
    
    .filter-content {
        padding: 0 20px 16px;
    }
    
    .clear-filters {
        padding: 16px 20px;
    }
    
    .active-filters {
        margin: 0 -15px 20px;
        border-radius: 0;
        border-left: none;
        border-right: none;
    }
}

.brand-list::-webkit-scrollbar {
    width: 8px;
}

.brand-list::-webkit-scrollbar-track {
    background: #f1f3f4;
    border-radius: 4px;
}

.brand-list::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #007185 0%, #ff9900 100%);
    border-radius: 4px;
    transition: background 0.3s ease;
}

.brand-list::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #005A6E 0%, #E08900 100%);
}

/* Loading states */
.filter-loading {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    color: #6c757d;
}

.filter-loading::before {
    content: '';
    width: 20px;
    height: 20px;
    border: 2px solid #e9ecef;
    border-top: 2px solid #007185;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-right: 10px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Enhanced mobile responsiveness */
@media (max-width: 576px) {
    .filter-title {
        font-size: 16px;
    }
    
    .section-title {
        font-size: 14px !important;
    }
    
    .category-link,
    .brand-label {
        font-size: 13px;
    }
    
    .filter-tags {
        gap: 6px;
    }
    
    .filter-tag {
        font-size: 12px;
        padding: 6px 10px;
    }
    
    .price-inputs {
        flex-direction: column;
        gap: 8px;
    }
    
    .price-separator {
        display: none;
    }
    
    .amazon-filter-container {
        position: sticky;
        top: 0;
        z-index: 100;
        background: white;
    }
}

/* Quick filter buttons for mobile */
@media (max-width: 768px) {
    .mobile-quick-filters {
        display: flex;
        gap: 8px;
        padding: 10px 15px;
        background: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
        overflow-x: auto;
        white-space: nowrap;
    }
    
    .quick-filter-btn {
        background: white;
        border: 1px solid #007185;
        color: #007185;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
    }
    
    .quick-filter-btn.active {
        background: #007185;
        color: white;
    }
}

@media (min-width: 769px) {
    .mobile-quick-filters {
        display: none;
    }
}
</style>

 <style>
       
         
      
        /* Main Banner Section */
        .banner-section {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .banner-container {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            height: 400px;
            background: linear-gradient(135deg, #8B4513 0%, #D2691E 50%, #F4A460 100%);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .banner-content {
            flex: 1;
            padding: 60px;
            color: white;
        }

        .banner-title {
            font-size: 48px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .banner-title .highlight {
            color: #fff;
        }

        .banner-subtitle {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .banner-subtitle .offer-text {
            color: #FFD700;
            font-weight: 600;
        }

        .discount-badge {
            position: relative;
            display: inline-block;
            margin-bottom: 20px;
        }

        .discount-banner {
            background: linear-gradient(45deg, #e53e3e, #ff6b6b);
            color: white;
            padding: 15px 30px;
            font-size: 32px;
            font-weight: 800;
            transform: rotate(-5deg);
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(229, 62, 62, 0.3);
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .offer-period {
            background: #FFD700;
            color: #333;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            display: inline-block;
            margin-top: 10px;
        }

        .banner-visual {
            flex: 1;
            height: 100%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .room-box {
            width: 300px;
            height: 250px;
            background: linear-gradient(45deg, #e53e3e, #ff6b6b);
            border-radius: 15px;
            position: relative;
            transform: perspective(600px) rotateX(10deg) rotateY(-15deg);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }

        .room-interior {
            position: absolute;
            top: 20px;
            left: 20px;
            right: 20px;
            bottom: 20px;
            background: #FFF8DC;
            border-radius: 10px;
            overflow: hidden;
        }

        .furniture-items {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 60%;
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            padding: 20px;
        }

        .sofa {
            width: 80px;
            height: 40px;
            background: #D2B48C;
            border-radius: 8px;
            position: relative;
        }

        .sofa::before {
            content: '';
            position: absolute;
            top: -15px;
            left: 10px;
            right: 10px;
            height: 20px;
            background: #DEB887;
            border-radius: 5px;
        }

        .table {
            width: 40px;
            height: 25px;
            background: #8B4513;
            border-radius: 5px;
        }

        .plant {
            width: 15px;
            height: 30px;
            background: #228B22;
            border-radius: 50% 50% 0 0;
            position: relative;
        }

        .plant::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 8px;
            background: #8B4513;
            border-radius: 50%;
        }

        .moving-boxes {
            position: absolute;
            left: -50px;
            top: 50%;
            transform: translateY(-50%);
        }

        .box {
            width: 30px;
            height: 30px;
            background: #DEB887;
            border: 2px solid #D2B48C;
            margin-bottom: 5px;
            border-radius: 3px;
        }

        .box:nth-child(2) {
            width: 35px;
            height: 25px;
        }

        .box:nth-child(3) {
            width: 25px;
            height: 35px;
        }

        /* Banner Navigation */
        .banner-nav {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
        }

        .nav-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .nav-dot.active {
            background: white;
            transform: scale(1.2);
        }

        .banner-arrows {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .banner-arrows:hover {
            background: rgba(255,255,255,0.3);
        }

        .prev-arrow {
            left: 20px;
        }

        .next-arrow {
            right: 20px;
        }

        /* Categories Section */
        .categories-section {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .section-title {
            text-align: center;
            font-size: 32px;
            color: #2d3748;
            margin-bottom: 50px;
            font-weight: 600;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .category-card {
            background: white;
            border-radius: 16px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .category-card:hover {
            transform: translateY(-8px);
            border-color: #e53e3e;
            box-shadow: 0 12px 30px rgba(229, 62, 62, 0.15);
        }

        .category-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 24px;
            color: white;
        }

        .packages .category-icon { background: linear-gradient(135deg, #667eea, #764ba2); }
        .furniture .category-icon { background: linear-gradient(135deg, #f093fb, #f5576c); }
        .appliances .category-icon { background: linear-gradient(135deg, #4facfe, #00f2fe); }
        .electronics .category-icon { background: linear-gradient(135deg, #a8edea, #fed6e3); color: #333; }
        .bikes .category-icon { background: linear-gradient(135deg, #ff9a9e, #fecfef); }
        .baby-kids .category-icon { background: linear-gradient(135deg, #a18cd1, #fbc2eb); }
        .fitness .category-icon { background: linear-gradient(135deg, #ffecd2, #fcb69f); color: #333; }

        .category-name {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
            margin: 0;
        }

        /* Help Button */
        .help-button {
            position: fixed;
            bottom: 30px;
            left: 30px;
            background: #e53e3e;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(229, 62, 62, 0.3);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .help-button:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 30px rgba(229, 62, 62, 0.4);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
                padding: 15px 20px;
            }

            .search-container {
                max-width: none;
                margin: 0;
                width: 100%;
            }

            .banner-container {
                height: auto;
                flex-direction: column;
                padding: 40px 20px;
            }

            .banner-content {
                padding: 20px;
                text-align: center;
            }

            .banner-title {
                font-size: 32px;
            }

            .discount-banner {
                font-size: 24px;
                padding: 10px 20px;
            }

            .banner-visual {
                margin-top: 30px;
            }

            .room-box {
                width: 250px;
                height: 200px;
            }

            .categories-grid {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
                gap: 20px;
            }

            .category-card {
                padding: 20px 15px;
            }

            .category-icon {
                width: 50px;
                height: 50px;
                font-size: 20px;
            }

            .section-title {
                font-size: 24px;
            }
        }

        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .room-box {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .banner-content > * {
            animation: slideIn 0.8s ease-out forwards;
        }

        .banner-content > *:nth-child(1) { animation-delay: 0.2s; }
        .banner-content > *:nth-child(2) { animation-delay: 0.4s; }
        .banner-content > *:nth-child(3) { animation-delay: 0.6s; }
        .banner-content > *:nth-child(4) { animation-delay: 0.8s; }




        .rent-img {
  height: 90px;
  border-radius:15px;
 
  /* border-radius: 8px;
  padding: 1px;
  box-shadow: 0 2px 2px rgba(0, 0, 0, 0.2);
  transition: all 0.3s ease; 
  background: #fff;  */
}

/* Hover effect */
.rent:hover {
  transform: scale(1.0); /* Slight zoom */
  box-shadow: 0 2px 2px rgba(0, 0, 0, 0.3);
  border-color: 2px #4CAF50; /* Green border on hover */
}
    </style>

@section('content')
<!-- <section id="wsus__banner" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="wsus__banner_content">
                    <div class="row banner_slider">

                       
                        <div class="col-xl-12">
                            <div class="wsus__single_slider" style="background-image: url('{{ asset('frontend/assets/images/banner/wrcb_banner_unlmtd_slim.webp') }}');">
                                <div class="wsus__single_slider_text" >
                                   
                                </div>
                            </div>
                        </div>

                       
                        <div class="col-xl-12">
                            <div class="wsus__single_slider" style="background-image: url('{{ asset('frontend/assets/images/banner/wd-cat-banner-furniture.jpg') }}');">
                                <div class="wsus__single_slider_text" >
                                  
                                </div>
                            </div>
                        </div>

                        
                        <div class="col-xl-12">
                            <div class="wsus__single_slider" style="background-image: url('{{ asset('frontend/assets/images/banner/wrcb_banner_unlmtd_slim.webp') }}');">
                                <div class="wsus__single_slider_text" >
                                  
                                </div>
                            </div>
                        </div>

                    </div> 
                </div> 
            </div>
        </div>
    </div>
</section> -->

    <!--============================
        BREADCRUMB START
    ==============================-->
     <!-- <section id="wsus__breadcrumb">
        <div class="wsus_breadcrumb_overlay">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h4>Buy Products</h4>
                        <ul>
                            <li><a href="#">Home</a></li>
                            <li><a href="#">Buy Products</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>  -->
    <!--============================
        BREADCRUMB END
    ==============================-->

    <!--============================
        BUY PRODUCTS PAGE START
    ==============================-->


    <!-- Main Content -->
    <section id="wsus__product_page" class="">
        <div class="container">
            <div class="row">  
                <div class="col-xl-6 col-lg-5 offset-4 hide" style="float: center;">
                    <ul class="nav nav-pills" id="product-type-tab" role="tablist">
                        <li class="nav-item" style="flex: 0 0 auto;">
                            <button class="nav-link active" id="buy-tab" data-bs-toggle="pill" data-bs-target="#buy-products" type="button" role="tab" aria-controls="buy-products" aria-selected="true" style="font-size:32px;color:#000;">Buy Furniture</button>
                        </li>
                    </ul>
                </div>
                                     
                <!-- <div class="container">
                    <div class="row-demo-1">
                        <div class="mega-menu-list" style="display: flex; flex-wrap: wrap; gap: 15px; padding: 15px;">
                            <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'sofa']) }}">
                                         <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Living_Room-removebg-preview.png') }}"
                                    style="height: 70px"
                                  />
                                        <p style="font-size: 14px; margin: 5px 0;">Sofa</p>
                                    </a>
                                </div>
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'bed']) }}">
                                         <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Bedroom-removebg-preview.png') }}"
                                    style="height: 70px"
                                  />
                                        <p style="font-size: 14px; margin: 5px 0;">Bed</p>
                                    </a>
                                </div>
                            </div>
                            <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'table']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/table_icon.avif') }}" style="height: 70px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Table</p>
                                    </a>
                                </div>
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'wardrobe']) }}">
                                         <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Storage-removebg-preview.png') }}"
                                    style="height: 70px"
                                  />
                                        <p style="font-size: 14px; margin: 5px 0;">Wardrobe</p>
                                    </a>
                                </div>
                            </div>
                            <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'study']) }}">
                                       <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Study-removebg-preview.png') }}"
                                    style="height: 70px"
                                  />
                                        <p style="font-size: 14px; margin: 5px 0;">Study</p>
                                    </a>
                                </div>
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'dining-set']) }}">
                                         <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Dining-removebg-preview.png') }}"
                                    style="height: 70px"
                                  />
                                        <p style="font-size: 14px; margin: 5px 0;">Dining Set</p>
                                    </a>
                                </div>
                            </div>
                            <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'refrigerator']) }}">
                                         <img
                                    src="{{ asset('frontend/assets/images/bg-icon/refrigarator-removebg-preview.png') }}"
                                    style="height: 70px"
                                  />
                                        <p style="font-size: 14px; margin: 5px 0;">Refrigerator</p>
                                    </a>
                                </div>
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'mattress']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/Mattress.avif') }}" style="height: 70px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Mattress</p>
                                    </a>
                                </div>
                            </div>
                            <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'chair']) }}">
                                        <img src="{{ asset('frontend/assets/images/icon/chair_icon_v5.avif') }}" style="height: 70px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Chair</p>
                                    </a>
                                </div>
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'washing-machine']) }}">
                                        <img
                                    src="{{ asset('frontend/assets/images/bg-icon/washing-machine-removebg-preview.png') }}"
                                    style="height: 70px"
                                  />
                                        <p style="font-size: 14px; margin: 5px 0;">Washing Machine</p>
                                    </a>
                                </div>
                            </div>
                            <div class="mega-menu-item" style="flex: 0 0 auto; min-width: 180px;">
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'oven']) }}">
                                        <img
                                    src="{{ asset('frontend/assets/images/bg-icon/oven-icon-logo.avif') }}"
                                    style="height: 70px"
                                  />
                                        <p style="font-size: 14px; margin: 5px 0;">Oven</p>
                                    </a>
                                </div>
                                <div class="menu-heading text-title" style="padding: 10px; text-align: center;">
                                    <a href="{{ route('products.buy', ['category' => 'tv']) }}">
                                        <img src="{{ asset('frontend/assets/images/bg-icon/smart-tv.png') }}" style="height: 70px; width: auto;" />
                                        <p style="font-size: 14px; margin: 5px 0;">Television</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <style>
                        @media (max-width: 768px) {
                            .mega-menu-list {
                                flex-direction: column;
                                align-items: center;
                                gap: 10px;
                                padding: 10px;
                            }
                            .mega-menu-item {
                                min-width: 100%;
                                display: flex;
                                flex-direction: row;
                                justify-content: space-around;
                                flex-wrap: wrap;
                            }
                            .menu-heading {
                                flex: 1 1 45%;
                                padding: 8px;
                            }
                            .menu-heading img {
                                height: 40px;
                            }
                            .menu-heading p {
                                font-size: 12px;
                                margin: 3px 0;
                            }
                        }

                        @media (min-width: 769px) {
                            .mega-menu-list {
                                flex-direction: row;
                                justify-content: center;
                            }
                            .mega-menu-item {
                                display: flex;
                                flex-direction: column;
                                align-items: center;
                            }
                        }
                    </style>
                </div> -->
                

<style> @media (max-width: 768px)
 { .row-demo-1 { display: none; }
  .mega-menu-list 
  { flex-direction: column; align-items: center; gap: 10px; padding: 10px; } 
  .mega-menu-item { min-width: 100%; display: flex; flex-direction: row; justify-content: space-around; flex-wrap: wrap; }
   .menu-heading { flex: 1 1 45%; padding: 8px; }
    .menu-heading img { height: 40px; }
     .menu-heading p { font-size: 12px; margin: 3px 0; }
    .hide{display: none;} }
     @media (min-width: 769px) { 
        .mega-menu-list { flex-direction: row; justify-content: center; }
         .mega-menu-item { display: flex; flex-direction: column; align-items: center; }
          .hide{display: none}} </style>
                <div class="col-xl-3 col-lg-4">
           {{-- Mobile Quick Filters --}}
<!-- <div class="mobile-quick-filters d-md-none">
    <button class="quick-filter-btn {{ !request('category') ? 'active' : '' }}" onclick="window.location.href='{{ route('products.buy') }}'">
        All
    </button>
    @foreach($categories->take(4) as $category)
        <button class="quick-filter-btn {{ request('category') == $category->slug ? 'active' : '' }}" 
                onclick="window.location.href='{{ route('products.buy', ['category' => $category->slug]) }}'">
            {{ $category->name }}
        </button>
    @endforeach
    <button class="quick-filter-btn" onclick="document.getElementById('filterSections').style.display = document.getElementById('filterSections').style.display === 'none' ? 'block' : 'none'">
        <i class="fas fa-filter"></i> More
    </button>
</div> -->

           {{-- Active Filters Section --}}
<!-- <div class="active-filters" id="activeFilters">
    <div class="active-filters-title">Applied Filters</div>
    <div class="filter-tags" id="filterTags">
        {{-- Dynamic filter tags will be added here --}}
    </div>
</div> -->

{{-- Main Filter Container --}}
<!-- <div class="amazon-filter-container"> -->
    {{-- Filter Header --}}
    <!-- <div class="filter-header">
        <h3 class="filter-title">
            <i class="fas fa-filter"></i>
            Filters
        </h3>
        <button class="filter-toggle" onclick="toggleAllFilters()">
            <i class="fas fa-chevron-up" id="mainToggleIcon"></i>
        </button>
    </div> -->

    {{-- Filter Sections --}}
    <!-- <div class="filter-sections" id="filterSections"> -->
        
        {{-- Categories Section --}}
        <!-- <div class="filter-section">
            <button class="section-header expanded" onclick="toggleSection('categories')">
                <span class="section-title">Department</span>
                <i class="fas fa-chevron-down "></i>
            </button>
            <div class="filter-content show" id="categories-content">
                <ul class="categories-list">
                    <li class="category-item">
                        <a href="{{ route('products.buy') }}" class="category-link {{ !request('category') ? 'active' : '' }}">
                            All Categories
                            <span class="category-count">{{ $products->total() ?? 0 }}</span>
                        </a>
                    </li>
                    @foreach ($categories as $category)
                        <li class="category-item">
                            <a href="{{ route('products.buy', ['category' => $category->slug]) }}" 
                               class="category-link {{ request('category') == $category->slug ? 'active' : '' }}">
                                {{ $category->name }}
                                <span class="category-count">({{ $category->products_count ?? 0 }})</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div> -->

        {{-- Price Section --}}
        <!-- <div class="filter-section">
            <button class="section-header expanded" onclick="toggleSection('price')">
                <span class="section-title">Price</span>
                <i class="fas fa-chevron-down "></i>
            </button>
            <div class="filter-content show" id="price-content">
                <div class="price-filter">
                    <form action="{{ url()->current() }}" method="GET" id="priceForm">
                        @foreach (request()->query() as $key => $value)
                            @if ($key != 'range')
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}" />
                            @endif
                        @endforeach
                        
                       
                        
                        {{-- Range Slider (you can integrate your existing flat-slider here) --}}
                        <div style="margin-top: 16px;">
                            <input type="hidden" id="slider_range" name="range" class="flat-slider" />
                        </div> -->
                        <!-- <div class="price-inputs">
                            <input type="number" class="price-input" placeholder="{{ $settings->currency_icon }} Min" 
                                   id="minPrice" name="min_price" value="{{ request('min_price', 0) }}">
                            <span class="price-separator">to</span>
                            <input type="number" class="price-input" placeholder="{{ $settings->currency_icon }} Max" 
                                   id="maxPrice" name="max_price" value="{{ request('max_price', 10000) }}">
                        </div> -->
                        <!-- <button type="submit" class="price-apply-btn">
                            <i class="fas fa-search"></i> Apply Price Filter
                        </button>
                    </form>
                </div>
            </div>
        </div> -->

        {{-- Brand Section --}}
        <!-- <div class="filter-section">
            <button class="section-header expanded" onclick="toggleSection('brand')">
                <span class="section-title">Brand</span>
                <i class="fas fa-chevron-down "></i>
            </button> -->
            <!-- <div class="filter-content show" id="brand-content"> -->
                <!-- <div class="brand-search">
                    <input type="text" class="brand-search-input" placeholder="Search brands" 
                           id="brandSearch" oninput="filterBrands()">
                </div> -->
                <!-- <div class="brand-list" id="brandList">
                    @foreach ($brands as $index => $brand)
                        <div class="brand-item {{ $index >= 5 ? 'd-none' : '' }}" data-brand="{{ strtolower($brand->name) }}">
                            <input type="checkbox" class="brand-checkbox" id="brand-{{ $brand->id }}" 
                                   value="{{ $brand->slug }}" {{ request('brand') == $brand->slug ? 'checked' : '' }}
                                   onchange="updateBrandFilter(this)">
                            <label class="brand-label" for="brand-{{ $brand->id }}">{{ $brand->name }}</label>
                            <span class="brand-count">({{ $brand->products_count ?? 0 }})</span>
                        </div>
                    @endforeach
                </div> -->
                <!-- @if ($brands->count() > 5)
                    <button class="show-more-btn" onclick="toggleShowMore('brand')">
                        <span id="brand-toggle-text">+ Show more</span>
                    </button>
                @endif
            </div> -->
        <!-- </div> -->

        {{-- Product Type Section --}}
        <!-- <div class="filter-section">
            <button class="section-header" onclick="toggleSection('type')">
                <span class="section-title">Product Type</span>
                <i class="fas fa-chevron-down "></i>
            </button>
            <div class="filter-content" id="type-content">
                <div class="brand-list">
                    <div class="brand-item">
                        <input type="checkbox" class="brand-checkbox" id="new-arrivals" 
                               value="new_arrival" {{ request('type') == 'new_arrival' ? 'checked' : '' }}
                               onchange="updateTypeFilter(this)">
                        <label class="brand-label" for="new-arrivals">New Arrivals</label>
                    </div>
                    <div class="brand-item">
                        <input type="checkbox" class="brand-checkbox" id="featured" 
                               value="featured_product" {{ request('type') == 'featured_product' ? 'checked' : '' }}
                               onchange="updateTypeFilter(this)">
                        <label class="brand-label" for="featured">Featured</label>
                    </div>
                    <div class="brand-item">
                        <input type="checkbox" class="brand-checkbox" id="top-product" 
                               value="top_product" {{ request('type') == 'top_product' ? 'checked' : '' }}
                               onchange="updateTypeFilter(this)">
                        <label class="brand-label" for="top-product">Top Products</label>
                    </div>
                    <div class="brand-item">
                        <input type="checkbox" class="brand-checkbox" id="best-product" 
                               value="best_product" {{ request('type') == 'best_product' ? 'checked' : '' }}
                               onchange="updateTypeFilter(this)">
                        <label class="brand-label" for="best-product">Best Products</label>
                    </div>
                </div>
            </div>
        </div> -->

    <!-- </div>

    {{-- Clear All Filters --}}
    <div class="clear-filters">
        <button class="clear-filters-btn" onclick="clearAllFilters()">
            <i class="fas fa-times"></i> Clear all filters
        </button>
    </div>
</div> -->
                </div>
                  <div class="col-xl-12  col-lg-12 " style="borde:1px solid ;">
                    <!-- {{-- Buy Products Search Component --}}
                    @include('frontend.components.buy-search', ['categories' => $categories, 'brands' => $brands, 'products' => $products, 'settings' => $settings])
                     -->
                    <div class="row">
               <section class="categories-section" >
         <h2  style="margin: 0px;
    color: rgb(34, 34, 34);
    font-family: Recline;
    font-size: 42px;
    font-weight: 500;
    text-align: center;
    padding-bottom: 16px;
    line-height: 1.3;">Buy Furniture</h2>
        
        <div class="categories-grid">
           <div class="menu-heading text-title">
                                          <a href="https://rentalgurufurniture.com/products/buy?category=bed">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Bedroom.png') }}"
                                    class="rent-img"
                                  />
                                  <p class="rent-img1">Bedroom</p> </a>
                                </div>
        <div class="menu-heading text-title">
                                          <a href="https://rentalgurufurniture.com/products/buy?category=sofa">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/BHK Combo.png') }}"
                                    class="rent-img"
                                  />
                                  <p class="rent-img1">BHK Combo</p> </a>
                                </div>
                                <div class="menu-heading text-title">
                                          <a href="https://rentalgurufurniture.com/products/buy?category=sofa">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Living Room.png') }}"
                                    class="rent-img"
                                  />
                                  <p class="rent-img1">Living Room</p> </a>
                                </div>
                                <div class="menu-heading text-title">
                                          <a href="https://rentalgurufurniture.com/products/buy?category=refrigerator">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/Appliances.avif') }}"
                                    class="rent-img"
                                  />
                                  <p class="rent-img1">Appliances</p> </a>
                                </div>
                                <div class="menu-heading text-title">
                                          <a href="https://rentalgurufurniture.com/products/buy?category=dining-set">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Dining.png') }}"
                                    class="rent-img"
                                  />
                                  <p class="rent-img1">Dining</p> </a>
                                </div>
                                <div class="menu-heading text-title">
                                          <a href="https://rentalgurufurniture.com/products/buy?category=wardrobe">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Storage.png') }}"
                                    class="rent-img"
                                  />
                                  <p class="rent-img1">Storage</p> </a>
                                </div>
                                <div class="menu-heading text-title">
                                          <a href="https://rentalgurufurniture.com/products/buy?category=chair">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/chair.png') }}"
                                    class="rent-img"
                                  />
                                  <p class="rent-img1">Chair</p> </a>
                                </div>
                                <div class="menu-heading text-title">
                                          <a href="https://rentalgurufurniture.com/products/buy?category=table">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Study-removebg-preview.png') }}"
                                    class="rent-img"
                                  />
                                  <p class="rent-img1">Study</p> </a>
                                </div>
                      
                                <div class="menu-heading text-title">
                                          <a href="https://rentalgurufurniture.com/products/buy?category=sofa">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/luxe.png') }}"
                                    class="rent-img"
                                  />
                                  <p class="rent-img1">Sofa</p> </a>
                                </div>

      
        </div>
    </section>


                
                <div class="col-xl-12  col-lg-12 " >
                    
                    <div class="row">
                    <!-- .silideshow -->
      <div
        class="tf-slideshow style-default slider-nav-sw slider-effect-fade efect-2"
      >
                    <div
      dir="ltr"
      class="swiper tf-sw-slideshow"
      data-preview="3"         
      data-tablet="3"          
      data-mobile="1"          
      data-centered="false"   
      data-space="5"          
      data-space-mb="5"      
      data-loop="true"         
      data-auto-play="true"   
      data-pagination="1"      
      data-pagination-md="1"   
      data-pagination-lg="1"  
    >
          <div class="swiper-wrapper">
              
         
             <div class="swiper-slide">
              <div class="wrap-slider slide-1">
                <div class="img-style">
                  <img
                    class="lazyload"
                    data-src="{{asset('frontend/assets/images/banner/banner23.avif')}}"
                    src="{{asset('frontend/assets/images/banner/banner23.avif')}}"
                    alt="banner-cls" 
                  />
                </div>
                <div class="box-content">
                  <div class="box-title" >
                   
                                       
                                        
                  </div>
             
                </div>
              </div>
            </div>
             <div class="swiper-slide">
              <div class="wrap-slider slide-1">
                <div class="img-style">
                  <img
                    class="lazyload"
                    data-src="{{asset('frontend/assets/images/banner/things-you-should-know-before-renting-furniture.webp')}}"
                    src="{{asset('frontend/assets/images/banner/things-you-should-know-before-renting-furniture.webp')}}"
                    alt="banner-cls" 
                  />
                </div>
                <div class="box-content">
                  <div class="box-title" style="padding-top:100px;padding-bottom:100px;">
                   
                                       
                                        
                  </div>
             
                </div>
              </div>
            </div>
             <div class="swiper-slide">
              <div class="wrap-slider slide-1">
                <div class="img-style">
                  <img
                    class="lazyload"
                    data-src="{{asset('frontend/assets/images/banner/things-you-should-know-before-renting-furniture.webp')}}"
                    src="{{asset('frontend/assets/images/banner/things-you-should-know-before-renting-furniture.webp')}}"
                    alt="banner-cls" 
                  />
                </div>
                <div class="box-content">
                  <div class="box-title" >
                   
                                       
                                        
                  </div>
             
                </div>
              </div>
            </div>
                  
          </div>
          <div class="wrap-pagination">
            <div class="container">
              <div
                class="sw-dots sw-pagination-slider type-dot-line justify-content-center"
              ></div>
            </div>
          </div>
          <div
            class="sw-button swiper-button-next navigation-next-slider"
          ></div>
          <div
            class="sw-button swiper-button-prev navigation-prev-slider"
          ></div>
        </div>
      </div>
      <!-- /.silideshow -->


           <section id="wsus__hot_deals" class="wsus__hot_deals_2">
    <div class="container">

        <div class="wsus__hot_large_item">
            <div class="row">
                <div class="col-xl-12 col-sm-6">
                    <div class="wsus__section_header justify-content-start">
                        <div class="monthly_top_filter2 mb-1">
                            <button class="active auto_click" data-filter=".new_arrival">New Arrival</button>
                 
                        </div>
                    </div>
                </div>
            </div>
                    <div class="row flash_sell_slider" style="">
                        

            @if(isset($typeBaseProducts['new_arrival']) && count($typeBaseProducts['new_arrival']) > 0)
                @foreach ($typeBaseProducts['new_arrival'] as $product)
                    <x-product-card :product="$product" :key="'new_arrival'" />
                @endforeach
            @endif

        </div>
   
        </div>
    </div>

</section>
                        <div class="tab-content" id="v-pills-tabContent" style="margin-top:30px;">
                            <!-- Grid View -->
                             <div class="tab-pane fade {{ session()->has('product_list_style') && session()->get('product_list_style') == 'grid' ? 'show active' : '' }} {{ !session()->has('product_list_style') ? 'show active' : '' }}" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                <div class="product-grid" id="productsContainer" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 24px; margin-bottom: 0rem;">
                    @foreach ($products as $product)
                        <div class="product-card" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid rgba(226, 232, 240, 0.8);">
                            <div class="product-image-container" style="position: relative; height: 440px; background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%); display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                <a class="wsus__pro_link" href="{{ route('product-detail', $product->slug) }}">
                                    <img src="{{ asset($product->thumb_image) }}" alt="{{ $product->name }} thumbnail" class="product-image" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;" loading="lazy">
                                </a>
                                <!-- <div class="product-badge" style="position: absolute; top: 16px; left: 16px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">{{ productType($product->product_type) }}</div> -->
                                @if (checkDiscount($product))
                                    <div class="discount-badge" style="position: absolute; top: 16px; right: 16px; background: linear-gradient(135deg, #ff6b6b, #ee5a52); color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; animation: pulse 2s infinite;">-{{ calculateDiscountPercent($product->rent_price_1_month, $product->offer_price) }}%</div>
                                @endif
                                <!-- <button class="wishlist-btn add_to_wishlist" data-id="{{ $product->id }}" style="position: absolute; bottom: 16px; right: 16px; width: 40px; height: 40px; background: white; border: none; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 10px rgba(0,0,0,0.15); color: #718096; transition: all 0.3s ease;">
                                    <i class="far fa-heart"></i>
                                </button> -->
                                   <!-- Product Type Indicator -->
                    <div class="product-type-indicator" style="position: absolute; bottom: 16px; left: 16px; padding: 4px 8px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; {{ $product->is_rentable ? 'background: rgba(52, 152, 219, 0.9); color: white;' : 'background: rgba(39, 174, 96, 0.9); color: white;' }}">
                        {{ $product->is_rentable ? 'RENT' : 'BUY' }}
                    </div>
                            </div>
                            <div class="" style="padding-left:20px;padding-right:10px;">
                                <div class="product-category" style="color: #667eea; font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin Ascendancy ">{{ $product->category->name }}</div>
                                <a href="{{ route('product-detail', $product->slug) }}"> <h3 class="product-title" style="font-family: 'Poppins', sans-serif; font-size: 1.1rem; font-weight: 600; color: #1F2937; margin-bottom: 0.5rem; line-height: 1.3;"> {{ $product->name }}</h3></a>
                                
                                
                                <p class="product-description" style="color: #718096; font-size: 0.9rem;  display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $product->short_description }}</p>
                                
        


                      
                            </div>
                              <!-- Card Content -->
                <div class="card-content" >
           
                    
         
                    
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
                        <!-- <div class="delivery-info" style="margin-top: 8px; display: flex; align-items: center; gap: 6px; font-size: 0.8rem; color: #059669;">
                            <i class="fas fa-truck" style="font-size: 0.75rem;"></i>
                            <span>{{ $product->delivery_time ?? 'Free Delivery' }}</span>
                        </div> -->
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
                <div class="card-actions" style="padding: 0 24px 24px 24px; display: flex; gap: 12px;">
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
                    
                    <!-- <button class="btn-secondary show_product_modal" 
                            data-bs-toggle="modal" 
                            data-bs-target="#exampleModal" 
                            data-id="{{ $product->id }}"
                            style="background: white; color: #667eea; border: 2px solid #667eea; padding: 12px; border-radius: 12px; font-weight: 600; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease; cursor: pointer; min-width: 48px;">
                        <i class="far fa-eye"></i>
                    </button> -->
                </div>
                        </div>
                    @endforeach
                </div>
            </div>
                            <!-- List View -->
                            <div class="tab-pane fade {{ session()->has('product_list_style') && session()->get('product_list_style') == 'list' ? 'show active' : '' }}" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                                <div class="furlenco-product-grid" style="grid-template-columns: 1fr; gap: var(--spacing-lg);">
                                    @foreach ($products as $product)
                                        <article class="furlenco-product-card list-view" data-product-id="{{ $product->id }}" tabindex="0">
                                            <!-- Product Image -->
                                            <div class="furlenco-product-image">
                                                <a href="{{ route('product-detail', $product->slug) }}" class="d-block h-100">
                                                    <img src="{{ asset($product->thumb_image) }}" 
                                                         alt="{{ $product->name }}" 
                                                         loading="lazy"
                                                         onerror="this.src='{{ asset('frontend/assets/images/default-product.jpg') }}'" />
                                                </a>
                                                
                                                <!-- Product Badge -->
                                                <span class="furlenco-product-badge {{ strtolower(str_replace([' ', '_'], '-', productType($product->product_type))) }}">
                                                    {{ productType($product->product_type) }}
                                                </span>
                                                
                                                <!-- Wishlist Button -->
                                                <button class="furlenco-wishlist-btn add_to_wishlist" 
                                                        data-id="{{ $product->id }}" 
                                                        aria-label="Add to wishlist"
                                                        title="Add to wishlist">
                                                    <i class="far fa-heart" aria-hidden="true"></i>
                                                </button>
                                                
                                                @if (checkDiscount($product))
                                                    <!-- Discount Badge -->
                                                    <div class="furlenco-discount-badge" style="position: absolute; top: 16px; right: 60px;">
                                                        -{{ calculateDiscountPercent($product->price, $product->offer_price) }}% OFF
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <!-- Product Info -->
                                            <div class="furlenco-product-info">
                                                <div class="furlenco-product-category furlenco-body">
                                                    {{ $product->category->name ?? 'Furniture' }}
                                                </div>
                                                
                                                <h3 class="furlenco-product-title furlenco-heading">
                                                    <a href="{{ route('product-detail', $product->slug) }}" class="text-decoration-none" style="color: inherit;">
                                                        {{ $product->name }}
                                                    </a>
                                                </h3>
                                                
                                                <div class="furlenco-product-rating">
                                                    <div class="stars">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            <i class="fas fa-star star {{ $i <= ($product->reviews_avg_rating ?? 0) ? '' : 'empty' }}"></i>
                                                        @endfor
                                                    </div>
                                                    <span class="review-count furlenco-body">
                                                        ({{ $product->reviews_count ?? 0 }} {{ ($product->reviews_count ?? 0) === 1 ? 'review' : 'reviews' }})
                                                    </span>
                                                </div>
                                                
                                                <p class="furlenco-body" style="color: var(--text-secondary); margin: var(--spacing-sm) 0;">
                                                    {{ $product->short_description ?? 'Premium furniture designed for modern living spaces.' }}
                                                </p>
                                                
                                                <!-- Hidden form for cart functionality -->
                                                <form class="shopping-cart-form d-none">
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
                                                </form>
                                            </div>
                                            
                                            <!-- Modern Price Section -->
                                            <div class="furlenco-price-section">
                                                <div class="furlenco-product-type">
                                                    Buy
                                                </div>
                                                
                                                <div class="furlenco-price-container">
                                                    <div class="price-info">
                                                        @if (checkDiscount($product))
                                                            <span class="furlenco-price-main">{{ $settings->currency_icon }}{{ number_format($product->offer_price, 0) }}</span>
                                                            <span class="furlenco-price-original">{{ $settings->currency_icon }}{{ number_format($product->price, 0) }}</span>
                                                        @else
                                                            <span class="furlenco-price-main">{{ $settings->currency_icon }}{{ number_format($product->price, 0) }}</span>
                                                        @endif
                                                    </div>
                                                    
                                                    @if (checkDiscount($product))
                                                        <div class="furlenco-discount-badge">
                                                            SAVE {{ calculateDiscountPercent($product->price, $product->offer_price) }}%
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @if ($products->isEmpty())
                            <div class="col-12">
                                <div class="furlenco-empty-state">
                                    <div class="furlenco-empty-icon">
                                        <i class="fas fa-couch" aria-hidden="true"></i>
                                    </div>
                                    <h2 class="furlenco-empty-title furlenco-heading">No Products Found</h2>
                                    <p class="furlenco-empty-subtitle furlenco-body">We couldn't find any products matching your criteria. Try adjusting your filters or browse our full collection.</p>
                                    <a href="{{ route('products.buy') }}" class="btn btn-primary mt-3" style="background: var(--primary-orange); border: none; padding: 12px 24px; border-radius: var(--border-radius-md); font-weight: 600;">Browse All Products</a>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="col-xl-12 text-center">
                        <div class="mt-5" style="display:flex; justify-content:center">
                            @if ($products->hasPages())
                                {{ $products->withQueryString()->links() }}
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
        BUY PRODUCTS PAGE END
    ==============================-->
@endsection

@push('scripts')
    <script>
        $(document).ready(function(){
            // CSRF Token Setup
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // List view toggle
            $('.list-view').on('click', function(){
                let style = $(this).data('id');
                $.ajax({
                    method: 'GET',
                    url: "{{ route('change-product-list-view') }}",
                    data: { style: style },
                    success: function(data){
                        // Handle success if needed
                    }
                });
            });

            // Increment button
            $('.increment').on('click', function() {
                let input = $(this).siblings('.number_area');
                let value = parseInt(input.val());
                let max = parseInt(input.attr('max'));
                if (value < max) {
                    input.val(value + 1);
                }
            });

            // Decrement button
            $('.decrement').on('click', function() {
                let input = $(this).siblings('.number_area');
                let value = parseInt(input.val());
                let min = parseInt(input.attr('min'));
                if (value > min) {
                    input.val(value - 1);
                }
            });

            // Ensure input stays within bounds
            $('.number_area').on('input', function() {
                let value = parseInt($(this).val());
                let min = parseInt($(this).attr('min'));
                let max = parseInt($(this).attr('max'));
                if (value < min || isNaN(value)) {
                    $(this).val(min);
                } else if (value > max) {
                    $(this).val(max);
                }
            });

            // Add to cart
            $('.shopping-cart-form').on('submit', function(e) {
                e.preventDefault();
                let formData = $(this).serialize();
                $.ajax({
                    method: 'POST',
                    url: '{{ route("cart.add-to-cart") }}',
                    data: formData,
                    beforeSend: function() {
                        $(this).find('.add_cart, .add_cart_two').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...');
                    },
                    success: function(response) {
                        $(this).find('.add_cart, .add_cart_two').prop('disabled', false).html('Add to Cart');
                        $(this).find('.number_area').val(1); // Reset quantity
                        toastr.success(response.message);
                        $.ajax({
                            method: 'GET',
                            url: '{{ route("cart.get-count") }}',
                            success: function(data) {
                                $('.cart_count').text(data);
                            }
                        });
                    }.bind(this),
                    error: function(xhr) {
                        $(this).find('.add_cart, .add_cart_two').prop('disabled', false).html('Add to Cart');
                        toastr.error(xhr.responseJSON.message);
                    }.bind(this)
                });
            });

            // Add to wishlist
            $('.add_to_wishlist').on('click', function(e) {
                e.preventDefault();
                let productId = $(this).data('id');
                $.ajax({
                    method: 'POST',
                    url: '',
                    data: { product_id: productId, _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        toastr.success(response.message);
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON.message);
                    }
                });
            });
        });

        @php
            if (request()->has('range') && request()->range != '') {
                $price = explode(';', request()->range);
                $from = $price[0];
                $to = $price[1];
            } else {
                $from = 0;
                $to = 8000;
            }
        @endphp
        jQuery(function () {
            jQuery("#slider_range").flatslider({
                min: 0, max: 10000,
                step: 100,
                values: [{{ $from }}, {{ $to }}],
                range: true,
                einheit: '{{ $settings->currency_icon }}'
            });
        });
    </script>



<script>
// Enhanced Filter Functionality
class FilterManager {
    constructor() {
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.initializeActiveFilters();
        this.setupBrandSearch();
        this.addLoadingStates();
    }

    setupEventListeners() {
        // Filter section toggles with smooth animations
        document.addEventListener('click', (e) => {
            if (e.target.matches('.section-header, .section-header *')) {
                const header = e.target.closest('.section-header');
                if (header) {
                    this.toggleSection(header);
                }
            }
        });

        // Brand checkboxes
        document.querySelectorAll('.brand-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                this.updateBrandFilter(e.target);
            });
        });

        // Type checkboxes
        document.querySelectorAll('.brand-checkbox[id^="new-arrivals"], .brand-checkbox[id^="featured"], .brand-checkbox[id^="top-product"], .brand-checkbox[id^="best-product"]').forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                this.updateTypeFilter(e.target);
            });
        });
    }

    toggleAllFilters() {
        const sections = document.getElementById('filterSections');
        const icon = document.getElementById('mainToggleIcon');
        
        if (sections.style.display === 'none') {
            sections.style.display = 'block';
            icon.className = 'fas fa-chevron-up';
            sections.style.animation = 'slideDown 0.3s ease';
        } else {
            sections.style.display = 'none';
            icon.className = 'fas fa-chevron-down';
        }
    }

    toggleSection(header) {
        const sectionId = header.onclick?.toString().match(/toggleSection\('([^']+)'\)/)?.[1];
        if (!sectionId) return;
        
        const content = document.getElementById(sectionId + '-content');
        
        if (content.classList.contains('show')) {
            content.classList.remove('show');
            header.classList.remove('expanded');
            content.style.maxHeight = '0';
            content.style.opacity = '0';
        } else {
            content.classList.add('show');
            header.classList.add('expanded');
            content.style.maxHeight = content.scrollHeight + 'px';
            content.style.opacity = '1';
        }
    }

    toggleShowMore(section) {
        const items = document.querySelectorAll(`#${section}List .d-none`);
        const toggleText = document.getElementById(`${section}-toggle-text`);
        const isShowing = items[0]?.classList.contains('d-none');
        
        items.forEach((item, index) => {
            setTimeout(() => {
                if (isShowing) {
                    item.classList.remove('d-none');
                    item.style.animation = 'slideDown 0.3s ease';
                } else {
                    item.classList.add('d-none');
                }
            }, index * 50); // Staggered animation
        });
        
        if (toggleText) {
            toggleText.textContent = isShowing ? '- Show less' : '+ Show more';
        }
    }

    updateBrandFilter(checkbox) {
        this.showLoadingState(checkbox.closest('.brand-item'));
        
        // Uncheck other brand checkboxes (single selection)
        document.querySelectorAll('.brand-checkbox').forEach(cb => {
            if (cb !== checkbox && cb.getAttribute('id')?.startsWith('brand-')) {
                cb.checked = false;
            }
        });

        const url = new URL(window.location);
        if (checkbox.checked) {
            url.searchParams.set('brand', checkbox.value);
        } else {
            url.searchParams.delete('brand');
        }
        
        this.smoothRedirect(url.toString());
    }

    updateTypeFilter(checkbox) {
        this.showLoadingState(checkbox.closest('.brand-item'));
        
        // Uncheck other type checkboxes (single selection)
        document.querySelectorAll('.brand-checkbox[id^="new-arrivals"], .brand-checkbox[id^="featured"], .brand-checkbox[id^="top-product"], .brand-checkbox[id^="best-product"]').forEach(cb => {
            if (cb !== checkbox) {
                cb.checked = false;
            }
        });

        const url = new URL(window.location);
        if (checkbox.checked) {
            url.searchParams.set('type', checkbox.value);
        } else {
            url.searchParams.delete('type');
        }
        
        this.smoothRedirect(url.toString());
    }

    setupBrandSearch() {
        const brandSearch = document.getElementById('brandSearch');
        if (brandSearch) {
            let searchTimeout;
            brandSearch.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    this.filterBrands(e.target.value);
                }, 300); // Debounce search
            });
        }
    }

    filterBrands(searchTerm = '') {
        searchTerm = searchTerm.toLowerCase();
        const brandItems = document.querySelectorAll('.brand-item');
        let visibleCount = 0;
        
        brandItems.forEach((item, index) => {
            const brandName = item.getAttribute('data-brand');
            const shouldShow = !searchTerm || (brandName && brandName.includes(searchTerm));
            
            setTimeout(() => {
                if (shouldShow) {
                    item.style.display = 'flex';
                    item.style.animation = 'slideDown 0.2s ease';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            }, index * 20); // Staggered reveal
        });

        // Show/hide "no results" message
        this.toggleNoResultsMessage('brandList', visibleCount === 0 && searchTerm);
    }

    toggleNoResultsMessage(containerId, show) {
        const container = document.getElementById(containerId);
        let noResultsMsg = container?.querySelector('.no-results-message');
        
        if (show && !noResultsMsg) {
            noResultsMsg = document.createElement('div');
            noResultsMsg.className = 'no-results-message';
            noResultsMsg.innerHTML = '<p style="text-align: center; color: #6c757d; padding: 20px; font-style: italic;">No brands found</p>';
            container.appendChild(noResultsMsg);
        } else if (!show && noResultsMsg) {
            noResultsMsg.remove();
        }
    }

    clearAllFilters() {
        // Add confirmation dialog
        if (this.hasActiveFilters() && !confirm('Are you sure you want to clear all filters?')) {
            return;
        }
        
        this.showGlobalLoading();
        this.smoothRedirect('{{ route("products.buy") }}');
    }

    hasActiveFilters() {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.has('category') || urlParams.has('brand') || urlParams.has('type') || urlParams.has('range');
    }

    showLoadingState(element) {
        if (element) {
            element.style.opacity = '0.6';
            element.style.pointerEvents = 'none';
        }
    }

    showGlobalLoading() {
        const filterContainer = document.querySelector('.amazon-filter-container');
        if (filterContainer) {
            filterContainer.classList.add('filter-loading');
        }
    }

    smoothRedirect(url) {
        // Add page transition effect
        document.body.style.transition = 'opacity 0.3s ease';
        document.body.style.opacity = '0.8';
        
        setTimeout(() => {
            window.location.href = url;
        }, 150);
    }

    initializeActiveFilters() {
        const activeFilters = document.getElementById('activeFilters');
        const filterTags = document.getElementById('filterTags');
        const urlParams = new URLSearchParams(window.location.search);
        
        if (urlParams.get('category')) {
            this.addFilterTag('Department', this.formatCategoryName(urlParams.get('category')), 'category');
        }
        
        if (urlParams.get('brand')) {
            this.addFilterTag('Brand', this.formatBrandName(urlParams.get('brand')), 'brand');
        }
        
        if (urlParams.get('type')) {
            this.addFilterTag('Type', this.formatTypeName(urlParams.get('type')), 'type');
        }
        
        if (urlParams.get('range')) {
            const range = urlParams.get('range').split(';');
            this.addFilterTag('Price', `{{ $settings->currency_icon }}${range[0]} - {{ $settings->currency_icon }}${range[1]}`, 'price');
        }
        
        // Animate filter tags appearance
        if (filterTags?.children.length > 0) {
            activeFilters.style.display = 'block';
            Array.from(filterTags.children).forEach((tag, index) => {
                tag.style.animation = `slideDown 0.3s ease ${index * 0.1}s both`;
            });
        }
    }

    formatCategoryName(slug) {
        return slug.split('-').map(word => 
            word.charAt(0).toUpperCase() + word.slice(1)
        ).join(' ');
    }

    formatBrandName(slug) {
        return slug.split('-').map(word => 
            word.charAt(0).toUpperCase() + word.slice(1)
        ).join(' ');
    }

    formatTypeName(type) {
        const typeMap = {
            'new_arrival': 'New Arrivals',
            'featured_product': 'Featured',
            'top_product': 'Top Products',
            'best_product': 'Best Products'
        };
        return typeMap[type] || type;
    }

    addFilterTag(category, value, type) {
        const filterTags = document.getElementById('filterTags');
        const activeFilters = document.getElementById('activeFilters');
        
        if (document.getElementById(`tag-${type}`)) return;
        
        const tag = document.createElement('div');
        tag.className = 'filter-tag';
        tag.id = `tag-${type}`;
        tag.innerHTML = `
            <span>${category}: ${value}</span>
            <button class="filter-tag-remove" onclick="filterManager.removeFilterTag('${type}')" title="Remove ${category} filter">×</button>
        `;
        
        filterTags.appendChild(tag);
        activeFilters.style.display = 'block';
        
        // Animate tag appearance
        tag.style.animation = 'slideDown 0.3s ease';
    }

    removeFilterTag(type) {
        const tag = document.getElementById(`tag-${type}`);
        if (!tag) return;
        
        // Animate tag removal
        tag.style.animation = 'slideUp 0.3s ease';
        
        setTimeout(() => {
            tag.remove();
            
            const filterTags = document.getElementById('filterTags');
            if (filterTags.children.length === 0) {
                document.getElementById('activeFilters').style.display = 'none';
            }
            
            const url = new URL(window.location);
            switch (type) {
                case 'category':
                    url.searchParams.delete('category');
                    break;
                case 'brand':
                    url.searchParams.delete('brand');
                    break;
                case 'type':
                    url.searchParams.delete('type');
                    break;
                case 'price':
                    url.searchParams.delete('min_price');
                    url.searchParams.delete('max_price');
                    url.searchParams.delete('range');
                    break;
            }
            
            this.smoothRedirect(url.toString());
        }, 300);
    }
}

// Initialize filter manager
let filterManager;
document.addEventListener('DOMContentLoaded', function() {
    filterManager = new FilterManager();
});

// Global functions for backward compatibility
function toggleAllFilters() {
    filterManager?.toggleAllFilters();
}

function toggleSection(sectionId) {
    // This will be handled by the event listener in FilterManager
}

function toggleShowMore(section) {
    filterManager?.toggleShowMore(section);
}

function updateBrandFilter(checkbox) {
    filterManager?.updateBrandFilter(checkbox);
}

function updateTypeFilter(checkbox) {
    filterManager?.updateTypeFilter(checkbox);
}

function filterBrands() {
    const searchTerm = document.getElementById('brandSearch')?.value || '';
    filterManager?.filterBrands(searchTerm);
}

function clearAllFilters() {
    filterManager?.clearAllFilters();
}

// Add CSS for animations
const animationStyles = `
@keyframes slideUp {
    from {
        opacity: 1;
        transform: translateY(0);
    }
    to {
        opacity: 0;
        transform: translateY(-10px);
    }
}

.filter-content {
    transition: max-height 0.3s ease, opacity 0.3s ease;
    overflow: hidden;
}

.brand-item, .category-item {
    transition: all 0.3s ease;
}

.filter-loading::after {
    content: 'Applying filters...';
    display: flex;
    align-items: center;
    justify-content: center;
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.9);
    color: #007185;
    font-weight: 600;
    z-index: 10;
}
`;

const styleSheet = document.createElement('style');
styleSheet.textContent = animationStyles;
document.head.appendChild(styleSheet);
</script>
@endpush