@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || My Orders
@endsection

@section('content')
<style>
    /* Keep all your existing CSS styles... */
    * {
        box-sizing: border-box;
    }

    #wsus__breadcrumb {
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

    /* Dashboard Layout */
    .dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    .dashboard_content {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        padding: 0;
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

    .dashboard-header .header-stats {
        display: flex;
        gap: 30px;
        margin-top: 20px;
        position: relative;
        z-index: 2;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 10px;
        background: rgba(255,255,255,0.1);
        padding: 10px 20px;
        border-radius: 25px;
        backdrop-filter: blur(10px);
    }

    .stat-number {
        font-size: 20px;
        font-weight: 700;
    }

    .stat-label {
        font-size: 14px;
        opacity: 0.9;
    }

    /* Filters Section */
    .filters-section {
        padding: 25px 40px;
        background: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
    }

    .filters-container {
        display: flex;
        gap: 20px;
        align-items: center;
        flex-wrap: wrap;
    }

    .filter-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .filter-group label {
        font-weight: 600;
        color: #495057;
        font-size: 14px;
        white-space: nowrap;
    }

    .filter-select {
        padding: 8px 15px;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        background: white;
        color: #495057;
        font-size: 14px;
        min-width: 120px;
        transition: all 0.3s ease;
    }

    .filter-select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .search-box {
        flex: 1;
        max-width: 300px;
        position: relative;
    }

    .search-input {
        width: 100%;
        padding: 10px 40px 10px 15px;
        border: 1px solid #dee2e6;
        border-radius: 25px;
        background: white;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .search-icon {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
    }

    /* Orders Table */
    .wsus__dash_pro_area {
        padding: 40px;
    }

    .orders-table-container {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    /* Custom DataTable Styling */
    .table {
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table thead th {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        color: #495057;
        font-weight: 700;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 20px 15px;
        border: none;
        border-bottom: 2px solid #dee2e6;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .table tbody tr {
        transition: all 0.3s ease;
        border: none;
    }

    .table tbody tr:hover {
        background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
        transform: scale(1.01);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.1);
    }

    .table tbody td {
        padding: 20px 15px;
        border: none;
        border-bottom: 1px solid #f1f3f4;
        vertical-align: middle;
        font-size: 14px;
    }

    /* Order ID Styling */
    .order-id {
        font-family: 'Courier New', monospace;
        font-weight: 700;
        color: #667eea;
        background: rgba(102, 126, 234, 0.1);
        padding: 5px 10px;
        border-radius: 15px;
        display: inline-block;
        min-width: 120px;
        text-align: center;
    }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
        min-width: 100px;
        justify-content: center;
    }

    .status-badge.pending {
        background: rgba(255, 193, 7, 0.15);
        color: #ff6b0d;
        border: 1px solid rgba(255, 193, 7, 0.3);
    }

    .status-badge.processing,
    .status-badge.processed-and-ready-to-ship {
        background: rgba(23, 162, 184, 0.15);
        color: #17a2b8;
        border: 1px solid rgba(23, 162, 184, 0.3);
    }

    .status-badge.shipped,
    .status-badge.out-for-delivery {
        background: rgba(102, 126, 234, 0.15);
        color: #667eea;
        border: 1px solid rgba(102, 126, 234, 0.3);
    }

    .status-badge.delivered {
        background: rgba(76, 175, 80, 0.15);
        color: #4CAF50;
        border: 1px solid rgba(76, 175, 80, 0.3);
    }

    .status-badge.canceled,
    .status-badge.cancelled {
        background: rgba(231, 76, 60, 0.15);
        color: #e74c3c;
        border: 1px solid rgba(231, 76, 60, 0.3);
    }

    .status-badge i {
        font-size: 8px;
    }

    /* Amount Styling */
    .order-amount {
        font-weight: 700;
        font-size: 16px;
        color: #2c3e50;
    }

    .order-amount.large {
        color: #e74c3c;
    }

    /* Date Styling */
    .order-date {
        color: #6c757d;
        font-size: 13px;
    }

    .order-time {
        color: #adb5bd;
        font-size: 11px;
        display: block;
        margin-top: 2px;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-action {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border: 1px solid transparent;
        cursor: pointer;
    }

    .btn-view {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-view:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        color: white;
        text-decoration: none;
    }

    .btn-track {
        background: white;
        color: #28a745;
        border-color: #28a745;
    }

    .btn-track:hover {
        background: #28a745;
        color: white;
        text-decoration: none;
    }

    .btn-cancel {
        background: white;
        color: #dc3545;
        border-color: #dc3545;
    }

    .btn-cancel:hover {
        background: #dc3545;
        color: white;
        text-decoration: none;
    }

    /* ORDER DETAILS MODAL STYLES */
    .order-details-modal .modal-dialog {
        max-width: 900px;
        margin: 30px auto;
    }

    .order-details-modal .modal-content {
        border: none;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        overflow: hidden;
    }

    .order-details-modal .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 25px 30px;
        border: none;
        position: relative;
    }

    .order-details-modal .modal-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 150px;
        height: 150px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        animation: pulse 4s infinite;
    }

    .order-details-modal .modal-title {
        font-size: 24px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 15px;
        position: relative;
        z-index: 2;
    }

    .order-details-modal .btn-close {
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 1;
        position: relative;
        z-index: 2;
    }

    .order-details-modal .modal-body {
        padding: 0;
        background: #f8f9fa;
    }

    /* Order Summary Section */
    .order-summary {
        background: white;
        padding: 30px;
        border-bottom: 1px solid #e9ecef;
    }

    .order-summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .summary-card {
        background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
        padding: 20px;
        border-radius: 12px;
        border-left: 4px solid #667eea;
    }

    .summary-card h6 {
        color: #667eea;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 0 0 8px 0;
    }

    .summary-card .value {
        font-size: 18px;
        font-weight: 700;
        color: #2c3e50;
        margin: 0;
    }

    .summary-card .sub-value {
        font-size: 12px;
        color: #6c757d;
        margin-top: 4px;
    }

    /* Order Status Timeline */
    .status-timeline {
        background: white;
        padding: 30px;
        border-bottom: 1px solid #e9ecef;
    }

    .timeline {
        position: relative;
        padding-left: 30px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 10px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e9ecef;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 25px;
        padding-left: 30px;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -8px;
        top: 5px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #e9ecef;
        border: 3px solid white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .timeline-item.active::before {
        background: #28a745;
    }

    .timeline-item.current::before {
        background: #667eea;
        animation: pulse-dot 1.5s infinite;
    }

    @keyframes pulse-dot {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.2); }
    }

    .timeline-content h6 {
        margin: 0 0 5px 0;
        font-weight: 700;
        color: #2c3e50;
    }

    .timeline-content .timeline-date {
        font-size: 12px;
        color: #6c757d;
    }

    /* Order Items Section */
    .order-items {
        background: white;
        padding: 30px;
        border-bottom: 1px solid #e9ecef;
    }

    .item-card {
        display: flex;
        gap: 15px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 12px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }

    .item-card:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .item-image {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        object-fit: cover;
        background: #e9ecef;
    }

    .item-details {
        flex: 1;
    }

    .item-name {
        font-weight: 700;
        color: #2c3e50;
        margin: 0 0 5px 0;
        font-size: 16px;
    }

    .item-variant {
        font-size: 14px;
        color: #6c757d;
        margin: 0 0 10px 0;
    }

    .item-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .item-quantity {
        font-size: 14px;
        color: #495057;
    }

    .item-price {
        font-weight: 700;
        color: #667eea;
        font-size: 16px;
    }

    /* Shipping & Billing Address */
    .addresses-section {
        background: white;
        padding: 30px;
        border-bottom: 1px solid #e9ecef;
    }

    .addresses-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-top: 20px;
    }

    .address-card {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 12px;
        border-left: 4px solid #667eea;
    }

    .address-card h6 {
        color: #667eea;
        font-weight: 700;
        margin: 0 0 15px 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .address-details p {
        margin: 0 0 5px 0;
        color: #495057;
        line-height: 1.5;
    }

    /* Payment Information */
    .payment-section {
        background: white;
        padding: 30px;
    }

    .payment-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .payment-card {
        background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
        padding: 20px;
        border-radius: 12px;
        border-left: 4px solid #28a745;
    }

    .payment-card h6 {
        color: #28a745;
        font-weight: 700;
        margin: 0 0 10px 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Loading States */
    .loading-state {
        text-align: center;
        padding: 40px;
        color: #6c757d;
    }

    .loading-spinner {
        width: 40px;
        height: 40px;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #667eea;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto 20px;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* DataTable Pagination */
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 8px 16px;
        margin: 0 2px;
        border-radius: 8px;
        border: 1px solid #dee2e6;
        background: white;
        color: #495057;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: #667eea;
    }

    .dataTables_wrapper .dataTables_info {
        color: #6c757d;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .dataTables_wrapper .dataTables_length select {
        padding: 5px 30px 5px 10px;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        background: white;
        color: #495057;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 80px;
        margin-bottom: 20px;
        color: #e9ecef;
    }

    .empty-state h3 {
        font-size: 24px;
        margin-bottom: 10px;
        color: #495057;
    }

    .empty-state p {
        font-size: 16px;
        margin-bottom: 30px;
    }

    .btn-start-shopping {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 12px 30px;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
    }

    .btn-start-shopping:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        color: white;
        text-decoration: none;
    }

    /* Loading States */
    .loading-row {
        background: linear-gradient(90deg, #f1f3f4 25%, rgba(241, 243, 244, 0.5) 50%, #f1f3f4 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
    }

    @keyframes loading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }

    /* Mobile Responsiveness */
    @media (max-width: 1200px) {
        .dashboard-header {
            padding: 25px 30px;
        }

        .wsus__dash_pro_area {
            padding: 30px 20px;
        }

        .filters-section {
            padding: 20px 30px;
        }
    }

    @media (max-width: 768px) {
        .dashboard-header h3 {
            font-size: 24px;
        }

        .header-stats {
            flex-direction: column;
            gap: 15px;
        }

        .filters-container {
            flex-direction: column;
            align-items: stretch;
        }

        .search-box {
            max-width: none;
        }

        .table-responsive {
            font-size: 12px;
        }

        .order-id {
            min-width: 80px;
            font-size: 11px;
        }

        .status-badge {
            min-width: 80px;
            font-size: 10px;
            padding: 4px 8px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-action {
            justify-content: center;
        }

        .order-details-modal .modal-dialog {
            margin: 15px;
            max-width: none;
        }

        .order-summary-grid,
        .addresses-grid,
        .payment-grid {
            grid-template-columns: 1fr;
        }

        .item-card {
            flex-direction: column;
        }

        .item-meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
    }

    /* Animation Classes */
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

    .slide-in-right {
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
    DASHBOARD START
==============================-->
<section id="wsus__dashboard">
    <div class="container dashboard-container">
        <div class="row">
            <div class="col-xl-8 col-xxl-9 col-lg-8 order-lg-2 order-1 ms-auto">
                <div class="dashboard_content fade-in">
                    <!-- Dashboard Header -->
                    <div class="dashboard-header">
                        <h3><i class="fas fa-box-open"></i> My Orders</h3>
                        <div class="header-stats">
                            <div class="stat-item">
                                <i class="fas fa-shopping-cart"></i>
                                <div>
                                    <div class="stat-number">{{ $totalOrders ?? 0 }}</div>
                                    <div class="stat-label">Total Orders</div>
                                </div>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-clock"></i>
                                <div>
                                    <div class="stat-number">{{ $pendingOrders ?? 0 }}</div>
                                    <div class="stat-label">Pending</div>
                                </div>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-check-circle"></i>
                                <div>
                                    <div class="stat-number">{{ $completedOrders ?? 0 }}</div>
                                    <div class="stat-label">Completed</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filters Section -->
                    <div class="filters-section">
                        <div class="filters-container">
                            <div class="filter-group">
                                <label for="status-filter">Status:</label>
                                <select id="status-filter" class="filter-select">
                                    <option value="">All Orders</option>
                                    <option value="pending">Pending</option>
                                    <option value="processing">Processing</option>
                                    <option value="shipped">Shipped</option>
                                    <option value="out-for-delivery">Out for Delivery</option>
                                    <option value="delivered">Delivered</option>
                                    <option value="canceled">Canceled</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                            
                            <div class="filter-group">
                                <label for="date-filter">Period:</label>
                                <select id="date-filter" class="filter-select">
                                    <option value="">All Time</option>
                                    <option value="today">Today</option>
                                    <option value="week">This Week</option>
                                    <option value="month">This Month</option>
                                    <option value="year">This Year</option>
                                </select>
                            </div>

                            <div class="search-box">
                                <input type="text" class="search-input" placeholder="Search orders by ID, product name..." id="order-search">
                                <i class="fas fa-search search-icon"></i>
                            </div>

                            <button class="btn btn-sm btn-outline-primary" id="refresh-orders" title="Refresh">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Orders Table -->
                    <div class="wsus__dash_pro_area">
                        <div class="orders-table-container slide-in-right">
                            <div class="table-responsive">
                                {{ $dataTable->table(['class' => 'table table-hover', 'style' => 'width: 100%', 'id' => 'user-orders-table']) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-4 col-xxl-3 col-lg-4 order-lg-1 order-2">
                @include('frontend.dashboard.layouts.sidebar')
            </div>
        </div>
    </div>
</section>

<!-- Order Details Modal -->
<div class="modal fade order-details-modal" id="orderDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-receipt"></i>
                    Order Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Loading State -->
                <div class="loading-state" id="orderDetailsLoading">
                    <div class="loading-spinner"></div>
                    <p>Loading order details...</p>
                </div>

                <!-- Order Details Content -->
                <div id="orderDetailsContent" style="display: none;">
                    <!-- Order Summary -->
                    <div class="order-summary">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Order Summary</h5>
                            <span class="order-id" id="modalOrderId">#ORD-12345</span>
                        </div>
                        
                        <div class="order-summary-grid">
                            <div class="summary-card">
                                <h6>Order Status</h6>
                                <div class="value" id="modalOrderStatus">
                                    <span class="status-badge pending">Pending</span>
                                </div>
                            </div>
                            <div class="summary-card">
                                <h6>Payment Status</h6>
                                <div class="value" id="modalPaymentStatus">
                                    <span class="status-badge">Paid</span>
                                </div>
                            </div>
                            <div class="summary-card">
                                <h6>Order Date</h6>
                                <div class="value" id="modalOrderDate">Dec 15, 2024</div>
                                <div class="sub-value" id="modalOrderTime">2:30 PM</div>
                            </div>
                            <div class="summary-card">
                                <h6>Total Amount</h6>
                                <div class="value" id="modalTotalAmount">$299.99</div>
                                <div class="sub-value" id="modalItemCount">3 items</div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Status Timeline -->
                    <div class="status-timeline">
                        <h5 class="mb-3">Order Progress</h5>
                        <div class="timeline" id="orderTimeline">
                            <!-- Timeline items will be populated by JavaScript -->
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="order-items">
                        <h5 class="mb-3">Order Items</h5>
                        <div id="orderItemsList">
                            <!-- Order items will be populated by JavaScript -->
                        </div>
                    </div>

                    <!-- Shipping & Billing Address -->
                    <div class="addresses-section">
                        <h5 class="mb-3">Address Information</h5>
                        <div class="addresses-grid">
                            <div class="address-card">
                                <h6><i class="fas fa-shipping-fast"></i> Shipping Address</h6>
                                <div class="address-details" id="shippingAddress">
                                    <!-- Shipping address will be populated -->
                                </div>
                            </div>
                            <div class="address-card">
                                <h6><i class="fas fa-file-invoice"></i> Billing Address</h6>
                                <div class="address-details" id="billingAddress">
                                    <!-- Billing address will be populated -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Information -->
                    <div class="payment-section">
                        <h5 class="mb-3">Payment Information</h5>
                        <div class="payment-grid">
                            <div class="payment-card">
                                <h6><i class="fas fa-credit-card"></i> Payment Method</h6>
                                <div class="value" id="paymentMethod">Credit Card</div>
                                <div class="sub-value" id="paymentDetails">**** **** **** 1234</div>
                            </div>
                            <div class="payment-card">
                                <h6><i class="fas fa-receipt"></i> Transaction ID</h6>
                                <div class="value" id="transactionId">TXN123456789</div>
                            </div>
                            <div class="payment-card">
                                <h6><i class="fas fa-calculator"></i> Order Breakdown</h6>
                                <div id="orderBreakdown">
                                    <!-- Order breakdown will be populated -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="downloadInvoice">
                    <i class="fas fa-download"></i> Download Invoice
                </button>
                <button type="button" class="btn btn-info" id="trackOrder">
                    <i class="fas fa-map-marker-alt"></i> Track Order
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Order Modal -->
<div class="modal fade" id="cancelOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to cancel this order?</p>
                <div class="form-group">
                    <label for="cancel-reason">Reason for cancellation:</label>
                    <select class="form-control" id="cancel-reason">
                        <option value="">Select a reason</option>
                        <option value="changed_mind">Changed my mind</option>
                        <option value="found_better_price">Found better price</option>
                        <option value="delivery_time">Delivery time too long</option>
                        <option value="payment_issue">Payment issue</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group mt-2" id="other-reason-group" style="display: none;">
                    <label for="other-reason">Please specify:</label>
                    <textarea class="form-control" id="other-reason" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keep Order</button>
                <button type="button" class="btn btn-danger" id="confirm-cancel">Cancel Order</button>
            </div>
        </div>
    </div>
</div>

<!--============================
    DASHBOARD END
==============================-->

<script>
let ordersTable;

document.addEventListener('DOMContentLoaded', function() {
    // Wait for DataTable to be initialized
    setTimeout(() => {
        ordersTable = $('#user-orders-table').DataTable();
        
        // Initialize filters
        initializeFilters();
        
        // Initialize other functionality
        initializeButtons();
        
        // Initialize order details functionality
        initializeOrderDetails();
        
    }, 1000);
});

function initializeFilters() {
    const statusFilter = document.getElementById('status-filter');
    const dateFilter = document.getElementById('date-filter');
    const searchInput = document.getElementById('order-search');
    
    // Status filter
    statusFilter?.addEventListener('change', function() {
        if (ordersTable) {
            ordersTable.column(6).search(this.value).draw(); // Order status column
            this.classList.toggle('filter-active', this.value !== '');
        }
    });
    
    // Search functionality
    let searchTimeout;
    searchInput?.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            if (ordersTable) {
                ordersTable.search(this.value).draw();
            }
        }, 300);
    });
    
    // Date filter
    dateFilter?.addEventListener('change', function() {
        if (ordersTable) {
            // This would need custom implementation based on your date column
            console.log('Date filter:', this.value);
            this.classList.toggle('filter-active', this.value !== '');
        }
    });
}

function initializeButtons() {
    // Refresh button
    document.getElementById('refresh-orders')?.addEventListener('click', function() {
        if (ordersTable) {
            const icon = this.querySelector('i');
            icon.classList.add('fa-spin');
            ordersTable.ajax.reload(() => {
                icon.classList.remove('fa-spin');
                showToast('Orders refreshed successfully', 'success');
            });
        }
    });
    
    // Cancel order functionality
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('cancel-order')) {
            const orderId = e.target.dataset.orderId;
            cancelOrder(orderId);
        }
    });
    
    // Cancel reason handler
    document.getElementById('cancel-reason')?.addEventListener('change', function() {
        const otherGroup = document.getElementById('other-reason-group');
        otherGroup.style.display = this.value === 'other' ? 'block' : 'none';
    });
    
    // Confirm cancel order
    document.getElementById('confirm-cancel')?.addEventListener('click', function() {
        const orderId = this.dataset.orderId;
        const reason = document.getElementById('cancel-reason').value;
        const otherReason = document.getElementById('other-reason').value;
        
        if (!reason) {
            showToast('Please select a reason for cancellation', 'error');
            return;
        }
        
        // Make AJAX request to cancel order
        fetch(`/user/orders/${orderId}/cancel`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify({
                reason: reason === 'other' ? otherReason : reason
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                if (ordersTable) {
                    ordersTable.ajax.reload();
                }
                const modal = bootstrap.Modal.getInstance(document.getElementById('cancelOrderModal'));
                if (modal) modal.hide();
            } else {
                showToast(data.message, 'error');
            }
        })
        .catch(error => {
            showToast('An error occurred. Please try again.', 'error');
            console.error('Error:', error);
        });
    });
}

