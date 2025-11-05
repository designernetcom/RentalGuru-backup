  <!-- Header -->
      <header id="header" class="header-default" style="background-color:#fff;">
        <div class="main-header">
          <div class="container">
            <div class="row wrapper-header align-items-center">
                       <div class="col-xl-3 col-md-4 col-8 text-center">
                <a href="{{url('/')}}" class="logo-header">
                  <img src="{{ asset('frontend/assets/images/logo/rental-guru.png') }}" alt="logo" class="logo" />
                </a>
              </div>
              <div class="col-xl-4 d-none d-xl-block">
                <nav class="box-navigation text-center">
                  <ul class="box-nav-ul justify-content-start">
                     <img src="{{ asset('frontend/assets/images/icon/location(2).jpg') }}" style="height: 35px;"/> 
              <li class="nav-cart">
                <a
                  href="#shoppingCart1"
                  data-bs-toggle="modal"
                  class="nav-icon-item text-white"
                >
                
                  <div class="delivery-info" style="font-size: 12px; color: #000; margin-top: 5px;">
                    Delivery To<br>   <span style="color: #000; font-size: 10px">
                      {{ isset($address) && !empty($address->zip) ? $address->zip : '411001' }}
                  </span>
                  </div>
                </a>
              </li>
                     <li class="menu-item">
                      <a href="{{route('products.buy')}}" class="item-link "
                        > <img src="{{ asset('frontend/assets/images/icon/download.png') }}"  style="height: 30px;"/> BUY<i class="icon icon-down"></i
                      ></a>
                      <div class="sub-menu mega-menu mega-menu-1">
                        <div class="container">
                          <div class="row-demo-1">
                            <div class="mega-menu-list">
                              <div class="mega-menu-item">
                                <div class="list-categories-inner">
                                  <div class="menu-heading text-title">
                                    <h4>Buy Furniture</h4>
                                     <p style="font-size: 17px">
                                      Own Brand New or Refurbished furniture for
                                      your homes
                                    </p>
                                    <p style="font-size: 14px">
                                      Choose from over 2000 Products
                                    </p>
                                  </div>
                                  <ul></ul>
                                  <div class="box-cate-bottom">
                                    <a
                                      href=""
                                      class="btn-line"
                                    >
                                      <span>View All Products </span>
                                      <i class="icon-arrow-up-right"></i
                                    ></a>
                                  </div>
                                </div>
                              </div>
                               <div class="mega-menu-item"></div>
                              <div class="mega-menu-item">
                                        <div class="menu-heading text-title">
                                          <a href="https://rentalguru.netcomindia.xyz/products/buy?category=sofa">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Living_Room-removebg-preview.png') }}"
                                    style="height: 50px"
                                  />
                                  <p>Sofa</p> </a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=bed">
                                    <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Bedroom-removebg-preview.png') }}"
                                    style="height: 50px"
                                  />
                                  <p> Bed </p></a>
                                </div>
                        
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=table">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/table_icon.avif') }}"
                                    style="height: 50px"
                                  />
                                  <p>Table</p></a>
                                </div>
                              </div>

                              <div class="mega-menu-item">
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=wardrobe">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Storage-removebg-preview.png') }}"
                                    style="height: 50px"
                                  />
                                  <p>Wardrobe</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=sofa">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Study-removebg-preview.png') }}"
                                    style="height: 50px"
                                  />
                                  <p>Study</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=dining-set">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Dining-removebg-preview.png') }}"
                                    style="height: 50px"
                                  />
                                  <p>Dinning Set</p></a>
                                </div>
                              </div>
                              <div class="mega-menu-item">
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=refrigerator">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/refrigarator-removebg-preview.png') }}"
                                    style="height: 50px"
                                  />
                                  <p>Refrigarotor</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=mattress">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/Mattress.avif') }}"
                                    style="height: 50px"
                                  />
                                  <p>Mattress</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=washing-machine">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/household-washing-machine-icon-13.png') }}"
                                    style="height: 50px"
                                  />
                                  <p>Washing Machine</p></a>
                                </div>
                              </div>
                                                <div class="mega-menu-item">
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=chair">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/chair_icon_v5.avif') }}"
                                    style="height: 50px"
                                  />
                                  <p>Chair</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=oven">
                                   <img
                                    src="{{ asset('frontend/assets/images/bg-icon/oven-icon-logo.avif') }}"
                                    style="height: 50px"
                                  />
                                  <p>Oven</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=tv">
                                   <img src="{{ asset('frontend/assets/images/bg-icon/smart-tv.png') }}" style="height: 50px; width: auto;" />
                                  <p>Television</p></a>
                                </div>
                              </div>
                              <div class="mega-menu-item">
                          
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </li>
                    <li class="menu-item">
                      <a href="{{route('products.rent')}}" class="item-link "
                        ><img src="{{ asset('frontend/assets/images/icon/download.png') }}"  style="height: 30px;"/> RENT<i class="icon icon-down"></i
                      ></a>
                          <div class="sub-menu mega-menu mega-menu-1">
                        <div class="container">
                          <div class="row-demo-1">
                            <div class="mega-menu-list">
                              <div class="mega-menu-item">
                                <div class="list-categories-inner">
                                  <div class="menu-heading text-title">
                                    <h4>Rent Furniture</h4>
                                     <p style="font-size: 17px">
                                      Own Brand New or Refurbished furniture for
                                      your homes
                                    </p>
                                    <p style="font-size: 14px">
                                      Choose from over 2000 Products
                                    </p>
                                  </div>
                                  <ul></ul>
                                  <div class="box-cate-bottom">
                                    <a
                                      href=""
                                      class="btn-line"
                                    >
                                      <span>View All Products </span>
                                      <i class="icon-arrow-up-right"></i
                                    ></a>
                                  </div>
                                </div>
                              </div>
                               <div class="mega-menu-item"></div>
                              <div class="mega-menu-item">
                                        <div class="menu-heading text-title">
                                          <a href="https://rentalguru.netcomindia.xyz/products/rent?category=sofa">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Living_Room-removebg-preview.png') }}"
                                    style="height: 50px"
                                  />
                                  <p>Sofa</p> </a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=bed">
                                     <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Bedroom-removebg-preview.png') }}"
                                    style="height: 50px"
                                  />
                                  <p> Bed </p></a>
                                </div>
                        
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=table">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/table_icon.avif') }}"
                                    style="height: 50px"
                                  />
                                  <p>Table</p></a>
                                </div>
                              </div>

                              <div class="mega-menu-item">
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=wardrobe">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Storage-removebg-preview.png') }}"
                                    style="height: 50px"
                                  />
                                  <p>Wardrobe</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=table">
                                   <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Study-removebg-preview.png') }}"
                                    style="height: 50px"
                                  />
                                  <p>Study</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=dining-set">
                                   <img
                                    src="{{ asset('frontend/assets/images/bg-icon/Dining-removebg-preview.png') }}"
                                    style="height: 50px"
                                  />
                                  <p>Dinning Set</p></a>
                                </div>
                              </div>
                              <div class="mega-menu-item">
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=refrigerator">
                                 <img
                                    src="{{ asset('frontend/assets/images/bg-icon/refrigarator-removebg-preview.png') }}"
                                    style="height: 50px"
                                  />
                                  <p>Refrigarotor</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=mattress">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/Mattress.avif') }}"
                                    style="height: 50px"
                                  />
                                  <p>Mattress</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=washing-machine">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/washing-machine-removebg-preview.png') }}"
                                    style="height: 50px"
                                  />
                                  <p>Washing Machine</p></a>
                                </div>
                              </div>
                                                <div class="mega-menu-item">
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=chair">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/chair_icon_v5.avif') }}"
                                    style="height: 50px"
                                  />
                                  <p>Chair</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=oven">
                                  <img
                                    src="{{ asset('frontend/assets/images/bg-icon/oven-icon-logo.avif') }}"
                                    style="height: 50px"
                                  />
                                  <p>Oven</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=tv">
                                  <img src="{{ asset('frontend/assets/images/bg-icon/smart-tv.png') }}" style="height: 50px; width: auto;" />
                                  <p>Television</p></a>
                                </div>
                              </div>
                              <div class="mega-menu-item">
                          
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </li>
                  </ul>
                </nav>
              </div>
         
     
  <!-- Search and Icons Section -->
        <div class="col-xl-4 col-md-4 col-2 d-none d-sm-block">
          <ul class="nav-icon">
            <!-- Search Form -->
            <li class="search-container">
              <form action="{{route('products.index')}}" class="modern-search-form">
                <div class="search-wrapper">
                  <input 
                    class="form-control search-input" 
                    placeholder="What are you searching for?" 
                    value="{{request()->search}}" 
                    name="search"
                  />
                  <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i>
                  </button>
                </div>
              </form>
            </li>

            <!-- User Account -->
            <li class="nav-account">
              <a href="https://rentalguru.netcomindia.xyz/login" class="nav-cart-link modern-icon-link">
                <span class="icon icon-user"></span>
              </a>
            </li>

            <!-- Wishlist -->
            <li class="nav-wishlist">
              <a href="{{route('user.wishlist.index')}}" class="nav-cart-link modern-icon-link">
                <i class="fal fa-heart"></i>
                <span id="wishlist_count" class="count-badge">
                  @if (auth()->check())
                  {{\App\Models\Wishlist::where('user_id', auth()->user()->id)->count()}}
                  @else
                  0
                  @endif
                </span>
              </a>
            </li>
          </ul>
        </div>

        <!-- Cart Section -->
        <div class="col-xl-1 col-md-4 col-2">
          <div class="nav-cart-container">
            <a class="nav-cart-link modern-icon-link" href="#">
              <i class="icon icon-cart"></i>
              <span class="count-badge">
                <span id="cart-count">{{Cart::content()->count()}}</span>
              </span>
            </a>
          </div>
        </div>

        <!-- Mobile Menu Toggle -->
        <div class="col-md-4 col-2 d-xl-none">
          <a href="#mobileMenu" class="mobile-menu modern-mobile-toggle" data-bs-toggle="offcanvas" aria-controls="mobileMenu">
            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="#000" viewBox="0 0 256 256">
              <path d="M224,128a8,8,0,0,1-8,8H40a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128ZM40,72H216a8,8,0,0,0,0-16H40a8,8,0,0,0,0,16ZM216,184H40a8,8,0,0,0,0,16H216a8,8,0,0,0,0-16Z"></path>
            </svg>
          </a>
        </div>
      </div>
    </div>
  </div>
