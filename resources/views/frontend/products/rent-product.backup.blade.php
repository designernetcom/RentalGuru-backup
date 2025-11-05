
@extends('frontend.layouts.master')

@section('title')
    {{$settings->site_name}} || Rent Products
@endsection

@section('content')
    <!--============================
        RENT PRODUCTS PAGE START
    ==============================-->

    <div class="custom-breadcrumb" style="background: white; padding: 1rem 0; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" style="color: #667eea; text-decoration: none; font-weight: 500;"><i class="fas fa-home"></i> Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Rent Products</li>
                </ol>
            </nav>
        </div>
    </div>
    <section id="wsus__product_page">
        <div class="container">
            <div class="row">  
                <div class="col-xl-6 col-lg-5 offset-4 hide" style="float: center;">
                    <ul class="nav nav-pills" id="product-type-tab" role="tablist">
                        <li class="nav-item active" style="flex: 0 0 auto;">
                            <button class="nav-link active" id="rent-tab" data-bs-toggle="pill" data-bs-target="#rent-products" type="button" role="tab" aria-controls="rent-products" aria-selected="true" style="font-size:32px;color:#000;">Rent Furniture</button>
                        </li>
                    </ul>
                </div>
                                     
                <div class="container">
                    <style>
                        @media (max-width: 768px) {
                            .row-demo-1 { display: none; }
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
                            .hide { display: none; }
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
                            .hide { display: none; }
                        }

                        .duration-slider {
                            -webkit-appearance: none;
                            appearance: none;
                            background: linear-gradient(to right, #6a6ae2 0%, #6a6ae2 2.7%, #ddd 2.7%, #ddd 100%);
                            cursor: pointer;
                            height: 6px;
                            border-radius: 3px;
                            outline: none;
                        }

                        .duration-slider::-webkit-slider-thumb {
                            -webkit-appearance: none;
                            appearance: none;
                            height: 22px;
                            width: 22px;
                            border-radius: 50%;
                            background: #6a6ae2;
                            border: 3px solid #fff;
                            box-shadow: 0 3px 10px rgba(0,0,0,0.3);
                            cursor: pointer;
                            transition: all 0.3s ease;
                        }

                        .duration-slider::-webkit-slider-thumb:hover {
                            background: #218838;
                            transform: scale(1.15);
                            box-shadow: 0 4px 15px rgba(0,0,0,0.4);
                        }

                        .duration-slider::-moz-range-thumb {
                            height: 22px;
                            width: 22px;
                            border-radius: 50%;
                            background: #6a6ae2;
                            border: 3px solid #fff;
                            box-shadow: 0 3px 10px rgba(0,0,0,0.3);
                            cursor: pointer;
                            transition: all 0.3s ease;
                        }

                        .duration-slider::-moz-range-thumb:hover {
                            background: #218838;
                            transform: scale(1.15);
                            box-shadow: 0 4px 15px rgba(0,0,0,0.4);
                        }

                        .rent-now-btn {
                            transition: all 0.3s ease;
                            position: relative;
                            overflow: hidden;
                            background-color: #6a6ae2;
                            color: white;
                            border: none;
                            padding: 8px 16px;
                            border-radius: 4px;
                            cursor: pointer;
                            width: 100%;
                            font-size: 14px;
                        }

                        .rent-now-btn:hover {
                            background-color: #218838 !important;
                            transform: translateY(-2px);
                            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                        }

                        .rent-now-btn:active {
                            transform: translateY(0);
                        }

                        .rent-now-btn:disabled {
                            background-color: #6c757d !important;
                            cursor: not-allowed;
                            transform: none;
                        }

                        .discount-badge {
                            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
                            color: white;
                            padding: 3px 8px;
                            border-radius: 12px;
                            font-size: 10px;
                            font-weight: 700;
                            margin-left: 8px;
                            display: inline-block;
                            animation: pulse 2s infinite;
                            box-shadow: 0 2px 4px rgba(238, 90, 82, 0.3);
                        }

                        @keyframes pulse {
                            0% { transform: scale(1); }
                            50% { transform: scale(1.05); }
                            100% { transform: scale(1); }
                        }

                        .spinner {
                            display: inline-block;
                            width: 12px;
                            height: 12px;
                            border: 2px solid #ffffff;
                            border-radius: 50%;
                            border-top-color: transparent;
                            animation: spin 1s ease-in-out infinite;
                        }

                        @keyframes spin {
                            to { transform: rotate(360deg); }
                        }

                        .success-animation {
                            animation: successPulse 0.6s ease-in-out;
                        }

                        @keyframes successPulse {
                            0% { transform: scale(1); }
                            50% { transform: scale(1.05); }
                            100% { transform: scale(1); }
                        }

                        .pricing-tooltip {
                            position: absolute;
                            background: #333;
                            color: white;
                            padding: 8px 12px;
                            border-radius: 6px;
                            font-size: 12px;
                            z-index: 1000;
                            opacity: 0.9;
                            pointer-events: none;
                            white-space: nowrap;
                            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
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
                            background: #6a6ae2;
                            color: white;
                            padding: 5px 10px;
                            border-radius: 12px;
                            font-size: 12px;
                            font-weight: 700;
                        }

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
                            height: 200px;
                            overflow: hidden;
                        }

                        .product-image img {
                            width: 100%;
                            height: 100%;
                            object-fit: cover;
                        }

                        .product-info {
                            padding: 15px;
                            text-align: left;
                        }

                        .product-name {
                            font-size: 18px;
                            font-weight: 600;
                            color: #333;
                            margin: 0 0 10px;
                            display: -webkit-box;
                            -webkit-line-clamp: 2;
                            -webkit-box-orient: vertical;
                            overflow: hidden;
                        }

                        .product-price {
                            display: flex;
                            align-items: center;
                            gap: 5px;
                            margin-bottom: 10px;
                        }

                        .current-price {
                            font-size: 20px;
                            font-weight: 700;
                            color: #7355b0;
                        }

                        .delivery-info {
                            display: flex;
                            gap: 10px;
                            font-size: 12px;
                            color: #666;
                        }

                        .delivery-icon {
                            margin-right: 5px;
                        }

                        .pagination {
                            display: flex;
                            justify-content: center;
                            margin-top: 30px;
                            margin-bottom: 30px;
                        }

                        .pagination .page-item {
                            margin: 0 5px;
                        }

                        .pagination .page-link {
                            color: #6a6ae2;
                            border: 1px solid #e0e0e0;
                            border-radius: 4px;
                            padding: 8px 12px;
                            transition: all 0.3s ease;
                        }

                        .pagination .page-link:hover {
                            background-color: #7355b0;
                            color: white;
                            border-color: #7355b0;
                        }

                        .pagination .page-item.active .page-link {
                            background-color: #7355b0;
                            color: white;
                            border-color: #7355b0;
                        }

                        .pagination .page-item.disabled .page-link {
                            color: #6c757d;
                            cursor: not-allowed;
                            border-color: #e0e0e0;
                        }

