
{{-- resources/views/frontend/products/furniture-on-rent.blade.php --}}

@extends('frontend.layouts.master')

@section('title')
    Bikes on Rent | {{ $settings->site_name }}
@endsection

@section('content')
<!-- Banner Section -->

<div class="container py-4">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <!-- <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Bikes on Rent</li>
        </ol> -->
    </nav>

    {{-- Page Header --}}
    <div class="page-header mb-5">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center">
                    <div class="page-icon me-3">
                        {{-- <img src="{{ asset('frontend/assets/images/icon/Dining.avif') }}" style="height: 70px; width: auto;" /> --}}
                    </div>
                    <div>
                        <h1 class="h2 mb-1">Bikes on Rent</h1>
                        <p class="text-muted mb-0">at affordable monthly prices</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md">
       
            </div>
        </div>
    </div>
</div>

<section class="flat-spacing-2 pt-0">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="heading-section text-center">
                    <h3 class="wow fadeInUp">Coming Soon</h3>
                    <p class="text-body-default text_secondary wow fadeInUp" data-wow-delay="0.1s">Explore our range of bikes for rent.</p>
                </div>
                <div class="tf-grid-layout tf-col-2 lg-col-8">
                    <div class="card-product style-3 wow fadeInUp" data-wow-delay="0s">
                        <div class="card-product-wrapper">
                            <a href="#" class="image-wrap">
                                <img class="lazyload img-product" data-src="{{ asset('frontend/assets/images/appliances/eScooter.webp') }}"
                                    src="{{ asset('frontend/assets/images/appliances/eScooter.webp') }}" alt="eScooter" style="width: 100%; height: auto; object-fit: cover;">
                                <img class="lazyload img-hover" data-src="{{ asset('frontend/assets/images/appliances/eScooter.webp') }}"
                                    src="{{ asset('frontend/assets/images/appliances/eScooter.webp') }}" alt="eScooter" style="width: 100%; height: auto; object-fit: cover;">
                            </a>
                            <div class="list-btn-main">
                                <a href="#" class="btn-main-product">Coming Soon</a>
                                <a href="#quickView" data-bs-toggle="modal" class="box-icon quickview tf-btn-loading">
                                    <!-- Quick view icon content -->
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Custom Styles --}}
<style>
.page-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #4FD1C7, #38B2AC);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.filter-sidebar .card {
    position: sticky;
    top: 20px;
}

.filter-title {
    color: #2d3748;
    font-weight: 600;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid #e2e8f0;
}

.card-product {
    transition: all 0.3s ease;
}

.card-product:hover {
    transform: translateY(-5px);
}

.image-wrap {
    overflow: hidden;
    display: block;
    width: 100%;
}

.img-product, .img-hover {
    width: 100%;
    height: auto;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.card-product:hover .img-product {
    transform: scale(1.05);
}

.list-btn-main {
    opacity: 0;
    transition: opacity 0.3s ease;
}

.card-product:hover .list-btn-main {
    opacity: 1;
}

.btn-main-product {
    background-color: #e53e3e;
    color: white;
    padding: 8px 16px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
}

.rental-option {
    padding: 0.5rem;
    border-radius: 8px;
    background: #f8f9fa;
    margin-bottom: 0.5rem;
}

.rental-period {
    font-size: 0.75rem;
    color: #6c757d;
    font-weight: 500;
}

.rental-price {
    font-size: 0.9rem;
}

.view-toggle.active {
    background-color: #e53e3e;
    border-color: #e53e3e;
    color: white;
}

.stars i {
    font-size: 0.8rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .filter-sidebar {
        margin-bottom: 2rem;
    }
    
    .list-btn-main {
        opacity: 1;
    }
    
    .view-controls {
        justify-content: center !important;
        margin-top: 1rem;
    }
    
    .card-product-wrapper {
        width: 100vw;
        margin-left: calc(-50vw + 50%);
    }
    
    .image-wrap {
        width: 100vw;
        margin-left: calc(-50vw + 50%);
    }
    
    .img-product, .img-hover {
        width: 100vw;
        height: 250px;
        object-fit: cover;
    }
    
    .container {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
    
    /* Banner Responsiveness */
    .col-xl-12 > div {
        height: 150px;
        background-size: cover !important;
        background-position: center !important;
        width: 100vw !important;
        margin-left: calc(-50vw + 50%);
    }
}

@media (max-width: 480px) {
    .img-product, .img-hover {
        height: 200px;
    }
}
</style>

{{-- JavaScript --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Price range slider
    const priceRange = document.getElementById('priceRange');
    const priceMin = document.getElementById('priceMin');
    const priceMax = document.getElementById('priceMax');
    
    if (priceRange) {
        const updatePriceLabels = () => {
            const values = priceRange.value.split(';');
            priceMin.textContent = '₹' + parseInt(values[0]).toLocaleString();
            priceMax.textContent = '₹' + parseInt(values[1]).toLocaleString();
        };
        
        updatePriceLabels();
        
        priceRange.addEventListener('input', updatePriceLabels);
    }
    
    // View toggle
    document.querySelectorAll('.view-toggle').forEach(button => {
        button.addEventListener('click', function() {
            document.querySelectorAll('.view-toggle').forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            const view = this.dataset.view;
            const grid = document.querySelector('.tf-grid-layout');
            
            if (view === 'list') {
                grid.classList.remove('tf-col-2', 'lg-col-8');
                grid.querySelectorAll('.card-product').forEach(card => {
                    card.style.width = '100%';
                });
            } else {
                grid.classList.add('tf-col-2', 'lg-col-8');
                grid.querySelectorAll('.card-product').forEach(card => {
                    card.style.width = '';
                });
            }
        });
    });
    
    // Add to cart functionality
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.productId;
            console.log('Adding product to cart:', productId);
            
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Adding...';
            this.disabled = true;
            
            setTimeout(() => {
                this.innerHTML = originalText;
                this.disabled = false;
                alert('Product added to cart!');
            }, 1000);
        });
    });
    
    // Sort functionality
    document.getElementById('sortProducts')?.addEventListener('change', function() {
        const sortValue = this.value;
        const currentUrl = new URL(window.location);
        currentUrl.searchParams.set('sort', sortValue);
        window.location.href = currentUrl.toString();
    });
});
</script>
@endsection