</header>
      <!-- /Header -->

<!-- CSS for Location Sidebar -->
<style>
  /* Search Form */
.search-container {
  flex: 1;
  max-width: 400px;
}

.modern-search-form {
  width: 100%;
}

.search-wrapper {
  position: relative;
  width: 100%;
}

.search-input {
  width: 100%;
  background: rgba(255, 255, 255, 0.9);
  border: 2px solid #e2e8f0;
  border-radius: 25px;
  padding: 0.75rem 3rem 0.75rem 1.5rem;
  font-size: 0.9rem;
  transition: all 0.3s ease;
  backdrop-filter: blur(10px);
}

.search-input:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
  background: white;
  transform: translateY(-1px);
}

.search-btn {
  position: absolute;
  right: 8px;
  top: 50%;
  transform: translateY(-50%);
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border: none;
  border-radius: 50%;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  transition: all 0.3s ease;
  cursor: pointer;
}

.search-btn:hover {
  transform: translateY(-50%) scale(1.1);
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

/* Icon Links */
.modern-icon-link {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 44px;
  height: 44px;
  background: rgba(102, 126, 234, 0.1);
  border-radius: 12px;
  color: #000;
  transition: all 0.3s ease;
  text-decoration: none;
  position: relative;
}

.modern-icon-link:hover {
  background: linear-gradient(135deg, #7355b0 0%, #764ba2 100%);
  color: white;
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.modern-icon-link .icon {
  font-size: 18px;
}

/* Count Badges */
.count-badge {
  position: absolute;
  top: -8px;
  right: -8px;
  background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%);
  color: white;
  font-size: 11px;
  font-weight: 600;
  padding: 2px 6px;
  border-radius: 10px;
  min-width: 18px;
  height: 18px;
  display: flex;
  align-items: center;
  justify-content: center;
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.1); }
}

/* Cart Container */
.nav-cart-container {
  display: flex;
  justify-content: center;
}

.nav-cart-link {
  position: relative;
}

/* Mobile Toggle */
.modern-mobile-toggle {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 44px;
  height: 44px;
  background: rgba(102, 126, 234, 0.1);
  border-radius: 12px;
  transition: all 0.3s ease;
}

.modern-mobile-toggle:hover {
  background: rgba(102, 126, 234, 0.2);
  transform: translateY(-2px);
}

/* Gradient Animation */
@keyframes gradientMove {
  0%, 100% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
}

/* Menu Descriptions */
.description-large {
  font-size: 16px;
  color: #4a5568;
  margin-bottom: 0.5rem;
}

.description-small {
  font-size: 13px;
  color: #718096;
}

/* Responsive Design */
@media (max-width: 1200px) {
  .modern-nav-link {
    padding: 0.5rem 1rem;
    font-size: 0.85rem;
  }
  
  .search-input {
    font-size: 0.8rem;
    padding: 0.6rem 2.5rem 0.6rem 1rem;
  }
}
.wsus__location_sidebar {
    position: fixed;
    top: 0;
    right: -300px;
    width: 300px;
    height: 100%;
    background: #fff;
    box-shadow: -2px 0 5px rgba(0,0,0,0.2);
    padding: 20px;
    z-index: 1000;
    transition: right 0.3s ease-in-out;
}

.wsus__location_sidebar.active {
    right: 0;
}

.wsus__location_sidebar h4 {
    font-size: 20px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.wsus__location_sidebar .wsus_close_location_sidebar {
    cursor: pointer;
}

.location_list li {
    margin-bottom: 10px;
}

.location_list a {
    text-decoration: none;
    color: #333;
    font-size: 16px;
}

.location_list a:hover {
    color: #007bff;
}

.wsus__location_icon {
    cursor: pointer;
}
.logo-header img.logo {
  height: 50px !important; /* Override inline style */
}

/* Height for desktop view (md and above, 768px and up) */
@media (min-width: 768px) {
  .logo-header img.logo {
    height: 90px !important; /* Override inline style for desktop */
  }

}
@media (max-width: 768px) {
    .container {
        padding: 0px;
    }
}
</style>

<!-- JavaScript to Toggle Location Sidebar -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const locationIcon = document.querySelector('.wsus__location_icon');
    const locationSidebar = document.querySelector('.wsus__location_sidebar');
    const closeLocationSidebar = document.querySelector('.wsus_close_location_sidebar');
    
    // Open sidebar when location icon is clicked
    locationIcon.addEventListener('click', function (e) {
        e.preventDefault();
        locationSidebar.classList.add('active');
    });

    // Close sidebar when close icon is clicked
    closeLocationSidebar.addEventListener('click', function () {
        locationSidebar.classList.remove('active');
    });

    // Optional: Close sidebar when clicking outside
    document.addEventListener('click', function (e) {
        if (!locationSidebar.contains(e.target) && !locationIcon.contains(e.target)) {
            locationSidebar.classList.remove('active');
        }
    });

    // Handle location selection (example)
    const locationOptions = document.querySelectorAll('.location_option');
    locationOptions.forEach(option => {
        option.addEventListener('click', function (e) {
            e.preventDefault();
            const selectedLocation = this.getAttribute('data-location');
            console.log('Selected location:', selectedLocation);
            // Add logic to handle location selection (e.g., update user location, redirect, etc.)
            locationSidebar.classList.remove('active');
        });
    });
});
</script>
<div class="wsus__mini_cart modern-sidebar-cart">
    <!-- Header Section -->
    <div class="cart-header">
        <div class="header-content">
            <div class="cart-icon-wrapper">
                <i class="fas fa-shopping-bag cart-icon"></i>
                <span class="cart-count-badge">{{ Cart::content()->count() }}</span>
            </div>
            <div class="header-text">
                <h4 class="cart-title">Shopping Cart</h4>
                <p class="cart-subtitle">{{ Cart::content()->count() }} {{ Cart::content()->count() === 1 ? 'item' : 'items' }} in your bag</p>
            </div>
        </div>
        <button class="close-cart-btn wsus_close_mini_cart">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Cart Items Section -->
    <div class="cart-body">
        @if (Cart::content()->count() > 0)
            <ul class="mini_cart_wrapper modern-cart-list">
                @foreach (Cart::content() as $sidebarProduct)
                    <li class="cart-item" id="mini_cart_{{$sidebarProduct->rowId}}">
                        <div class="item-image-wrapper">
                            <a href="{{route('product-detail', $sidebarProduct->options->slug)}}" class="product-image-link">
                                <img src="{{asset($sidebarProduct->options->image)}}" alt="{{$sidebarProduct->name}}" class="product-image">
                            </a>
                            <button class="remove-item-btn remove_sidebar_product" data-id="{{$sidebarProduct->rowId}}" title="Remove item">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                        
                        <div class="item-details">
                            <div class="product-info">
                                <a href="{{route('product-detail', $sidebarProduct->options->slug)}}" class="product-name">
                                    {{Str::limit($sidebarProduct->name, 40)}}
                                </a>
                                
                                <div class="product-variants">
                                    @if($sidebarProduct->options->variants_total > 0)
                                        <span class="variant-info">
                                            <i class="fas fa-palette"></i>
                                            Variants: {{$settings->currency_icon}}{{$sidebarProduct->options->variants_total}}
                                        </span>
                                    @endif
                                </div>

                                <div class="quantity-info">
                                    @if($sidebarProduct->options->is_rental)
                                        <span class="rental-duration">
                                            <i class="fas fa-calendar-alt"></i>
                                            {{ucfirst(str_replace('_', ' ', $sidebarProduct->qty))}} Month Rental
                                        </span>
                                    @else
                                        <div class="quantity-controls">
                                            <button class="qty-btn minus-btn" data-rowid="{{$sidebarProduct->rowId}}">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <span class="quantity">{{$sidebarProduct->qty}}</span>
                                            <button class="qty-btn plus-btn" data-rowid="{{$sidebarProduct->rowId}}">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="price-section">
                                <div class="unit-price">{{$settings->currency_icon}}{{number_format($sidebarProduct->price, 2)}}</div>
                                @if($sidebarProduct->qty > 1 && !$sidebarProduct->options->is_rental)
                                    <div class="total-price">Total: {{$settings->currency_icon}}{{number_format($sidebarProduct->price * $sidebarProduct->qty, 2)}}</div>
                                @endif
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="empty-cart-state">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <h5 class="empty-cart-title">Your cart is empty</h5>
                <p class="empty-cart-message">Add some items to get started</p>
                <a href="{{route('home')}}" class="start-shopping-btn">
                    <i class="fas fa-arrow-left"></i>
                    Start Shopping
                </a>
            </div>
        @endif
    </div>

    <!-- Footer Section -->
    @if (Cart::content()->count() > 0)
        <div class="cart-footer">
            <!-- Promo Code Section -->
            <div class="promo-section">
                <div class="promo-input-wrapper">
                    <input type="text" class="promo-input" placeholder="Enter promo code" id="promoCode">
                    <button class="apply-promo-btn" onclick="applyPromoCode()">
                        <i class="fas fa-tag"></i>
                    </button>
                </div>
            </div>

            <!-- Subtotal Section -->
            <div class="subtotal-section">
                <div class="subtotal-row">
                    <span class="subtotal-label">Subtotal ({{ Cart::content()->count() }} items)</span>
                    <span class="subtotal-amount" id="mini_cart_subtotal">{{$settings->currency_icon}}{{getCartTotal()}}</span>
                </div>
                <div class="shipping-info">
                    <i class="fas fa-truck"></i>
                    <span>Free shipping on orders over $50</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="{{route('cart-details')}}" class="view-cart-btn">
                    <i class="fas fa-shopping-cart"></i>
                    View Cart
                </a>
                <a href="{{route('user.checkout')}}" class="checkout-btn">
                    <i class="fas fa-credit-card"></i>
                    Checkout
                </a>
            </div>

            <!-- Security Badge -->
            <div class="security-badge">
                <i class="fas fa-shield-alt"></i>
                <span>Secure Checkout</span>
            </div>
        </div>
    @endif
</div>

<style>
.modern-sidebar-cart {
    display: flex;
    flex-direction: column;
    height: 100%;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9ff 100%);
    border-radius: 0;
    box-shadow: -10px 0 30px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

/* Header Styles */
.cart-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 25px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
}

.cart-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 200px;
    height: 200px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-10px) rotate(180deg); }
}

.header-content {
    display: flex;
    align-items: center;
    gap: 15px;
    z-index: 2;
    position: relative;
}

.cart-icon-wrapper {
    position: relative;
    background: rgba(255, 255, 255, 0.2);
    padding: 12px;
    border-radius: 50%;
    backdrop-filter: blur(10px);
}

.cart-icon {
    font-size: 24px;
    color: white;
}

.cart-count-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #ff4757;
    color: white;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

.cart-title {
    font-size: 20px;
    font-weight: 700;
    margin: 0;
    color: white;
}

.cart-subtitle {
    font-size: 13px;
    margin: 0;
    opacity: 0.9;
    color: rgba(255, 255, 255, 0.8);
}

.close-cart-btn {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: white;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    z-index: 2;
    position: relative;
}

.close-cart-btn:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: rotate(90deg);
}

/* Body Styles */
.cart-body {
    flex: 1;
    overflow-y: auto;
    padding: 0;
}

.modern-cart-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.cart-item {
    display: flex;
    padding: 20px;
    border-bottom: 1px solid rgba(102, 126, 234, 0.1);
    transition: all 0.3s ease;
    position: relative;
}

.cart-item:hover {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
    transform: translateX(5px);
}

.cart-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 3px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.cart-item:hover::before {
    opacity: 1;
}

.item-image-wrapper {
    position: relative;
    margin-right: 15px;
    flex-shrink: 0;
}

.product-image-link {
    display: block;
    width: 70px;
    height: 70px;
    border-radius: 12px;
    overflow: hidden;
    position: relative;
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-image-link:hover .product-image {
    transform: scale(1.1);
}

.remove-item-btn {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #ff4757;
    color: white;
    border: none;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 10px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(255, 71, 87, 0.3);
}

.remove-item-btn:hover {
    background: #ff3742;
    transform: scale(1.1);
}

.item-details {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.product-name {
    font-size: 14px;
    font-weight: 600;
    color: #2c3e50;
    text-decoration: none;
    line-height: 1.4;
    margin-bottom: 8px;
    transition: color 0.3s ease;
}

.product-name:hover {
    color: #667eea;
}

.product-variants {
    margin-bottom: 10px;
}

.variant-info {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    color: #6c757d;
    background: rgba(102, 126, 234, 0.1);
    padding: 3px 8px;
    border-radius: 12px;
}

.quantity-info {
    margin-bottom: 8px;
}

.rental-duration {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    color: #28a745;
    background: rgba(40, 167, 69, 0.1);
    padding: 4px 10px;
    border-radius: 15px;
    font-weight: 500;
}

.quantity-controls {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #f8f9fa;
    padding: 4px;
    border-radius: 20px;
    width: fit-content;
}

.qty-btn {
    background: white;
    border: 1px solid #dee2e6;
    color: #667eea;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 11px;
    transition: all 0.3s ease;
}

.qty-btn:hover {
    background: #667eea;
    color: white;
    border-color: #667eea;
    transform: scale(1.1);
}

.quantity {
    font-weight: 600;
    color: #2c3e50;
    min-width: 20px;
    text-align: center;
    font-size: 14px;
}

.price-section {
    text-align: right;
}

.unit-price {
    font-size: 16px;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 4px;
}

.total-price {
    font-size: 12px;
    color: #6c757d;
}

/* Empty Cart State */
.empty-cart-state {
    text-align: center;
    padding: 60px 20px;
    color: #6c757d;
}

.empty-cart-icon {
    font-size: 80px;
    color: #e9ecef;
    margin-bottom: 20px;
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 20%, 53%, 80%, 100% { transform: translate3d(0,0,0); }
    40%, 43% { transform: translate3d(0,-15px,0); }
    70% { transform: translate3d(0,-7px,0); }
    90% { transform: translate3d(0,-2px,0); }
}

.empty-cart-title {
    font-size: 24px;
    font-weight: 700;
    color: #495057;
    margin-bottom: 10px;
}

.empty-cart-message {
    font-size: 16px;
    margin-bottom: 30px;
}

.start-shopping-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 12px 25px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.start-shopping-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    color: white;
    text-decoration: none;
}

/* Footer Styles */
.cart-footer {
    background: white;
    border-top: 1px solid #e9ecef;
    padding: 20px;
    margin-top: auto;
}

.promo-section {
    margin-bottom: 20px;
}

.promo-input-wrapper {
    display: flex;
    background: #f8f9fa;
    border-radius: 25px;
    padding: 3px;
    border: 1px solid #dee2e6;
}

.promo-input {
    flex: 1;
    border: none;
    background: transparent;
    padding: 10px 15px;
    font-size: 14px;
    color: #495057;
}

.promo-input:focus {
    outline: none;
}

.apply-promo-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.apply-promo-btn:hover {
    transform: scale(1.05);
}

.subtotal-section {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
    padding: 15px;
    border-radius: 12px;
    margin-bottom: 20px;
}

.subtotal-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.subtotal-label {
    font-size: 14px;
    color: #6c757d;
}

.subtotal-amount {
    font-size: 18px;
    font-weight: 700;
    color: #2c3e50;
}

.shipping-info {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: #28a745;
}

.action-buttons {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
}

.view-cart-btn,
.checkout-btn {
    flex: 1;
    padding: 12px 20px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    text-align: center;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 14px;
}

.view-cart-btn {
    background: white;
    color: #667eea;
    border: 2px solid #667eea;
}

.view-cart-btn:hover {
    background: #667eea;
    color: white;
    text-decoration: none;
    transform: translateY(-2px);
}

.checkout-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: 2px solid transparent;
}

