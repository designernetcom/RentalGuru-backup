<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="">{{ $settings->site_name }}</a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href="">||</a>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-header">Dashboard</li>
            <li class="dropdown active">
                <a href="{{ route('admin.dashbaord') }}" class="nav-link"><i
                        class="fas fa-fire"></i><span>Dashboard</span></a>

            </li>
            <li class="menu-header">Ecommerce</li>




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
                <span class="notification-badge">3</span>
            </a>
        </li>

        <!-- Reviews -->
        <li>
            <a class="{{setActive(['user.review.*'])}}" href="{{route('user.review.index')}}">
                <i class="fas fa-star"></i>
                <span>Reviews</span>
            </a>
        </li>

        <!-- Wishlist -->
        <li>
            <a class="{{setActive(['user.wishlist.*'])}}" href="{{route('user.wishlist.index')}}">
                <i class="fas fa-heart"></i>
                <span>Wishlist</span>
                <span class="notification-badge">5</span>
            </a>
        </li>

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


        <!-- Home Page -->
        <li>
            <a class="home-link" href="{{url('/')}}">
                <i class="fas fa-home"></i>
                <span>Back to Store</span>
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

    </aside>
</div>
