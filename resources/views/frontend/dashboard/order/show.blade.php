@php
    $address = json_decode($order->order_address);
    $shipping = json_decode($order->shpping_method);
    $coupon = json_decode($order->coupon);
@endphp

@extends('frontend.layouts.master')

@section('title')
    {{ $settings->site_name }} || Order Details
@endsection

<style>
    * {
        box-sizing: border-box;
    }

    body {
        background: #f8f9fa;
        font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    #wsus__breadcrumb {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 25px 0;
        position: relative;
        overflow: hidden;
    }

    #wsus__breadcrumb::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
        animation: float 20s infinite linear;
    }

    @keyframes float {
        0% { transform: translateX(0) translateY(0); }
        100% { transform: translateX(-60px) translateY(-60px); }
    }

    .wsus_breadcrumb_overlay {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 20px 25px;
        border: 1px solid rgba(255,255,255,0.2);
        position: relative;
        z-index: 2;
    }

    #wsus__breadcrumb h4 {
        color: white;
        font-size: 28px;
        font-weight: 700;
        margin: 0 0 10px 0;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    #wsus__breadcrumb ul {
        display: flex;
        align-items: center;
        gap: 10px;
        list-style: none;
        padding: 0;
        margin: 0;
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

    #wsus__dashboard {
        padding: 40px 0 80px;
        background: transparent;
    }

    .dashboard_content {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
        position: relative;
    }

    .dashboard-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 30px 40px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        animation: pulse 4s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.7; }
        50% { transform: scale(1.1); opacity: 0.3; }
    }

    .dashboard-header h3 {
        font-size: 32px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 15px;
        position: relative;
        z-index: 2;
    }

    .order-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255,255,255,0.2);
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        margin-top: 15px;
        position: relative;
        z-index: 2;
    }

    .wsus__dashboard_profile {
        padding: 0;
    }

    /* Invoice Container */
    .invoice-print {
        background: white;
    }

    .wsus__invoice_area {
        padding: 0;
    }

    .wsus__invoice_header {
        padding: 40px;
        border-bottom: 1px solid #e9ecef;
    }

    .wsus__invoice_content .row {
        margin: 0;
    }

    .wsus__invoice_single {
        padding: 25px;
        background: #f8f9fa;
        border-radius: 15px;
        border-left: 4px solid #667eea;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }

    .wsus__invoice_single:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .wsus__invoice_single h5 {
        color: #667eea;
        font-size: 16px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .wsus__invoice_single h5::before {
        content: '';
        width: 20px;
        height: 2px;
        background: #667eea;
    }

    .wsus__invoice_single h6 {
        font-size: 18px;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 10px;
    }

    .wsus__invoice_single p {
        margin: 8px 0;
        color: #6c757d;
        font-size: 14px;
        line-height: 1.5;
    }

    /* Order ID Special Styling */
    .order-id-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-left: none;
    }

    .order-id-section h5 {
        color: white;
    }

    .order-id-section h5::before {
        background: white;
    }

    .order-id-section h6,
    .order-id-section p {
        color: rgba(255,255,255,0.9);
    }

    .order-id-number {
        font-family: 'Courier New', monospace;
        font-size: 20px;
        font-weight: 700;
        background: rgba(255,255,255,0.2);
        padding: 8px 15px;
        border-radius: 10px;
        display: inline-block;
        margin-top: 5px;
    }

    /* Products Table */
    .wsus__invoice_description {
        padding: 40px;
    }

    .table-container {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin-bottom: 30px;
    }

    .table {
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table thead tr {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .table th {
        background: transparent;
        color: white;
        font-weight: 700;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 20px 15px;
        border: none;
        vertical-align: middle;
    }

    .table tbody tr {
        transition: all 0.3s ease;
        border: none;
    }

    .table tbody tr:hover {
        background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
        transform: scale(1.01);
    }

    .table td {
        padding: 20px 15px;
        border: none;
        border-bottom: 1px solid #f1f3f4;
        vertical-align: middle;
        font-size: 14px;
    }

    .table td.name {
        max-width: 300px;
    }

    .table td.name p {
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 10px;
        font-size: 16px;
    }

    .table td.name span {
        display: block;
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 12px;
        margin-bottom: 5px;
        display: inline-block;
        margin-right: 8px;
    }

    .vendor-name {
        font-weight: 600;
        color: #28a745;
        background: rgba(40, 167, 69, 0.1);
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        display: inline-block;
    }

    .amount-cell {
        font-weight: 700;
        color: #2c3e50;
        font-size: 16px;
    }

    .qty-cell {
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        font-weight: 700;
        text-align: center;
        padding: 8px 16px;
        border-radius: 20px;
        display: inline-block;
        min-width: 40px;
    }

    .total-cell {
        font-weight: 700;
        color: #e74c3c;
        font-size: 18px;
    }

    /* Invoice Footer */
    .wsus__invoice_footer {
        background: #f8f9fa;
        padding: 30px 40px;
        border-top: 2px dashed #dee2e6;
    }

    .wsus__invoice_footer p {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 12px 0;
        font-size: 16px;
        padding: 10px 0;
        border-bottom: 1px solid #e9ecef;
    }

    .wsus__invoice_footer p:last-child {
        border-bottom: none;
        font-size: 20px;
        font-weight: 700;
        color: #2c3e50;
        background: white;
        padding: 15px 20px;
        border-radius: 10px;
        margin-top: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .wsus__invoice_footer p span {
        font-weight: 600;
        color: #6c757d;
    }

    .positive-amount {
        color: #e74c3c;
    }

    .negative-amount {
        color: #28a745;
    }

    /* Action Buttons */
    .invoice-actions {
        padding: 30px 40px;
        background: white;
        border-top: 1px solid #e9ecef;
        display: flex;
        gap: 15px;
        justify-content: flex-end;
        flex-wrap: wrap;
    }

    .btn-action {
        padding: 12px 30px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        border: none;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-print {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-print:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        color: white;
        text-decoration: none;
    }

    .btn-download {
        background: white;
        color: #28a745;
        border: 2px solid #28a745;
    }

    .btn-download:hover {
        background: #28a745;
        color: white;
        text-decoration: none;
    }

    .btn-back {
        background: white;
        color: #6c757d;
        border: 2px solid #6c757d;
    }

    .btn-back:hover {
        background: #6c757d;
        color: white;
        text-decoration: none;
    }

    /* Status Indicators */
    .payment-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .payment-status.paid {
        background: rgba(76, 175, 80, 0.15);
        color: #4CAF50;
        border: 1px solid rgba(76, 175, 80, 0.3);
    }

    .payment-status.pending {
        background: rgba(255, 193, 7, 0.15);
        color: #ff6b0d;
        border: 1px solid rgba(255, 193, 7, 0.3);
    }

    .payment-status.failed {
        background: rgba(231, 76, 60, 0.15);
        color: #e74c3c;
        border: 1px solid rgba(231, 76, 60, 0.3);
    }

    /* Print Styles */
    @media print {
        body * {
            visibility: hidden;
        }
        
        .invoice-print,
        .invoice-print * {
            visibility: visible;
        }
        
        .invoice-print {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            background: white;
        }
        
        .invoice-actions,
        .dashboard-header {
            display: none !important;
        }
        
        .wsus__invoice_single {
            break-inside: avoid;
        }
        
        .table {
            break-inside: auto;
        }
        
        .table tr {
            break-inside: avoid;
            break-after: auto;
        }
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .dashboard-header {
            padding: 25px 20px;
        }

        .wsus__invoice_header,
        .wsus__invoice_description,
        .wsus__invoice_footer,
        .invoice-actions {
            padding: 20px;
        }

        .wsus__invoice_single {
            padding: 20px;
        }

        .table-responsive {
            font-size: 12px;
        }

        .table th,
        .table td {
            padding: 10px 8px;
        }

        .invoice-actions {
            flex-direction: column;
        }

        .btn-action {
            text-align: center;
            justify-content: center;
        }

        .order-id-number {
            font-size: 16px;
        }
    }

    /* Animation */
    .fade-in {
        animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .slide-in {
        animation: slideInRight 0.5s ease-out;
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
</style>

<!--============================
    BREADCRUMB START
==============================-->
<section id="wsus__breadcrumb">
    <div class="wsus_breadcrumb_overlay">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h4><i class="fas fa-user-circle"></i> User Dashboard</h4>
                    <ul>
                        <li><a href="{{route('home')}}"><i class="fas fa-home"></i> Home</a></li>
                        <li><a href="{{route('user.orders')}}">Orders</a></li>
                        <li><a href="#">Order Details</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!--============================
    BREADCRUMB END
==============================-->

<!--============================
    DASHBOARD START
==============================-->
<section id="wsus__dashboard">
    <div class="container">
        <div class="row">
            <div class="col-xl-3 col-xxl-3 col-lg-3">
                @include('vendor.layouts.sidebar')
            </div>
            <div class="col-xl-9 col-xxl-9 col-lg-9">
                <div class="dashboard_content fade-in">
                    <!-- Dashboard Header -->
                    <div class="dashboard-header">
                        <h3><i class="fas fa-file-invoice"></i> Order Details</h3>
                        <div class="order-status-badge">
                            <i class="fas fa-info-circle"></i>
                            Status: {{ config('order_status.order_status_admin')[$order->order_status]['status'] }}
                        </div>
                    </div>

                    <div class="wsus__dashboard_profile">
                        <!--============================
                            INVOICE SECTION START
                        ==============================-->
                        <section class="invoice-print slide-in">
                            <div class="wsus__invoice_area">
                                <!-- Invoice Header -->
                                <div class="wsus__invoice_header">
                                    <div class="wsus__invoice_content">
                                        <div class="row">
                                            <div class="col-xl-4 col-md-6 mb-4">
                                                <div class="wsus__invoice_single">
                                                    <h5><i class="fas fa-user"></i> Billing Information</h5>
                                                    <h6>{{ $address->name }}</h6>
                                                    <p><i class="fas fa-envelope me-2"></i>{{ $address->email }}</p>
                                                    <p><i class="fas fa-phone me-2"></i>{{ $address->phone }}</p>
                                                    <p><i class="fas fa-map-marker-alt me-2"></i>{{ $address->address }}, {{ $address->city }}, {{ $address->state }}, {{ $address->zip }}</p>
                                                    <p><i class="fas fa-globe me-2"></i>{{ $address->country }}</p>
                                                </div>
                                            </div>
                                            <div class="col-xl-4 col-md-6 mb-4">
                                                <div class="wsus__invoice_single">
                                                    <h5><i class="fas fa-shipping-fast"></i> Shipping Information</h5>
                                                    <h6>{{ $address->name }}</h6>
                                                    <p><i class="fas fa-envelope me-2"></i>{{ $address->email }}</p>
                                                    <p><i class="fas fa-phone me-2"></i>{{ $address->phone }}</p>
                                                    <p><i class="fas fa-map-marker-alt me-2"></i>{{ $address->address }}, {{ $address->city }}, {{ $address->state }}, {{ $address->zip }}</p>
                                                    <p><i class="fas fa-globe me-2"></i>{{ $address->country }}</p>
                                                </div>
                                            </div>
                                            <div class="col-xl-4 col-md-12">
                                                <div class="wsus__invoice_single order-id-section">
                                                    <h5><i class="fas fa-receipt"></i> Order Information</h5>
                                                    <h6>Order ID</h6>
                                                    <div class="order-id-number">#{{ $order->invocie_id }}</div>
                                                    <p><i class="fas fa-credit-card me-2"></i>Payment: {{ $order->payment_method }}</p>
                                                    <p><i class="fas fa-check-circle me-2"></i>
                                                        <span class="payment-status {{ strtolower($order->payment_status) }}">
                                                            <i class="fas fa-circle" style="font-size: 6px;"></i>
                                                            {{ ucfirst($order->payment_status) }}
                                                        </span>
                                                    </p>
                                                    <p><i class="fas fa-hashtag me-2"></i>Transaction: {{ $order->transaction->transaction_id }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Products Table -->
                                <div class="wsus__invoice_description">
                                    <div class="table-container">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th class="name"><i class="fas fa-box me-2"></i>Product</th>
                                                        <th class="amount"><i class="fas fa-store me-2"></i>Vendor</th>
                                                        <th class="amount"><i class="fas fa-tag me-2"></i>Unit Price</th>
                                                        <th class="quentity"><i class="fas fa-sort-numeric-up me-2"></i>Quantity</th>
                                                        <th class="total"><i class="fas fa-calculator me-2"></i>Total</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($order->orderProducts as $product)
                                                        @php
                                                            $variants = json_decode($product->variants);
                                                        @endphp
                                                        <tr>
                                                            <td class="name">
                                                                <p>{{ $product->product_name }}</p>
                                                                @foreach ($variants as $key => $item)
                                                                    <span>{{ $key }}: {{ $item->name }} ({{ $settings->currency_icon }}{{ $item->price }})</span>
                                                                @endforeach
                                                            </td>
                                                            <td class="amount">
                                                                <span class="vendor-name">{{ $product->vendor->shop_name }}</span>
                                                            </td>
                                                            <td class="amount">
                                                                <span class="amount-cell">{{ $settings->currency_icon }}{{ number_format($product->unit_price, 2) }}</span>
                                                            </td>
                                                            <td class="quentity">
                                                                <span class="qty-cell">{{ $product->qty }}</span>
                                                            </td>
                                                            <td class="total">
                                                                <span class="total-cell">{{ $settings->currency_icon }}{{ number_format($product->unit_price * $product->qty, 2) }}</span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- Invoice Footer -->
                                <div class="wsus__invoice_footer">
                                    <p>
                                        <span><i class="fas fa-clipboard-list me-2"></i>Sub Total:</span> 
                                        <span>{{ @$settings->currency_icon }}{{ number_format(@$order->sub_total, 2) }}</span>
                                    </p>
                                    <p>
                                        <span><i class="fas fa-shipping-fast me-2"></i>Shipping Fee:</span> 
                                        <span class="positive-amount">+{{ @$settings->currency_icon }}{{ number_format(@$shipping->cost, 2) }}</span>
                                    </p>
                                    <p>
                                        <span><i class="fas fa-ticket-alt me-2"></i>Coupon Discount:</span> 
                                        <span class="negative-amount">-{{ @$settings->currency_icon }}{{ number_format(@$coupon->discount ? $coupon->discount : 0, 2) }}</span>
                                    </p>
                                    <p>
                                        <span><i class="fas fa-money-check-alt me-2"></i>Total Amount:</span>
                                        <span>{{ @$settings->currency_icon }}{{ number_format(@$order->amount, 2) }}</span>
                                    </p>
                                </div>
                            </div>
                        </section>
                        <!--============================
                            INVOICE SECTION END
                        ==============================-->

                        <!-- Action Buttons -->
                        <div class="invoice-actions">
                            <a href="{{route('user.orders')}}" class="btn-action btn-back">
                                <i class="fas fa-arrow-left"></i>
                                Back to Orders
                            </a>
                            <button class="btn-action btn-download" onclick="downloadPDF()">
                                <i class="fas fa-download"></i>
                                Download PDF
                            </button>
                            <button class="btn-action btn-print print_invoice">
                                <i class="fas fa-print"></i>
                                Print Invoice
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Enhanced print functionality
    $('.print_invoice').on('click', function() {
        // Add print-specific styles
        const printStyles = `
            <style>
                @media print {
                    body { font-family: Arial, sans-serif; }
                    .wsus__invoice_area { padding: 20px; }
                    .wsus__invoice_single { margin-bottom: 20px; page-break-inside: avoid; }
                    .table { page-break-inside: auto; }
                    .table tr { page-break-inside: avoid; page-break-after: auto; }
                    .invoice-actions, .dashboard-header { display: none !important; }
                }
            </style>
        `;
        
        let printContents = $('.invoice-print').html();
        let originalContents = $('body').html();

        $('body').html(`
            <html>
                <head>
                    <title>Invoice #{{ $order->invocie_id }}</title>
                    ${printStyles}
                </head>
                <body>
                    ${printContents}
                </body>
            </html>
        `);

        window.print();
        $('body').html(originalContents);
        location.reload(); // Reload to restore all functionality
    });

    // Download PDF functionality (requires jsPDF library)
    window.downloadPDF = function() {
        // Show loading state
        const downloadBtn = document.querySelector('.btn-download');
        const originalText = downloadBtn.innerHTML;
        downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';
        downloadBtn.disabled = true;

        // Simulate PDF generation (replace with actual PDF generation logic)
        setTimeout(() => {
            // Reset button
            downloadBtn.innerHTML = originalText;
            downloadBtn.disabled = false;
            
            // You can integrate with libraries like jsPDF or html2pdf.js here
            alert('PDF download functionality can be implemented using libraries like jsPDF or html2pdf.js');
        }, 2000);
    };

    // Add ripple effect to buttons
    document.querySelectorAll('.btn-action').forEach(button => {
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

    // Add hover effects for invoice sections
    document.querySelectorAll('.wsus__invoice_single').forEach(section => {
        section.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px)';
            this.style.boxShadow = '0 10px 30px rgba(0,0,0,0.15)';
        });
        
        section.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 8px 25px rgba(0,0,0,0.1)';
        });
    });

    // Animate table rows on load
    const tableRows = document.querySelectorAll('.table tbody tr');
    tableRows.forEach((row, index) => {
        row.style.opacity = '0';
        row.style.transform = 'translateX(20px)';
        
        setTimeout(() => {
            row.style.transition = 'all 0.5s ease';
            row.style.opacity = '1';
            row.style.transform = 'translateX(0)';
        }, index * 100);
    });

    // Add click-to-copy functionality for order ID
    const orderIdElement = document.querySelector('.order-id-number');
    if (orderIdElement) {
        orderIdElement.style.cursor = 'pointer';
        orderIdElement.title = 'Click to copy order ID';
        
        orderIdElement.addEventListener('click', function() {
            const orderId = this.textContent;
            navigator.clipboard.writeText(orderId).then(() => {
                // Show temporary success message
                const originalText = this.textContent;
                this.textContent = 'Copied!';
                this.style.backgroundColor = 'rgba(76, 175, 80, 0.3)';
                
                setTimeout(() => {
                    this.textContent = originalText;
                    this.style.backgroundColor = 'rgba(255,255,255,0.2)';
                }, 1500);
            });
        });
    }

    // Format currency numbers with animation
    const currencyElements = document.querySelectorAll('.amount-cell, .total-cell');
    currencyElements.forEach(element => {
        const value = element.textContent;
        element.style.opacity = '0';
        
        setTimeout(() => {
            element.style.transition = 'opacity 0.5s ease';
            element.style.opacity = '1';
        }, Math.random() * 500);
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
    
    .wsus__invoice_single {
        transition: all 0.3s ease;
    }
    
    .order-id-number {
        transition: all 0.3s ease;
    }
    
    .order-id-number:hover {
        background: rgba(255,255,255,0.3) !important;
        transform: scale(1.05);
    }
`;
document.head.appendChild(style);
</script>
@endsection

@push('scripts')
    <!-- Include html2pdf.js for PDF generation (optional) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    
    <script>
        // Enhanced PDF download with html2pdf.js
        window.downloadPDF = function() {
            const downloadBtn = document.querySelector('.btn-download');
            const originalText = downloadBtn.innerHTML;
            downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating PDF...';
            downloadBtn.disabled = true;

            const element = document.querySelector('.invoice-print');
            const opt = {
                margin: 1,
                filename: 'invoice-{{ $order->invocie_id }}.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
            };

            html2pdf().set(opt).from(element).save().then(() => {
                downloadBtn.innerHTML = originalText;
                downloadBtn.disabled = false;
            }).catch(() => {
                downloadBtn.innerHTML = originalText;
                downloadBtn.disabled = false;
                alert('Error generating PDF. Please try again.');
            });
        };
    </script>
@endpush