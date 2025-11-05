
@extends('frontend.layouts.master')

@section('title')
    {{$settings->site_name}} || Rent Products
@endsection

@section('content')
    <!--============================
        RENT PRODUCTS PAGE START
    ==============================-->


    <section id="wsus__product_page" class="">
        <div class="container">
            <div class="row">  
      
                                     
                <div class="container-fluid">
<style>
/* Custom Rental Design System */
:root {
    --rental-primary: #FF6B35;
    --rental-secondary: #FF6B35;
    --rental-accent: #b4e1e6;
    --rental-success: #b4e1e6;
    --rental-warning: #b4e1e6;
    --rental-danger: #292222;
    --rental-dark: #292222;
    --rental-light: #fff;
    --rental-beige: #fff;
    --text-primary: #292222;
    --text-secondary: #292222;
    --surface-white: #fff;
    --border-light: #b4e1e6;
    --shadow-light: rgba(41, 34, 34, 0.08);
    --shadow-medium: rgba(41, 34, 34, 0.15);
    --border-radius-sm: 8px;
    --border-radius-md: 12px;
    --border-radius-lg: 16px;
    --transition-smooth: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    --spacing-xs: 4px;
    --spacing-sm: 8px;
    --spacing-md: 16px;
    --spacing-lg: 24px;
    --spacing-xl: 32px;
    --spacing-2xl: 48px;
}

/* Modern Typography for Rental */
.furlenco-rental-heading {
    /* font-family: 'Inter', 'Segoe UI', sans-serif; */
    font-weight: 700;
    letter-spacing: -0.02em;
    line-height: 1.2;
}

.furlenco-rental-body {
    /* font-family: 'Inter', 'Segoe UI', sans-serif; */
    font-weight: 400;
    line-height: 1.5;
}


/* Modern Rental Background with Gradient */
.furlenco-rental-page-bg {
    background: #fff;
    min-height: 100vh;
    position: relative;
}

.furlenco-rental-page-bg::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 300px;
    background: rgba(180, 225, 230, 0.08);
    pointer-events: none;
}

/* Modern Rental Header */
.furlenco-rental-header {
    background: var(--surface-white);
    backdrop-filter: blur(20px);
    box-shadow: 0 4px 20px var(--shadow-light);
    position: sticky;
    top: 0;
    z-index: 100;
    border-bottom: 1px solid var(--border-light);
}

.furlenco-rental-breadcrumb {
    background: var(--surface-white);
    padding: var(--spacing-md) 0;
    border-bottom: 1px solid var(--border-light);
}

.furlenco-rental-breadcrumb .breadcrumb-item a {
    color: var(--text-secondary);
    text-decoration: none;
    font-weight: 500;
    transition: var(--transition-smooth);
}

.furlenco-rental-breadcrumb .breadcrumb-item a:hover {
    color: var(--rental-primary);
}

.furlenco-rental-breadcrumb .breadcrumb-item.active {
    color: var(--text-primary);
    font-weight: 600;
}

/* Modern Rental Product Grid */
.furlenco-rental-products-section {
    padding: var(--spacing-2xl) 0;
    position: relative;
}

.furlenco-rental-product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: var(--spacing-xl);
    margin-top: var(--spacing-xl);
}

/* Modern Rental Product Card with Enhanced Effects */
.furlenco-rental-product-card {
    background: #fff;
    border-radius: var(--border-radius-lg);
    overflow: hidden;
    box-shadow: 
        0 4px 20px rgba(180, 225, 230, 0.15),
        0 2px 8px rgba(41, 34, 34, 0.04),
        inset 0 1px 0 rgba(255, 255, 255, 0.6);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    border: 1px solid var(--border-light);
    cursor: pointer;
    animation: cardFloat 6s ease-in-out infinite;
}

@keyframes cardFloat {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    33% { transform: translateY(-2px) rotate(0.3deg); }
    66% { transform: translateY(-1px) rotate(-0.3deg); }
}

.furlenco-rental-product-card:hover {
    transform: translateY(-12px) scale(1.03) rotate(0deg);
    box-shadow: 
        0 25px 50px rgba(180, 225, 230, 0.25),
        0 10px 30px rgba(180, 225, 230, 0.15),
        0 5px 15px rgba(41, 34, 34, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.8);
    border-color: #ff6b35;
    animation: none;
}

.furlenco-rental-product-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(
        45deg,
        transparent 30%,
        rgba(180, 225, 230, 0.03) 50%,
        transparent 70%
    );
    transform: rotate(45deg);
    transition: all 0.6s ease;
    opacity: 0;
    pointer-events: none;
}

.furlenco-rental-product-card:hover::before {
    opacity: 1;
    transform: rotate(45deg) translate(20px, 20px);
}

.furlenco-rental-product-card::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: var(--border-radius-lg);
    background: linear-gradient(
        135deg, 
        transparent 0%, 
        rgba(180, 225, 230, 0.08) 25%,
        rgba(180, 225, 230, 0.05) 50%,
        rgba(180, 225, 230, 0.03) 75%,
        transparent 100%
    );
    opacity: 0;
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    pointer-events: none;
}

.furlenco-rental-product-card:hover::after {
    opacity: 1;
    background: linear-gradient(
        135deg, 
        rgba(180, 225, 230, 0.03) 0%, 
        rgba(180, 225, 230, 0.08) 25%,
        rgba(180, 225, 230, 0.05) 50%,
        rgba(180, 225, 230, 0.03) 75%,
        transparent 100%
    );
}

/* Modern Rental Product Image with Enhanced Effects */
.furlenco-rental-product-image {
    position: relative;
    overflow: hidden;
    aspect-ratio: 4/3;
    background: #fff;
    box-shadow: inset 0 2px 4px rgba(180, 225, 230, 0.05);
}

