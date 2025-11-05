<!-- Modern Professional Header -->
<style>
:root {
  /* Professional E-commerce Color Palette */
  --header-primary: #2c3e50;
  --header-secondary: #34495e;
  --header-accent: #3498db;
  --header-success: #27ae60;
  --header-warning: #f39c12;
  --header-text-primary: #ffffff;
  --header-text-secondary: #ecf0f1;
  --header-text-muted: #bdc3c7;
  --header-hover: rgba(255, 255, 255, 0.1);
  --header-gradient: linear-gradient(135deg, #2c3e50 0%, #34495e 50%, #2c3e50 100%);
  --header-shadow: 0 4px 20px rgba(44, 62, 80, 0.3);
  --header-border: rgba(255, 255, 255, 0.1);
  --transition-smooth: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.header-modern {
  background: var(--header-gradient);
  box-shadow: var(--header-shadow);
  border-bottom: 1px solid var(--header-border);
  position: relative;
  z-index: 1000;
}

.header-modern::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.05) 50%, transparent 100%);
  pointer-events: none;
}

.main-header-modern {
  position: relative;
  z-index: 2;
  padding: 0;
}

.wrapper-header-modern {
  padding: 15px 0;
  transition: var(--transition-smooth);
}

.logo-header-modern img {
  filter: brightness(0) invert(1);
  transition: var(--transition-smooth);
  max-height: 45px;
}

.logo-header-modern:hover img {
  transform: scale(1.05);
  filter: brightness(0) invert(1) drop-shadow(0 0 10px rgba(255,255,255,0.3));
}

.delivery-info-modern {
  color: var(--header-text-secondary) !important;
  font-size: 12px !important;
  margin-top: 5px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.delivery-info-modern span {
  color: var(--header-text-primary) !important;
  font-size: 14px !important;
  font-weight: 600;
  background: rgba(255, 255, 255, 0.1);
  padding: 4px 8px;
  border-radius: 6px;
  backdrop-filter: blur(10px);
}

.location-icon-modern {
  filter: brightness(0) invert(1);
  opacity: 0.9;
}

.nav-link-modern {
  color: var(--header-text-primary) !important;
  text-decoration: none;
  font-weight: 600;
  font-size: 15px;
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 12px 16px;
  border-radius: 8px;
  transition: var(--transition-smooth);
  position: relative;
  overflow: hidden;
}

.nav-link-modern::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
  transition: var(--transition-smooth);
}

.nav-link-modern:hover::before {
  left: 100%;
}

.nav-link-modern:hover {
  background: var(--header-hover);
  color: var(--header-text-primary) !important;
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

.nav-link-modern img {
  filter: brightness(0) invert(1);
  transition: var(--transition-smooth);
}

.nav-link-modern:hover img {
  transform: scale(1.1) rotate(5deg);
}

.mega-menu-modern {
  background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
  border: none;
  border-radius: 12px;
  box-shadow: 0 20px 60px rgba(0,0,0,0.15);
  margin-top: 10px;
  overflow: hidden;
  backdrop-filter: blur(20px);
}

.mega-menu-modern::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 4px;
  background: var(--header-gradient);
}

.mega-menu-item-modern {
  padding: 25px;
  border-right: 1px solid #e9ecef;
  transition: var(--transition-smooth);
}

.mega-menu-item-modern:hover {
  background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
  transform: translateY(-2px);
}

.menu-heading-modern h4 {
  color: var(--header-primary);
  font-weight: 700;
  margin-bottom: 15px;
  font-size: 20px;
}

.menu-heading-modern p {
  color: #6c757d;
  line-height: 1.6;
  margin-bottom: 10px;
}

.category-link-modern {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 15px;
  border-radius: 10px;
  text-decoration: none;
  color: var(--header-primary);
  transition: var(--transition-smooth);
  margin-bottom: 8px;
  border: 1px solid transparent;
}

.category-link-modern:hover {
  background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
  color: var(--header-accent);
  transform: translateX(8px);
  border-color: var(--header-accent);
  box-shadow: 0 8px 25px rgba(52, 152, 219, 0.2);
}