{{-- Enhanced Amazon/Flipkart Style Filter Design for Rental Products --}}

/* Enhanced Modern Filter Styles */
.amazon-filter-container {
    background: #ffffff;
    border: 1px solid #ddd;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    margin-bottom: 24px;
    overflow: hidden;
    transition: box-shadow 0.3s ease;
}

.amazon-filter-container:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
}

.filter-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-bottom: 1px solid #dee2e6;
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
    background: linear-gradient(to bottom, #6a6ae2, #007185);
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
    color: #6a6ae2;
    font-size: 16px;
}

.filter-toggle {
    background: rgba(40, 167, 69, 0.1);
    border: 1px solid rgba(40, 167, 69, 0.2);
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    color: #6a6ae2;
}

.filter-toggle:hover {
    background: #6a6ae2;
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
    background: #6a6ae2;
    transition: height 0.3s ease;
}

.section-header:hover::before,
.section-header.expanded::before {
    height: 60%;
}

.section-header:hover {
    background-color: #f7f8f9;
    color: #6a6ae2;
}

.section-title {
    font-size: 15px !important;
    font-weight: 600;
    color: #232f3e;
    margin: 0;
    transition: color 0.3s ease;
}

.section-header:hover .section-title {
    color: #6a6ae2;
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
    background: #6a6ae2;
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
    background: #6a6ae2;
    transition: height 0.3s ease;
    border-radius: 0 2px 2px 0;
}

.category-link:hover {
    background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c8 100%);
    color: #6a6ae2;
    text-decoration: none;
    border-color: #e8f5e8;
    transform: translateX(4px);
}

.category-link:hover::before {
    height: 70%;
}

