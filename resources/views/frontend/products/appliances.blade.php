
{{-- resources/views/frontend/products/bikes-on-rent.blade.php --}}

@extends('frontend.layouts.master')

@section('title')
    Appliances on Rent | {{ $settings->site_name }}
@endsection

@section('content')
<!-- Banner Section -->
     <div class="custom-breadcrumb" style="background: white; padding: 1rem 0; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" style="color: #667eea; text-decoration: none; font-weight: 500;"><i class="fas fa-home"></i> Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Appliances on Rent</li>
                </ol>
            </nav>
        </div>
    </div>
<section >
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



<!-- Main Content -->
<main class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">Appliances on Rent</h1>
        <p class="page-subtitle">Checkout our huge collection of appliances on rent</p>
    </div>

    <!-- Category Section -->
    <div class="category-section">
        <h2 class="section-title">Browse by Appliance Type</h2>
        
        <div class="category-grid">
            <div class="category-card">
                <div class="category-image refrigerators"></div>
                <a href="{{route('appliances.rent')}}"><div class="category-title">Refrigerators & Freezers</div></a>
            </div>

            <div class="category-card">
                <div class="category-image washing-machines"></div>
                <a href="{{route('appliances.rent')}}"><div class="category-title">Washing Machines</div></a>
            </div>

            <div class="category-card">
                <div class="category-image air-conditioners"></div>
                <a href="{{route('appliances.rent')}}"><div class="category-title">Air Conditioners</div></a>
            </div>

            <div class="category-card">
                <div class="category-image microwaves"></div>
                <a href="{{route('appliances.rent')}}"><div class="category-title">Microwaves & Induction</div></a>
            </div>

            <div class="category-card">
                <div class="category-image televisions"></div>
                <a href="{{route('appliances.rent')}}"><div class="category-title">Televisions</div></a>
            </div>

            <div class="category-card">
                <div class="category-image air-coolers"></div>
                <a href="{{route('appliances.rent')}}"><div class="category-title">Air Coolers</div></a>
            </div>

            <div class="category-card">
                <div class="category-image dishwashers"></div>
                <a href="{{route('appliances.rent')}}"><div class="category-title">Dishwashers</div></a>
            </div>

            <div class="category-card">
                <div class="category-image home-appliances"></div>
                <a href="{{route('appliances.rent')}}"><div class="category-title">Home</div></a>
            </div>

            <div class="category-card">
                <div class="category-image air-purifiers"></div>
                <a href="{{route('appliances.rent')}}"><div class="category-title">Air Purifiers</div></a>
            </div>

            <div class="category-card">
                <div class="category-image water-purifiers"></div>
                <a href="{{route('appliances.rent')}}"><div class="category-title">Water Purifiers</div></a>
            </div>
        </div>
    </div>