.checkout-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    color: white;
    text-decoration: none;
}

.security-badge {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 12px;
    color: #28a745;
    background: rgba(40, 167, 69, 0.1);
    padding: 8px 15px;
    border-radius: 20px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .cart-header {
        padding: 20px 15px;
    }
    
    .header-content {
        gap: 10px;
    }
    
    .cart-title {
        font-size: 18px;
    }
    
    .cart-item {
        padding: 15px;
    }
    
    .product-image-link {
        width: 60px;
        height: 60px;
    }
    
    .action-buttons {
        flex-direction: column;
    }
}

/* Scrollbar Styling */
.cart-body::-webkit-scrollbar {
    width: 6px;
}

.cart-body::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.cart-body::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 3px;
}

.cart-body::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
}
</style>

<script>
// Quantity control functions
document.addEventListener('click', function(e) {
    if (e.target.closest('.plus-btn')) {
        const btn = e.target.closest('.plus-btn');
        const rowId = btn.dataset.rowid;
        updateQuantity(rowId, 'increase');
    }
    
    if (e.target.closest('.minus-btn')) {
        const btn = e.target.closest('.minus-btn');
        const rowId = btn.dataset.rowid;
        updateQuantity(rowId, 'decrease');
    }
});

function updateQuantity(rowId, action) {
    // Add your AJAX call to update quantity
    fetch('/cart/update-quantity', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            rowId: rowId,
            action: action
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            // Update the UI
            location.reload(); // Simple reload, you can make this more sophisticated
        }
    })
    .catch(error => console.error('Error:', error));
}

function applyPromoCode() {
    const promoCode = document.getElementById('promoCode').value;
    if (!promoCode) {
        alert('Please enter a promo code');
        return;
    }
    
    // Add your promo code logic here
    fetch('/cart/apply-promo', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            promo_code: promoCode
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Promo code applied successfully!');
            location.reload();
        } else {
            alert(data.message || 'Invalid promo code');
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>