.furlenco-rental-product-image::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        90deg,
        transparent 0%,
        rgba(255, 255, 255, 0.4) 50%,
        transparent 100%
    );
    transition: left 0.6s ease;
    z-index: 2;
}

.furlenco-rental-product-card:hover .furlenco-rental-product-image::before {
    left: 100%;
}

.furlenco-rental-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    filter: contrast(1.02) brightness(1.05);
}

/* .furlenco-rental-product-card:hover .furlenco-rental-product-image img {
    transform: scale(1.12) rotate(1deg);
    filter: contrast(1.08) brightness(1.1) saturate(1.1);
} */

.furlenco-rental-product-image::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 30%;
    background: linear-gradient(
        to top,
        rgba(180, 225, 230, 0.1) 0%,
        rgba(180, 225, 230, 0.05) 50%,
        transparent 100%
    );
    opacity: 0;
    transition: opacity 0.4s ease;
    pointer-events: none;
}

/* .furlenco-rental-product-card:hover .furlenco-rental-product-image::after {
    opacity: 1;
} */

/* Modern Rental Product Badges with Enhanced Effects */
.furlenco-rental-product-badge {
    position: absolute;
    top: var(--spacing-md);
    left: var(--spacing-md);
    background: linear-gradient(135deg, var(--rental-primary) 0%, var(--rental-secondary) 100%);
    color: white;
    padding: var(--spacing-xs) var(--spacing-md);
    border-radius: var(--border-radius-md);
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    backdrop-filter: blur(15px);
    box-shadow: 
        0 4px 16px rgba(139, 92, 246, 0.4),
        0 2px 8px rgba(0, 0, 0, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    animation: badgeGlow 3s ease-in-out infinite;
    z-index: 10;
}

@keyframes badgeGlow {
    0%, 100% { 
        box-shadow: 
            0 4px 16px rgba(180, 225, 230, 0.4),
            0 2px 8px rgba(41, 34, 34, 0.1),
            inset 0 1px 0 rgba(255, 255, 255, 0.3);
    }
    50% { 
        box-shadow: 
            0 6px 24px rgba(139, 92, 246, 0.6),
            0 3px 12px rgba(168, 85, 247, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.5);
    }
}

.furlenco-rental-product-badge:hover {
    transform: scale(1.1) translateY(-2px);
    box-shadow: 
        0 8px 24px rgba(180, 225, 230, 0.5),
        0 4px 12px rgba(41, 34, 34, 0.15),
        inset 0 1px 0 rgba(255, 255, 255, 0.4);
}

.furlenco-rental-product-badge.rent {
    background: var(--rental-primary);
    position: relative;
    overflow: hidden;
}

.furlenco-rental-product-badge.rent::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s ease;
}

.furlenco-rental-product-badge.rent:hover::before {
    left: 100%;
}

.furlenco-rental-product-badge.featured {
    background: var(--rental-primary);
    animation: featuredPulse 2s ease-in-out infinite;
}

@keyframes featuredPulse {
    0%, 100% { transform: scale(1) rotate(0deg); }
    25% { transform: scale(1.05) rotate(1deg); }
    75% { transform: scale(1.05) rotate(-1deg); }
}

.furlenco-rental-product-badge.best-seller {
    background: var(--rental-primary);
    animation: bestSellerShine 2.5s ease-in-out infinite;
    position: relative;
    overflow: hidden;
}

@keyframes bestSellerShine {
    0%, 100% { 
        transform: scale(1);
        box-shadow: 
            0 4px 16px rgba(16, 185, 129, 0.4),
            0 2px 8px rgba(0, 0, 0, 0.1);
    }
    50% { 
        transform: scale(1.08);
        box-shadow: 
            0 8px 24px rgba(16, 185, 129, 0.6),
            0 4px 12px rgba(5, 150, 105, 0.3);
    }
}

.furlenco-rental-product-badge.best-seller::after {
    content: '⭐';
    position: absolute;
    right: -5px;
    top: -5px;
    font-size: 12px;
    animation: starTwinkle 1.5s ease-in-out infinite;
}

@keyframes starTwinkle {
    0%, 100% { opacity: 0.7; transform: rotate(0deg) scale(1); }
    50% { opacity: 1; transform: rotate(180deg) scale(1.2); }
}

/* Modern Rental Wishlist Button with Enhanced Effects */
.furlenco-rental-wishlist-btn {
    position: absolute;
    top: var(--spacing-md);
    right: var(--spacing-md);
    width: 44px;
    height: 44px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 2px solid var(--border-light);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 15;
    color: var(--text-secondary);
    font-size: 18px;
    box-shadow: 
        0 4px 16px rgba(41, 34, 34, 0.08),
        0 2px 8px rgba(180, 225, 230, 0.05),
        inset 0 1px 0 rgba(255, 255, 255, 0.6);
    animation: wishlistFloat 4s ease-in-out infinite;
}

@keyframes wishlistFloat {
    0%, 100% { transform: translateY(0px) scale(1); }
    50% { transform: translateY(-2px) scale(1.02); }
}