function initializeOrderDetails() {
    // Handle view order details clicks
    document.addEventListener('click', function(e) {
        if (e.target.closest('.btn-view') || e.target.classList.contains('view-order-details')) {
            e.preventDefault();
            const orderId = e.target.dataset.orderId || e.target.closest('.btn-view').dataset.orderId;
            if (orderId) {
                showOrderDetails(orderId);
            }
        }
    });

    // Download invoice functionality
    document.getElementById('downloadInvoice')?.addEventListener('click', function() {
        const orderId = this.dataset.orderId;
        if (orderId) {
            window.open(`/user/orders/${orderId}/invoice`, '_blank');
        }
    });

    // Track order functionality
    document.getElementById('trackOrder')?.addEventListener('click', function() {
        const orderId = this.dataset.orderId;
        if (orderId) {
            window.open(`/user/orders/${orderId}/track`, '_blank');
        }
    });
}

function showOrderDetails(orderId) {
    const modal = new bootstrap.Modal(document.getElementById('orderDetailsModal'));
    
    // Show loading state
    document.getElementById('orderDetailsLoading').style.display = 'block';
    document.getElementById('orderDetailsContent').style.display = 'none';
    
    // Set order ID for action buttons
    document.getElementById('downloadInvoice').dataset.orderId = orderId;
    document.getElementById('trackOrder').dataset.orderId = orderId;
    
    modal.show();
    
    // Fetch order details
    fetch(`/user/orders/${orderId}/details`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            populateOrderDetails(data.order);
            document.getElementById('orderDetailsLoading').style.display = 'none';
            document.getElementById('orderDetailsContent').style.display = 'block';
        } else {
            showToast(data.message || 'Failed to load order details', 'error');
            modal.hide();
        }
    })
    .catch(error => {
        console.error('Error fetching order details:', error);
        showToast('An error occurred while loading order details', 'error');
        modal.hide();
    });
}

