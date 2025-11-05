<style>
    /* Modern Dashboard Sidebar Styles */

    span{
        color:#fff;
    }
    .dashboard-sidebar {
        background: linear-gradient(145deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 0;
        position: sticky;
        top: 20px;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .dashboard-sidebar::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
        animation: float 20s infinite linear;
        pointer-events: none;
    }

    @keyframes float {
        0% { transform: translateX(0) translateY(0); }
        100% { transform: translateX(-60px) translateY(-60px); }
    }

    .sidebar-header {
        padding: 25px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        text-align: center;
        position: relative;
        z-index: 2;
    }

    .user-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        border: 3px solid rgba(255,255,255,0.3);
        margin: 0 auto 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        position: relative;
    }

    .user-avatar:hover {
        transform: scale(1.05);
        border-color: rgba(255,255,255,0.6);
    }

    .user-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .user-info {
        color: white;
        text-align: center;
    }

    .user-name {
        color:#fff;
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 5px 0;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }

    .user-role {
        font-size: 12px;
        opacity: 0.8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background: rgba(255,255,255,0.2);
        padding: 4px 12px;
        border-radius: 15px;
        display: inline-block;
    }

    .close_icon {
        display: none;
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(255,255,255,0.2);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        cursor: pointer;
        z-index: 10;
        transition: all 0.3s ease;
        align-items: center;
        justify-content: center;
    }

    .close_icon:hover {
        background: rgba(255,255,255,0.3);
        transform: scale(1.1);
    }

    .close_icon i {
        color: white;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .dashboard_link {
        list-style: none;
        padding: 0;
        margin: 0;
        background: transparent !important;
        position: relative;
        z-index: 2;
    }

    .dashboard_link li {
        position: relative;
        margin: 0;
    }

    .dashboard_link li a {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px 25px;
        color: rgba(255,255,255,0.9);
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        position: relative;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    .dashboard_link li a:hover {
        color: white;
        background: rgba(255,255,255,0.1);
        padding-left: 35px;
        text-decoration: none;
    }

    .dashboard_link li a.active,
    .dashboard_link li a[class*="active"] {
        background: rgba(255,255,255,0.15);
        color: white;
        font-weight: 600;
        border-left: 4px solid #ffd700;
    }

    .dashboard_link li a.active::before,
    .dashboard_link li a[class*="active"]::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: linear-gradient(180deg, #ffd700 0%, #ffed4e 100%);
        box-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
    }

    .dashboard_link li a i {
        font-size: 16px;
        width: 20px;
        text-align: center;
        opacity: 0.8;
        transition: all 0.3s ease;
    }

    .dashboard_link li a:hover i,
    .dashboard_link li a.active i,
    .dashboard_link li a[class*="active"] i {
        opacity: 1;
        transform: scale(1.1);
    }

    /* Special styling for vendor link */
    .vendor-link {
        background: linear-gradient(135deg, rgba(40, 167, 69, 0.2) 0%, rgba(32, 134, 107, 0.2) 100%) !important;
        border: 1px solid rgba(40, 167, 69, 0.3) !important;
        border-radius: 10px !important;
        margin: 10px 15px !important;
    }

    .vendor-link:hover {
        background: linear-gradient(135deg, rgba(40, 167, 69, 0.3) 0%, rgba(32, 134, 107, 0.3) 100%) !important;
        transform: scale(1.02) !important;
        padding-left: 25px !important;
    }

    /* Logout button styling */
    .logout-section {
        padding: 20px 0;
        border-top: 1px solid rgba(255,255,255,0.1);
        margin-top: auto;
    }

    .logout-form {
        margin: 0;
    }

    .logout-link {
        background: rgba(220, 53, 69, 0.2) !important;
        border: 1px solid rgba(220, 53, 69, 0.3) !important;
        border-radius: 10px !important;
        margin: 0 15px !important;
        color: #ff6b6b !important;
    }

    .logout-link:hover {
        background: rgba(220, 53, 69, 0.3) !important;
        color: white !important;
        transform: scale(1.02) !important;
        padding-left: 35px !important;
    }

    /* Home link styling */
    .home-link {
        background: rgba(255, 215, 0, 0.2) !important;
        border: 1px solid rgba(255, 215, 0, 0.3) !important;
        border-radius: 10px !important;
        margin: 10px 15px !important;
        color: #ffd700 !important;
    }

    .home-link:hover {
        background: rgba(255, 215, 0, 0.3) !important;
        color: white !important;
        transform: scale(1.02) !important;
        padding-left: 35px !important;
    }

    /* Notification badges */
    .notification-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #ff4757;
        color: white;
        font-size: 10px;
        font-weight: 600;
        padding: 2px 6px;
        border-radius: 10px;
        min-width: 18px;
        text-align: center;
        animation: pulse-notification 2s infinite;
    }

    @keyframes pulse-notification {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    /* Mobile Responsive */
    @media (max-width: 991px) {
        .dashboard-sidebar {
            position: fixed;
            top: 0;
            left: -100%;
            width: 280px;
            height: 100vh;
            z-index: 9999;
            border-radius: 0 20px 20px 0;
            transition: left 0.3s ease;
        }

        .dashboard-sidebar.active {
            left: 0;
        }

        .close_icon {
            display: flex !important;
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 9998;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .sidebar-overlay.active {
            opacity: 1;
            visibility: visible;
        }
    }

    @media (max-width: 768px) {
        .dashboard-sidebar {
            width: 100%;
            border-radius: 0;
        }
        
        .dashboard_link li a {
            padding: 18px 25px;
            font-size: 16px;
        }
        
        .user-avatar {
            width: 70px;
            height: 70px;
        }
    }

    /* Loading state */
    .sidebar-loading {
        opacity: 0.6;
        pointer-events: none;
    }

    .sidebar-loading::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 30px;
        height: 30px;
        margin: -15px 0 0 -15px;
        border: 3px solid rgba(255,255,255,0.3);
        border-top-color: white;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        z-index: 10;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Scroll styles for long menus */
    .dashboard_link {
        max-height: calc(100vh - 200px);
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: rgba(255,255,255,0.3) transparent;
    }

    .dashboard_link::-webkit-scrollbar {
        width: 4px;
    }

    .dashboard_link::-webkit-scrollbar-track {
        background: transparent;
    }

    .dashboard_link::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.3);
        border-radius: 2px;
    }

    .dashboard_link::-webkit-scrollbar-thumb:hover {
        background: rgba(255,255,255,0.5);
    }
</style>

<div class="dashboard-sidebar" id="dashboardSidebar">
    <!-- Mobile close button -->
    <span class="close_icon" onclick="toggleSidebar()">
        <i class="far fa-bars dash_bar"></i>
        <i class="far fa-times dash_close"></i>
    </span>
    
    <!-- User Profile Header -->
    <div class="sidebar-header">
        <div class="user-avatar">
            <img src="{{Auth::user()->image ? asset(Auth::user()->image) : asset('frontend/images/ts-2.jpg')}}" 
                 alt="{{Auth::user()->name}}" 
                 onerror="this.src='{{asset('frontend/images/ts-2.jpg')}}'">
        </div>
        <div class="user-info">
            <h4 class="user-name">{{Auth::user()->name}}</h4>
            <span class="user-role">
                @if(auth()->user()->role === 'vendor')
                    <i class="fas fa-store me-1"></i>Vendor
                @else
                    <i class="fas fa-user me-1"></i>Customer
                @endif
            </span>
        </div>
    </div>
    
    <!-- Navigation Links -->
    <ul class="dashboard_link">
        <!-- Dashboard -->
        <li>
            <a class="{{setActive(['user.dashboard'])}}" href="{{route('user.dashboard')}}">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- Vendor Dashboard Link (if applicable) -->
        @if (auth()->user()->role === 'vendor')
        <li>
            <a class="vendor-link {{setActive(['vendor.dashbaord'])}}" href="{{route('vendor.dashbaord')}}">
                <i class="fas fa-store"></i>
                <span>Vendor Dashboard</span>
                <i class="fas fa-external-link-alt ms-auto" style="font-size: 12px; opacity: 0.7;"></i>
            </a>
        </li>
        @endif

        <!-- Orders -->
        <li>
            <a class="{{setActive(['user.orders.*'])}}" href="{{route('user.orders.index')}}">
                <i class="fas fa-shopping-bag"></i>
                <span>My Orders</span>
                <!-- <span class="notification-badge"></span> -->
            </a>
        </li>

        <!-- Reviews -->
        <!-- <li>
            <a class="{{setActive(['user.review.*'])}}" href="{{route('user.review.index')}}">
                <i class="fas fa-star"></i>
                <span>Reviews</span>
            </a>
        </li> -->

        <!-- Wishlist -->
        <!-- <li>
            <a class="{{setActive(['user.wishlist.*'])}}" href="{{route('user.wishlist.index')}}">
                <i class="fas fa-heart"></i>
                <span>Wishlist</span>
                <span class="notification-badge">5</span>
            </a>
        </li> -->

        <!-- Profile -->
        <li>
            <a class="{{setActive(['user.profile'])}}" href="{{route('user.profile')}}">
                <i class="fas fa-user-edit"></i>
                <span>My Profile</span>
            </a>
        </li>

        <!-- Addresses -->
        <li>
            <a class="{{setActive(['user.address.*'])}}" href="{{route('user.address.index')}}">
                <i class="fas fa-map-marker-alt"></i>
                <span>Addresses</span>
            </a>
        </li>

        <!-- Messages (if needed) -->
        {{-- <li>
            <a class="{{setActive(['user.messages.index'])}}" href="{{route('user.messages.index')}}">
                <i class="fas fa-envelope"></i>
                <span>Messages</span>
                <span class="notification-badge">2</span>
            </a>
        </li> --}}

        <!-- Support / Help -->
 
         <li><a href="{{route('product-traking.index')}}"> <i class="fas fa-life-ring"></i><span>track order</span></a></li>

        <!-- Home Page -->
        <li>
            <a class="home-link" href="{{url('/')}}">
                <i class="fas fa-home"></i>
                <span>Back to Shopping</span>
                <i class="fas fa-external-link-alt ms-auto" style="font-size: 12px; opacity: 0.7;"></i>
            </a>
        </li>

        <!-- Logout -->
        <li class="logout-section">
            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <a href="{{route('logout')}}" 
                   class="logout-link"
                   onclick="event.preventDefault(); confirmLogout(this.closest('form'));">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </form>
        </li>
    </ul>
</div>

<!-- Mobile Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- Mobile Sidebar Toggle Button (Add this to your main layout) -->
<button class="mobile-sidebar-toggle d-lg-none" onclick="toggleSidebar()" style="
    position: fixed;
    top: 20px;
    left: 20px;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    font-size: 18px;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    z-index: 9997;
    transition: all 0.3s ease;
">
    <i class="fas fa-bars"></i>
</button>

<script>
// Sidebar functionality
function toggleSidebar() {
    const sidebar = document.getElementById('dashboardSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const body = document.body;
    
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
    body.classList.toggle('sidebar-open');
    
    // Update toggle button icon
    const toggleBtn = document.querySelector('.mobile-sidebar-toggle');
    const icon = toggleBtn.querySelector('i');
    
    if (sidebar.classList.contains('active')) {
        icon.classList.remove('fa-bars');
        icon.classList.add('fa-times');
        toggleBtn.style.left = '300px';
    } else {
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
        toggleBtn.style.left = '20px';
    }
}

// Logout confirmation
function confirmLogout(form) {
    if (confirm('Are you sure you want to logout?')) {
        // Add loading state
        const sidebar = document.getElementById('dashboardSidebar');
        sidebar.classList.add('sidebar-loading');
        
        // Submit form after short delay for visual feedback
        setTimeout(() => {
            form.submit();
        }, 500);
    }
}

// Support modal (optional)
function openSupportModal() {
    // You can implement a support modal here
    alert('Support feature coming soon! Please contact us at support@' + window.location.hostname);
}

// Initialize sidebar on page load
document.addEventListener('DOMContentLoaded', function() {
    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(e) {
        const sidebar = document.getElementById('dashboardSidebar');
        const toggleBtn = document.querySelector('.mobile-sidebar-toggle');
        
        if (window.innerWidth <= 991 && 
            sidebar.classList.contains('active') && 
            !sidebar.contains(e.target) && 
            !toggleBtn.contains(e.target)) {
            toggleSidebar();
        }
    });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        const sidebar = document.getElementById('dashboardSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        
        if (window.innerWidth > 991) {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
            document.body.classList.remove('sidebar-open');
        }
    });
    
    // Add smooth scrolling for long sidebars
    const sidebarLinks = document.querySelectorAll('.dashboard_link a');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Add ripple effect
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
    
    // Update notification badges (you can make this dynamic)
    updateNotificationBadges();
});

// Function to update notification badges dynamically
function updateNotificationBadges() {
    // You can make AJAX calls here to get real notification counts
    // For now, we'll use static values
    
    // Example: Update orders badge
    // fetch('/api/user/pending-orders-count')
    //     .then(response => response.json())
    //     .then(data => {
    //         const badge = document.querySelector('.dashboard_link a[href*="orders"] .notification-badge');
    //         if (badge && data.count > 0) {
    //             badge.textContent = data.count;
    //             badge.style.display = 'block';
    //         } else if (badge) {
    //             badge.style.display = 'none';
    //         }
    //     });
}

// Add ripple animation CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
    body.sidebar-open {
        overflow: hidden;
    }
    
    @media (max-width: 991px) {
        .mobile-sidebar-toggle {
            transition: left 0.3s ease !important;
        }
    }
`;
document.head.appendChild(style);
</script>