.furlenco-rental-wishlist-btn::before {
    content: '';
    position: absolute;
    inset: -2px;
    border-radius: 50%;
    background: linear-gradient(135deg, transparent, rgba(180, 225, 230, 0.1), transparent);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.furlenco-rental-wishlist-btn:hover::before {
    opacity: 1;
    animation: wishlistRing 0.6s ease-out;
}

@keyframes wishlistRing {
    0% { transform: scale(0.8); opacity: 0; }
    50% { transform: scale(1.2); opacity: 1; }
    100% { transform: scale(1.5); opacity: 0; }
}

.furlenco-rental-wishlist-btn:hover {
    background: var(--rental-primary);
    color: white;
    transform: scale(1.15) rotate(5deg);
    border-color: var(--rental-primary);
    box-shadow: 
        0 8px 24px rgba(180, 225, 230, 0.4),
        0 4px 16px rgba(180, 225, 230, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
    animation: none;
}

.furlenco-rental-wishlist-btn:active {
    transform: scale(1.05) rotate(2deg);
    transition: transform 0.1s ease;
}

.furlenco-rental-wishlist-btn i {
    transition: all 0.3s ease;
    filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.1));
}

.furlenco-rental-wishlist-btn:hover i {
    transform: scale(1.1);
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
    animation: heartBeat 0.8s ease-in-out;
}

@keyframes heartBeat {
    0%, 100% { transform: scale(1.1); }
    25% { transform: scale(1.3); }
    50% { transform: scale(1.1); }
    75% { transform: scale(1.25); }
}

.furlenco-rental-wishlist-btn.active {
    background: var(--rental-danger);
    color: white;
    border-color: var(--rental-danger);
    animation: wishlistActive 0.5s ease-out;
}

@keyframes wishlistActive {
    0% { transform: scale(1); }
    50% { transform: scale(1.3) rotate(10deg); }
    100% { transform: scale(1.1) rotate(0deg); }
}

/* Modern Rental Product Info */
.furlenco-rental-product-info {
    padding:5px;
}

.furlenco-rental-product-category {
    color: var(--text-secondary);
    font-size: 12px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom:2px;
}

.furlenco-rental-product-title {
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

.furlenco-rental-product-rating {
    display: flex;
    align-items: center;
    gap: var(--spacing-xs);
    margin-bottom: var(--spacing-md);
}

.furlenco-rental-product-rating .stars {
    display: flex;
    gap: 2px;
}

.furlenco-rental-product-rating .star {
    color: #FFD700;
    font-size: 12px;
}

.furlenco-rental-product-rating .star.empty {
    color: var(--border-light);
}

/* Modern Rental Price Section with Enhanced Effects */
.furlenco-rental-price-section {
    background: #fff;
    margin: -var(--spacing-lg);
    margin-top: var(--spacing-md);
    padding: var(--spacing-lg);
    border-top: 1px solid var(--border-light);
    position: relative;
    backdrop-filter: blur(10px);
    box-shadow: 
        inset 0 1px 0 rgba(255, 255, 255, 0.6),
        inset 0 -1px 0 rgba(180, 225, 230, 0.05);
    transition: all 0.3s ease;
}

/* .furlenco-rental-product-card:hover .furlenco-rental-price-section {
    background: rgba(180, 225, 230, 0.05);
    box-shadow: 
        inset 0 1px 0 rgba(255, 255, 255, 0.8),
        inset 0 -1px 0 rgba(180, 225, 230, 0.1),
        0 -4px 8px rgba(180, 225, 230, 0.05);
} */

.furlenco-rental-price-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, 
        transparent 0%,
        rgba(180, 225, 230, 0.3) 25%,
        rgba(180, 225, 230, 0.5) 50%,
        rgba(180, 225, 230, 0.3) 75%,
        transparent 100%
    );
    opacity: 0;
    transition: opacity 0.4s ease;
}

.furlenco-rental-product-card:hover .furlenco-rental-price-section::before {
    opacity: 1;
}

.furlenco-rental-product-type {
    background: linear-gradient(135deg, var(--rental-primary) 0%, var(--rental-secondary) 100%);
    color: white;
    padding: var(--spacing-xs) var(--spacing-md);
    border-radius: 0 var(--border-radius-md) var(--border-radius-md) 0;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    position: absolute;
    top: -1px;
    left: 0;
    z-index: 5;
    box-shadow: 
        0 4px 12px rgba(180, 225, 230, 0.3),
        0 2px 6px rgba(41, 34, 34, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
    transition: all 0.3s ease;
    overflow: hidden;
}

.furlenco-rental-product-type::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.6s ease;
}

.furlenco-rental-product-card:hover .furlenco-rental-product-type::before {
    left: 100%;
}

.furlenco-rental-product-card:hover .furlenco-rental-product-type {
    transform: translateX(2px);
    box-shadow: 
        0 6px 16px rgba(180, 225, 230, 0.4),
        0 3px 8px rgba(180, 225, 230, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.4);
}

.furlenco-rental-price-container {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-sm);
    margin-top: var(--spacing-sm);
}

.furlenco-rental-price-main {
    display: flex;
    align-items: baseline;
    gap: var(--spacing-xs);
}

.furlenco-rental-price-amount {
    font-size: 18px;
    font-weight: 800;
    color: #000;
    
    background-clip: text;
    -webkit-background-clip: text;
   
    transition: all 0.3s ease;
    position: relative;
}

.furlenco-rental-price-amount::after {
    content: attr(data-price);
    position: absolute;
    top: 0;
    left: 0;
   
    background-clip: text;
    -webkit-background-clip: text;
    opacity: 0;
    transition: opacity 0.3s ease;
}

/* .furlenco-rental-product-card:hover .furlenco-rental-price-amount {
    transform: scale(1.05);
    text-shadow: 0 4px 8px rgba(139, 92, 246, 0.3);
} */

/* .furlenco-rental-product-card:hover .furlenco-rental-price-amount::after {
    opacity: 0.3;
    animation: priceShimmer 2s ease-in-out infinite;
} */

@keyframes priceShimmer {
    0%, 100% { opacity: 0.3; transform: translateX(0); }
    50% { opacity: 0.7; transform: translateX(2px); }
}

