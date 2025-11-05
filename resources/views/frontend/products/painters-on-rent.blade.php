@extends('frontend.layouts.master')

@section('title')
    {{$settings->site_name}} || Painter Services
@endsection

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
    :root {
        --primary-color: #ff6b6b;
        --primary-dark: #e55a5a;
        --secondary-color: #4ecdc4;
        --accent-color: #45b7d1;
        --success-color: #96ceb4;
        --warning-color: #feca57;
        --error-color: #ff7675;
        --painter-primary: #ff6b35;
        --painter-secondary: #e67e22;
        --bg-primary: #ffffff;
        --bg-secondary: #f8f9fa;
        --bg-tertiary: #f1f3f4;
        --bg-gradient: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
        --text-primary: #2c3e50;
        --text-secondary: #7f8c8d;
        --text-light: #bdc3c7;
        --text-white: #ffffff;
        --border-color: #e9ecef;
        --border-light: #f8f9fa;
        --shadow-sm: 0 2px 4px rgba(0,0,0,0.05);
        --shadow-md: 0 4px 12px rgba(0,0,0,0.1);
        --shadow-lg: 0 8px 24px rgba(0,0,0,0.12);
        --shadow-xl: 0 12px 32px rgba(0,0,0,0.15);
        --border-radius: 8px;
        --border-radius-lg: 12px;
        --border-radius-xl: 16px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
        background: var(--bg-secondary);
        color: var(--text-primary);
        line-height: 1.6;
    }
    /* [Previous CSS styles remain unchanged] */
    /* Header Styles */
    .page-container { min-height: 100vh; display: flex; flex-direction: column; }
    .rentomojo-header { background: var(--bg-primary); border-bottom: 1px solid var(--border-color); padding: 16px 0; position: sticky; top: 0; z-index: 100; box-shadow: var(--shadow-sm); }

   
    .search-section { flex: 1; max-width: 500px; position: relative; }
    .search-input { width: 100%; padding: 12px 16px 12px 48px; border: 2px solid var(--border-color); border-radius: var(--border-radius-lg); font-size: 16px; background: var(--bg-primary); transition: var(--transition); }
    .search-input:focus { outline: none; border-color: var(--painter-primary); box-shadow: 0 0 0 3px rgba(243, 156, 18, 0.1); }
    .search-icon { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-secondary); font-size: 18px; }
    .location-section { display: flex; align-items: center; gap: 8px; padding: 8px 16px; background: var(--bg-tertiary); border-radius: var(--border-radius); color: var(--text-secondary); font-weight: 500; cursor: pointer; transition: var(--transition); }
    .location-section:hover { background: var(--border-color); }
    .header-actions { display: flex; align-items: center; gap: 16px; }
    .action-btn { padding: 8px 16px; background: transparent; border: 1px solid var(--border-color); border-radius: var(--border-radius); color: var(--text-primary); text-decoration: none; font-weight: 500; transition: var(--transition); display: flex; align-items: center; gap: 8px; }
    .action-btn:hover { border-color: var(--painter-primary); color: var(--painter-primary); }
    .login-btn { background: var(--painter-primary); color: white; border-color: var(--painter-primary); }
    .login-btn:hover { background: var(--painter-secondary); color: white; }
    /* Breadcrumb */
    .breadcrumb-section { background: var(--bg-primary); border-bottom: 1px solid var(--border-color); padding: 12px 0; }
    .breadcrumb-container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
    .breadcrumb { display: flex; align-items: center; gap: 8px; font-size: 14px; color: var(--text-secondary); }
    .breadcrumb a { color: var(--text-secondary); text-decoration: none; transition: var(--transition); }
    .breadcrumb a:hover { color: var(--painter-primary); }
    .breadcrumb-separator { color: var(--text-light); }
    /* Main Content */
    .main-content { flex: 1; max-width: 1200px; margin: 0 auto; padding: 32px 24px; width: 100%; }
    .page-header { margin-bottom: 32px; }
    .page-title-section { display: flex; align-items: center; gap: 16px; margin-bottom: 8px; }
    .page-icon { width: 48px; height: 48px; background: var(--bg-gradient); border-radius: var(--border-radius-lg); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; }
    .page-title { font-size: 32px; font-weight: 700; color: var(--text-primary); margin: 0; }
    .page-subtitle { color: var(--text-secondary); font-size: 16px; margin-bottom: 24px; line-height: 1.5; }
    /* Filter Section */
    .filter-bar { background: var(--bg-primary); border: 1px solid var(--border-color); border-radius: var(--border-radius-lg); padding: 20px; margin-bottom: 24px; box-shadow: var(--shadow-sm); }
    .filter-row { display: flex; align-items: center; gap: 24px; flex-wrap: wrap; }
    .filter-group { display: flex; flex-direction: column; gap: 8px; min-width: 200px; }
    .filter-label { font-size: 14px; font-weight: 600; color: var(--text-primary); margin-bottom: 4px; }
    .filter-select { padding: 12px 16px; border: 1px solid var(--border-color); border-radius: var(--border-radius); background: var(--bg-primary); font-size: 14px; color: var(--text-primary); cursor: pointer; transition: var(--transition); }
    .filter-select:focus { outline: none; border-color: var(--painter-primary); box-shadow: 0 0 0 3px rgba(243, 156, 18, 0.1); }
    .checkbox-group { display: flex; align-items: center; gap: 8px; margin-top: 20px; }
    .checkbox-input { width: 18px; height: 18px; accent-color: var(--painter-primary); }
    .checkbox-label { font-size: 14px; color: var(--text-primary); cursor: pointer; }
    .reset-filters { background: var(--bg-tertiary); border: 1px solid var(--border-color); color: var(--text-secondary); padding: 10px 20px; border-radius: var(--border-radius); cursor: pointer; font-weight: 500; transition: var(--transition); display: flex; align-items: center; gap: 8px; margin-left: auto; }
    .reset-filters:hover { border-color: var(--painter-primary); color: var(--painter-primary); }
    /* Empty State */
    .empty-state { background: var(--bg-primary); border: 1px solid var(--border-color); border-radius: var(--border-radius-xl); padding: 64px 32px; text-align: center; margin: 40px 0; box-shadow: var(--shadow-sm); }
    .empty-state-icon { width: 120px; height: 120px; background: linear-gradient(135deg, #fbf9f4ff, #fdfcf7ff); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; font-size: 48px; color: var(--painter-primary); position: relative; overflow: hidden; }
    .empty-state-icon::before { content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.2), transparent); animation: shimmer 3s infinite; }
    @keyframes shimmer { 0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); } 100% { transform: translateX(100%) translateY(100%) rotate(45deg); } }
    .empty-state-title { font-size: 24px; font-weight: 700; color: var(--text-primary); margin-bottom: 12px; }
    .empty-state-message { font-size: 16px; color: var(--text-secondary); margin-bottom: 32px; line-height: 1.6; max-width: 500px; margin-left: auto; margin-right: auto; }
    .notify-btn { background: #7355b0; color: white; border: none; padding: 16px 32px; border-radius: var(--border-radius-lg); font-size: 16px; font-weight: 600; cursor: pointer; transition: var(--transition); display: inline-flex; align-items: center; gap: 8px; text-decoration: none; }
    .notify-btn:hover { background: var(--painter-secondary); transform: translateY(-2px); box-shadow: var(--shadow-md); }
    /* Coming Soon Section */
    .coming-soon { margin-top: 48px; }
    .section-title { font-size: 24px; font-weight: 700; color: var(--text-primary); margin-bottom: 16px; display: flex; align-items: center; gap: 12px; }
    .section-subtitle { font-size: 16px; color: var(--text-secondary); margin-bottom: 32px; }
    .preview-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 24px; opacity: 0.9;  }
    .service-card { background: var(--bg-primary); border: 1px solid var(--border-color); border-radius: var(--border-radius-lg); overflow: hidden; transition: var(--transition); position: relative; }
    .service-card::before { content: 'Painting'; position: absolute; top: 16px; right: 16px; background: var(--painter-primary); color: white; padding: 4px 12px; border-radius: var(--border-radius); font-size: 12px; font-weight: 600; z-index: 2; }
    .service-image { height: 180px; background: linear-gradient(135deg, #e8e6ff, #d1ccff); display: flex; align-items: center; justify-content: center; font-size: 48px; color: var(--painter-primary); position: relative; }
    .service-info { padding: 20px; }
    .service-title { font-size: 18px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px; }
    .service-price { font-size: 20px; font-weight: 700; color: var(--painter-primary); margin-bottom: 12px; }
    .service-features { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
    .feature-item { font-size: 14px; color: var(--text-secondary); display: flex; align-items: center; gap: 8px; }
    .service-btn { width: 100%; padding: 12px; background: var(--bg-tertiary); border: 1px solid var(--border-color); border-radius: var(--border-radius); color: var(--text-secondary); font-weight: 500; cursor: not-allowed; transition: var(--transition); }
    /* Help Widget */
    .help-widget { position: fixed; bottom: 24px; right: 24px; z-index: 1000; }
    .help-button { background: var(--painter-primary); color: white; border: none; width: 56px; height: 56px; border-radius: 50%; cursor: pointer; box-shadow: var(--shadow-lg); transition: var(--transition); display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .help-button:hover { background: var(--painter-secondary); transform: scale(1.1); box-shadow: var(--shadow-xl); }
    /* Color Palette */
    .color-palette { display: flex; gap: 8px; margin: 16px 0; justify-content: center; flex-wrap: wrap; }
    .color-swatch { width: 40px; height: 40px; border-radius: 50%; border: 2px solid var(--border-color); cursor: pointer; transition: var(--transition); position: relative; }
    .color-swatch:hover { transform: scale(1.1); border-color: var(--painter-primary); }
    .color-swatch::after { content: attr(data-color); position: absolute; bottom: -25px; left: 50%; transform: translateX(-50%); font-size: 10px; color: var(--text-secondary); white-space: nowrap; }
    /* Responsive Design */
    @media (max-width: 768px) {
        .header-container { flex-direction: column; gap: 16px; padding: 0 16px; }
        .search-section { order: -1; max-width: 100%; }
        .location-section { display: none; }
        .main-content { padding: 24px 16px; }
        .filter-row { flex-direction: column; align-items: stretch; gap: 16px; }
        .filter-group { min-width: auto; }
        .reset-filters { margin-left: 0; align-self: flex-start; }
        .page-title { font-size: 28px; }
        .preview-grid { grid-template-columns: 1fr; }
        .empty-state { padding: 48px 24px; }
        .help-widget { bottom: 16px; right: 16px; }
        .color-palette { gap: 4px; }
        .color-swatch { width: 30px; height: 30px; }
    }
    /* Loading Animation */
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .animate-in { animation: fadeInUp 0.6s ease-out; }
    /* Custom Scrollbar */
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: var(--bg-tertiary); }
    ::-webkit-scrollbar-thumb { background: var(--text-light); border-radius: 4px; }
    ::-webkit-scrollbar-thumb:hover { background: var(--text-secondary); }
</style>

<div class="page-container">
    <!-- Header -->


    <!-- Breadcrumb -->


    <!-- Main Content -->
    <main class="main-content animate-in">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title-section">
                <!-- <div class="page-icon">🎨</div> -->
                <h1 class="page-title">Painting Services</h1>
            </div>
        </div>

        <!-- Filter Section -->
        <!-- <div class="filter-bar">
            <div class="filter-row">
                <div class="filter-group">
                    <label class="filter-label" for="duration">Project Duration</label>
                    <select class="filter-select" id="duration" aria-label="Filter by project duration">
                        <option>All Durations</option>
                        <option>1-2 Days</option>
                        <option>3-5 Days</option>
                        <option>1-2 Weeks</option>
                        <option>2+ Weeks</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label" for="painting-type">Painting Type</label>
                    <select class="filter-select" id="painting-type" aria-label="Filter by painting type">
                        <option>All Services</option>
                        <option>Interior Painting</option>
                        <option>Exterior Painting</option>
                        <option>Texture Painting</option>
                        <option>Wall Art & Murals</option>
                        <option>Touch-up & Repairs</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label" for="price-range">Price Range</label>
                    <select class="filter-select" id="price-range" aria-label="Filter by price range">
                        <option>All Prices</option>
                        <option>Under ₹5,000</option>
                        <option>₹5,000 - ₹15,000</option>
                        <option>₹15,000 - ₹30,000</option>
                        <option>₹30,000 - ₹50,000</option>
                        <option>Above ₹50,000</option>
                    </select>
                </div>
                <button class="reset-filters" aria-label="Reset all filters">
                    <span>🔄</span>
                    <span>Clear Filters</span>
                </button>
            </div>
            <div class="checkbox-group">
                <input type="checkbox" id="available" class="checkbox-input" aria-label="Show only available painters">
                <label for="available" class="checkbox-label">Show only available painters</label>
            </div>
        </div> -->

        <!-- Empty State -->
        <div class="empty-state">
            <!-- <div class="empty-state-icon">🎨</div> -->
            <h2 class="empty-state-title">Painting Services!</h2>
           
            <button class="notify-btn" onclick="showNotifyModal()" aria-label="Notify me when painting services are available">
                <span>🔔</span>
                <span style="color:#fff;">Send Enquiry</span>
            </button>
        </div>

        <!-- Coming Soon Preview -->
        <div class="coming-soon">
            <h3 class="section-title">
                <!-- <span>🎨</span> -->
                <span>Painting Services!</span>
            </h3>
            <div class="preview-grid">
                <div class="service-card">
                    <div class="service-image">🏠</div>
                    <div class="service-info">
                        <h4 class="service-title">1 BHK Painting</h4>
                        <div class="service-price">Starting ₹5,999/room</div>
                        <div class="color-palette">
                            <div class="color-swatch" style="background: #3498db;" data-color="Blue"></div>
                            <div class="color-swatch" style="background: #2ecc71;" data-color="Green"></div>
                            <div class="color-swatch" style="background: #e74c3c;" data-color="Red"></div>
                            <div class="color-swatch" style="background: #f39c12;" data-color="Orange"></div>
                            <div class="color-swatch" style="background: #9b59b6;" data-color="Purple"></div>
                        </div>
                        <div class="service-features">
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Premium quality paints</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Professional preparation</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>1-year warranty</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Furniture protection</span>
                            </div>
                        </div>
                         <button class="notify-btn" onclick="showNotifyModal()" aria-label="Notify me when painting services are available">
                <span>🔔</span>
                <span style="color:#fff;">Send Enquiry</span>
            </button>
                    </div>
                </div>
                 <div class="service-card">
                    <div class="service-image">🏠</div>
                    <div class="service-info">
                        <h4 class="service-title">2 BHK Painting</h4>
                        <div class="service-price">Starting ₹5,999/room</div>
                        <div class="color-palette">
                            <div class="color-swatch" style="background: #3498db;" data-color="Blue"></div>
                            <div class="color-swatch" style="background: #2ecc71;" data-color="Green"></div>
                            <div class="color-swatch" style="background: #e74c3c;" data-color="Red"></div>
                            <div class="color-swatch" style="background: #f39c12;" data-color="Orange"></div>
                            <div class="color-swatch" style="background: #9b59b6;" data-color="Purple"></div>
                        </div>
                        <div class="service-features">
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Premium quality paints</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Professional preparation</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>1-year warranty</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Furniture protection</span>
                            </div>
                        </div>
                         <button class="notify-btn" onclick="showNotifyModal()" aria-label="Notify me when painting services are available">
                <span>🔔</span>
                <span style="color:#fff;">Send Enquiry</span>
            </button>
                    </div>
                </div>
                 <div class="service-card">
                    <div class="service-image">🏠</div>
                    <div class="service-info">
                        <h4 class="service-title">3 BHK Painting</h4>
                        <div class="service-price">Starting ₹14,499/room</div>
                        <div class="color-palette">
                            <div class="color-swatch" style="background: #3498db;" data-color="Blue"></div>
                            <div class="color-swatch" style="background: #2ecc71;" data-color="Green"></div>
                            <div class="color-swatch" style="background: #e74c3c;" data-color="Red"></div>
                            <div class="color-swatch" style="background: #f39c12;" data-color="Orange"></div>
                            <div class="color-swatch" style="background: #9b59b6;" data-color="Purple"></div>
                        </div>
                        <div class="service-features">
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Premium quality paints</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Professional preparation</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>1-year warranty</span>
                            </div>
                            <div class="feature-item">
                                <span>✔</span>
                                <span>Furniture protection</span>
                            </div>
                        </div>
                    <button class="notify-btn" onclick="showNotifyModal()" aria-label="Notify me when painting services are available">
                <span>🔔</span>
                <span style="color:#fff;">Send Enquiry</span>
                            </button>                    </div>
                </div>



                 </div>
</div>
        </div>
    </main>

    <!-- Help Widget -->
    <div class="help-widget">
        <button class="help-button" onclick="openHelpChat()" aria-label="Open help chat">💬</button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.querySelector('.search-input');
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            handleSearch(this.value);
        }
    });

    // Filter functionality
    document.querySelectorAll('.filter-select').forEach(select => {
        select.addEventListener('change', function() {
            console.log(`Filter changed: ${this.value}`);
            applyFilters();
        });
    });

    // Reset filters
    document.querySelector('.reset-filters').addEventListener('click', function() {
        document.querySelectorAll('.filter-select').forEach(select => {
            select.selectedIndex = 0;
        });
        document.getElementById('available').checked = false;
        console.log('Filters reset');
        applyFilters();
    });

    // Availability checkbox
    document.getElementById('available').addEventListener('change', function() {
        applyFilters();
    });

    // Color swatch interactions
    document.querySelectorAll('.color-swatch').forEach(swatch => {
        swatch.addEventListener('click', function() {
            const colorName = this.getAttribute('data-color');
            showNotification(`Selected color: ${colorName}`, 'info');
        });
    });

    // Add animation to service cards
    const serviceCards = document.querySelectorAll('.service-card');
    serviceCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('animate-in');
    });

    // Enhanced service card hover effects
    serviceCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-4px) scale(1.02)';
            this.style.boxShadow = 'var(--shadow-lg)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
            this.style.boxShadow = 'var(--shadow-sm)';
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
    });

    document.querySelectorAll('.service-card, .empty-state').forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        element.style.transition = 'all 0.6s ease';
        observer.observe(element);
    });
});