.category-link-modern img {
  transition: var(--transition-smooth);
  border-radius: 8px;
  background: rgba(255,255,255,0.9);
  padding: 8px;
}

.category-link-modern:hover img {
  transform: scale(1.1) rotate(-5deg);
  background: rgba(52, 152, 219, 0.1);
}

.category-link-modern p {
  margin: 0;
  font-weight: 600;
  font-size: 14px;
}

.btn-line-modern {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  color: var(--header-accent);
  text-decoration: none;
  font-weight: 600;
  padding: 12px 20px;
  border: 2px solid var(--header-accent);
  border-radius: 8px;
  transition: var(--transition-smooth);
  background: transparent;
}

.btn-line-modern:hover {
  background: var(--header-accent);
  color: white;
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(52, 152, 219, 0.3);
}

.search-container-modern {
  position: relative;
}

.search-input-modern {
  background: rgba(255, 255, 255, 0.95);
  border: 2px solid transparent;
  border-radius: 25px;
  padding: 12px 50px 12px 20px;
  color: var(--header-primary);
  font-size: 14px;
  transition: var(--transition-smooth);
  backdrop-filter: blur(10px);
}

.search-input-modern:focus {
  outline: none;
  border-color: var(--header-accent);
  background: white;
  box-shadow: 0 8px 25px rgba(52, 152, 219, 0.2);
}

.search-btn-modern {
  position: absolute;
  right: 8px;
  top: 50%;
  transform: translateY(-50%);
  background: var(--header-accent);
  border: none;
  border-radius: 50%;
  width: 35px;
  height: 35px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: var(--transition-smooth);
}

.search-btn-modern:hover {
  background: var(--header-primary);
  transform: translateY(-50%) scale(1.1);
}

.user-actions-modern {
  display: flex;
  align-items: center;
  gap: 15px;
}

.action-btn-modern {
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid var(--header-border);
  border-radius: 10px;
  padding: 10px 15px;
  color: var(--header-text-primary);
  text-decoration: none;
  transition: var(--transition-smooth);
  backdrop-filter: blur(10px);
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 14px;
  font-weight: 500;
}

.action-btn-modern:hover {
  background: rgba(255, 255, 255, 0.2);
  color: var(--header-text-primary);
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.cart-badge-modern {
  background: var(--header-warning);
  color: white;
  border-radius: 50%;
  font-size: 11px;
  font-weight: bold;
  min-width: 20px;
  height: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-left: -8px;
  margin-top: -8px;
}

/* Responsive Design */
@media (max-width: 1200px) {
  .wrapper-header-modern {
    padding: 12px 0;
  }
  
  .nav-link-modern {
    padding: 10px 12px;
    font-size: 14px;
  }
}

@media (max-width: 768px) {
  .header-modern {
    --header-gradient: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);
  }
  
  .wrapper-header-modern {
    padding: 10px 0;
  }
  
  .logo-header-modern img {
    max-height: 35px;
  }
  
  .search-input-modern {
    padding: 10px 40px 10px 15px;
    font-size: 13px;
  }
  
  .action-btn-modern {
    padding: 8px 12px;
    font-size: 13px;
  }
}

/* Dark mode support */
@media (prefers-color-scheme: dark) {
  :root {
    --header-primary: #1a252f;
    --header-secondary: #2c3e50;
    --header-text-muted: #95a5a6;
  }
}

/* High contrast mode */
@media (prefers-contrast: high) {
  :root {
    --header-primary: #000000;
    --header-secondary: #333333;
    --header-text-primary: #ffffff;
    --header-accent: #0066cc;
  }
}

/* Reduced motion */
@media (prefers-reduced-motion: reduce) {
  * {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
  }
}
</style>

