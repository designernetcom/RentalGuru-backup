<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Clean Design</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fafbfc;
            color: #2d3748;
            line-height: 1.6;
        }

        /* Header Section */
        .checkout-header {
            background: linear-gradient(135deg, #00c9ff 0%, #92fe9d 100%);
            padding: 2rem 0;
            color: white;
            margin-bottom: 0;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .checkout-title {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
        }

        .breadcrumb-clean {
            display: flex;
            align-items: center;
            gap: 8px;
            color: rgba(255,255,255,0.8);
            font-size: 0.9rem;
        }

        .breadcrumb-clean a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }

        .breadcrumb-clean a:hover {
            text-decoration: underline;
        }

        /* Progress Steps - Different Style */
        .progress-container {
            background: white;
            padding: 2rem 0;
            box-shadow: 0 2px 20px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }

        .progress-wrapper {
            max-width: 600px;
            margin: 0 auto;
        }

        .step-indicators {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
        }

        .step-indicators::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 60px;
            right: 60px;
            height: 3px;
            background: #e2e8f0;
            border-radius: 2px;
        }

        .step-indicators .progress-bar {
            position: absolute;
            top: 20px;
            left: 60px;
            height: 3px;
            background: linear-gradient(90deg, #ff6b6b, #feca57);
            border-radius: 2px;
            width: 33%;
            transition: width 0.8s ease;
        }

        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 2;
        }

        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .step-number.completed {
            background: #ff6b6b;
            color: white;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }

        .step-number.active {
            background: #feca57;
            color: #2d3748;
            box-shadow: 0 4px 15px rgba(254, 202, 87, 0.4);
        }

        .step-number.pending {
            background: #f7fafc;
            color: #a0aec0;
            border: 3px solid #e2e8f0;
        }

        .step-text {
            font-size: 0.9rem;
            font-weight: 600;
            color: #4a5568;
            text-align: center;
        }

        .step-text.active {
            color: #feca57;
        }

        /* Main Layout */
        .checkout-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 3rem;
        }

        /* Left Side */
        .checkout-main {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .section-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 8px 40px rgba(0,0,0,0.06);
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .section-card:hover {
            border-color: rgba(255, 107, 107, 0.2);
            transform: translateY(-2px);
        }

        .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f7fafc;
        }

        .title-with-icon {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.3rem;
            font-weight: 700;
            color: #2d3748;
        }

        .title-icon {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #ff6b6b, #feca57);
            color: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .add-new-btn {
            background: linear-gradient(135deg, #ff6b6b, #feca57);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }

        .add-new-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
        }

        /* Address Cards - New Style */
        .addresses-container {
            display: grid;
            gap: 1.5rem;
        }

        .address-option {
            background: #f8fafc;
            border: 3px solid #e2e8f0;
            border-radius: 15px;
            padding: 2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .address-option::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #ff6b6b, #feca57);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .address-option:hover {
            background: white;
            border-color: #ff6b6b;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .address-option:hover::before {
            transform: scaleX(1);
        }

        .address-option.selected {
            background: white;
            border-color: #ff6b6b;
            box-shadow: 0 10px 30px rgba(255, 107, 107, 0.15);
        }

        .address-option.selected::before {
            transform: scaleX(1);
        }

        .address-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .address-name {
            font-size: 1.2rem;
            font-weight: 700;
            color: #2d3748;
        }

        .address-type {
            background: #ff6b6b;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .address-details {
            display: grid;
            gap: 8px;
            color: #4a5568;
            font-size: 0.95rem;
        }

        .detail-row {
            display: flex;
            gap: 12px;
        }

        .detail-label {
            font-weight: 600;
            min-width: 80px;
            color: #718096;
        }

        .radio-custom {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            width: 20px;
            height: 20px;
            accent-color: #ff6b6b;
        }

        /* Shipping Methods - New Style */
        .shipping-options {
            display: grid;
            gap: 1rem;
        }

        .shipping-option {
            background: #f8fafc;
            border: 3px solid #e2e8f0;
            border-radius: 15px;
            padding: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .shipping-option:hover {
            background: white;
            border-color: #feca57;
            transform: translateY(-1px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .shipping-option.selected {
            background: white;
            border-color: #feca57;
            box-shadow: 0 5px 20px rgba(254, 202, 87, 0.2);
        }

        .shipping-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #feca57, #ff6b6b);
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .shipping-details {
            flex: 1;
        }

        .shipping-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 4px;
        }

        .shipping-desc {
            font-size: 0.85rem;
            color: #718096;
        }

        .shipping-price {
            font-size: 1.2rem;
            font-weight: 800;
            color: #ff6b6b;
        }

        /* Order Summary - New Style */
        .order-sidebar {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            height: fit-content;
            position: sticky;
            top: 2rem;
            box-shadow: 0 8px 40px rgba(0,0,0,0.06);
            border: 2px solid #f7fafc;
        }

        .sidebar-title {
            font-size: 1.4rem;
            font-weight: 800;
            color: #2d3748;
            margin-bottom: 2rem;
            text-align: center;
            position: relative;
        }

        .sidebar-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #ff6b6b, #feca57);
            border-radius: 2px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #f7fafc;
            font-size: 1rem;
        }

        .summary-label {
            color: #4a5568;
            font-weight: 500;
        }

        .summary-amount {
            font-weight: 700;
            color: #2d3748;
        }

        .total-row {
            border-top: 3px solid #f7fafc;
            border-bottom: none;
            margin-top: 1rem;
            padding-top: 1.5rem;
        }

        .total-label {
            font-size: 1.1rem;
            font-weight: 700;
            color: #2d3748;
        }

        .total-amount {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ff6b6b, #feca57);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Terms Section */
        .terms-container {
            background: #f0f9ff;
            border: 2px solid #bfdbfe;
            border-radius: 15px;
            padding: 1.5rem;
            margin: 2rem 0;
        }

        .terms-content {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .terms-checkbox {
            width: 18px;
            height: 18px;
            accent-color: #ff6b6b;
            margin-top: 2px;
        }

        .terms-label {
            font-size: 0.9rem;
            color: #374151;
            line-height: 1.5;
        }

        .terms-label a {
            color: #ff6b6b;
            font-weight: 600;
            text-decoration: none;
        }

        .terms-label a:hover {
            text-decoration: underline;
        }

        /* Security Info */
        .security-info {
            background: #f0fdf4;
            border: 2px solid #bbf7d0;
            border-radius: 12px;
            padding: 1rem;
            margin: 1.5rem 0;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
            color: #166534;
        }

        .security-icon {
            color: #16a34a;
            font-size: 1rem;
        }

        /* Place Order Button */
        .place-order {
            width: 100%;
            background: linear-gradient(135deg, #ff6b6b, #feca57);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 15px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.3);
        }

        .place-order:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(255, 107, 107, 0.4);
            color: white;
        }

        .place-order:active {
            transform: translateY(-1px);
        }

        /* Modal Styling */
        .modal-content {
            border: none;
            border-radius: 20px;
            box-shadow: 0 25px 70px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(135deg, #ff6b6b, #feca57);
            color: white;
            border: none;
            padding: 1.5rem 2rem;
        }

        .modal-title {
            font-size: 1.3rem;
            font-weight: 700;
        }

        .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-body {
            padding: 2rem;
        }

        .form-section {
            margin-bottom: 1.5rem;
        }

        .input-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            display: block;
        }

        .input-field {
            width: 100%;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f9fafb;
        }

        .input-field:focus {
            border-color: #ff6b6b;
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.1);
            background: white;
        }

        .select-field {
            width: 100%;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f9fafb;
        }

        .select-field:focus {
            border-color: #ff6b6b;
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.1);
            background: white;
        }

        .save-btn {
            background: linear-gradient(135deg, #ff6b6b, #feca57);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .save-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.3);
        }

        /* Toast Notifications */
        .notification-container {
            position: fixed;
            top: 30px;
            right: 30px;
            z-index: 9999;
            max-width: 400px;
        }

        .toast-notification {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            border: none;
            padding: 1rem 1.5rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.3s ease;
        }

        .toast-success {
            border-left: 4px solid #10b981;
        }

        .toast-error {
            border-left: 4px solid #ef4444;
        }

        .toast-warning {
            border-left: 4px solid #f59e0b;
        }

        .toast-icon {
            font-size: 1.2rem;
        }

        .toast-success .toast-icon {
            color: #10b981;
        }

        .toast-error .toast-icon {
            color: #ef4444;
        }

        .toast-warning .toast-icon {
            color: #f59e0b;
        }

        .toast-message {
            flex: 1;
            font-size: 0.95rem;
            color: #374151;
        }

        .toast-close {
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Loading Animation */
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: #ffffff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .checkout-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .order-sidebar {
                position: relative;
                top: 0;
                order: -1;
            }
        }

        @media (max-width: 768px) {
            .checkout-header {
                padding: 1.5rem 0;
            }

            .header-content {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .checkout-title {
                font-size: 1.5rem;
            }

            .step-indicators {
                flex-wrap: wrap;
                gap: 1rem;
            }

            .step-indicators::before,
            .step-indicators .progress-bar {
                display: none;
            }

            .section-card {
                padding: 1.5rem;
            }

            .section-title {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .addresses-container {
                grid-template-columns: 1fr;
            }

            .order-sidebar {
                padding: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .checkout-container {
                padding: 0 15px;
            }

            .section-card,
            .order-sidebar {
                padding: 1rem;
            }

            .address-option,
            .shipping-option {
                padding: 1rem;
            }

            .modal-body {
                padding: 1.5rem;
            }
        }

        /* Hover Effects */
        .section-card:hover .title-icon {
            transform: scale(1.1);
        }

        .address-option:hover .address-type {
            transform: scale(1.05);
        }

        .shipping-option:hover .shipping-icon {
            transform: rotate(5deg) scale(1.05);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="checkout-header">
        <div class="container">
            <div class="header-content">
                <h1 class="checkout-title">Secure Checkout</h1>
                <div class="breadcrumb-clean">
                    <a href="#"><i class="fas fa-home"></i> Home</a>
                    <i class="fas fa-angle-right"></i>
                    <a href="#">Cart</a>
                    <i class="fas fa-angle-right"></i>
                    <span>Checkout</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Steps -->
    <div class="progress-container">
        <div class="container">
            <div class="progress-wrapper">
                <div class="step-indicators">
                    <div class="progress-bar"></div>
                    <div class="step-item">
                        <div class="step-number completed">
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="step-text">Cart</span>
                    </div>
                    <div class="step-item">
                        <div class="step-number active">2</div>
                        <span class="step-text active">Checkout</span>
                    </div>
                    <div class="step-item">
                        <div class="step-number pending">3</div>
                        <span class="step-text">Payment</span>
                    </div>
                    <div class="step-item">
                        <div class="step-number pending">4</div>
                        <span class="step-text">Complete</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="checkout-container">
            <!-- Left Side -->
            <div class="checkout-main">
                <!-- Shipping Address -->
                <div class="section-card">
                    <div class="section-title">
                        <div class="title-with-icon">
                            <div class="title-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            Shipping Address
                        </div>
                        <button class="add-new-btn" data-bs-toggle="modal" data-bs-target="#addressModal">
                            <i class="fas fa-plus"></i>
                            Add New
                        </button>
                    </div>

                    <div class="addresses-container">
                        <!-- Address Option 1 -->
                        <div class="address-option" data-address-id="1">
                            <input type="radio" name="shipping_address" class="radio-custom shipping_address" data-id="1">
                            <div class="address-header">
                                <div class="address-name">John Doe</div>
                                <div class="address-type">Home</div>
                            </div>
                            <div class="address-details">
                                <div class="detail-row">
                                    <span class="detail-label">Phone:</span>
                                    <span>+91 98765 43210</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Email:</span>
                                    <span>john@example.com</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Address:</span>
                                    <span>123 Main Street, Downtown, Mumbai, Maharashtra 400001</span>
                                </div>
                            </div>
                        </div>

                        <!-- Address Option 2 -->
                        <div class="address-option" data-address-id="2">
                            <input type="radio" name="shipping_address" class="radio-custom shipping_address" data-id="2">
                            <div class="address-header">
                                <div class="address-name">John Doe</div>
                                <div class="address-type">Office</div>
                            </div>
                            <div class="address-details">
                                <div class="detail-row">
                                    <span class="detail-label">Phone:</span>
                                    <span>+91 87654 32109</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Email:</span>
                                    <span>john.office@example.com</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Address:</span>
                                    <span>456 Business Park, Sector 5, Pune, Maharashtra 411001</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping Method -->
                <div class="section-card">
                    <div class="section-title">
                        <div class="title-with-icon">
                            <div class="title-icon">
                                <i class="fas fa-truck"></i>
                            </div>
                            Shipping Method
                        </div>
                    </div>

                    <div class="shipping-options">
                        <!-- Standard Shipping -->
                        <div class="shipping-option" data-method-id="1" data-cost="0">
                            <div class="shipping-icon">
                                <i class="fas fa-box"></i>
                            </div>
                            <div class="shipping-details">
                                <div class="shipping-name">Standard Delivery</div>
                                <div class="shipping-desc">5-7 business days • Free shipping</div>
                            </div>
                            <div class="shipping-price">Free</div>
                            <input type="radio" name="shipping_method" class="radio-custom shipping_method" value="1" data-id="0">
                        </div>

                        <!-- Express Shipping -->
                        <div class="shipping-option" data-method-id="2" data-cost="150">
                            <div class="shipping-icon">
                                <i class="fas fa-rocket"></i>
                            </div>
                            <div class="shipping-details">
                                <div class="shipping-name">Express Delivery</div>
                                <div class="shipping-desc">2-3 business days • Fast & secure</div>
                            </div>
                            <div class="shipping-price">₹150</div>
                            <input type="radio" name="shipping_method" class="radio-custom shipping_method" value="2" data-id="150">
                        </div>

                        <!-- Same Day Delivery -->
                        <div class="shipping-option" data-method-id="3" data-cost="300">
                            <div class="shipping-icon">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <div class="shipping-details">
                                <div class="shipping-name">Same Day Delivery</div>
                                <div class="shipping-desc">Order before 2 PM • Same day arrival</div>
                            </div>
                            <div class="shipping-price">₹300</div>
                            <input type="radio" name="shipping_method" class="radio-custom shipping_method" value="3" data-id="300">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Order Summary -->
            <div class="order-sidebar">
                <h3 class="sidebar-title">Order Summary</h3>

                <div class="summary-row">
                    <span class="summary-label">Subtotal</span>
                    <span class="summary-amount">₹24,999</span>
                </div>

                <div class="summary-row">
                    <span class="summary-label">Shipping</span>
                    <span class="summary-amount" id="shipping_fee">₹0</span>
                </div>

                <div class="summary-row">
                    <span class="summary-label">Coupon Discount</span>
                    <span class="summary-amount" style="color: #10b981;">-₹2,500</span>
                </div>

                <div class="summary-row">
                    <span class="summary-label">Tax (GST 18%)</span>
                    <span class="summary-amount">₹4,050</span>
                </div>

                <div class="summary-row total-row">
                    <span class="total-label">Total</span>
                    <span class="total-amount" id="total_amount" data-id="26549">₹26,549</span>
                </div>

                <!-- Terms -->
                <div class="terms-container">
                    <div class="terms-content">
                        <input type="checkbox" id="agree_terms" class="terms-checkbox agree_term" checked>
                        <label for="agree_terms" class="terms-label">
                            I agree to the <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a>
                        </label>
                    </div>
                </div>

                <!-- Security Info -->
                <div class="security-info">
                    <i class="fas fa-lock security-icon"></i>
                    <span>Your payment is secured with 256-bit SSL encryption</span>
                </div>

                <!-- Hidden Form -->
                <form id="checkOutForm" style="display: none;">
                    <input type="hidden" name="shipping_method_id" value="" id="shipping_method_id">
                    <input type="hidden" name="shipping_address_id" value="" id="shipping_address_id">
                </form>

                <!-- Place Order -->
                <a href="#" id="submitCheckoutForm" class="place-order">
                    <i class="fas fa-credit-card"></i>
                    Place Order
                </a>
            </div>
        </div>
    </div>

    <!-- Add Address Modal -->
    <div class="modal fade" id="addressModal" tabindex="-1" aria-labelledby="addressModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addressModalLabel">Add New Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addressForm">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-section">
                                    <label class="input-label">Full Name *</label>
                                    <input type="text" class="input-field" name="name" placeholder="Enter full name" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-section">
                                    <label class="input-label">Phone Number *</label>
                                    <input type="tel" class="input-field" name="phone" placeholder="+91 98765 43210" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-section">
                                    <label class="input-label">Email Address *</label>
                                    <input type="email" class="input-field" name="email" placeholder="your@email.com" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-section">
                                    <label class="input-label">Country *</label>
                                    <select class="select-field" name="country" required>
                                        <option value="">Select Country</option>
                                        <option value="India">India</option>
                                        <option value="USA">United States</option>
                                        <option value="UK">United Kingdom</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-section">
                                    <label class="input-label">State *</label>
                                    <input type="text" class="input-field" name="state" placeholder="Enter state" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-section">
                                    <label class="input-label">City *</label>
                                    <input type="text" class="input-field" name="city" placeholder="Enter city" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-section">
                                    <label class="input-label">ZIP Code *</label>
                                    <input type="text" class="input-field" name="zip" placeholder="400001" required>
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <div class="form-section">
                                    <label class="input-label">Full Address *</label>
                                    <input type="text" class="input-field" name="address" placeholder="Street address, apartment, etc." required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end gap-3 mt-4">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="save-btn">Save Address</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="notification-container"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toast notification function
        function showToast(message, type = 'success') {
            const container = document.querySelector('.notification-container');
            const toast = document.createElement('div');
            toast.className = `toast-notification toast-${type}`;
            
            const iconMap = {
                success: 'fa-check-circle',
                error: 'fa-times-circle',
                warning: 'fa-exclamation-triangle'
            };
            
            toast.innerHTML = `
                <i class="fas ${iconMap[type]} toast-icon"></i>
                <span class="toast-message">${message}</span>
                <button class="toast-close" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            container.appendChild(toast);
            
            // Auto remove after 4 seconds
            setTimeout(() => {
                if (toast && toast.parentElement) {
                    toast.remove();
                }
            }, 4000);
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Initialize form state
            const shippingMethodId = document.getElementById('shipping_method_id');
            const shippingAddressId = document.getElementById('shipping_address_id');
            
            shippingMethodId.value = '';
            shippingAddressId.value = '';

            // Address selection
            document.querySelectorAll('.address-option').forEach(option => {
                option.addEventListener('click', function() {
                    // Remove selected class from all options
                    document.querySelectorAll('.address-option').forEach(o => o.classList.remove('selected'));
                    
                    // Add selected class to clicked option
                    this.classList.add('selected');
                    
                    // Check the radio button
                    const radio = this.querySelector('input[type="radio"]');
                    radio.checked = true;
                    
                    // Update hidden field
                    shippingAddressId.value = radio.dataset.id;
                    
                    showToast('Shipping address selected successfully!', 'success');
                });
            });

            // Shipping method selection
            document.querySelectorAll('.shipping-option').forEach(option => {
                option.addEventListener('click', function() {
                    // Remove selected class from all options
                    document.querySelectorAll('.shipping-option').forEach(o => o.classList.remove('selected'));
                    
                    // Add selected class to clicked option
                    this.classList.add('selected');
                    
                    // Check the radio button
                    const radio = this.querySelector('input[type="radio"]');
                    radio.checked = true;
                    
                    // Update shipping fee and total
                    const shippingFee = parseFloat(radio.dataset.id);
                    const currentTotal = parseFloat(document.getElementById('total_amount').dataset.id);
                    const newTotal = currentTotal + shippingFee;
                    
                    document.getElementById('shipping_fee').textContent = shippingFee === 0 ? '₹0' : `₹${shippingFee}`;
                    document.getElementById('total_amount').textContent = `₹${newTotal.toLocaleString()}`;
                    document.getElementById('total_amount').dataset.id = newTotal;
                    
                    // Update hidden field
                    shippingMethodId.value = radio.value;
                    
                    showToast('Shipping method updated successfully!', 'success');
                });
            });

            // Address form submission
            document.getElementById('addressForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const submitBtn = this.querySelector('.save-btn');
                const originalText = submitBtn.textContent;
                
                // Show loading state
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner"></span> Saving...';
                
                // Simulate API call
                setTimeout(() => {
                    // Reset button
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                    
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('addressModal'));
                    modal.hide();
                    
                    // Reset form
                    this.reset();
                    
                    showToast('Address saved successfully!', 'success');
                }, 2000);
            });

            // Checkout form submission
            document.getElementById('submitCheckoutForm').addEventListener('click', function(e) {
                e.preventDefault();
                
                const agreeTerms = document.querySelector('.agree_term').checked;
                
                // Validation
                if (!shippingMethodId.value) {
                    showToast('Please select a shipping method', 'error');
                    return;
                }
                
                if (!shippingAddressId.value) {
                    showToast('Please select a shipping address', 'error');
                    return;
                }
                
                if (!agreeTerms) {
                    showToast('Please agree to the terms and conditions', 'error');
                    return;
                }
                
                // Show loading state
                const originalHtml = this.innerHTML;
                this.innerHTML = '<span class="spinner"></span> Processing Order...';
                this.style.pointerEvents = 'none';
                
                // Simulate API call
                setTimeout(() => {
                    // Reset button
                    this.innerHTML = originalHtml;
                    this.style.pointerEvents = 'auto';
                    
                    showToast('Order placed successfully! Redirecting to payment...', 'success');
                    
                    // Simulate redirect
                    setTimeout(() => {
                        // window.location.href = '/payment';
                        console.log('Redirecting to payment page...');
                    }, 1500);
                }, 3000);
            });

            // Add entrance animations
            const observeElements = document.querySelectorAll('.section-card, .order-sidebar');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }, index * 100);
                    }
                });
            }, { threshold: 0.1 });

            observeElements.forEach((el, index) => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(30px)';
                el.style.transition = `opacity 0.6s ease, transform 0.6s ease`;
                observer.observe(el);
            });
        });
    </script>
</body>
</html>