.furlenco-rental-price-period {
    font-size: 16px;
    color: var(--text-secondary);
    font-weight: 600;
    transition: all 0.3s ease;
    position: relative;
}

/* .furlenco-rental-product-card:hover .furlenco-rental-price-period {
    color: var(--rental-primary);
    transform: translateX(2px);
} */

.furlenco-rental-duration-options {
    display: flex;
    gap: var(--spacing-xs);
    flex-wrap: wrap;
    margin-top: var(--spacing-sm);
}

.furlenco-rental-duration-chip {
    background: rgba(180, 230, 200, 0.1);
    color: var(--rental-primary);
    padding: 6px 12px;
    border-radius: 16px;
    font-size: 12px;
    font-weight: 600;
    border: 1.5px solid rgba(180, 225, 230, 0.2);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    position: relative;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(180, 225, 230, 0.1);
}

.furlenco-rental-duration-chip::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
    transition: left 0.5s ease;
}

.furlenco-rental-duration-chip:hover::before {
    left: 100%;
}

.furlenco-rental-duration-chip:hover {
    background: var(--rental-primary);
    color: white;
    transform: translateY(-2px) scale(1.05);
    border-color: var(--rental-primary);
    box-shadow: 
        0 6px 16px rgba(180, 225, 230, 0.3),
        0 3px 8px rgba(180, 225, 230, 0.2);
}

.furlenco-rental-duration-chip:nth-child(2) {
    animation-delay: 0.1s;
}

.furlenco-rental-duration-chip:nth-child(3) {
    animation-delay: 0.2s;
}

/* .furlenco-rental-product-card:hover .furlenco-rental-duration-chip {
    animation: chipFloat 2s ease-in-out infinite;
} */

@keyframes chipFloat {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-1px); }
}

.furlenco-rental-delivery-info {
    display: flex;
    align-items: center;
    gap: var(--spacing-xs);
    margin-top: var(--spacing-sm);
    color: var(--text-secondary);
    padding: 8px 12px;
    background: rgba(180, 225, 230, 0.1);
    border-radius: var(--border-radius-sm);
    border: 1px solid rgba(180, 225, 230, 0.2);
    transition: var(--transition-smooth);
    animation: deliveryPulse 3s infinite ease-in-out;
    font-size: 12px;
}

.furlenco-rental-delivery-icon {
    color: var(--rental-success);
    animation: truckMove 2s infinite ease-in-out;
    margin-right: 2px;
}

@keyframes deliveryPulse {
    0%, 100% { 
        background: rgba(180, 225, 230, 0.1);
        border-color: rgba(180, 225, 230, 0.2);
    }
    50% { 
        background: rgba(180, 225, 230, 0.15);
        border-color: rgba(180, 225, 230, 0.3);
    }
}

@keyframes truckMove {
    0%, 100% { transform: translateX(0px); }
    50% { transform: translateX(2px); }
}

/* Advanced Interactive States */
.furlenco-rental-product-card:focus {
    outline: 3px solid rgba(180, 225, 230, 0.4);
    outline-offset: 2px;
}

.furlenco-rental-product-card:active {
    transform: translateY(-8px) scale(1.01);
    box-shadow: 
        0 15px 30px rgba(180, 225, 230, 0.3),
        0 5px 15px rgba(180, 225, 230, 0.2);
}

/* Advanced Loading State Animation */
.furlenco-rental-product-card.loading::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(
        90deg,
        transparent 0%,
        rgba(255, 255, 255, 0.4) 20%,
        rgba(255, 255, 255, 0.6) 50%,
        rgba(255, 255, 255, 0.4) 80%,
        transparent 100%
    );
    animation: shimmerLoad 2s infinite linear;
    z-index: 10;
    border-radius: var(--border-radius-lg);
}

@keyframes shimmerLoad {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

/* Enhanced Hover Chain Reaction */
/* .furlenco-rental-product-grid:hover .furlenco-rental-product-card:not(:hover) {
    transform: scale(0.96);
    opacity: 0.7;
    filter: blur(1px);
} */

/* Advanced Parallax and Magnetic Effects */
.furlenco-rental-product-card {
    transform-style: preserve-3d;
    backface-visibility: hidden;
    will-change: transform;
}

/* .furlenco-rental-product-card:hover .furlenco-rental-product-image {
    transform: perspective(1000px) rotateY(5deg) rotateX(-2deg);
} */

/* .furlenco-rental-product-card:hover .furlenco-rental-product-info {
    transform: perspective(1000px) rotateY(-2deg) translateZ(20px);
} */

/* Magnetic Effect for Price Section */
/* .furlenco-rental-price-section:hover {
    transform: translateZ(10px) scale(1.02);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
} */

/* Advanced Glow Effects */
.furlenco-rental-product-card::after {
    transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.furlenco-rental-product-card:hover::after {
    box-shadow: 
        0 0 40px rgba(180, 225, 230, 0.4),
        0 0 80px rgba(180, 225, 230, 0.2),
        0 0 120px rgba(180, 225, 230, 0.1);
}

/* Performance Optimization */
.furlenco-rental-product-card,
.furlenco-rental-product-image,
.furlenco-rental-product-info,
.furlenco-rental-price-section {
    -webkit-transform: translateZ(0);
    -webkit-backface-visibility: hidden;
    -webkit-perspective: 1000;
}

/* Modern View Toggle for Rental */
.furlenco-rental-view-toggle {
    display: flex;
    background: var(--surface-white);
    border-radius: var(--border-radius-md);
    padding: var(--spacing-xs);
    box-shadow: 0 2px 12px var(--shadow-light);
    border: 1px solid var(--border-light);
}

.furlenco-rental-view-btn {
    background: none;
    border: none;
    padding: var(--spacing-sm) var(--spacing-md);
    border-radius: var(--border-radius-sm);
    cursor: pointer;
    transition: var(--transition-smooth);
    color: var(--text-secondary);
    font-size: 16px;
}

.furlenco-rental-view-btn.active {
    background: var(--rental-primary);
    color: white;
    box-shadow: 0 2px 8px rgba(139, 92, 246, 0.2);
}

.furlenco-rental-view-btn:not(.active):hover {
    background: var(--rental-light);
    color: var(--text-primary);
}

/* Modern Empty State for Rental */
.furlenco-rental-empty-state {
    text-align: center;
    padding: var(--spacing-2xl);
    background: var(--surface-white);
    border-radius: var(--border-radius-lg);
    box-shadow: 0 4px 20px var(--shadow-light);
    margin: var(--spacing-2xl) 0;
}

.furlenco-rental-empty-icon {
    font-size: 48px;
    color: var(--text-secondary);
    margin-bottom: var(--spacing-md);
}

.furlenco-rental-empty-title {
    font-size: 24px;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: var(--spacing-sm);
}

.furlenco-rental-empty-subtitle {
    color: var(--text-secondary);
    font-size: 16px;
}

/* Responsive Design for Rental */
@media (max-width: 1200px) {
    .furlenco-rental-product-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: var(--spacing-lg);
    }
}

@media (max-width: 768px) {
    .furlenco-rental-product-grid {
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: var(--spacing-md);
        padding: 0 var(--spacing-md);
    }
}

@media (max-width: 480px) {
    .furlenco-rental-product-grid {
        grid-template-columns: 1fr;
        gap: var(--spacing-md);
    }
}

/* Legacy styles kept for compatibility */
.product-card {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    overflow: hidden;
    cursor: pointer;
    transition: box-shadow 0.3s ease;
}

.product-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.product-image {
    position: relative;
    width: 100%;
    height: 400px;
    overflow: hidden;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.wishlist-btn {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(255, 255, 255, 0.8);
    border: none;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.wishlist-btn:hover {
    background: rgba(255, 255, 255, 1);
    color: #e74c3c;
}

.badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: var(--rental-primary);
    color: white;
    padding: 5px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 700;
}

/* Modern List View Layout for Rental */
.furlenco-rental-product-card.list-view {
    display: flex;
    max-width: none;
    margin: 0;
    align-items: stretch;
}

.furlenco-rental-product-card.list-view .furlenco-rental-product-image {
    flex: 0 0 300px;
    aspect-ratio: 1;
    max-height: 300px;
}

.furlenco-rental-product-card.list-view .furlenco-rental-product-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: var(--spacing-lg);
}

.furlenco-rental-product-card.list-view .furlenco-rental-price-section {
    flex: 0 0 auto;
    margin: 0;
    min-width: 250px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    border-left: 1px solid var(--border-light);
    border-top: none;
    border-radius: 0;
}

@media (max-width: 768px) {
    .furlenco-rental-product-card.list-view {
        flex-direction: column;
    }
    
    .furlenco-rental-product-card.list-view .furlenco-rental-product-image {
        flex: none;
        aspect-ratio: 4/3;
    }
    
    .furlenco-rental-product-card.list-view .furlenco-rental-price-section {
        border-left: none;
        border-top: 1px solid var(--border-light);
        min-width: auto;
    }
}


{{-- Enhanced Amazon/Flipkart Style Filter Design for Rental Products --}}

/* Enhanced Modern Filter Styles */
.amazon-filter-container {
    background: #ffffff;
    border: 1px solid var(--border-light);
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(41,34,34,0.06);
    margin-bottom: 24px;
    overflow: hidden;
    transition: box-shadow 0.3s ease;
}

.amazon-filter-container:hover {
    box-shadow: 0 4px 16px rgba(41,34,34,0.1);
}

.filter-header {
    background: #fff;
    border-bottom: 1px solid var(--border-light);
    padding: 18px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
}

.filter-header::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    height: 100%;
    width: 4px;
    background: var(--rental-primary);
}

.filter-title {
    font-size: 18px;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
    letter-spacing: 0.5px;
}

.filter-title i {
    color: var(--rental-primary);
    font-size: 16px;
}

.filter-toggle {
    background: rgba(180, 225, 230, 0.1);
    border: 1px solid rgba(180, 225, 230, 0.2);
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    color: var(--rental-primary);
}

.filter-toggle:hover {
    background: var(--rental-primary);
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
    background: var(--rental-primary);
    transition: height 0.3s ease;
}

.section-header:hover::before,
.section-header.expanded::before {
    height: 60%;
}

.section-header:hover {
    background-color: #f7f8f9;
    color: var(--rental-primary);
}

.section-title {
    font-size: 15px !important;
    font-weight: 600;
    color: var(--text-primary);
    margin: 0;
    transition: color 0.3s ease;
}

.section-header:hover .section-title {
    color: var(--rental-primary);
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
    background: var(--rental-primary);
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
    background: var(--rental-primary);
    transition: height 0.3s ease;
    border-radius: 0 2px 2px 0;
}

.category-link:hover {
    background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c8 100%);
    color: var(--rental-primary);
    text-decoration: none;
    border-color: #e8f5e8;
    transform: translateX(4px);
}

.category-link:hover::before {
    height: 70%;
}

.category-link.active {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    color: var(--rental-primary);
    font-weight: 600;
    border-color: #c3e6cb;
    box-shadow: 0 2px 8px rgba(21, 87, 36, 0.2);
}

.category-link.active::before {
    height: 80%;
    background: var(--rental-primary);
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
    background: var(--rental-primary);
    color: white;
}