<header id="header" class="header-modern">
  <div class="main-header-modern">
    <div class="container">
      <div class="row wrapper-header-modern align-items-center">
        <div class="col-xl-3 col-md-4 col-8 text-center">
          <a href="{{url('/')}}" class="logo-header-modern">
            <img src="{{ asset('frontend/assets/images/logo/rental-guru.png') }}" alt="Rental Guru Logo" class="logo" />
          </a>
        </div>
        
        <div class="col-xl-4 d-none d-xl-block">
          <nav class="box-navigation text-center">
            <ul class="box-nav-ul justify-content-start" style="list-style: none; margin: 0; padding: 0; display: flex; align-items: center; gap: 10px;">
              <li style="display: flex; align-items: center;">
                <img src="{{ asset('frontend/assets/images/icon/location(2).jpg') }}" class="location-icon-modern" style="height: 25px;"/> 
                <div class="delivery-info-modern">
                  <span>
                    {{ isset($address) && !empty($address->zip) ? $address->zip : '411001' }}
                  </span>
                </div>
              </li>
              
              <li class="menu-item" style="position: relative;">
                <a href="{{route('products.buy')}}" class="nav-link-modern">
                  <img src="{{ asset('frontend/assets/images/icon/download.png') }}" style="height: 20px;"/> 
                  BUY
                  <i class="icon icon-down"></i>
                </a>
                
                <div class="sub-menu mega-menu mega-menu-modern" style="position: absolute; top: 100%; left: 0; min-width: 800px; display: none;">
                  <div class="container">
                    <div class="row">
                      <div class="col-md-4">
                        <div class="mega-menu-item-modern">
                          <div class="menu-heading-modern">
                            <h4>Buy Furniture</h4>
                            <p>Own Brand New or Refurbished furniture for your homes</p>
                            <p style="font-size: 14px; color: var(--header-accent);">Choose from over 2000 Products</p>
                          </div>
                          <div class="box-cate-bottom">
                            <a href="" class="btn-line-modern">
                              <span>View All Products</span>
                              <i class="icon-arrow-up-right"></i>
                            </a>
                          </div>
                        </div>
                      </div>
                      
                      <div class="col-md-4">
                        <div class="mega-menu-item-modern">
                          <a href="{{route('products.buy', ['category' => 'sofa'])}}" class="category-link-modern">
                            <img src="{{ asset('frontend/assets/images/bg-icon/Living_Room-removebg-preview.png') }}" style="height: 40px" alt="Sofa"/>
                            <p>Sofa</p>
                          </a>
                          
                          <a href="{{route('products.buy', ['category' => 'bed'])}}" class="category-link-modern">
                            <img src="{{ asset('frontend/assets/images/bg-icon/Bedroom-removebg-preview.png') }}" style="height: 40px" alt="Bed"/>
                            <p>Bed</p>
                          </a>
                          
                          <a href="{{route('products.buy', ['category' => 'table'])}}" class="category-link-modern">
                            <img src="{{ asset('frontend/assets/images/icon/table_icon.avif') }}" style="height: 40px" alt="Table"/>
                            <p>Table</p>
                          </a>
                        </div>
                      </div>
                      
                      <div class="col-md-4">
                        <div class="mega-menu-item-modern">
                          <a href="{{route('products.buy', ['category' => 'wardrobe'])}}" class="category-link-modern">
                            <img src="{{ asset('frontend/assets/images/bg-icon/Storage-removebg-preview.png') }}" style="height: 40px" alt="Wardrobe"/>
                            <p>Wardrobe</p>
                          </a>
                          
                          <a href="{{route('products.buy', ['category' => 'chair'])}}" class="category-link-modern">
                            <img src="{{ asset('frontend/assets/images/icon/chair_icon.png') }}" style="height: 40px" alt="Chair"/>
                            <p>Chair</p>
                          </a>
                          
                          <a href="{{route('products.buy', ['category' => 'appliances'])}}" class="category-link-modern">
                            <img src="{{ asset('frontend/assets/images/icon/appliance_icon.png') }}" style="height: 40px" alt="Appliances"/>
                            <p>Appliances</p>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </li>
              
              <li class="menu-item" style="position: relative;">
                <a href="{{route('products.rent')}}" class="nav-link-modern">
                  <img src="{{ asset('frontend/assets/images/icon/rent_icon.png') }}" style="height: 20px;"/> 
                  RENT
                  <i class="icon icon-down"></i>
                </a>
                
                <!-- Similar mega menu structure for RENT -->
                <div class="sub-menu mega-menu mega-menu-modern" style="position: absolute; top: 100%; left: 0; min-width: 800px; display: none;">
                  <div class="container">
                    <div class="row">
                      <div class="col-md-4">
                        <div class="mega-menu-item-modern">
                          <div class="menu-heading-modern">
                            <h4>Rent Furniture</h4>
                            <p>Flexible rental plans for your furniture needs</p>
                            <p style="font-size: 14px; color: var(--header-success);">Starting from ₹99/month</p>
                          </div>
                          <div class="box-cate-bottom">
                            <a href="" class="btn-line-modern">
                              <span>View All Rentals</span>
                              <i class="icon-arrow-up-right"></i>
                            </a>
                          </div>
                        </div>
                      </div>
                      <!-- Similar category structure as BUY section -->
                    </div>
                  </div>
                </div>
              </li>
            </ul>
          </nav>
        </div>
        
        <div class="col-xl-3 col-md-4 col-4">
          <div class="search-container-modern">
            <input type="text" class="search-input-modern" placeholder="Search products...">
            <button class="search-btn-modern">
              <i class="icon-search" style="color: white;"></i>
            </button>
          </div>
        </div>
        
        <div class="col-xl-2 col-md-4 d-none d-md-block">
          <div class="user-actions-modern">
            <a href="#" class="action-btn-modern">
              <i class="icon-user"></i>
              <span class="d-none d-lg-inline">Account</span>
            </a>
            <a href="#" class="action-btn-modern">
              <i class="icon-heart"></i>
              <span class="d-none d-lg-inline">Wishlist</span>
            </a>
            <a href="#" class="action-btn-modern">
              <i class="icon-cart"></i>
              <span class="d-none d-lg-inline">Cart</span>
              <span class="cart-badge-modern">2</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>

<script>
// Modern header interactions
document.addEventListener('DOMContentLoaded', function() {
  // Mega menu hover effects
  const menuItems = document.querySelectorAll('.menu-item');
  
  menuItems.forEach(item => {
    const megaMenu = item.querySelector('.mega-menu-modern');
    
    item.addEventListener('mouseenter', () => {
      if (megaMenu) {
        megaMenu.style.display = 'block';
        setTimeout(() => {
          megaMenu.style.opacity = '1';
          megaMenu.style.transform = 'translateY(0)';
        }, 10);
      }
    });
    
    item.addEventListener('mouseleave', () => {
      if (megaMenu) {
        megaMenu.style.opacity = '0';
        megaMenu.style.transform = 'translateY(-10px)';
        setTimeout(() => {
          megaMenu.style.display = 'none';
        }, 300);
      }
    });
  });
  
  // Search functionality
  const searchInput = document.querySelector('.search-input-modern');
  const searchBtn = document.querySelector('.search-btn-modern');
  
  searchBtn?.addEventListener('click', () => {
    const query = searchInput?.value.trim();
    if (query) {
      window.location.href = `/search?q=${encodeURIComponent(query)}`;
    }
  });
  
  searchInput?.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
      searchBtn?.click();
    }
  });
  
  // Scroll effect
  let lastScroll = 0;
  window.addEventListener('scroll', () => {
    const header = document.querySelector('.header-modern');
    const currentScroll = window.pageYOffset;
    
    if (currentScroll > lastScroll && currentScroll > 100) {
      header?.style.setProperty('transform', 'translateY(-100%)');
    } else {
      header?.style.setProperty('transform', 'translateY(0)');
    }
    
    if (currentScroll > 50) {
      header?.style.setProperty('backdrop-filter', 'blur(20px)');
      header?.style.setProperty('background', 'rgba(44, 62, 80, 0.95)');
    } else {
      header?.style.setProperty('backdrop-filter', 'none');
      header?.style.setProperty('background', 'var(--header-gradient)');
    }
    
    lastScroll = currentScroll;
  });
});
</script>