function handleSearch(query) {
    if (query.trim()) {
        console.log(`Searching for: ${query}`);
        showNotification(`Searching for painting services: "${query}"...`, 'info');
        // Implement search logic here
        fetch('/search/painting-services', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ query: query })
        })
        .then(response => response.json())
        .then(data => {
            // Handle search results
            console.log('Search results:', data);
        })
        .catch(error => {
            showNotification('Search failed. Please try again.', 'error');
        });
    }
}

function applyFilters() {
    const filters = {
        duration: document.querySelectorAll('.filter-select')[0].value,
        paintingType: document.querySelectorAll('.filter-select')[1].value,
        priceRange: document.querySelectorAll('.filter-select')[2].value,
        availableOnly: document.getElementById('available').checked
    };
    console.log('Applying filters:', filters);
    showNotification('Painting service filters applied successfully!', 'info');
    // Implement filter logic here
    fetch('/filter/painting-services', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(filters)
    })
    .then(response => response.json())
    .then(data => {
        // Handle filtered results
        console.log('Filtered results:', data);
    })
    .catch(error => {
        showNotification('Filter application failed. Please try again.', 'error');
    });
}

function showNotifyModal() {
    const modal = document.createElement('div');
    modal.innerHTML = `
        <div style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; align-items: center; justify-content: center; animation: fadeIn 0.3s ease;">
            <div style="background: white; padding: 32px; border-radius: 16px; max-width: 500px; width: 90%; text-align: center; box-shadow: 0 20px 40px rgba(0,0,0,0.15); animation: slideUp 0.3s ease;">
                <div style="font-size: 48px; margin-bottom: 16px;">🎨</div>
                <h3 style="margin-bottom: 16px; color: var(--text-primary);">Get Notified About Painting Services</h3>
                <p style="color: var(--text-secondary); margin-bottom: 24px; line-height: 1.6;">Enter your details to get notified . Be the first to book our expert painters!</p>
                <input type="email" id="notification-email" placeholder="Enter your email address" style="width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 12px; font-size: 14px;" aria-label="Email address">
                <input type="tel" id="notification-phone" placeholder="Enter your phone number" style="width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 12px; font-size: 14px;" aria-label="Phone number">
                <select id="notification-service-type" style="width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 16px; font-size: 14px;" aria-label="Service type">
                    <option value="">Select painting service type you're interested in</option>
                    <option value="1 BHK Painting">1 BHK Painting</option>
                    <option value="2 BHK Painting">2 BHK Painting</option>
                    <option value="3 BHK Painting">3 BHK Painting</option>
                  
                </select>
                <div style="margin-bottom: 20px;">
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; color: var(--text-secondary); margin-bottom: 8px;">
                        <input type="checkbox" id="sms-updates" style="accent-color: var(--painting-primary);" aria-label="Receive SMS updates">
                        Send SMS updates
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; color: var(--text-secondary); margin-bottom: 8px;">
                        <input type="checkbox" id="urgent-requests" style="accent-color: var(--painting-primary);" aria-label="Notify for urgent painting requests">
                        Notify for urgent painting requests
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; color: var(--text-secondary);">
                        <input type="checkbox" id="free-consultation" style="accent-color: var(--painting-primary);" aria-label="Request free painting consultation">
                        Request free painting consultation
                    </label>
                </div>
                <div style="display: flex; gap: 12px; justify-content: center;">
                    <button onclick="submitNotification()" style="background: var(--bg-tertiary); color: var(--text-secondary); border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: var(--transition);" aria-label="Submit notification request">Notify Me</button>
                    <button onclick="closeModal()" style="background: var(--bg-tertiary); color: var(--text-secondary); border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: var(--transition);" aria-label="Cancel notification request">Cancel</button>
                </div>
            </div>
        </div>
    `;
    // Add styles for animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
    `;
    document.head.appendChild(style);
    document.body.appendChild(modal);
    window.currentModal = modal;
}

function closeModal() {
    if (window.currentModal) {
        window.currentModal.style.animation = 'fadeOut 0.3s ease';
        setTimeout(() => {
            if (window.currentModal && window.currentModal.parentElement) {
                window.currentModal.remove();
            }
            window.currentModal = null;
        }, 300);
    }
}

function submitNotification() {
    const email = document.getElementById('notification-email').value;
    const phone = document.getElementById('notification-phone').value;
    const serviceType = document.getElementById('notification-service-type').value;
    const smsUpdates = document.getElementById('sms-updates').checked;
    const urgentRequests = document.getElementById('urgent-requests').checked;
    const freeConsultation = document.getElementById('free-consultation').checked;

    if (email && validateEmail(email)) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        fetch('/contact', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                email: email,
                name: 'Painting Service Subscriber', // Default for name
                subject: 'Painting Service Notification', // Default for subject
                message: `User subscribed for painting service notifications. Service type: ${serviceType || 'Not specified'}, Phone: ${phone || 'Not provided'}, SMS updates: ${smsUpdates ? 'Yes' : 'No'}, Urgent requests: ${urgentRequests ? 'Yes' : 'No'}, Free consultation: ${freeConsultation ? 'Yes' : 'No'}`
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                showNotification('Successfully subscribed to painting service notifications!', 'success');
                closeModal();
            } else {
                showNotification('Something went wrong. Please try again.', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Network error. Please check your connection.', 'error');
        });
    } else {
        showNotification('Please enter a valid email address.', 'error');
    }
}

function validateEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed; bottom: 20px; right: 20px; padding: 16px; border-radius: 8px; color: white; 
        z-index: 10000; ${type === 'success' ? 'background: #28a745;' : 'background: #dc3545;'}
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    setTimeout(() => notification.remove(), 3000);
}

function validateEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed; bottom: 20px; right: 20px; padding: 16px; border-radius: 8px; color: white; 
        z-index: 10000; ${type === 'success' ? 'background: #28a745;' : 'background: #dc3545;'}
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    setTimeout(() => notification.remove(), 3000);
}

function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function openHelpChat() {
    showNotification('Opening paint service help chat...', 'info');
    // Implement chat integration here
}

function showNotification(message, type = 'info') {
    const existingNotifications = document.querySelectorAll('.notification-toast');
    existingNotifications.forEach(n => n.remove());

    const colors = {
        success: 'var(--success-color)',
        error: 'var(--error-color)',
        info: 'var(--painter-primary)',
        warning: 'var(--warning-color)'
    };

    const icons = {
        success: '✔',
        error: '❌',
        info: 'ℹ️',
        warning: '⚠️'
    };

    const notification = document.createElement('div');
    notification.className = 'notification-toast';
    notification.style.cssText = `
        position: fixed; top: 24px; right: 24px; background: white; border: 1px solid var(--border-color);
        border-left: 4px solid ${colors[type]}; border-radius: var(--border-radius-lg); padding: 16px 20px;
        box-shadow: var(--shadow-lg); z-index: 9999; display: flex; align-items: center; gap: 12px;
        max-width: 400px; transform: translateX(450px); transition: transform 0.3s ease; font-size: 14px;
        font-weight: 500; color: var(--text-primary);
    `;
    notification.innerHTML = `
        <span style="font-size: 16px;">${icons[type]}</span>
        <span>${message}</span>
        <button onclick="this.parentElement.remove()" style="background: none; border: none; font-size: 16px; cursor: pointer; margin-left: auto; color: var(--text-light); transition: var(--transition);" aria-label="Close notification">✕</button>
    `;
    document.body.appendChild(notification);
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    setTimeout(() => {
        if (notification.parentElement) {
            notification.style.transform = 'translateX(450px)';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
}

// Location selector
document.querySelector('.location-section').addEventListener('click', function() {
    showNotification('Location selector coming soon!', 'info');
});

// Header actions
document.querySelectorAll('.action-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const action = this.textContent.trim().toLowerCase();
        if (action.includes('wishlist')) {
            showNotification('Wishlist feature coming soon!', 'info');
        } else if (action.includes('cart')) {
            showNotification('Cart is empty. Add some painting services!', 'info');
        } else if (action.includes('login')) {
            showNotification('Login functionality coming soon!', 'info');
            // window.location.href = '/login';
        }
    });
});

// Smooth scroll
document.documentElement.style.scrollBehavior = 'smooth';

// Paint cost estimator
function estimatePaintCost(roomSize, paintType) {
    const rates = {
        'basic': 25,
        'premium': 45,
        'luxury': 75
    };
    const baseRate = rates[paintType] || rates.basic;
    const estimated = roomSize * baseRate;
    return {
        cost: estimated,
        details: `${roomSize} sq ft × ₹${baseRate}/sq ft = ₹${estimated}`
    };
}
</script>

<!-- Additional Styles -->
<style>
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes bounceIn { 0% { opacity: 0; transform: scale(0.3); } 50% { opacity: 1; transform: scale(1.05); } 70% { transform: scale(0.9); } 100% { opacity: 1; transform: scale(1); } }
    .service-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .help-button { animation: bounceIn 0.6s ease-out 2s; }
    .filter-select:hover, .search-input:hover { border-color: var(--painter-primary); }
    .checkbox-input:checked { accent-color: var(--painter-primary); }
    .empty-state-icon { animation: float 3s ease-in-out infinite; }
    @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-10px); } }
    .page-icon { animation: paintBrush 4s ease-in-out infinite; }
    @keyframes paintBrush { 0%, 100% { transform: rotate(-10deg); } 50% { transform: rotate(10deg); } }
    @media (max-width: 480px) {
        .notification-toast { right: 16px !important; left: 16px !important; max-width: none !important; transform: translateY(-100px) !important; }
        .notification-toast.show { transform: translateY(0) !important; }
        .help-widget { bottom: 80px !important; }
        .empty-state { padding: 32px 16px !important; }
        .empty-state-icon { width: 80px !important; height: 80px !important; font-size: 32px !important; }
    }
    @media print {
        .help-widget, .filter-bar, .header-actions, .breadcrumb-section { display: none !important; }
        .coming-soon { page-break-before: always; }
    }
    @media (prefers-contrast: high) {
        :root { --border-color: #000000; --text-secondary: #000000; }
    }
    @media (prefers-reduced-motion: reduce) {
        * { animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; transition-duration: 0.01ms !important; }
        .empty-state-icon, .page-icon { animation: none; }
    }
</style>

@endsection