</main>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        background: #f8fafc;
        color: #2d3748;
        line-height: 1.6;
    }

    /* Header */
    .header {
        background: white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .header-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 15px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .logo-icon {
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #e53e3e, #c53030);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 16px;
    }

    .logo-text {
        font-size: 20px;
        font-weight: bold;
        color: #2d3748;
    }

    .location-selector {
        display: flex;
        align-items: center;
        background: #f7fafc;
        padding: 6px 12px;
        border-radius: 6px;
        color: #4a5568;
        font-size: 14px;
    }

    .search-container {
        flex: 1;
        max-width: 400px;
        margin: 0 30px;
        position: relative;
    }

    .search-box {
        width: 100%;
        padding: 10px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .search-box:focus {
        outline: none;
        border-color: #e53e3e;
        box-shadow: 0 0 0 3px rgba(229, 62, 62, 0.1);
    }

    .search-btn {
        position: absolute;
        right: 6px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        padding: 6px;
        cursor: pointer;
        color: #718096;
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .cart-link {
        text-decoration: none;
        color: #4a5568;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .login-btn {
        background: #e53e3e;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    /* Navigation */
    .nav-menu {
        background: white;
        border-top: 1px solid #e2e8f0;
        padding: 0 20px;
    }

    .nav-content {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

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

    /* Main Content */
    .main-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 30px 20px;
    }

    /* Page Header */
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

    /* Category Section */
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
        background-size: cover !important;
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
            height: 200px;
            background-size: cover !important;
            background-position: center !important;
            width: 100vw;
            margin-left: calc(-50vw + 50%);
        }

        .category-card {
            width: 100vw;
            margin-left: calc(-50vw + 50%);
            border-radius: 0;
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
            height: 180px;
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
    .category-card:nth-child(9) { animation-delay: 0.9s; }
    .category-card:nth-child(10) { animation-delay: 1.0s; }
</style>

<script>
    // Search functionality
    document.querySelector('.search-btn')?.addEventListener('click', function() {
        const searchTerm = document.querySelector('.search-box')?.value;
        if (searchTerm) {
            alert(`Searching for: ${searchTerm}`);
        }
    });

    document.querySelector('.search-box')?.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            const searchTerm = this.value;
            if (searchTerm) {
                alert(`Searching for: ${searchTerm}`);
            }
        }
    });

    // Category navigation
    function navigateToCategory(category) {
        console.log(`Navigating to ${category} category`);
        alert(`Opening ${category.replace('-', ' ')} category page`);
    }

    // View all appliances
    function viewAllAppliances() {
        alert('Opening all appliances page with complete product listings');
    }

    // Read more functionality
    function readMore() {
        const infoDescription = document.querySelectorAll('.info-description');
        const lastParagraph = infoDescription[infoDescription.length - 1];
        
        lastParagraph.innerHTML += ` Our rental process is simple: choose your appliances, select tenure, complete KYC, and get free delivery within 24 hours. We serve across major cities in India with flexible payment options and no hidden charges. Experience the convenience of renting premium appliances with RentoMojo today!`;
        
        document.querySelector('.read-more')?.style.display = 'none';
    }

    // Help functionality
    function openHelp() {
        alert('Help chat would open here. You can get assistance with appliance rentals, delivery, pricing, and more.');
    }

    // Add hover effects to category cards
    document.querySelectorAll('.category-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Add click effect to cards
    document.querySelectorAll('.category-card').forEach(card => {
        card.addEventListener('click', function() {
            this.style.transform = 'translateY(-5px) scale(0.98)';
            setTimeout(() => {
                this.style.transform = 'translateY(-8px) scale(1.02)';
            }, 150);
        });
    });

    // Intersection Observer for animations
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

    // Observe category cards for scroll animations
    document.querySelectorAll('.category-card').forEach(card => {
        observer.observe(card);
    });

    // Handle navigation clicks
    document.querySelectorAll('.nav-item').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all items
            document.querySelectorAll('.nav-item').forEach(nav => nav.classList.remove('active'));
            
            // Add active class to clicked item
            this.classList.add('active');
            
            // Navigate to respective category
            const category = this.textContent.toLowerCase();
            console.log(`Navigating to ${category}`);
        });
    });

    // Add smooth scrolling for better UX
    document.documentElement.style.scrollBehavior = 'smooth';

    // Add loading animation on page load
    window.addEventListener('load', function() {
        const cards = document.querySelectorAll('.category-card');
        cards.forEach((card, index) => {
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });

    // Handle cart and login actions
    document.querySelector('.cart-link')?.addEventListener('click', function(e) {
        e.preventDefault();
        alert('Opening shopping cart...');
    });

    document.querySelector('.login-btn')?.addEventListener('click', function(e) {
        e.preventDefault();
        alert('Opening login/signup page...');
    });

    // Add keyboard navigation support
    document.addEventListener('keydown', function(e) {
        if (e.key === '/') {
            e.preventDefault();
            document.querySelector('.search-box')?.focus();
        }
    });

    // Category card keyboard support
    document.querySelectorAll('.category-card').forEach(card => {
        card.setAttribute('tabindex', '0');
        card.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });
    });

    // Show notification function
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

    // Add notification animations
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

    // Track page analytics (mock)
    function trackPageView() {
        console.log('Page view tracked: Appliances on Rent');
        console.log('User location: Pune');
        console.log('Categories displayed: 10');
    }

    // Initialize page
    document.addEventListener('DOMContentLoaded', function() {
        trackPageView();
        
        // Set initial card states for animation
        document.querySelectorAll('.category-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
        });
        
        console.log('RentoMojo Appliances page loaded successfully');
    });
</script>
@endsection