.category-link.active .category-count {
    background: var(--rental-primary);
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
    border-color: var(--rental-primary);
    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
    transform: scale(1.02);
}

.price-separator {
    color: #6c757d;
    font-size: 14px;
    font-weight: 500;
    padding: 0 4px;
}

.price-apply-btn {
    background: var(--rental-primary);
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
    box-shadow: 0 2px 8px rgba(180, 225, 230, 0.3);
}

.price-apply-btn:hover {
    background: var(--rental-dark);
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(180, 225, 230, 0.4);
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
    border-color: var(--rental-primary);
    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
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
    accent-color: var(--rental-primary);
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
    color: var(--rental-primary);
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
    background: var(--rental-primary);
    color: white;
}

.show-more-btn {
    background: none;
    border: 2px dashed #6a6ae2;
    color: var(--rental-primary);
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
    background: var(--rental-primary);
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
    background: var(--rental-danger);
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
    box-shadow: 0 2px 8px rgba(41, 34, 34, 0.3);
}

.clear-filters-btn:hover {
    background: var(--rental-dark);
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(41, 34, 34, 0.4);
}

.clear-filters-btn:active {
    transform: translateY(0);
}

.active-filters {
    background: white;
    border: 1px solid #6a6ae2;
    border-radius: 12px;
    padding: 18px 24px;
    margin-bottom: 20px;
    display: none;
    box-shadow: 0 2px 8px rgba(40, 167, 69, 0.1);
}

.active-filters-title {
    font-size: 16px;
    font-weight: 700;
    color: var(--rental-primary);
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
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    border: 1px solid #6a6ae2;
    color: var(--rental-primary);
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
    background: linear-gradient(135deg, #c3e6cb 0%, #b1dfbb 100%);
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(40, 167, 69, 0.2);
}

.filter-tag-remove {
    background: rgba(21, 87, 36, 0.1);
    border: none;
    color: var(--rental-primary);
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

/* Rental-specific styles */
.duration-filter {
    background: #e8f5e8;
    border-radius: 10px;
    padding: 16px;
    margin-bottom: 16px;
    border: 1px solid #c3e6cb;
}

.duration-options {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-top: 12px;
}

.duration-option {
    display: flex;
    align-items: center;
    padding: 8px 12px;
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 13px;
}

.duration-option:hover {
    border-color: var(--rental-primary);
    background: #f8f9fa;
}

.duration-option.active {
    border-color: var(--rental-primary);
    background: var(--rental-primary);
    color: white;
}

.duration-radio {
    margin-right: 8px;
    accent-color: var(--rental-primary);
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
    
    .duration-options {
        grid-template-columns: 1fr;
    }
    
    .price-inputs {
        flex-direction: column;
        gap: 8px;
    }
    
    .price-separator {
        display: none;
    }
}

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
}

.brand-list::-webkit-scrollbar {
    width: 8px;
}

.brand-list::-webkit-scrollbar-track {
    background: #f1f3f4;
    border-radius: 4px;
}

.brand-list::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #6a6ae2 0%, #20c997 100%);
    border-radius: 4px;
    transition: background 0.3s ease;
}

.brand-list::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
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
    border-top: 2px solid #6a6ae2;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-right: 10px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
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
        border: 1px solid #6a6ae2;
        color: var(--rental-primary);
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
    }
    
    .quick-filter-btn.active {
        background: var(--rental-primary);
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
            /* margin: 50px auto; */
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
                </div>

                <!-- <div class="col-xl-3 col-lg-4"> -->
           <!-- {{-- Mobile Quick Filters --}}
<div class="mobile-quick-filters d-md-none">
    <button class="quick-filter-btn {{ !request('category') ? 'active' : '' }}" onclick="window.location.href='{{ route('products.rent') }}'">
        All
    </button>
    @foreach($categories->take(4) as $category)
        <button class="quick-filter-btn {{ request('category') == $category->slug ? 'active' : '' }}" 
                onclick="window.location.href='{{ route('products.rent', ['category' => $category->slug]) }}'">
            {{ $category->name }}
        </button>
    @endforeach
    <button class="quick-filter-btn" onclick="document.getElementById('filterSections').style.display = document.getElementById('filterSections').style.display === 'none' ? 'block' : 'none'">
        <i class="fas fa-filter"></i> More
    </button>
</div>

           {{-- Active Filters Section --}}
<div class="active-filters" id="activeFilters">
    <div class="active-filters-title">Applied Filters</div>
    <div class="filter-tags" id="filterTags">
        {{-- Dynamic filter tags will be added here --}}
    </div>
</div>

{{-- Main Filter Container --}}
<div class="amazon-filter-container">
    {{-- Filter Header --}}
    <div class="filter-header">
        <h3 class="filter-title">
            <i class="fas fa-filter"></i>
            Rental Filters
        </h3>
        <button class="filter-toggle" onclick="toggleAllFilters()">
            <i class="fas fa-chevron-up" id="mainToggleIcon"></i>
        </button>
    </div>

    {{-- Filter Sections --}}
    <div class="filter-sections" id="filterSections">
        
        {{-- Categories Section --}}
        <div class="filter-section">
            <button class="section-header expanded" onclick="toggleSection('categories')">
                <span class="section-title">Department</span>
                <i class="fas fa-chevron-down "></i>
            </button>
            <div class="filter-content show" id="categories-content">
                <ul class="categories-list">
                    <li class="category-item">
                        <a href="{{ route('products.rent') }}" class="category-link {{ !request('category') ? 'active' : '' }}">
                            All Categories
                            <span class="category-count">{{ $products->total() ?? 0 }}</span>
                        </a>
                    </li>
                    @foreach ($categories as $category)
                        <li class="category-item">
                            <a href="{{ route('products.rent', ['category' => $category->slug]) }}" 
                               class="category-link {{ request('category') == $category->slug ? 'active' : '' }}">
                                {{ $category->name }}
                                <span class="category-count">({{ $category->products_count ?? 0 }})</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Price Section --}}
        <div class="filter-section">
            <button class="section-header expanded" onclick="toggleSection('price')">
                <span class="section-title">Monthly Rent</span>
                <i class="fas fa-chevron-down "></i>
            </button>
            <div class="filter-content show" id="price-content">
                <div class="price-filter">
                    <form action="{{ url()->current() }}" method="GET" id="priceForm">
                        @foreach (request()->query() as $key => $value)
                            @if ($key != 'range')
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}" />
                            @endif
                        @endforeach -->
<!--                         
                        <div class="price-inputs">
                            <input type="number" class="price-input" placeholder="{{ $settings->currency_icon }} Min" 
                                   id="minPrice" name="min_price" value="{{ request('min_price', 0) }}">
                            <span class="price-separator">to</span>
                            <input type="number" class="price-input" placeholder="{{ $settings->currency_icon }} Max" 
                                   id="maxPrice" name="max_price" value="{{ request('max_price', 10000) }}">
                        </div> -->
                        
                        <!-- {{-- Range Slider --}}
                        <div style="margin-top: 16px;">
                            <input type="hidden" id="slider_range" name="range" class="flat-slider" />
                        </div>
                        
                        <button type="submit" class="price-apply-btn">
                            <i class="fas fa-search"></i> Apply Price Filter
                        </button>
                    </form>
                </div>
            </div>
        </div>


        {{-- Brand Section --}}
        <div class="filter-section">
            <button class="section-header expanded" onclick="toggleSection('brand')">
                <span class="section-title">Brand</span>
                <i class="fas fa-chevron-down "></i>
            </button>
            <div class="filter-content show" id="brand-content">
                <div class="brand-search">
                    <input type="text" class="brand-search-input" placeholder="Search brands" 
                           id="brandSearch" oninput="filterBrands()">
                </div>
                <div class="brand-list" id="brandList">
                    @foreach ($brands as $index => $brand)
                        <div class="brand-item {{ $index >= 5 ? 'd-none' : '' }}" data-brand="{{ strtolower($brand->name) }}">
                            <input type="checkbox" class="brand-checkbox" id="brand-{{ $brand->id }}" 
                                   value="{{ $brand->slug }}" {{ request('brand') == $brand->slug ? 'checked' : '' }}
                                   onchange="updateBrandFilter(this)">
                            <label class="brand-label" for="brand-{{ $brand->id }}">{{ $brand->name }}</label>
                            <span class="brand-count">({{ $brand->products_count ?? 0 }})</span>
                        </div>
                    @endforeach
                </div>
                @if ($brands->count() > 5)
                    <button class="show-more-btn" onclick="toggleShowMore('brand')">
                        <span id="brand-toggle-text">+ Show more</span>
                    </button>
                @endif
            </div>
        </div>

        {{-- Availability Section --}}
        <div class="filter-section">
            <button class="section-header" onclick="toggleSection('availability')">
                <span class="section-title">Availability</span>
                <i class="fas fa-chevron-down "></i>
            </button>
            <div class="filter-content" id="availability-content">
                <div class="brand-list">
                    <div class="brand-item">
                        <input type="checkbox" class="brand-checkbox" id="in-stock" 
                               value="in_stock" {{ request('availability') == 'in_stock' ? 'checked' : '' }}
                               onchange="updateAvailabilityFilter(this)">
                        <label class="brand-label" for="in-stock">In Stock</label>
                    </div>
                    <div class="brand-item">
                        <input type="checkbox" class="brand-checkbox" id="fast-delivery" 
                               value="fast_delivery" {{ request('availability') == 'fast_delivery' ? 'checked' : '' }}
                               onchange="updateAvailabilityFilter(this)">
                        <label class="brand-label" for="fast-delivery">Fast Delivery</label>
                    </div>
                    <div class="brand-item">
                        <input type="checkbox" class="brand-checkbox" id="best-seller" 
                               value="best_seller" {{ request('availability') == 'best_seller' ? 'checked' : '' }}
                               onchange="updateAvailabilityFilter(this)">
                        <label class="brand-label" for="best-seller">Best Seller</label>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Clear All Filters --}}
    <div class="clear-filters">
        <button class="clear-filters-btn" onclick="clearAllFilters()">
            <i class="fas fa-times"></i> Clear all filters
        </button>
    </div>