.category-link.active {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    color: #6a6ae2;
    font-weight: 600;
    border-color: #c3e6cb;
    box-shadow: 0 2px 8px rgba(21, 87, 36, 0.2);
}

.category-link.active::before {
    height: 80%;
    background: #6a6ae2;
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
    background: #6a6ae2;
    color: white;
}

.category-link.active .category-count {
    background: #6a6ae2;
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
    border-color: #6a6ae2;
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
    background: linear-gradient(135deg, #6a6ae2 0%, #20c997 100%);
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
    box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
}

.price-apply-btn:hover {
    background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(40, 167, 69, 0.4);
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
    border-color: #6a6ae2;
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
    accent-color: #6a6ae2;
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
    color: #6a6ae2;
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
    background: #6a6ae2;
    color: white;
}

.show-more-btn {
    background: none;
    border: 2px dashed #6a6ae2;
    color: #6a6ae2;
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
    background: #6a6ae2;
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
    color: #6a6ae2;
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
    color: #6a6ae2;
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
    color: #6a6ae2;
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
    border-color: #6a6ae2;
    background: #f8f9fa;
}

.duration-option.active {
    border-color: #6a6ae2;
    background: #6a6ae2;
    color: white;
}

.duration-radio {
    margin-right: 8px;
    accent-color: #6a6ae2;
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
        color: #6a6ae2;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
    }
    
    .quick-filter-btn.active {
        background: #6a6ae2;
        color: white;
    }
}

@media (min-width: 769px) {
    .mobile-quick-filters {
        display: none;
    }
}
                    </style>
                </div>

                <div class="col-xl-3 col-lg-4">
           {{-- Mobile Quick Filters --}}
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
                        @endforeach
<!--                         
                        <div class="price-inputs">
                            <input type="number" class="price-input" placeholder="{{ $settings->currency_icon }} Min" 
                                   id="minPrice" name="min_price" value="{{ request('min_price', 0) }}">
                            <span class="price-separator">to</span>
                            <input type="number" class="price-input" placeholder="{{ $settings->currency_icon }} Max" 
                                   id="maxPrice" name="max_price" value="{{ request('max_price', 10000) }}">
                        </div> -->
                        
                        {{-- Range Slider --}}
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
                </div>

                <div class="col-xl-9 col-lg-8">
                    {{-- Working Search Component --}}
                    @include('frontend.components.working-search', ['categories' => $categories, 'brands' => $brands, 'products' => $products, 'settings' => $settings])
                    
                    <div class="row">
                        <div class="col-xl-12 d-none d-md-block mt-md-4 mt-lg-0">
                            <div class="wsus__product_topbar">
                                <div class="wsus__product_topbar_left">
                                    <div class="nav nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                        <button class="nav-link {{ session()->has('product_list_style') && session()->get('product_list_style') == 'grid' ? 'active' : '' }} {{ !session()->has('product_list_style') ? 'active' : '' }} list-view" data-id="grid" id="v-pills-home-tab" data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home" aria-selected="true">
                                            <i class="fas fa-th"></i>
                                        </button>
                                        <button class="nav-link list-view {{ session()->has('product_list_style') && session()->get('product_list_style') == 'list' ? 'active' : '' }}" data-id="list" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="false">
                                            <i class="fas fa-list-ul"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="wsus__product_topbar_right">
                                    <div class="results-per-page">
                                        <label for="perPageSelect">Show:</label>
                                        <select id="perPageSelect" onchange="changeResultsPerPage(this.value)">
                                            <option value="12" {{ request('per_page') == 12 ? 'selected' : '' }}>12</option>
                                            <option value="24" {{ request('per_page') == 24 ? 'selected' : '' }}>24</option>
                                            <option value="48" {{ request('per_page') == 48 ? 'selected' : '' }}>48</option>
                                        </select>
                                    </div>
                                    <div class="sort-dropdown">
                                        <label for="sortSelect">Sort by:</label>
                                        <select id="sortSelect" onchange="changeSortOrder(this.value)">
                                            <option value="relevance" {{ request('sort') == 'relevance' ? 'selected' : '' }}>Most Relevant</option>
                                            <option value="price_low_high" {{ request('sort') == 'price_low_high' ? 'selected' : '' }}>Price: Low to High</option>
                                            <option value="price_high_low" {{ request('sort') == 'price_high_low' ? 'selected' : '' }}>Price: High to Low</option>
                                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                                            <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Highest Rated</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-content" id="v-pills-tabContent">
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
