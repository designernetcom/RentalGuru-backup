@extends('frontend.layouts.master')

@section('title')
{{ $settings->site_name }} | User Dashboard
@endsection

@section('content')
<style>
    * {
        box-sizing: border-box;
    }



    #wsus__breadcrumb {
        background: transparent;
        padding: 20px 0;
    }

    /* .wsus_breadcrumb_overlay {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 15px 25px;
        border: 1px solid rgba(255,255,255,0.2);
    } */

    #wsus__breadcrumb h4 {
        color: white;
        font-size: 24px;
        font-weight: 600;
        margin: 0;
        text-transform: capitalize;
    }

    #wsus__breadcrumb ul {
        display: flex;
        align-items: center;
        gap: 10px;
        list-style: none;
        padding: 0;
        margin: 10px 0 0 0;
    }

    #wsus__breadcrumb ul li {
        color: rgba(255,255,255,0.8);
        font-size: 14px;
    }

    #wsus__breadcrumb ul li a {
        color: rgba(255,255,255,0.9);
        text-decoration: none;
        transition: all 0.3s ease;
    }

    #wsus__breadcrumb ul li a:hover {
        color: #ffd700;
    }

    #wsus__breadcrumb ul li::after {
        content: '>';
        margin-left: 10px;
        color: rgba(255,255,255,0.5);
    }

    #wsus__breadcrumb ul li:last-child::after {
        display: none;
    }

    #wsus__dashboard {
        padding: 40px 0;
        background: transparent;
    }

    .dashboard-header {
        text-align: center;
        margin-bottom: 40px;
        color: white;
    }

    .dashboard-header h3 {
        font-size: 42px;
        font-weight: 800;
        margin: 0 0 10px 0;
        text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        /* background: linear-gradient(45deg, #fff, #f0f0f0); */
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .dashboard-subtitle {
        font-size: 18px;
        opacity: 0.9;
        margin-bottom: 20px;
    }

    .user-welcome {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        border-radius: 25px;
        padding: 20px 30px;
        border: 1px solid rgba(255,255,255,0.2);
        display: inline-block;
        margin-bottom: 30px;
    }

    .dashboard_content {
        background: white;
        border-radius: 25px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        padding: 0;
        overflow: hidden;
        position: relative;
    }

    .dashboard_content::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
        background-size: 200% 100%;
        animation: gradient-slide 3s linear infinite;
    }

    @keyframes gradient-slide {
        0% { background-position: 0% 0%; }
        100% { background-position: 200% 0%; }
    }

    .wsus__dashboard {
        padding: 50px 40px;
    }

    .dashboard-cards-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-top: 20px;
    }

    .dashboard-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 30px;
        color: white;
        text-decoration: none;
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        position: relative;
        overflow: hidden;
        display: block;
        min-height: 180px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .dashboard-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
        animation: float 20s infinite linear;
        pointer-events: none;
    }

    @keyframes float {
        0% { transform: translateX(0) translateY(0) rotate(0deg); }
        100% { transform: translateX(-60px) translateY(-60px) rotate(360deg); }
    }

    .dashboard-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 25px 50px rgba(102, 126, 234, 0.3);
        text-decoration: none;
        color: white;
    }

    .dashboard-card:hover::after {
        opacity: 1;
    }

    .dashboard-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
        pointer-events: none;
    }

    .card-icon {
        font-size: 48px;
        margin-bottom: 20px;
        display: block;
        opacity: 0.9;
        position: relative;
        z-index: 2;
        background: rgba(255,255,255,0.2);
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }

    .dashboard-card:hover .card-icon {
        background: rgba(255,255,255,0.3);
        transform: scale(1.1) rotate(5deg);
    }

    .card-content {
        position: relative;
        z-index: 2;
    }

    .card-title {
        font-size: 16px;
        font-weight: 600;
        margin: 0 0 10px 0;
        text-transform: capitalize;
        opacity: 0.9;
    }

    .card-number {
        font-size: 32px;
        font-weight: 800;
        margin: 0;
        text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }

    .card-subtitle {
        font-size: 12px;
        opacity: 0.7;
        margin-top: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Individual card colors */
    .card-orders {
        background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
    }

    .card-orders:hover {
        box-shadow: 0 25px 50px rgba(76, 175, 80, 0.3);
    }

    .card-complete {
        background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
    }

    .card-complete:hover {
        box-shadow: 0 25px 50px rgba(33, 150, 243, 0.3);
    }

    .card-reviews {
        background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);
    }

    .card-reviews:hover {
        box-shadow: 0 25px 50px rgba(255, 152, 0, 0.3);
    }

    .card-wishlist {
        background: linear-gradient(135deg, #E91E63 0%, #C2185B 100%);
    }

    .card-wishlist:hover {
        box-shadow: 0 25px 50px rgba(233, 30, 99, 0.3);
    }

    .card-profile {
        background: linear-gradient(135deg, #9C27B0 0%, #7B1FA2 100%);
    }

    .card-profile:hover {
        box-shadow: 0 25px 50px rgba(156, 39, 176, 0.3);
    }

    /* Quick Actions */
    .quick-actions {
        margin-top: 40px;
        text-align: center;
    }

    .quick-actions h4 {
        color: #2c3e50;
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 25px;
    }

    .action-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .action-btn {
        background: white;
        color: #667eea;
        border: 2px solid #667eea;
        padding: 12px 25px;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .action-btn:hover {
        background: #667eea;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    }

    /* Stats Overview */
    .stats-overview {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 30px;
        margin-top: 40px;
        border: 1px solid #e9ecef;
    }

    .stats-title {
        color: #2c3e50;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 20px;
        text-align: center;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 20px;
    }

    .stat-item {
        text-align: center;
        padding: 20px;
        background: white;
        border-radius: 10px;
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .stat-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .stat-value {
        font-size: 24px;
        font-weight: 700;
        color: #667eea;
        margin: 0;
    }

    .stat-label {
        font-size: 14px;
        color: #6c757d;
        margin-top: 5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .dashboard-header h3 {
            font-size: 32px;
        }

        .wsus__dashboard {
            padding: 30px 20px;
        }

        .dashboard-cards-container {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .dashboard-card {
            padding: 25px 20px;
            min-height: 160px;
        }

        .card-icon {
            width: 60px;
            height: 60px;
            font-size: 36px;
        }

        .card-number {
            font-size: 28px;
        }

        .action-buttons {
            flex-direction: column;
            align-items: center;
        }

        .action-btn {
            width: 100%;
            max-width: 250px;
            justify-content: center;
        }
    }

    /* Animations */
    .fade-in {
        animation: fadeInUp 0.8s ease-out;
    }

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

    .slide-in {
        animation: slideInLeft 0.6s ease-out;
    }

    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* Pulse animation for numbers */
    .pulse-number {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    /* Loading skeleton */
    .loading-card {
        background: linear-gradient(90deg, #f1f3f4 25%, rgba(241, 243, 244, 0.5) 50%, #f1f3f4 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
        border-radius: 20px;
        height: 180px;
    }

    @keyframes loading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
</style>

<!-- <section id="wsus__breadcrumb">
    <div class="wsus_breadcrumb_overlay">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h4><i class="fas fa-tachometer-alt me-2"></i>User Dashboard</h4>
                    <ul>
                        <li><a href="{{route('home')}}"><i class="fas fa-home"></i> Home</a></li>
                        <li><a href="#">Dashboard</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section> -->

<section id="wsus__dashboard">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-3 col-xxl-3 col-lg-3">
                @include('frontend.dashboard.layouts.sidebar')
            </div>
            <div class="col-xl-9 col-xxl-9 col-lg-9">
                <!-- Dashboard Header -->
                <!-- <div class="dashboard-header fade-in">
                    <h3 style="background-color:#000;">Welcome Back!</h3>
                    <p class="dashboard-subtitle">Here's an overview of your account activity</p>
                    <div class="user-welcome">
                        <i class="fas fa-user-circle me-2"></i>
                        Dashboard Overview
                    </div>
                </div> -->

                <div class="dashboard_content slide-in">
                    <div class="wsus__dashboard">
                        <!-- Main Dashboard Cards -->
                        <div class="dashboard-cards-container">
                            <!-- Total Orders Card -->
                            <a href="{{route('user.orders.index')}}" class="dashboard-card card-orders">
                                <div class="card-icon">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <div class="card-content">
                                    <p class="card-title">Total Orders</p>
                                    <h4 class="card-number pulse-number">{{$totalOrder}}</h4>
                                    <div class="card-subtitle">All time orders</div>
                                </div>
                            </a>

                            <!-- Complete Orders Card -->
                            <a href="{{route('user.orders.index')}}" class="dashboard-card card-complete">
                                <div class="card-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="card-content">
                                    <p class="card-title">Completed</p>
                                    <h4 class="card-number pulse-number">{{$completeOrder}}</h4>
                                    <div class="card-subtitle">Successfully delivered</div>
                                </div>
                            </a>

                            <!-- Reviews Card -->
                            <a href="{{route('user.review.index')}}" class="dashboard-card card-reviews">
                                <div class="card-icon">
                                    <i class="fas fa-star"></i>
                                </div>
                                <div class="card-content">
                                    <p class="card-title">Reviews</p>
                                    <h4 class="card-number pulse-number">{{$reviews}}</h4>
                                    <div class="card-subtitle">Product reviews</div>
                                </div>
                            </a>

                            <!-- Wishlist Card -->
                            <a href="{{route('user.wishlist.index')}}" class="dashboard-card card-wishlist">
                                <div class="card-icon">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <div class="card-content">
                                    <p class="card-title">Wishlist</p>
                                    <h4 class="card-number pulse-number">{{$wishlist}}</h4>
                                    <div class="card-subtitle">Saved items</div>
                                </div>
                            </a>

                            <!-- Profile Card -->
                            <a href="{{route('user.profile')}}" class="dashboard-card card-profile">
                                <div class="card-icon">
                                    <i class="fas fa-user-cog"></i>
                                </div>
                                <div class="card-content">
                                    <p class="card-title">Profile</p>
                                    <h4 class="card-number">•••</h4>
                                    <div class="card-subtitle">Account settings</div>
                                </div>
                            </a>
                        </div>

                        <!-- Quick Actions -->
                        <div class="quick-actions">
                            <h4><i class="fas fa-bolt me-2"></i>Quick Actions</h4>
                            <div class="action-buttons">
                                <a href="{{route('home')}}" class="action-btn">
                                    <i class="fas fa-shopping-bag"></i>
                                    Continue Shopping
                                </a>
                                <a href="{{route('user.orders.index')}}" class="action-btn">
                                    <i class="fas fa-truck"></i>
                                    Track Orders
                                </a>
                                <a href="{{route('user.profile')}}" class="action-btn">
                                    <i class="fas fa-edit"></i>
                                    Edit Profile
                                </a>
                                <a href="{{route('user.address.index')}}" class="action-btn">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Manage Addresses
                                </a>
                            </div>
                        </div>

                        <!-- Stats Overview -->
                        <div class="stats-overview">
                            <h4 class="stats-title"><i class="fas fa-chart-line me-2"></i>Account Statistics</h4>
                            <div class="stats-grid">
                                <div class="stat-item">
                                    <div class="stat-value">{{round(($completeOrder / max($totalOrder, 1)) * 100)}}%</div>
                                    <div class="stat-label">Success Rate</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value">{{$reviews}}</div>
                                    <div class="stat-label">Reviews Given</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value">{{$wishlist}}</div>
                                    <div class="stat-label">Items Saved</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value">{{date('M Y')}}</div>
                                    <div class="stat-label">Member Since</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animate numbers on load
    const numbers = document.querySelectorAll('.card-number');
    numbers.forEach(number => {
        const target = parseInt(number.textContent);
        if (!isNaN(target)) {
            animateNumber(number, 0, target, 1000);
        }
    });

    // Number animation function
    function animateNumber(element, start, end, duration) {
        const range = end - start;
        const increment = end > start ? 1 : -1;
        const stepTime = Math.abs(Math.floor(duration / range));
        let current = start;
        
        const timer = setInterval(() => {
            current += increment;
            element.textContent = current;
            if (current === end) {
                clearInterval(timer);
            }
        }, stepTime);
    }

    // Add click animation to cards
    const dashboardCards = document.querySelectorAll('.dashboard-card');
    dashboardCards.forEach(card => {
        card.addEventListener('click', function(e) {
            // Create ripple effect
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.style.position = 'absolute';
            ripple.style.background = 'rgba(255,255,255,0.3)';
            ripple.style.borderRadius = '50%';
            ripple.style.transform = 'scale(0)';
            ripple.style.animation = 'ripple 0.6s linear';
            ripple.style.pointerEvents = 'none';
            
            this.style.position = 'relative';
            this.style.overflow = 'hidden';
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });

    // Stagger animation for cards
    dashboardCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Add hover sound effect (optional)
    dashboardCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            // You can add a subtle sound effect here
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Auto-refresh stats (optional)
    setInterval(() => {
        // You can add logic to refresh stats here
        console.log('Refreshing dashboard stats...');
    }, 60000); // Refresh every minute
});

// Add ripple animation CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
</script>
@endsection