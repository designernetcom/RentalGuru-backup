@extends('admin.layouts.master1')

@section('content')
<style>
    /* Modern Admin Orders Page Styles */
    .orders-dashboard {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 0;
    }

    .section-header {
        background: transparent;
        padding: 30px 0 20px 0;
        border: none;
        margin-bottom: 0;
    }

    .section-header h1 {
        color: white;
        font-size: 36px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .section-header .section-header-breadcrumb {
        color: rgba(255,255,255,0.8);
    }

    .section-header .section-header-breadcrumb .breadcrumb-item a {
        color: rgba(255,255,255,0.9);
        text-decoration: none;
    }

    /* Statistics Cards */
    .stats-row {
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border: none;
        height: 100%;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: linear-gradient(45deg, rgba(255,255,255,0.1), rgba(255,255,255,0.05));
        border-radius: 50%;
        transform: translate(30px, -30px);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
        margin-bottom: 15px;
        position: relative;
        z-index: 2;
    }

    .stat-card.total .stat-icon {
        background: linear-gradient(45deg, #667eea, #764ba2);
    }

    .stat-card.pending .stat-icon {
        background: linear-gradient(45deg, #ffc107, #ffdd59);
    }

    .stat-card.processing .stat-icon {
        background: linear-gradient(45deg, #17a2b8, #5bc5d3);
    }

    .stat-card.delivered .stat-icon {
        background: linear-gradient(45deg, #28a745, #5cbf2a);
    }

    .stat-card.revenue .stat-icon {
        background: linear-gradient(45deg, #e74c3c, #ec7063);
    }

    .stat-card.canceled .stat-icon {
        background: linear-gradient(45deg, #6c757d, #adb5bd);
    }

    .stat-number {
        font-size: 32px;
        font-weight: 700;
        color: #2c3e50;
        margin: 0;
        position: relative;
        z-index: 2;
    }

    .stat-label {
        font-size: 14px;
        color: #6c757d;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 5px;
        position: relative;
        z-index: 2;
    }

    .stat-trend {
        font-size: 12px;
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 5px;
        position: relative;
        z-index: 2;
    }

    .trend-up {
        color: #28a745;
    }

    .trend-down {
        color: #dc3545;
    }

    /* Main Orders Card */
    .orders-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border: none;
        overflow: hidden;
    }

    .orders-card .card-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: none;
        padding: 25px 30px;
        border-bottom: 1px solid #e9ecef;
    }

    .orders-card .card-header h4 {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        color: #2c3e50;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .orders-card .card-body {
        padding: 30px;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .btn-modern {
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        border: none;
        text-decoration: none;
    }

    .btn-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        text-decoration: none;
    }

    .btn-primary-modern {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
    }

    .btn-success-modern {
        background: linear-gradient(45deg, #28a745, #5cbf2a);
        color: white;
    }

    .btn-info-modern {
        background: linear-gradient(45deg, #17a2b8, #5bc5d3);
        color: white;
    }

    .btn-warning-modern {
        background: linear-gradient(45deg, #ffc107, #ffdd59);
        color: white;
    }

    /* Filters Section */
    .filters-section {
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
        border: 1px solid rgba(255,255,255,0.2);
    }

    .filter-group {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    .filter-group:last-child {
        margin-bottom: 0;
    }

    .filter-group label {
        font-weight: 600;
        color: #495057;
        min-width: 100px;
        font-size: 14px;
    }

    .filter-select {
        padding: 8px 15px;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        background: white;
        color: #495057;
        font-size: 14px;
        min-width: 150px;
        transition: all 0.3s ease;
    }

    .filter-select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    /* DataTable Enhancements */
    .dataTables_wrapper {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 14px;
    }

    .dataTables_wrapper .dataTables_filter input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .table {
        border-collapse: separate;
        border-spacing: 0;
    }

    .table thead th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 15px;
        border: none;
        border-bottom: 2px solid #5a67d8;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .table tbody tr {
        transition: all 0.2s ease;
    }

    .table tbody tr:hover {
        background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
        transform: scale(1.01);
        box-shadow: 0 3px 10px rgba(102, 126, 234, 0.1);
    }

    .table tbody td {
        padding: 15px;
        border: none;
        border-bottom: 1px solid #f1f3f4;
        vertical-align: middle;
        font-size: 14px;
    }

    /* Status Badges */
    .badge {
        font-size: 11px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 20px;
        text-transform: capitalize;
    }

    .badge-pending {
        background: rgba(255, 193, 7, 0.15);
        color: #ff6b0d;
        border: 1px solid rgba(255, 193, 7, 0.3);
    }

    .badge-processing {
        background: rgba(23, 162, 184, 0.15);
        color: #17a2b8;
        border: 1px solid rgba(23, 162, 184, 0.3);
    }

    .badge-shipped {
        background: rgba(102, 126, 234, 0.15);
        color: #667eea;
        border: 1px solid rgba(102, 126, 234, 0.3);
    }

    .badge-delivered {
        background: rgba(76, 175, 80, 0.15);
        color: #4CAF50;
        border: 1px solid rgba(76, 175, 80, 0.3);
    }

    .badge-canceled {
        background: rgba(231, 76, 60, 0.15);
        color: #e74c3c;
        border: 1px solid rgba(231, 76, 60, 0.3);
    }

    /* Pagination */
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 8px 16px;
        margin: 0 2px;
        border-radius: 8px;
        border: 1px solid #dee2e6;
        background: white;
        color: #495057;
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

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .section-header h1 {
            font-size: 28px;
        }

        .stat-card {
            margin-bottom: 20px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .filter-group {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-group label {
            min-width: auto;
            margin-bottom: 5px;
        }
    }

    /* Animation */
    .fade-in {
        animation: fadeInUp 0.6s ease-out;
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

    .slide-in {
        animation: slideIn 0.5s ease-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
</style>

<div class="orders-dashboard">
    <div class="container-fluid">
        <!-- Header Section -->
        <div class="section-header fade-in">
            <h1>
                <i class="fas fa-shopping-bag"></i>
                Orders Management
            </h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active">
                   
                </div>
                <div class="breadcrumb-item">Orders</div>
            </div>
        </div>



        <!-- Main Orders Section -->
        <div class="section-body slide-in">
            <div class="row">
                <div class="col-12">
                    <div class="orders-card">
                        <div class="card-header">
                            <h4>
                                <i class="fas fa-list"></i>
                                Orders Management
                            </h4>
                        </div>
                        <div class="card-body">
                            <!-- Action Buttons -->
                       

                            <!-- Filters Section -->
                            <div class="filters-section">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="filter-group">
                                            <label for="statusFilter">Status:</label>
                                            <select id="statusFilter" class="filter-select">
                                                <option value="">All Orders</option>
                                                <option value="pending">Pending</option>
                                                <option value="processed_and_ready_to_ship">Processing</option>
                                                <option value="shipped">Shipped</option>
                                                <option value="delivered">Delivered</option>
                                                <option value="canceled">Canceled</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="filter-group">
                                            <label for="paymentFilter">Payment:</label>
                                            <select id="paymentFilter" class="filter-select">
                                                <option value="">All Payments</option>
                                                <option value="1">Paid</option>
                                                <option value="0">Pending</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="filter-group">
                                            <label for="dateFilter">Date Range:</label>
                                            <select id="dateFilter" class="filter-select">
                                                <option value="">All Time</option>
                                                <option value="today">Today</option>
                                                <option value="week">This Week</option>
                                                <option value="month">This Month</option>
                                                <option value="year">This Year</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="filter-group">
                                            <label>&nbsp;</label>
                                            <button class="btn-modern btn-primary-modern" onclick="resetFilters()">
                                                <i class="fas fa-times"></i>
                                                Reset Filters
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- DataTable -->
                            <div class="table-responsive">
                                {{ $dataTable->table(['class' => 'table table-hover', 'style' => 'width: 100%']) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize filters
    initializeFilters();
    
    // Auto-refresh stats every 30 seconds
    setInterval(updateStats, 30000);
});

function initializeFilters() {
    const statusFilter = document.getElementById('statusFilter');
    const paymentFilter = document.getElementById('paymentFilter');
    const dateFilter = document.getElementById('dateFilter');
    
    // Add event listeners for filters
    [statusFilter, paymentFilter, dateFilter].forEach(filter => {
        if (filter) {
            filter.addEventListener('change', applyFilters);
        }
    });
}

function applyFilters() {
    // Get filter values
    const status = document.getElementById('statusFilter').value;
    const payment = document.getElementById('paymentFilter').value;
    const date = document.getElementById('dateFilter').value;
    
    // Apply filters to DataTable
    const table = $('.table').DataTable();
    
    // Apply status filter
    if (status) {
        table.column(3).search(status); // Assuming status is in column 3
    } else {
        table.column(3).search('');
    }
    
    // Apply payment filter
    if (payment) {
        table.column(4).search(payment === '1' ? 'Paid' : 'Pending'); // Assuming payment is in column 4
    } else {
        table.column(4).search('');
    }
    
    table.draw();
}

function resetFilters() {
    document.getElementById('statusFilter').value = '';
    document.getElementById('paymentFilter').value = '';
    document.getElementById('dateFilter').value = '';
    
    const table = $('.table').DataTable();
    table.search('').columns().search('').draw();
}

function exportOrders() {
    // Implement export functionality
    window.location.href = '/admin/orders/export';
}

function updateStats() {
    // Fetch updated statistics
    fetch('/admin/orders/stats')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('totalOrders').textContent = data.stats.total;
                document.getElementById('pendingOrders').textContent = data.stats.pending;
                document.getElementById('processingOrders').textContent = data.stats.processed;
                document.getElementById('deliveredOrders').textContent = data.stats.delivered;
                document.getElementById('totalRevenue').textContent = '$' + new Intl.NumberFormat().format(data.stats.total_revenue);
                document.getElementById('canceledOrders').textContent = data.stats.canceled;
            }
        })
        .catch(error => console.log('Stats update failed:', error));
}

// Refresh orders
document.getElementById('refreshOrders')?.addEventListener('click', function() {
    const icon = this.querySelector('i');
    icon.classList.add('fa-spin');
    
    const table = $('.table').DataTable();
    table.ajax.reload(() => {
        icon.classList.remove('fa-spin');
        updateStats();
    });
});

// Add smooth animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe all stat cards
document.querySelectorAll('.stat-card').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(card);
});
</script>
@endsection

@push('scripts')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
@endpush