function populateOrderDetails(order) {
    // Update modal title and order ID
    document.getElementById('modalOrderId').textContent = `#${order.invoice_id}`;
    
    // Update order summary
    document.getElementById('modalOrderStatus').innerHTML = getStatusBadge(order.order_status);
    document.getElementById('modalPaymentStatus').innerHTML = getPaymentStatusBadge(order.payment_status);
    document.getElementById('modalOrderDate').textContent = formatDate(order.created_at);
    document.getElementById('modalOrderTime').textContent = formatTime(order.created_at);
    document.getElementById('modalTotalAmount').textContent = `${order.currency_icon}${order.amount}`;
    document.getElementById('modalItemCount').textContent = `${order.product_qty} item${order.product_qty > 1 ? 's' : ''}`;
    
    // Update timeline
    populateTimeline(order.order_status, order.created_at);
    
    // Update order items
    populateOrderItems(order.order_items || []);
    
    // Update addresses
    populateAddresses(order.address);
    
    // Update payment information
    populatePaymentInfo(order);
}

function getStatusBadge(status) {
    const statusMap = {
        'pending': '<span class="status-badge pending"><i class="fas fa-clock"></i> Pending</span>',
        'processed_and_ready_to_ship': '<span class="status-badge processing"><i class="fas fa-cog"></i> Processing</span>',
        'dropped_off': '<span class="status-badge shipped"><i class="fas fa-truck"></i> Dropped Off</span>',
        'shipped': '<span class="status-badge shipped"><i class="fas fa-shipping-fast"></i> Shipped</span>',
        'out_for_delivery': '<span class="status-badge out-for-delivery"><i class="fas fa-route"></i> Out for Delivery</span>',
        'delivered': '<span class="status-badge delivered"><i class="fas fa-check-circle"></i> Delivered</span>',
        'canceled': '<span class="status-badge canceled"><i class="fas fa-times-circle"></i> Canceled</span>'
    };
    return statusMap[status] || `<span class="status-badge">${status}</span>`;
}

