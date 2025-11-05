
@extends('frontend.layouts.master')

@section('title')
    {{$settings->site_name}} || Bikes on Rent
@endsection

@section('content')

<!-- Banner Section -->
<section style="padding-top: 50px;">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div style="background: url('{{ asset('frontend/assets/images/banner/how_it_works_desktop_unlmtd.avif') }}') no-repeat center center / cover; height: 200px; width: 100%; background-size: cover; background-position: center;">
                    <div>
                        <!-- Banner content can be added here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Existing Styles (Condensed for Brevity) */
    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #718096;
        font-size: 13px;
        padding: 12px 0;
    }

    .breadcrumb a {
        color: #718096;
        text-decoration: none;
    }

    .breadcrumb a:hover {
        color: #e53e3e;
    }

    .nav-categories {
        display: flex;
        gap: 30px;
    }

    .nav-item {
        padding: 12px 0;
        color: #718096;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        transition: color 0.3s ease;
        position: relative;
    }

    .nav-item:hover {
        color: #e53e3e;
    }

    .nav-item.active {
        color: #4299e1;
    }

    .nav-item.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: #4299e1;
    }

    .main-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 30px 20px;
    }

    .page-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .page-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 28px;
    }

    .page-title {
        font-size: 32px;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 8px;
    }

    .page-subtitle {
        color: #718096;
        font-size: 16px;
    }

    .category-section {
        margin-bottom: 50px;
    }

    .section-title {
        text-align: center;
        font-size: 20px;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 30px;
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }

    .category-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
        position: relative;
    }

    .category-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    }

    .category-image {
        width: 100%;
        height: 300px;
        background-size: cover !important; /* Ensure full coverage */
        background-position: center !important;
        background-repeat: no-repeat !important;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .category-image::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }

    .category-card:hover .category-image::before {
        left: 100%;
    }

    /* Category Images */
    .refrigerators {
        background: url('{{ asset('frontend/assets/images/appliances/refrigerators-and-freezers.webp') }}');
    }

    .washing-machines {
        background: url('{{ asset('frontend/assets/images/appliances/washing-machines.webp') }}');
    }

    .air-conditioners {
        background: url('{{ asset('frontend/assets/images/appliances/air-conditioners.webp') }}');
    }

    .microwaves {
        background: url('{{ asset('frontend/assets/images/appliances/microwaves-and-induction-stoves.webp') }}');
    }

    .televisions {
        background: url('{{ asset('frontend/assets/images/appliances/televisions.webp') }}');
    }

    .air-coolers {
        background: url('{{ asset('frontend/assets/images/appliances/air-coolers.webp') }}');
    }

    .dishwashers {
        background: url('{{ asset('frontend/assets/images/appliances/dishwashers.webp') }}');
    }

    .home-appliances {
        background: url('{{ asset('frontend/assets/images/appliances/home-appliances.webp') }}');
    }

    .air-purifiers {
        background: url('{{ asset('frontend/assets/images/appliances/air-purifier.webp') }}');
    }

    .water-purifiers {
        background: url('{{ asset('frontend/assets/images/appliances/refrigerators-and-freezers.webp') }}');
    }

    .category-title {
        padding: 20px;
        text-align: center;
        font-size: 16px;
        font-weight: 600;
        color: #2d3748;
        background: white;
    }

    .view-all-container {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px;
    }

    .view-all-btn {
        background: linear-gradient(135deg, #4299e1, #3182ce);
        color: white;
        border: none;
        padding: 15px 30px;
        border-radius: 25px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .view-all-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(66, 153, 225, 0.3);
    }

    .info-section {
        background: white;
        border-radius: 16px;
        padding: 40px;
        margin-top: 50px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    .info-title {
        font-size: 24px;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 20px;
        text-align: center;
    }

    .info-description {
        color: #718096;
        line-height: 1.7;
        font-size: 15px;
        text-align: justify;
        margin-bottom: 20px;
    }

    .read-more {
        color: #4299e1;
        text-decoration: none;
        font-weight: 500;
        cursor: pointer;
    }

    .read-more:hover {
        text-decoration: underline;
    }

    .help-btn {
        position: fixed;
        bottom: 30px;
        left: 30px;
        background: #e53e3e;
        color: white;
        border: none;
        padding: 15px 20px;
        border-radius: 25px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 4px 20px rgba(229, 62, 62, 0.3);
        z-index: 1000;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .help-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(229, 62, 62, 0.4);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            gap: 15px;
        }

        .search-container {
            margin: 0;
            max-width: 100%;
        }

        .nav-categories {
            display: none;
        }

        .main-content {
            padding: 20px 15px;
        }

        .category-grid {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .category-image {
            height: 200px; /* Reduced height for mobile */
            background-size: cover !important;
            background-position: center !important;
            width: 100vw; /* Full viewport width */
            margin-left: calc(-50vw + 50%); /* Offset container padding */
        }

        .category-card {
            width: 100vw; /* Full viewport width */
            margin-left: calc(-50vw + 50%); /* Center card */
            border-radius: 0; /* Remove border radius for edge-to-edge display */
        }

        .container {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        .page-title {
            font-size: 28px;
        }

        .info-section {
            padding: 25px;
        }

        .help-btn {
            bottom: 20px;
            left: 20px;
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
        .category-grid {
            grid-template-columns: 1fr;
        }

        .category-image {
            height: 180px; /* Further adjust for smaller screens */
        }
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .category-card {
        animation: fadeInUp 0.6s ease forwards;
    }

    .category-card:nth-child(1) { animation-delay: 0.1s; }
    .category-card:nth-child(2) { animation-delay: 0.2s; }
    .category-card:nth-child(3) { animation-delay: 0.3s; }
    .category-card:nth-child(4) { animation-delay: 0.4s; }
    .category-card:nth-child(5) { animation-delay: 0.5s; }
    .category-card:nth-child(6) { animation-delay: 0.6s; }
    .category-card:nth-child(7) { animation-delay: 0.7s; }
    .category-card:nth-child(8) { animation-delay: 0.8s; }
</style>

<!-- Main Content -->
<main class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">Furniture on rent</h1>
        <p class="page-subtitle">Checkout our huge collection of Furniture on rent</p>
    </div>

    <!-- Category Section -->
    <div class="category-section">
        <h2 class="section-title">Browse by Furniture type</h2>
        
        <div class="category-grid">
            <div class="category-card">
                <div class="category-image refrigerators"></div>
                <a href="{{route('furniture.rent')}}"><div class="category-title">Refrigerators & Freezers</div></a>
            </div>

            <div class="category-card">
                <div class="category-image washing-machines"></div>
                <a href="{{route('furniture.rent')}}"><div class="category-title">Washing Machines</div></a>
            </div>

            <div class="category-card">
                <div class="category-image air-conditioners"></div>
                <a href="{{route('furniture.rent')}}"><div class="category-title">Air Conditioners</div></a>
            </div>

            <div class="category-card">
                <div class="category-image microwaves"></div>
                <a href="{{route('furniture.rent')}}"><div class="category-title">Microwaves & Induction</div></a>
            </div>

            <div class="category-card">
                <div class="category-image televisions"></div>
                <a href="{{route('furniture.rent')}}"><div class="category-title">Televisions</div></a>
            </div>

            <div class="category-card">
                <div class="category-image air-coolers"></div>
                <a href="{{route('furniture.rent')}}"><div class="category-title">Air Coolers</div></a>
            </div>

            <div class="category-card">
                <div class="category-image dishwashers"></div>
                <a href="{{route('furniture.rent')}}"><div class="category-title">Dishwashers</div></a>
            </div>

            <div class="category-card">
                <div class="category-image home-appliances"></div>
                <a href="{{route('furniture.rent')}}"><div class="category-title">Home</div></a>
            </div>

            <div class="category-card">
                <div class="category-image air-purifiers"></div>
                <a href="{{route('furniture.rent')}}"><div class="category-title">Air Purifiers</div></a>
            </div>

            <div class="category-card">
                <div class="category-image water-purifiers"></div>
                <a href="{{route('furniture.rent')}}"><div class="category-title">Water Purifiers</div></a>
            </div>
        </div>
    </div>
</main>

<script>
    // Existing JavaScript (unchanged for brevity)
    document.querySelectorAll('.category-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    document.querySelectorAll('.category-card').forEach(card => {
        card.addEventListener('click', function() {
            this.style.transform = 'translateY(-5px) scale(0.98)';
            setTimeout(() => {
                this.style.transform = 'translateY(-8px) scale(1.02)';
            }, 150);
        });
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, {
        threshold: 0.1
    });

    document.querySelectorAll('.category-card').forEach(card => {
        observer.observe(card);
    });

    document.documentElement.style.scrollBehavior = 'smooth';

    window.addEventListener('load', function() {
        const cards = document.querySelectorAll('.category-card');
        cards.forEach((card, index) => {
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });

    document.querySelectorAll('.category-card').forEach(card => {
        card.setAttribute('tabindex', '0');
        card.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });
    });

    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#48bb78' : '#e53e3e'};
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            font-weight: 600;
            z-index: 1001;
            animation: slideInRight 0.3s ease;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        `;
        notification.textContent = message;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    const notificationStyles = document.createElement('style');
    notificationStyles.textContent = `
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(notificationStyles);

    document.addEventListener('DOMContentLoaded', function() {
        console.log('RentoMojo Appliances page loaded successfully');
    });
</script>

@endsection
