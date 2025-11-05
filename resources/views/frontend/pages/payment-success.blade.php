@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || Payment Success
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

    #wsus__cart_view {
        background: transparent;
        padding: 40px 0 80px;
        min-height: 80vh;
        display: flex;
        align-items: center;
    }

    .payment-success-container {
        background: white;
        border-radius: 24px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        overflow: hidden;
        max-width: 600px;
        margin: 0 auto;
        position: relative;
    }

    .success-header {
        background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
        padding: 40px 30px;
        text-align: center;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .success-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
        animation: float 20s infinite linear;
    }

    @keyframes float {
        0% { transform: translateX(0) translateY(0); }
        100% { transform: translateX(-60px) translateY(-60px); }
    }

    .success-icon {
        width: 120px;
        height: 120px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        position: relative;
        z-index: 2;
        animation: bounceIn 0.8s ease-out;
    }

    @keyframes bounceIn {
        0% {
            transform: scale(0);
        }
        50% {
            transform: scale(1.1);
        }
        100% {
            transform: scale(1);
        }
    }

    .success-icon i {
        font-size: 48px;
        color: #4CAF50;
        animation: checkmark 0.6s ease-out 0.3s both;
    }

    @keyframes checkmark {
        0% {
            opacity: 0;
            transform: scale(0);
        }
        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    .success-title {
        font-size: 32px;
        font-weight: 700;
        margin: 0 0 10px;
        position: relative;
        z-index: 2;
    }

    .success-subtitle {
        font-size: 16px;
        opacity: 0.9;
        margin: 0;
        position: relative;
        z-index: 2;
    }

    .success-content {
        padding: 40px 30px;
    }

    .order-details {
        background: #f8f9fa;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 30px;
        border: 1px solid #e9ecef;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #e9ecef;
    }

    .detail-row:last-child {
        border-bottom: none;
        font-weight: 600;
        color: #2c3e50;
        font-size: 18px;
    }

    .detail-label {
        color: #6c757d;
        font-size: 14px;
    }

    .detail-value {
        font-weight: 600;
        color: #2c3e50;
    }

    .order-id {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 15px 20px;
        border-radius: 12px;
        text-align: center;
        margin-bottom: 25px;
        font-family: 'Courier New', monospace;
        letter-spacing: 1px;
    }

    .next-steps {
        background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 30px;
        border-left: 4px solid #2196F3;
    }

    .next-steps h4 {
        color: #1976D2;
        font-size: 18px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .steps-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .steps-list li {
        padding: 8px 0;
        color: #424242;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .steps-list li::before {
        content: '✓';
        background: #4CAF50;
        color: white;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: bold;
        flex-shrink: 0;
    }

    .action-buttons {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 15px 30px;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
        flex: 1;
        justify-content: center;
        min-width: 160px;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        color: white;
        text-decoration: none;
    }

    .btn-secondary {
        background: white;
        border: 2px solid #667eea;
        color: #667eea;
        padding: 13px 30px;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
        flex: 1;
        justify-content: center;
        min-width: 160px;
    }

    .btn-secondary:hover {
        background: #667eea;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .social-share {
        text-align: center;
        padding-top: 25px;
        border-top: 1px solid #e9ecef;
        margin-top: 25px;
    }

    .social-share h5 {
        color: #6c757d;
        font-size: 14px;
        margin-bottom: 15px;
    }

    .social-buttons {
        display: flex;
        justify-content: center;
        gap: 15px;
    }

    .social-btn {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: white;
        transition: all 0.3s ease;
    }

    .social-btn.whatsapp { background: #25D366; }
    .social-btn.twitter { background: #1DA1F2; }
    .social-btn.facebook { background: #1877F2; }
    .social-btn.telegram { background: #0088CC; }

    .social-btn:hover {
        transform: scale(1.1) translateY(-2px);
        color: white;
        text-decoration: none;
    }

    /* Floating elements */
    .floating-element {
        position: absolute;
        opacity: 0.1;
        animation: float-around 15s infinite linear;
    }

    .floating-element.shape-1 {
        top: 20%;
        left: 10%;
        font-size: 30px;
        color: #667eea;
        animation-delay: 0s;
    }

    .floating-element.shape-2 {
        top: 60%;
        right: 15%;
        font-size: 25px;
        color: #764ba2;
        animation-delay: 5s;
    }

    .floating-element.shape-3 {
        top: 80%;
        left: 20%;
        font-size: 35px;
        color: #4CAF50;
        animation-delay: 10s;
    }

    @keyframes float-around {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        33% { transform: translateY(-20px) rotate(120deg); }
        66% { transform: translateY(10px) rotate(240deg); }
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .payment-success-container {
            margin: 20px;
            border-radius: 16px;
        }

        .success-header {
            padding: 30px 20px;
        }

        .success-icon {
            width: 100px;
            height: 100px;
        }

        .success-icon i {
            font-size: 40px;
        }

        .success-title {
            font-size: 26px;
        }

        .success-content {
            padding: 30px 20px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-primary,
        .btn-secondary {
            width: 100%;
            min-width: auto;
        }

        .social-buttons {
            flex-wrap: wrap;
        }
    }

    /* Loading animation for page entrance */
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

    /* Confetti effect */
    .confetti {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 1000;
    }

    .confetti-piece {
        position: absolute;
        width: 10px;
        height: 10px;
        background: #ff6b6b;
        animation: confetti-fall 3s linear infinite;
    }

    @keyframes confetti-fall {
        0% {
            transform: translateY(-100vh) rotate(0deg);
            opacity: 1;
        }
        100% {
            transform: translateY(100vh) rotate(720deg);
            opacity: 0;
        }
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
                    <h4><i class="fas fa-credit-card me-2"></i>Payment Status</h4>
                    <ul>
                        <li><a href="{{route('home')}}"><i class="fas fa-home"></i> Home</a></li>
                        <li><a href="javascript:;">Payment</a></li>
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
    PAYMENT SUCCESS START
==============================-->
<section id="wsus__cart_view">
    <div class="container">
        <div class="payment-success-container fade-in">
            <!-- Floating decorative elements -->
            <div class="floating-element shape-1">🎉</div>
            <div class="floating-element shape-2">✨</div>
            <div class="floating-element shape-3">🎊</div>

            <!-- Success Header -->
            <div class="success-header">
                <div class="success-icon">
                    <i class="fas fa-check"></i>
                </div>
                <h1 class="success-title">Payment Successful!</h1>
                <p class="success-subtitle">Your order has been confirmed and is being processed</p>
            </div>

            <!-- Success Content -->
            <div class="success-content">
                <!-- Order ID -->
                <div class="order-id">
                    <strong>Order ID: #ORD-{{str_pad(rand(1,99999), 5, '0', STR_PAD_LEFT)}}</strong>
                </div>

                <!-- Order Details -->
                <!-- <div class="order-details">
                    <div class="detail-row">
                        <span class="detail-label">Payment Method</span>
                        <span class="detail-value">Online Payment</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Transaction ID</span>
                        <span class="detail-value">TXN{{rand(1000000000,9999999999)}}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Date & Time</span>
                        <span class="detail-value">{{date('d M Y, h:i A')}}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Total Amount</span>
                        <span class="detail-value" style="color: #4CAF50;">{{$settings->currency_icon ?? '₹'}}{{number_format(rand(1000,9999), 2)}}</span>
                    </div>
                </div> -->

                <!-- Next Steps -->
                <div class="next-steps">
                    <h4><i class="fas fa-list-check"></i> What's Next?</h4>
                    <ul class="steps-list">
                        <li>Order confirmation email sent to your registered email</li>
                        <li>Your order is being prepared for delivery/pickup</li>
                        <li>You'll receive tracking details once shipped</li>
                        <li>Estimated delivery: {{date('d M Y', strtotime('+3 days'))}}</li>
                    </ul>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <a href="{{route('product-traking.index')}}" class="btn-primary">
                        <i class="fas fa-box"></i>
                        Track Your Order
                    </a>
                    <a href="{{route('home')}}" class="btn-secondary">
                        <i class="fas fa-shopping-bag"></i>
                        Continue Shopping
                    </a>
                </div>

                <!-- Social Share -->
                <div class="social-share">
                    <h5>Share your purchase</h5>
                    <div class="social-buttons">
                        <a href="#" class="social-btn whatsapp" title="Share on WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="#" class="social-btn twitter" title="Share on Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-btn facebook" title="Share on Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-btn telegram" title="Share on Telegram">
                            <i class="fab fa-telegram-plane"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Confetti Effect -->
<div class="confetti" id="confetti"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Create confetti effect
    function createConfetti() {
        const confetti = document.getElementById('confetti');
        const colors = ['#ff6b6b', '#4ecdc4', '#45b7d1', '#96ceb4', '#feca57', '#ff9ff3', '#54a0ff'];
        
        for (let i = 0; i < 50; i++) {
            const piece = document.createElement('div');
            piece.className = 'confetti-piece';
            piece.style.left = Math.random() * 100 + '%';
            piece.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
            piece.style.animationDelay = Math.random() * 3 + 's';
            piece.style.animationDuration = (Math.random() * 2 + 2) + 's';
            confetti.appendChild(piece);
        }
        
        // Remove confetti after animation
        setTimeout(() => {
            confetti.innerHTML = '';
        }, 5000);
    }
    
    // Trigger confetti after page load
    setTimeout(createConfetti, 500);
    
    // Add click ripple effect to buttons
    document.querySelectorAll('.btn-primary, .btn-secondary').forEach(button => {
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
    
    // Social share functionality
    document.querySelector('.social-btn.whatsapp').addEventListener('click', function(e) {
        e.preventDefault();
        const text = "🎉 Just completed my purchase! Great shopping experience!";
        window.open(`https://wa.me/?text=${encodeURIComponent(text)}`, '_blank');
    });
    
    document.querySelector('.social-btn.twitter').addEventListener('click', function(e) {
        e.preventDefault();
        const text = "🛒 Just had an amazing shopping experience! #OnlineShopping #Success";
        window.open(`https://twitter.com/intent/tweet?text=${encodeURIComponent(text)}`, '_blank');
    });
    
    document.querySelector('.social-btn.facebook').addEventListener('click', function(e) {
        e.preventDefault();
        const url = window.location.href;
        window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`, '_blank');
    });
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