function getPaymentStatusBadge(status) {
    return status === 1 ? 
        '<span class="status-badge delivered"><i class="fas fa-check-circle"></i> Paid</span>' : 
        '<span class="status-badge pending"><i class="fas fa-clock"></i> Pending</span>';
}

function populateTimeline(currentStatus, orderDate) {
    const timeline = document.getElementById('orderTimeline');
    const statuses = [
        { key: 'pending', label: 'Order Placed', icon: 'fas fa-shopping-cart' },
        { key: 'processed_and_ready_to_ship', label: 'Processing', icon: 'fas fa-cog' },
        { key: 'shipped', label: 'Shipped', icon: 'fas fa-shipping-fast' },
        { key: 'out_for_delivery', label: 'Out for Delivery', icon: 'fas fa-route' },
        { key: 'delivered', label: 'Delivered', icon: 'fas fa-check-circle' }
    ];
    
    const currentIndex = statuses.findIndex(s => s.key === currentStatus);
    
    timeline.innerHTML = statuses.map((status, index) => {
        const isActive = index <= currentIndex;
        const isCurrent = index === currentIndex;
        const itemClass = isActive ? (isCurrent ? 'current' : 'active') : '';
        
        return `
            <div class="timeline-item ${itemClass}">
                <div class="timeline-content">
                    <h6><i class="${status.icon}"></i> ${status.label}</h6>
                    <div class="timeline-date">
                        ${isActive ? formatDate(orderDate) : 'Pending'}
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

function populateOrderItems(items) {
    const container = document.getElementById('orderItemsList');
    
    if (!items || items.length === 0) {
        container.innerHTML = '<p class="text-muted">No items found for this order.</p>';
        return;
    }
    
    container.innerHTML = items.map(item => `
        <div class="item-card">
            <img src="${item.product_image || '/default-product.jpg'}" alt="${item.product_name}" class="item-image">
            <div class="item-details">
                <h6 class="item-name">${item.product_name}</h6>
                <p class="item-variant">
                    ${item.product_variant ? `Variant: ${item.product_variant}` : ''}
                    ${item.product_size ? `Size: ${item.product_size}` : ''}
                    ${item.product_color ? `Color: ${item.product_color}` : ''}
                </p>
                <div class="item-meta">
                    <span class="item-quantity">Qty: ${item.qty}</span>
                    <span class="item-price">${item.currency_icon}${item.unit_price}</span>
                </div>
            </div>
        </div>
    `).join('');
}

function populateAddresses(address) {
    if (!address) {
        document.getElementById('shippingAddress').innerHTML = '<p class="text-muted">No shipping address available</p>';
        document.getElementById('billingAddress').innerHTML = '<p class="text-muted">No billing address available</p>';
        return;
    }
    
    const shippingHtml = `
        <p><strong>${address.name}</strong></p>
        <p>${address.email}</p>
        <p>${address.phone}</p>
        <p>${address.address}</p>
        <p>${address.city}, ${address.state} ${address.zip}</p>
        <p>${address.country}</p>
    `;
    
    document.getElementById('shippingAddress').innerHTML = shippingHtml;
    document.getElementById('billingAddress').innerHTML = shippingHtml; // Assuming same for both
}

function populatePaymentInfo(order) {
    document.getElementById('paymentMethod').textContent = order.payment_method || 'N/A';
    document.getElementById('paymentDetails').textContent = order.payment_details || '';
    document.getElementById('transactionId').textContent = order.transaction_id || 'N/A';
    
    // Order breakdown
    const breakdown = `
        <div style="font-size: 14px; line-height: 1.6;">
            <div class="d-flex justify-content-between mb-1">
                <span>Subtotal:</span>
                <span>${order.currency_icon}${order.sub_total || 0}</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span>Shipping:</span>
                <span>${order.currency_icon}${order.delivery_charge || 0}</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span>Tax:</span>
                <span>${order.currency_icon}${order.tax || 0}</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span>Coupon:</span>
                <span>-${order.currency_icon}${order.coupon_discount || 0}</span>
            </div>
            <hr style="margin: 8px 0;">
            <div class="d-flex justify-content-between" style="font-weight: 700; color: #667eea;">
                <span>Total:</span>
                <span>${order.currency_icon}${order.amount}</span>
            </div>
        </div>
    `;
    document.getElementById('orderBreakdown').innerHTML = breakdown;
}

// Utility functions
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

function formatTime(dateString) {
    const date = new Date(dateString);
    return date.toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Cancel order function
function cancelOrder(orderId) {
    document.getElementById('confirm-cancel').dataset.orderId = orderId;
    const modal = new bootstrap.Modal(document.getElementById('cancelOrderModal'));
    modal.show();
}

// Toast notification function
function showToast(message, type = 'success') {
    // Create toast container if it doesn't exist
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999;';
        document.body.appendChild(container);
    }
    
    const toast = document.createElement('div');
    toast.style.cssText = `
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        padding: 15px 20px;
        margin-bottom: 10px;
        border-left: 4px solid ${type === 'success' ? '#28a745' : '#dc3545'};
        display: flex;
        align-items: center;
        gap: 10px;
        transform: translateX(100%);
        transition: transform 0.3s ease;
    `;
    
    const icons = {
        success: 'fas fa-check-circle',
        error: 'fas fa-exclamation-circle',
        warning: 'fas fa-exclamation-triangle',
        info: 'fas fa-info-circle'
    };
    
    toast.innerHTML = `
        <i class="${icons[type] || icons.success}"></i>
        <span>${message}</span>
        <button onclick="this.parentElement.remove()" style="background: none; border: none; font-size: 18px; color: #999; cursor: pointer; margin-left: auto;">×</button>
    `;
    
    container.appendChild(toast);
    
    // Show toast
    setTimeout(() => toast.style.transform = 'translateX(0)', 100);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        toast.style.transform = 'translateX(100%)';
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

// Auto-refresh for pending orders every 30 seconds
setInterval(() => {
    const pendingCount = {{ $pendingOrders ?? 0 }};
    if (pendingCount > 0 && ordersTable) {
        // Silently refresh data without showing loading
        console.log('Checking for order updates...');
        // You could add logic here to check for status updates
    }
}, 30000);
</script>
@endsection

@push('scripts')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
@endpush

@push('styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush