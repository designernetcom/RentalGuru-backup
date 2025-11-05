
@extends('admin.layouts.master')

@section('content')
<style>
    .content {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        min-height: 100vh;
        padding: 20px 0;
        position: relative;
    }
   
    .content::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(148,163,184,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
        pointer-events: none;
    }
   
    .container-xxl {
        position: relative;
        z-index: 1;
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 15px;
    }
   
    .page-header {
        background: white;
        border-radius: 20px;
        padding: 24px 32px;
        margin-bottom: 30px;
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08);
        border-left: 5px solid #3b82f6;
        position: relative;
        overflow: hidden;
    }
   
    .page-header::after {
        content: "";
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        border-radius: 50%;
        transform: translate(30px, -30px);
        opacity: 0.1;
    }
   
    .dashboard-title {
        color: #1e293b;
        font-size: 32px;
        font-weight: 800;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 16px;
        position: relative;
        z-index: 2;
    }
   
    .dashboard-title::before {
        content: "📊";
        font-size: 36px;
        animation: bounce 2s infinite;
    }
   
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
        40% { transform: translateY(-10px); }
        60% { transform: translateY(-5px); }
    }
   
    .welcome-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 24px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
        transition: all 0.3s ease;
        animation: fadeInUp 0.8s ease;
    }
   
    .welcome-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 50px rgba(102, 126, 234, 0.4);
    }
   
    .welcome-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><defs><pattern id="stars" width="40" height="40" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="5" cy="5" r="1" fill="rgba(255,255,255,0.05)"/><circle cx="35" cy="10" r="1" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="200" height="200" fill="url(%23stars)"/></svg>');
        opacity: 0.3;
    }
   
    .card-body {
        position: relative;
        z-index: 2;
        padding: 40px;
    }
   
    .brand-label {
        color: rgba(255, 255, 255, 0.9);
        font-size: 16px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
   
    .brand-label::before {
        content: "🛒";
        font-size: 20px;
    }
   
    .welcome-message {
        color: white;
        font-size: 28px;
        font-weight: 700;
        margin: 0;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        line-height: 1.3;
    }
   
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
        margin-top: 40px;
    }
   
    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 4px 25px rgba(0, 0, 0, clinic);
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        text-decoration: none;
        color: inherit;
    }
   
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 35px rgba(0, 0, 0, 0.12);
    }
   
    .stat-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--card-color);
        transition: height 0.3s ease;
    }
   
    .stat-card:hover::before {
        height: 8px;
    }
   
    .stat-card.blue { --card-color: linear-gradient(90deg, #3b82f6, #1d4ed8); }
    .stat-card.green { --card-color: linear-gradient(90deg, #10b981, #059669); }
    .stat-card.red { --card-color: linear-gradient(90deg, #ef4444, #b91c1c); }
    .stat-card.yellow { --card-color: linear-gradient(90deg, #f59e0b, #d97706); }
    .stat-card.teal { --card-color: linear-gradient(90deg, #14b8a6, #0d9488); }
   
    .stat-icon {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        background: var(--card-color);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
   
    .stat-icon svg {
        width: 32px;
        height: 32px;
        color: white;
    }
   
    .stat-label {
        color: #6b7280;
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }
   
    .stat-value {
        color: #1f2937;
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 8px;
        font-family: 'Arial', sans-serif;
    }
   
    .stat-description {
        color: #6b7280;
        font-size: 14px;
        line-height: 1.5;
    }
   
    .quick-actions {
        margin-top: 40px;
    }
   
    .section-title {
        color: #1e293b;
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
   
    .section-title::before {
        content: "⚡";
        font-size: 28px;
    }
   
    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }
   
    .action-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
        text-decoration: none;
        color: inherit;
    }
   
    .action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        text-decoration: none;
        color: inherit;
    }
   
    .action-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        background: var(--action-color);
    }
   
    .action-card.orders { --action-color: linear-gradient(135deg, #3b82f6, #1d4ed8); }
    .action-card.pending { --action-color: linear-gradient(135deg, #10b981, #059669); }
    .action-card.canceled { --action-color: linear-gradient(135deg, #ef4444, #b91c1c); }
    .action-card.delivered { --action-color: linear-gradient(135deg, #f59e0b, #d97706); }
    .action-card.reviews { --action-color: linear-gradient(135deg, #14b8a6, #0d9488); }
    .action-card.brands { --action-color: linear-gradient(135deg, #8b5cf6, #7c3aed); }
    .action-card.categories { --action-color: linear-gradient(135deg, #f472b6, #db2777); }
    .action-card.blogs { --action-color: linear-gradient(135deg, #f59e0b, #d97706); }
    .action-card.subscribers { --action-color: linear-gradient(135deg, #3b82f6, #1d4ed8); }
    .action-card.vendors { --action-color: linear-gradient(135deg, #10b981, #059669); }
    .action-card.users { --action-color: linear-gradient(135deg, #14b8a6, #0d9488); }
   
    .action-icon svg {
        width: 24px;
        height: 24px;
        color: white;
    }
   
    .action-title {
        color: #1f2937;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 4px;
    }
   
    .action-description {
        color: #6b7280;
        font-size: 12px;
    }
   
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
   
    .welcome-card { animation: fadeInUp 0.8s ease; }
    .stat-card:nth-child(1) { animation: fadeInUp 0.8s ease 0.1s both; }
    .stat-card:nth-child(2) { animation: fadeInUp 0.8s ease 0.2s both; }
    .stat-card:nth-child(3) { animation: fadeInUp 0.8s ease 0.3s both; }
    .stat-card:nth-child(4) { animation: fadeInUp 0.8s ease 0.4s both; }
    .stat-card:nth-child(5) { animation: fadeInUp 0.8s ease 0.5s both; }
    .stat-card:nth-child(6) { animation: fadeInUp 0.8s ease 0.6s both; }
    .stat-card:nth-child(7) { animation: fadeInUp 0.8s ease 0.7s both; }
    .stat-card:nth-child(8) { animation: fadeInUp 0.8s ease 0.8s both; }
    .stat-card:nth-child(9) { animation: fadeInUp 0.8s ease 0.9s both; }
    .stat-card:nth-child(10) { animation: fadeInUp 0.8s ease 1.0s both; }
    .stat-card:nth-child(11) { animation: fadeInUp 0.8s ease 1.1s both; }
    .stat-card:nth-child(12) { animation: fadeInUp 0.8s ease 1.2s both; }
   
    @media (prefers-reduced-motion: reduce) {
        .dashboard-title::before, .welcome-card, .stat-card {
            animation: none;
        }
    }
   
    @media (max-width: 768px) {
        .dashboard-title { font-size: 24px; }
        .welcome-message { font-size: 22px; }
        .card-body { padding: 30px 24px; }
        .stat-card { padding: 24px; }
        .stat-value { font-size: 28px; }
        .stats-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="content">
    <div class="container-xxl">
        <div class="page-header">
            <h4 class="dashboard-title">Dashboard</h4>
        </div>
        <div class="row">
            <div class="col-md-12 col-xl-12">
                <div class="row g-3">
                    <div class="col-md-12 col-xl-12">
                        <div class="card welcome-card">
                            <div class="card-body">
                                <div class=""></div>
                                <div class=" brand-label welcome-message">Welcome, {{ auth()->user()->name }}!</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="stats-grid">
            <a href="{{ route('admin.order.index') }}" class="stat-card blue">
                <div class="stat-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18M9 12h6m-3 3v-6m-9 9h18"></path>
                    </svg>
                </div>
                <div class="stat-label">Today's Orders</div>
                <div class="stat-value">{{ $todaysOrder }}</div>
                <div class="stat-description">Orders placed today</div>
            </a>
            <a href="{{ route('admin.pending-orders') }}" class="stat-card green">
                <div class="stat-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="stat-label">Today's Pending Orders</div>
                <div class="stat-value">{{ $todaysPendingOrder }}</div>
                <div class="stat-description">Orders awaiting processing</div>
            </a>
            <a href="{{ route('admin.order.index') }}" class="stat-card blue">
                <div class="stat-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18M9 12h6m-3 3v-6m-9 9h18"></path>
                    </svg>
                </div>
                <div class="stat-label">Total Orders</div>
                <div class="stat-value">{{ $totalOrders }}</div>
                <div class="stat-description">All orders to date</div>
            </a>
            <a href="{{ route('admin.pending-orders') }}" class="stat-card green">
                <div class="stat-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="stat-label">Total Pending Orders</div>
                <div class="stat-value">{{ $totalPendingOrders }}</div>
                <div class="stat-description">All pending orders</div>
            </a>
            <a href="{{ route('admin.canceled-orders') }}" class="stat-card red">
                <div class="stat-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
                <div class="stat-label">Total Canceled Orders</div>
                <div class="stat-value">{{ $totalCanceledOrders }}</div>
                <div class="stat-description">Orders canceled to date</div>
            </a>
            <a href="{{ route('admin.delivered-orders') }}" class="stat-card yellow">
                <div class="stat-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <div class="stat-label">Total Completed Orders</div>
                <div class="stat-value">{{ $totalCompleteOrders }}</div>
                <div class="stat-description">Orders successfully delivered</div>
            </a>
            <a href="#" class="stat-card teal">
                <div class="stat-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
                <div class="stat-label">Today's Earnings</div>
                <div class="stat-value">{{ $settings->currency_icon }}{{ $todaysEarnings }}</div>
                <div class="stat-description">Revenue generated today</div>
            </a>
            <a href="#" class="stat-card teal">
                <div class="stat-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
                <div class="stat-label">This Month's Earnings</div>
                <div class="stat-value">{{ $settings->currency_icon }}{{ $monthEarnings }}</div>
                <div class="stat-description">Revenue this month</div>
            </a>
            <a href="#" class="stat-card teal">
                <div class="stat-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
                <div class="stat-label">This Year's Earnings</div>
                <div class="stat-value">{{ $settings->currency_icon }}{{ $yearEarnings }}</div>
                <div class="stat-description">Revenue this year</div>
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="stat-card yellow">
                <div class="stat-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.783-.57-.38-1.81.588-1.81h4.915a1 1 0 00.95-.69l1.519-4.674z"></path>
                    </svg>
                </div>
                <div class="stat-label">Total Reviews</div>
                <div class="stat-value">{{ $totalReview }}</div>
                <div class="stat-description">Customer reviews received</div>
            </a>
            <a href="{{ route('admin.brand.index') }}" class="stat-card blue">
                <div class="stat-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485"></path>
                    </svg>
                </div>
                <div class="stat-label">Total Brands</div>
                <div class="stat-value">{{ $totalBrands }}</div>
                <div class="stat-description">Available brands</div>
            </a>
            <a href="{{ route('admin.category.index') }}" class="stat-card green">
                <div class="stat-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                    </svg>
                </div>
                <div class="stat-label">Total Categories</div>
                <div class="stat-value">{{ $totalCategories }}</div>
                <div class="stat-description">Product categories</div>
            </a>
            <a href="{{ route('admin.blog.index') }}" class="stat-card yellow">
                <div class="stat-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <div class="stat-label">Total Blogs</div>
                <div class="stat-value">{{ $totalBlogs }}</div>
                <div class="stat-description">Published blog posts</div>
            </a>
            <a href="{{ route('admin.subscribers.index') }}" class="stat-card blue">
                <div class="stat-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="stat-label">Total Subscribers</div>
                <div class="stat-value">{{ $totalSubscriber }}</div>
                <div class="stat-description">Newsletter subscribers</div>
            </a>
            <a href="{{ route('admin.vendor-list.index') }}" class="stat-card green">
                <div class="stat-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13.5 4.5a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
                <div class="stat-label">Total Vendors</div>
                <div class="stat-value">{{ $totalVendors }}</div>
                <div class="stat-description">Registered vendors</div>
            </a>
            <a href="{{ route('admin.customer.index') }}" class="stat-card teal">
                <div class="stat-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13.5 4.5a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
                <div class="stat-label">Total Users</div>
                <div class="stat-value">{{ $totalUsers }}</div>
                <div class="stat-description">Registered customers</div>
            </a>
        </div>
        <div class="quick-actions">
            <h2 class="section-title">Quick Actions</h2>
            <div class="actions-grid">
                <a href="{{ route('admin.order.index') }}" class="action-card orders">
                    <div class="action-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18M9 12h6m-3 3v-6m-9 9h18"></path>
                        </svg>
                    </div>
                    <div class="action-title">Manage Orders</div>
                    <div class="action-description">View and manage all orders</div>
                </a>
                <a href="{{ route('admin.pending-orders') }}" class="action-card pending">
                    <div class="action-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="action-title">Pending Orders</div>
                    <div class="action-description">Manage pending orders</div>
                </a>
                <a href="{{ route('admin.canceled-orders') }}" class="action-card canceled">
                    <div class="action-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <div class="action-title">Canceled Orders</div>
                    <div class="action-description">View canceled orders</div>
                </a>
                <a href="{{ route('admin.delivered-orders') }}" class="action-card delivered">
                    <div class="action-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="action-title">Delivered Orders</div>
                    <div class="action-description">View completed orders</div>
                </a>
                <a href="{{ route('admin.reviews.index') }}" class="action-card reviews">
                    <div class="action-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.783-.57-.38-1.81.588-1.81h4.915a1 1 0 00.95-.69l1.519-4.674z"></path>
                        </svg>
                    </div>
                    <div class="action-title">Manage Reviews</div>
                    <div class="action-description">View and manage reviews</div>
                </a>
                <a href="{{ route('admin.brand.index') }}" class="action-card brands">
                    <div class="action-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485"></path>
                        </svg>
                    </div>
                    <div class="action-title">Manage Brands</div>
                    <div class="action-description">Add and edit brands</div>
                </a>
                <a href="{{ route('admin.category.index') }}" class="action-card categories">
                    <div class="action-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                        </svg>
                    </div>
                    <div class="action-title">Manage Categories</div>
                    <div class="action-description">Add and edit categories</div>
                </a>
                <a href="{{ route('admin.blog.index') }}" class="action-card blogs">
                    <div class="action-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <div class="action-title">Manage Blogs</div>
                    <div class="action-description">Add and edit blog posts</div>
                </a>
                <a href="{{ route('admin.subscribers.index') }}" class="action-card subscribers">
                    <div class="action-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="action-title">Manage Subscribers</div>
                    <div class="action-description">View and manage subscribers</div>
                </a>
                <a href="{{ route('admin.vendor-list.index') }}" class="action-card vendors">
                    <div class="action-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13.5 4.5a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                    </div>
                    <div class="action-title">Manage Vendors</div>
                    <div class="action-description">View and manage vendors</div>
                </a>
                <a href="{{ route('admin.customer.index') }}" class="action-card users">
                    <div class="action-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13.5 4.5a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                    </div>
                    <div class="action-title">Manage Users</div>
                    <div class="action-description">View and manage customers</div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
