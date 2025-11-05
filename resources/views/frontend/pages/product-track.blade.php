@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || Order Tracking
@endsection

@section('content')
<style>
    * {
        box-sizing: border-box;
    }

    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    #wsus__breadcrumb {
        background: transparent;
        padding: 20px 0;
    }

    .wsus_breadcrumb_overlay {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 15px 25px;
        border: 1px solid rgba(255,255,255,0.2);
    }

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

    #wsus__login_register {
        padding: 40px 0 80px;
        background: transparent;
    }

    .wsus__track_area {
        max-width: 1000px;
        margin: 0 auto;
    }

    /* Modern Tracking Form */
    .tack_form {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        margin-bottom: 40px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .tack_form::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
        background-size: 200% 100%;
        animation: gradient-slide 3s linear infinite;
    }

    @keyframes gradient-slide {
        0% { background-position: 0% 0%; }
        100% { background-position: 200% 0%; }
    }

    .tack_form h4 {
        font-size: 32px;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 10px;
        text-transform: capitalize;
    }

    .tack_form p {
        color: #6c757d;
        font-size: 16px;
        margin-bottom: 30px;
    }

    .wsus__track_input {
        margin-bottom: 30px;
        text-align: left;
    }

    .wsus__track_input label {
        color: #495057;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .wsus__track_input input {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: #f8f9fa;
        font-family: 'Courier New', monospace;
        letter-spacing: 1px;
    }

    .wsus__track_input input:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .common_btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 15px 40px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .common_btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        color: white;
        text-decoration: none;
    }

    /* Order Details Header */
    .wsus__track_header {
        background: white;
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .wsus__track_header_single {
        text-align: center;
        padding: 20px;
        border-right: 1px solid #e9ecef;
        position: relative;
    }

    .wsus__track_header_single.border_none {
        border-right: none;
    }

    .wsus__track_header_single h5 {
        color: #6c757d;
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 10px;
    }

    .wsus__track_header_single p {
        color: #2c3e50;
        font-size: 18px;
        font-weight: 700;
        margin: 0;
    }

    /* Modern Progress Tracker */
    .progress-container {
        background: white;
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .modern-progress {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        margin: 40px 0;
    }

    .modern-progress::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 4px;
        background: #e9ecef;
        transform: translateY(-50%);
        z-index: 1;
    }

    .modern-progress.completed::before {
        background: linear-gradient(90deg, #4CAF50 0%, #45a049 100%);
    }

    .progress-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 2;
        flex: 1;
        max-width: 150px;
    }

    .step-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e9ecef;
        color: #6c757d;
        font-size: 24px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .step-icon.completed {
        background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
        color: white;
        animation: pulse 2s infinite;
    }

    .step-icon.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        animation: bounce 1s infinite;
    }

    .step-icon.canceled {
        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        color: white;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
        40% { transform: translateY(-10px); }
        60% { transform: translateY(-5px); }
    }

    .step-title {
        font-size: 14px;
        font-weight: 600;
        color: #2c3e50;
        text-align: center;
        margin-bottom: 5px;
        text-transform: capitalize;
    }

    .step-subtitle {
        font-size: 12px;
        color: #6c757d;
        text-align: center;
    }

    .step-time {
        font-size: 11px;
        color: #4CAF50;
        text-align: center;
        margin-top: 5px;
        font-weight: 500;
    }

    /* Status Badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .status-badge.pending {
        background: rgba(255, 193, 7, 0.1);
        color: #ff6b0d;
        border: 1px solid rgba(255, 193, 7, 0.3);
    }

    .status-badge.processing {
        background: rgba(23, 162, 184, 0.1);
        color: #17a2b8;
        border: 1px solid rgba(23, 162, 184, 0.3);
    }

    .status-badge.shipped {
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        border: 1px solid rgba(102, 126, 234, 0.3);
    }

    .status-badge.delivered {
        background: rgba(76, 175, 80, 0.1);
        color: #4CAF50;
        border: 1px solid rgba(76, 175, 80, 0.3);
    }

    .status-badge.canceled {
        background: rgba(231, 76, 60, 0.1);
        color: #e74c3c;
        border: 1px solid rgba(231, 76, 60, 0.3);
    }

    /* Action Buttons */
    .action-section {
        text-align: center;
        margin-top: 40px;
    }

    .btn-group {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-secondary {
        background: white;
        color: #667eea;
        border: 2px solid #667eea;
        padding: 12px 30px;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn-secondary:hover {
        background: #667eea;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .tack_form {
            padding: 30px 20px;
            margin: 20px;
        }

        .wsus__track_header {
            padding: 20px;
            margin: 20px;
        }

        .wsus__track_header_single {
            border-right: none;
            border-bottom: 1px solid #e9ecef;
            padding: 15px 10px;
        }

        .wsus__track_header_single:last-child {
            border-bottom: none;
        }

        .progress-container {
            padding: 20px;
            margin: 20px;
        }

        .modern-progress {
            flex-direction: column;
            gap: 30px;
        }

        .modern-progress::before {
            display: none;
        }

        .progress-step::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            width: 2px;
            height: 30px;
            background: #e9ecef;
            transform: translateX(-50%);
        }

        .progress-step:last-child::after {
            display: none;
        }

        .step-icon {
            width: 80px;
            height: 80px;
            font-size: 28px;
        }

        .btn-group {
            flex-direction: column;
            align-items: center;
        }
    }

    /* Animation for page load */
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

    /* Loading spinner */
    .loading-spinner {
        width: 40px;
        height: 40px;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #667eea;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 20px auto;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<!--============================
    BREADCRUMB START
==============================-->
<!-- <section id="wsus__breadcrumb">
    <div class="wsus_breadcrumb_overlay">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h4><i class="fas fa-search-location me-2"></i>Order Tracking</h4>
                    <ul>
                        <li><a href="{{route('home')}}"><i class="fas fa-home"></i> Home</a></li>
                        <li><a href="#">Order Tracking</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section> -->
<!--============================
    BREADCRUMB END
==============================-->

<!--============================
    TRACKING ORDER START
==============================-->
<section id="wsus__login_register">
    <div class="container">
        <div class="wsus__track_area fade-in">
            <div class="row">
                <div class="col-xl-8 col-lg-10 m-auto">
                    <form class="tack_form" action="{{route('product-traking.index')}}" method="GET">
                        <div class="track-icon mb-3">
                            <i class="fas fa-search-location" style="font-size: 48px; color: #667eea; margin-bottom: 20px;"></i>
                        </div>
                        <h4>Track Your Order</h4>
                        <p>Enter your order ID to track your package in real-time</p>
                        
                        <div class="wsus__track_input">
                            <label class="d-block mb-2">
                                <i class="fas fa-hashtag me-2"></i>Order ID / Invoice ID
                            </label>
                            <input type="text" 
                                   placeholder="e.g., ORD-12345 or H25-21578455" 
                                   name="tracker" 
                                   value="{{@$order->invocie_id}}"
                                   autocomplete="off">
                        </div>
                        
                        <button type="submit" class="common_btn">
                            <i class="fas fa-search"></i>
                            Track Order
                        </button>
                    </form>
                </div>
            </div>

            @if (isset($order))
            <!-- Order Details Header -->
            <div class="row">
                <div class="col-12">
                    <div class="wsus__track_header fade-in">
                        <div class="row">
                            <div class="col-xl-3 col-sm-6">
                                <div class="wsus__track_header_single">
                                    <h5><i class="fas fa-calendar-alt me-2"></i>Order Date</h5>
                                    <p>{{date('d M Y', strtotime(@$order->created_at))}}</p>
                                </div>
                            </div>
                            <div class="col-xl-3 col-sm-6">
                                <div class="wsus__track_header_single">
                                    <h5><i class="fas fa-user me-2"></i>Customer</h5>
                                    <p>{{@$order->user->name}}</p>
                                </div>
                            </div>
                            <div class="col-xl-3 col-sm-6">
                                <div class="wsus__track_header_single">
                                    <h5><i class="fas fa-info-circle me-2"></i>Status</h5>
                                    <p>
                                        <span class="status-badge {{str_replace('_', '-', @$order->order_status)}}">
                                            <i class="fas fa-circle" style="font-size: 8px;"></i>
                                            {{ucwords(str_replace('_', ' ', @$order->order_status))}}
                                        </span>
                                    </p>
                                </div>
                            </div>
                            <div class="col-xl-3 col-sm-6">
                                <div class="wsus__track_header_single border_none">
                                    <h5><i class="fas fa-hashtag me-2"></i>Tracking ID</h5>
                                    <p style="font-family: 'Courier New', monospace;">{{@$order->invocie_id}}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Progress Tracker -->
            <div class="row">
                <div class="col-12">
                    <div class="progress-container fade-in">
                        <h3 style="text-align: center; margin-bottom: 30px; color: #2c3e50;">
                            <i class="fas fa-route me-2"></i>Order Journey
                        </h3>

                        @if (@$order->order_status == 'canceled')
                            <!-- Canceled Order -->
                            <div class="modern-progress">
                                <div class="progress-step">
                                    <div class="step-icon completed">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="step-title">Order Placed</div>
                                    <div class="step-subtitle">Order received</div>
                                    <div class="step-time">{{date('M d, h:i A', strtotime(@$order->created_at))}}</div>
                                </div>
                                <div class="progress-step">
                                    <div class="step-icon canceled">
                                        <i class="fas fa-times"></i>
                                    </div>
                                    <div class="step-title">Order Canceled</div>
                                    <div class="step-subtitle">Order has been canceled</div>
                                    <div class="step-time">Contact support for details</div>
                                </div>
                            </div>
                        @else
                            <!-- Normal Order Flow -->
                            <div class="modern-progress">
                                <!-- Step 1: Order Placed -->
                                <div class="progress-step">
                                    <div class="step-icon completed">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="step-title">Order Placed</div>
                                    <div class="step-subtitle">Order received & confirmed</div>
                                    <div class="step-time">{{date('M d, h:i A', strtotime(@$order->created_at))}}</div>
                                </div>

                                <!-- Step 2: Processing -->
                                <div class="progress-step">
                                    <div class="step-icon 
                                        @if (in_array(@$order->order_status, ['processed_and_ready_to_ship', 'dropped_off', 'shipped', 'out_for_delivery', 'delivered']))
                                            completed
                                        @elseif (@$order->order_status == 'pending')
                                            active
                                        @endif">
                                        @if (in_array(@$order->order_status, ['processed_and_ready_to_ship', 'dropped_off', 'shipped', 'out_for_delivery', 'delivered']))
                                            <i class="fas fa-check"></i>
                                        @else
                                            <i class="fas fa-cog fa-spin"></i>
                                        @endif
                                    </div>
                                    <div class="step-title">Processing</div>
                                    <div class="step-subtitle">Preparing your order</div>
                                    @if (in_array(@$order->order_status, ['processed_and_ready_to_ship', 'dropped_off', 'shipped', 'out_for_delivery', 'delivered']))
                                        <div class="step-time">Completed</div>
                                    @else
                                        <div class="step-time">In progress...</div>
                                    @endif
                                </div>

                                <!-- Step 3: Shipped -->
                                <div class="progress-step">
                                    <div class="step-icon 
                                        @if (in_array(@$order->order_status, ['out_for_delivery', 'delivered']))
                                            completed
                                        @elseif (in_array(@$order->order_status, ['shipped', 'dropped_off']))
                                            active
                                        @endif">
                                        @if (in_array(@$order->order_status, ['out_for_delivery', 'delivered']))
                                            <i class="fas fa-check"></i>
                                        @elseif (in_array(@$order->order_status, ['shipped', 'dropped_off']))
                                            <i class="fas fa-truck"></i>
                                        @else
                                            <i class="fas fa-truck"></i>
                                        @endif
                                    </div>
                                    <div class="step-title">On The Way</div>
                                    <div class="step-subtitle">Package in transit</div>
                                    @if (in_array(@$order->order_status, ['shipped', 'dropped_off', 'out_for_delivery', 'delivered']))
                                        <div class="step-time">In transit</div>
                                    @else
                                        <div class="step-time">Pending</div>
                                    @endif
                                </div>

                                <!-- Step 4: Delivered -->
                                <div class="progress-step">
                                    <div class="step-icon 
                                        @if (@$order->order_status == 'delivered')
                                            completed
                                        @elseif (@$order->order_status == 'out_for_delivery')
                                            active
                                        @endif">
                                        @if (@$order->order_status == 'delivered')
                                            <i class="fas fa-check"></i>
                                        @elseif (@$order->order_status == 'out_for_delivery')
                                            <i class="fas fa-home"></i>
                                        @else
                                            <i class="fas fa-home"></i>
                                        @endif
                                    </div>
                                    <div class="step-title">Delivered</div>
                                    <div class="step-subtitle">Package delivered</div>
                                    @if (@$order->order_status == 'delivered')
                                        <div class="step-time">Delivered successfully!</div>
                                    @elseif (@$order->order_status == 'out_for_delivery')
                                        <div class="step-time">Out for delivery</div>
                                    @else
                                        <div class="step-time">Estimated: {{date('M d', strtotime('+3 days'))}}</div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Action Section -->
            <div class="row">
                <div class="col-12">
                    <div class="action-section fade-in">
                        <div class="btn-group">
                            <a href="{{route('home')}}" class="common_btn">
                                <i class="fas fa-home"></i>
                                Back to Home
                            </a>
                            <!--<a  class="btn-secondary">-->
                            <!--    <i class="fas fa-list"></i>-->
                            <!--    View All Orders-->
                            <!--</a>-->
                            <!--<a href="#" class="btn-secondary" onclick="window.print()">-->
                            <!--    <i class="fas fa-print"></i>-->
                            <!--    Print Details-->
                            <!--</a>-->
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add form submission animation
    const form = document.querySelector('.tack_form');
    if (form) {
        form.addEventListener('submit', function() {
            const button = this.querySelector('button[type="submit"]');
            const originalText = button.innerHTML;
            button.innerHTML = '<div class="loading-spinner"></div> Tracking...';
            button.disabled = true;
            
            // Re-enable after 3 seconds (in case of errors)
            setTimeout(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            }, 3000);
        });
    }
    
    // Add ripple effect to buttons
    document.querySelectorAll('.common_btn, .btn-secondary').forEach(button => {
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.style.position = 'absolute';
            ripple.style.background = 'rgba(255,255,255,0.5)';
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
    
    // Auto-refresh for active orders
    @if(isset($order) && in_array(@$order->order_status, ['pending', 'processed_and_ready_to_ship', 'shipped', 'out_for_delivery']))
    setInterval(() => {
        // You can add auto-refresh logic here
        console.log('Checking for order updates...');
    }, 30000); // Check every 30 seconds
    @endif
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
<!--============================
    TRACKING ORDER END
==============================-->
@endsection