</div>
                </div> -->


              <section class="categories-section" >
         <h2  style="margin: 0px;
    color: rgb(34, 34, 34);
    font-family: Recline;
    font-size: 42px;
    font-weight: 500;
    text-align: center;
    padding-bottom: 16px;
    line-height: 1.3;">Rent Furniture</h2>
        
        <div class="categories-grid">
           <div class="menu-heading text-title">
                                          <a href="https://rentalgurufurniture.com/products/rent?category=bed">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Bedroom.png') }}"
                                    class="rent-img"
                                  />
                                  <p class="rent-img1">Bedroom</p> </a>
                                </div>
        <div class="menu-heading text-title">
                                          <a href="https://rentalgurufurniture.com/products/rent?category=sofa">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/BHK Combo.png') }}"
                                    class="rent-img"
                                  />
                                  <p class="rent-img1">BHK Combo</p> </a>
                                </div>
                                <div class="menu-heading text-title">
                                          <a href="https://rentalgurufurniture.com/products/rent?category=sofa">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Living Room.png') }}"
                                    class="rent-img"
                                  />
                                  <p class="rent-img1">Living Room</p> </a>
                                </div>
                                <div class="menu-heading text-title">
                                          <a href="https://rentalgurufurniture.com/products/rent?category=refrigerator">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/Appliances.avif') }}"
                                    class="rent-img"
                                  />
                                  <p class="rent-img1">Appliances</p> </a>
                                </div>
                                <div class="menu-heading text-title">
                                          <a href="https://rentalgurufurniture.com/products/rent?category=dining-set">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Dining.png') }}"
                                    class="rent-img"
                                  />
                                  <p class="rent-img1">Dining</p> </a>
                                </div>
                                <div class="menu-heading text-title">
                                          <a href="https://rentalgurufurniture.com/products/rent?category=wardrobe">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Storage.png') }}"
                                    class="rent-img"
                                  />
                                  <p class="rent-img1">Storage</p> </a>
                                </div>
                                <div class="menu-heading text-title">
                                          <a href="https://rentalgurufurniture.com/products/rent?category=chair">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/chair.png') }}"
                                    class="rent-img"
                                  />
                                  <p class="rent-img1">Chair</p> </a>
                                </div>
                                <div class="menu-heading text-title">
                                          <a href="https://rentalgurufurniture.com/products/rent?category=table">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Study-removebg-preview.png') }}"
                                    class="rent-img"
                                  />
                                  <p class="rent-img1">Study</p> </a>
                                </div>
                      
                                <div class="menu-heading text-title">
                                          <a href="https://rentalgurufurniture.com/products/rent?category=sofa">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/luxe.png') }}"
                                    class="rent-img"
                                  />
                                  <p class="rent-img1">Sofa</p> </a>
                                </div>

      
        </div>
    </section>
                
                <div class="col-xl-12  col-lg-12 ">
                    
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
                  <div class="box-title" style="padding-top:100px;padding-bottom:100px;">
                   
                                       
                                        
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

 <section id="wsus__hot_deals" class="wsus__hot_deals_2">
    <div class="container">

        <div class="wsus__hot_large_item">
            <div class="row">
                <div class="col-xl-12">
                    <div class="wsus__section_header justify-content-start">
                        <div class="monthly_top_filter2 mb-1">
                            <button class="active auto_click" data-filter=".featured_product">Featured Product</button>
                 
                        </div>
                    </div>
                </div>
            </div>
                    <div class="row flash_sell_slider">

            @if(isset($typeBaseProducts['featured_product']) && count($typeBaseProducts['featured_product']) > 0)
                @foreach ($typeBaseProducts['featured_product'] as $product)
                    <x-product-card :product="$product" :key="'featured_product'" />
                @endforeach
            @endif

        </div>
   
        </div>
    </div>

</section>
<section id="wsus__hot_deals" class="wsus__hot_deals_2">
    <div class="container">

        <div class="wsus__hot_large_item">
            <div class="row">
                <div class="col-xl-12">
                    <div class="wsus__section_header justify-content-start">
                        <div class="monthly_top_filter2 mb-1">
                            <button class="active auto_click" data-filter=".top_product">Top Product</button>
                 
                        </div>
                    </div>
                </div>
            </div>
                    <div class="row flash_sell_slider">

            @if(isset($typeBaseProducts['top_product']) && count($typeBaseProducts['top_product']) > 0)
                @foreach ($typeBaseProducts['top_product'] as $product)
                    <x-product-card :product="$product" :key="'top_product'" />
                @endforeach
            @endif

        </div>
   
        </div>
    </div>

</section> 


                        <div class="tab-content" id="v-pills-tabContent">
                            <!-- Grid View -->
                            <div class="tab-pane fade {{ session()->has('product_list_style') && session()->get('product_list_style') == 'grid' ? 'show active' : '' }} {{ !session()->has('product_list_style') ? 'show active' : '' }}" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                                {{-- Include Product Grid Partial --}}
                                @include('frontend.products.partials.product-grid', ['products' => $products, 'settings' => $settings])
                            </div>
                            
             
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--============================
        RENT PRODUCTS PAGE END
    ==============================-->
                    <div class="col-xl-12  col-lg-12 ">
                    
                    <div class="row">
                    <!-- .silideshow -->
      <div
        class="tf-slideshow style-default slider-nav-sw slider-effect-fade efect-2"
      >
                    <div
      dir="ltr"
      class="swiper tf-sw-slideshow"
      data-preview="2.2"         
      data-tablet="2.2"          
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
</div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('frontend/js/advanced-search.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Wishlist functionality
        window.toggleWishlist = function (event, button, productId) {
            event.stopPropagation();
            fetch('/wishlist/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ product_id: productId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.added) {
                    button.querySelector('i').classList.remove('far');
                    button.querySelector('i').classList.add('fas');
                } else {
                    button.querySelector('i').classList.remove('fas');
                    button.querySelector('i').classList.add('far');
                }
            })
            .catch(error => {
                alert('Error toggling wishlist: ' + error.message);
            });
        };

        
        // Global functions for sorting and pagination
        window.changeResultsPerPage = function(perPage) {
            const url = new URL(window.location.href);
            url.searchParams.set('per_page', perPage);
            url.searchParams.delete('page');
            window.location.href = url.toString();
        };

        window.changeSortOrder = function(sortOrder) {
            const url = new URL(window.location.href);
            url.searchParams.set('sort', sortOrder);
            url.searchParams.delete('page');
            window.location.href = url.toString();
        };

        // List view toggle functionality
        $('.list-view').on('click', function(){
            let style = $(this).data('id');
            $.ajax({
                method: 'GET',
                url: "{{ route('change-product-list-view') }}",
                data: { style: style },
                success: function(data){
                    console.log('View style changed to:', style);
                }
            });
        });
    });
</script>
@endpush
