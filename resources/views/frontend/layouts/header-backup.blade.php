  <!-- Header -->
      <header id="header" class="header-default" style="background-color:#1B4D3E
;">
        <div class="main-header">
          <div class="container-full">
            <div class="row wrapper-header align-items-center">
                       <div class="col-xl-3 col-md-4 col-8 ">
                <a href="{{url('/')}}" class="logo-header">
                  <img src="{{ asset('frontend/assets/images/logo/logo_updated.png') }}" alt="logo" class="logo"  />
                </a>
              </div>
              <div class="col-xl-4 d-none d-xl-block">
                <nav class="box-navigation text-center">
                  <ul class="box-nav-ul justify-content-start">
                     <img src="{{ asset('frontend/assets/images/icon/Location.png') }}" style="height: 30px;" /> 
              <li class="nav-cart">
                <a
                  href="#shoppingCart1"
                  data-bs-toggle="modal"
                  class="nav-icon-item text-white"
                >
                
                  <div class="delivery-info" style="font-size: 12px; color: #fff; margin-top: 5px;">
                    Delivery To<br>   <span style="color: #fff; font-size: 10px">
                      {{ isset($address) && !empty($address->zip) ? $address->zip : '411001' }}
                  </span>
                  </div>
                </a>
              </li>
                     <li class="menu-item">
                      <a href="{{route('products.buy')}}" class="item-link text_white"
                        > <img src="{{ asset('frontend/assets/images/icon/buy.png') }}"  style="height: 25px;"/> Buy<i class="icon icon-down"></i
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
                                      href="shop-default.html"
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
                                    src="{{ asset('frontend/assets/images/icon/Living Room.avif') }}"
                                    style="height: 60px"
                                  />
                                  <p>Sofa</p> </a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=bed">
                                    <img
                                    src="{{ asset('frontend/assets/images/icon/Bedroom.avif') }}"
                                    style="height: 60px"
                                  />
                                  <p> Bed </p></a>
                                </div>
                        
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=table">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/table_icon.avif') }}"
                                    style="height: 60px"
                                  />
                                  <p>Table</p></a>
                                </div>
                              </div>

                              <div class="mega-menu-item">
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=wardrobe">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/Storage.avif') }}"
                                    style="height: 60px"
                                  />
                                  <p>Wardrobe</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=sofa">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/study.jpg') }}"
                                    style="height: 60px"
                                  />
                                  <p>Study</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=dining-set">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/Dining.avif') }}"
                                    style="height: 60px"
                                  />
                                  <p>Dinning Set</p></a>
                                </div>
                              </div>
                              <div class="mega-menu-item">
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=refrigerator">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/refrigarator.jpg') }}"
                                    style="height: 60px"
                                  />
                                  <p>Refrigarotor</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=mattress">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/Mattress.avif') }}"
                                    style="height: 60px"
                                  />
                                  <p>Mattress</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=washing-machine">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/washing-machine.jpg') }}"
                                    style="height: 60px"
                                  />
                                  <p>Washing Machine</p></a>
                                </div>
                              </div>
                                                <div class="mega-menu-item">
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=chair">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/chair_icon_v5.avif') }}"
                                    style="height: 60px"
                                  />
                                  <p>Chair</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=oven">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/Mattress.avif') }}"
                                    style="height: 60px"
                                  />
                                  <p>Oven</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/buy?category=tv">
                                  <img
                                    src="{{ asset('frontend/assets/images/payment/7009502430 (1).avif') }}"
                                    style="height: 60px"
                                  />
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
                      <a href="{{route('products.rent')}}" class="item-link text_white"
                        ><img src="{{ asset('frontend/assets/images/icon/rent.png') }}"  style="height: 25px;"/> RENT<i class="icon icon-down"></i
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
                                      href="shop-default.html"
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
                                    src="{{ asset('frontend/assets/images/icon/Living Room.avif') }}"
                                    style="height: 60px"
                                  />
                                  <p>Sofa</p> </a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=bed">
                                    <img
                                    src="{{ asset('frontend/assets/images/icon/Bedroom.avif') }}"
                                    style="height: 60px"
                                  />
                                  <p> Bed </p></a>
                                </div>
                        
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=table">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/table_icon.avif') }}"
                                    style="height: 60px"
                                  />
                                  <p>Table</p></a>
                                </div>
                              </div>

                              <div class="mega-menu-item">
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=wardrobe">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/Storage.avif') }}"
                                    style="height: 60px"
                                  />
                                  <p>Wardrobe</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=table">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/study.jpg') }}"
                                    style="height: 60px"
                                  />
                                  <p>Study</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=dining-set">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/Dining.avif') }}"
                                    style="height: 60px"
                                  />
                                  <p>Dinning Set</p></a>
                                </div>
                              </div>
                              <div class="mega-menu-item">
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=refrigerator">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/refrigarator.jpg') }}"
                                    style="height: 60px"
                                  />
                                  <p>Refrigarotor</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=mattress">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/Mattress.avif') }}"
                                    style="height: 60px"
                                  />
                                  <p>Mattress</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=washing-machine">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/washing-machine.jpg') }}"
                                    style="height: 60px"
                                  />
                                  <p>Washing Machine</p></a>
                                </div>
                              </div>
                                                <div class="mega-menu-item">
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=chair">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/chair_icon_v5.avif') }}"
                                    style="height: 60px"
                                  />
                                  <p>Chair</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=oven">
                                  <img
                                    src="{{ asset('frontend/assets/images/icon/Mattress.avif') }}"
                                    style="height: 60px"
                                  />
                                  <p>Oven</p></a>
                                </div>
                                <div class="menu-heading text-title">
                                  <a href="https://rentalguru.netcomindia.xyz/products/rent?category=tv">
                                  <img
                                    src="{{ asset('frontend/assets/images/payment/7009502430 (1).avif') }}"
                                    style="height: 60px"
                                  />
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
         
     

                <div class="col-xl-4 col-md-4 col-2 d-none d-sm-block">
                <ul class="nav-icon ">
                    
                   {{-- <form action="{{route('products.index')}}" style="border-radius: 10px" class="form-controll">
                        <input type="text" placeholder="Search..." name="search" value="{{request()->search}}">
                        <button type="submit"></button>
                    </form> --}}
                    
                    
                          <li>
                    <a  
                     
                      
                      class=" d-none	d-xl-block" 
                    >
                    <form action="{{route('products.index')}}" style="border-radius: 10px" class="form-controll">
                       
                        <input class="form-control" style="border-radius: 15px;padding: 10px 45px 10px 45px;" placeholder="What are you searching for" value="{{request()->search}}"  />
                        <button type="submit"></button>
                    </form>
                    
                      
                    </a>
                  </li>
                                   <li class="nav-account text-white">
                    <a href="https://rentalguru.netcomindia.xyz/login" class="nav-icon-item text-white">
                      <span class="icon icon-user" style="color: #fff;font-size:22px"></span>
                    </a>
                  </li>
                  <li><a href="{{route('user.wishlist.index')}}" style="color: #fff;font-size:25px;"><i class="fal fa-heart" ></i><span id="wishlist_count" style="color: #fff">
                            @if (auth()->check())
                            {{\App\Models\Wishlist::where('user_id', auth()->user()->id)->count()}}
                            @else
                            0
                            @endif
                        </span></a></li>
                        {{-- <li><a href="compare.html"><i class="fal fa-random"></i><span>03</span></a></li> --}}
                      
                  {{-- <li class="nav-cart">
                    <a
                      href="#shoppingCart"
                      data-bs-toggle="modal"
                      class="nav-icon-item text-white"style="color: #fff;font-size:22px;"
                    >
                      <span class="icon icon-cart"></span>
                      <span class="count-box text-button-small">1</span></a
                    >
                  </li> --}}
           
                             {{-- <li class="nav-cart">
  <a
    href="#"
 
    class="nav-icon-item text-white"
    aria-label="View shopping cart"
  >
    <span class="icon icon-cart" style="color: #fff; font-size: 25px;"></span>
    <span class="count-box text-button-small">
      <span id="cart-count" style="color: #fff;">{{ Cart::content()->count() }}</span>
    </span>
  </a>
</li> --}}
                </ul>
              </div>
               <div class="col-xl-1 col-md-4 col-2 " >
                  <li class="nav-cart"><a class="wsus__cart_icon nav-icon-item text-white" href="#" style="color: #fff;font-size:25px;"><i
                                    class="icon icon-cart" style="color: #fff;"></i><span class="count-box text-button-small"><span id="cart-count" style="color: #fff;">{{Cart::content()->count()}}</span></span></a></li>
               </div>
                    <div class="col-md-4 col-2 d-xl-none">
                <a
                  href="#mobileMenu"
                  class="mobile-menu"
                  data-bs-toggle="offcanvas"
                  aria-controls="mobileMenu"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="30"
                    height="30"
                    fill="#ffffff"
                    viewBox="0 0 256 256"
                  >
                    <path
                      d="M224,128a8,8,0,0,1-8,8H40a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128ZM40,72H216a8,8,0,0,0,0-16H40a8,8,0,0,0,0,16ZM216,184H40a8,8,0,0,0,0,16H216a8,8,0,0,0,0-16Z"
                    ></path>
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

   <div class="wsus__mini_cart">
        <h4>shopping cart <span class="wsus_close_mini_cart"><i class="far fa-times"></i></span></h4>
        <ul class="mini_cart_wrapper">
            @foreach (Cart::content() as $sidebarProduct)
                <li id="mini_cart_{{$sidebarProduct->rowId}}">
                    <div class="wsus__cart_img">
                        <a href="#"><img src="{{asset($sidebarProduct->options->image)}}" alt="product" class="img-fluid w-100"></a>
                        <a class="wsis__del_icon remove_sidebar_product" data-id="{{$sidebarProduct->rowId}}" href="#" ><i class="fas fa-minus-circle"></i></a>
                    </div>
                    <div class="wsus__cart_text">
                        <a class="wsus__cart_title" href="{{route('product-detail', $sidebarProduct->options->slug)}}">{{$sidebarProduct->name}}</a>
                        <p>
                            {{$settings->currency_icon}}{{$sidebarProduct->price}}
                        </p>
                        <small>Variants total: {{$settings->currency_icon}}{{$sidebarProduct->options->variants_total}}</small>
                        <br>
                        <small>Qty: {{$sidebarProduct->qty}}</small>
                    </div>
                </li>
            @endforeach
            @if (Cart::content()->count() === 0)
                <li class="text-center">Cart Is Empty!</li>
            @endif
        </ul>
        <div class="mini_cart_actions {{Cart::content()->count() === 0 ? 'd-none': ''}}">
            <h5>sub total <span id="mini_cart_subtotal">{{$settings->currency_icon}}{{getCartTotal()}}</span></h5>
            <div class="wsus__minicart_btn_area">
                <a class="common_btn" href="{{route('cart-details')}}">view cart</a>
                <a class="common_btn" href="{{route('user.checkout')}}">checkout</a>
            </div>
        </div>
    </div>