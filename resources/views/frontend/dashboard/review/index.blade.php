@extends('frontend.layouts.master')

@section('title') {{$settings->site_name}} || Reviews @endsection

@section('content')
<!--=============================
    REVIEWS DASHBOARD START
==============================-->
<section id="wsus__dashboard" class="py-4 py-md-5">
    <div class="container-fluid px-3 px-md-4">
        <div class="row g-4">
            <!-- Sidebar -->
            <div class="col-xl-3 col-lg-4">
                <div class="dashboard-sidebar">
                    @include('frontend.dashboard.layouts.sidebar')
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-xl-9 col-lg-8">
                <div class="dashboard-main-content">
                    <!-- Header Section -->
                    <div class="content-header mb-4">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <div class="header-left">
                                <h2 class="page-title mb-1">My Reviews</h2>
                                <p class="page-subtitle text-muted">Manage and view all your product reviews</p>
                            </div>
                            <div class="header-actions">
                                <button class="btn btn-outline-primary btn-sm me-2">
                                    <i class="fas fa-download me-1"></i>Export
                                </button>
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i>Write Review
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Stats Cards -->
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6 col-lg-3">
                            <div class="stats-card">
                                <div class="stats-icon bg-primary-soft">
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                                <div class="stats-content">
                                    <h4 class="stats-number">24</h4>
                                    <p class="stats-label">Total Reviews</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="stats-card">
                                <div class="stats-icon bg-success-soft">
                                    <i class="fas fa-thumbs-up text-success"></i>
                                </div>
                                <div class="stats-content">
                                    <h4 class="stats-number">18</h4>
                                    <p class="stats-label">Approved</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="stats-card">
                                <div class="stats-icon bg-warning-soft">
                                    <i class="fas fa-clock text-warning"></i>
                                </div>
                                <div class="stats-content">
                                    <h4 class="stats-number">4</h4>
                                    <p class="stats-label">Pending</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="stats-card">
                                <div class="stats-icon bg-info-soft">
                                    <i class="fas fa-chart-line text-info"></i>
                                </div>
                                <div class="stats-content">
                                    <h4 class="stats-number">4.5</h4>
                                    <p class="stats-label">Avg Rating</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filters Section -->
                    <div class="filters-section mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body py-3">
                                <div class="row g-3 align-items-center">
                                    <div class="col-md-3">
                                        <div class="form-group mb-0">
                                            <select class="form-select form-select-sm">
                                                <option>All Status</option>
                                                <option>Approved</option>
                                                <option>Pending</option>
                                                <option>Rejected</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group mb-0">
                                            <select class="form-select form-select-sm">
                                                <option>All Ratings</option>
                                                <option>5 Stars</option>
                                                <option>4 Stars</option>
                                                <option>3 Stars</option>
                                                <option>2 Stars</option>
                                                <option>1 Star</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="search-box">
                                            <input type="text" class="form-control form-control-sm" placeholder="Search reviews...">
                                            <i class="fas fa-search search-icon"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <button class="btn btn-outline-secondary btn-sm w-100">
                                            <i class="fas fa-filter me-1"></i>Filter
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Reviews Table/Content -->
                    <div class="reviews-content">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom-0 py-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <h6 class="mb-0 fw-semibold">Reviews List</h6>
                                    <div class="view-toggle">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button type="button" class="btn btn-outline-secondary active">
                                                <i class="fas fa-list"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary">
                                                <i class="fas fa-th-large"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    {{ $dataTable->table(['class' => 'table table-hover align-middle mb-0 modern-table']) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Custom Styles -->
<style>
/* Modern Dashboard Styles */
.dashboard-main-content {
    background: transparent;
}

.content-header .page-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 0;
}

.page-subtitle {
    font-size: 0.875rem;
    color: #6c757d;
    margin-bottom: 0;
}

/* Stats Cards */
.stats-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    border: 1px solid #f0f0f0;
    transition: all 0.3s ease;
    height: 100%;
}

.stats-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.12);
}

.stats-card .stats-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    margin-bottom: 1rem;
}

.bg-primary-soft { background-color: rgba(13, 110, 253, 0.1); }
.bg-success-soft { background-color: rgba(25, 135, 84, 0.1); }
.bg-warning-soft { background-color: rgba(255, 193, 7, 0.1); }
.bg-info-soft { background-color: rgba(13, 202, 240, 0.1); }

.stats-number {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 0.25rem;
}

.stats-label {
    font-size: 0.875rem;
    color: #6c757d;
    margin-bottom: 0;
    font-weight: 500;
}

/* Filters Section */
.filters-section .card {
    border-radius: 12px;
}

.search-box {
    position: relative;
}

.search-box .form-control {
    padding-right: 2.5rem;
    border-radius: 8px;
    border: 1px solid #e0e0e0;
}

.search-icon {
    position: absolute;
    right: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 0.875rem;
}

/* Modern Table */
.modern-table {
    border: none;
}

.modern-table thead th {
    background-color: #f8f9fa;
    border: none;
    font-weight: 600;
    font-size: 0.875rem;
    color: #495057;
    padding: 1rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.modern-table tbody tr {
    border-bottom: 1px solid #f0f0f0;
    transition: background-color 0.2s ease;
}

.modern-table tbody tr:hover {
    background-color: #f8f9fa;
}

.modern-table tbody td {
    border: none;
    padding: 1rem;
    vertical-align: middle;
}

/* Buttons */
.btn {
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-primary {
    background-color: #0066cc;
    border-color: #0066cc;
}

.btn-primary:hover {
    background-color: #0056b3;
    border-color: #0056b3;
    transform: translateY(-1px);
}

.btn-outline-primary {
    color: #0066cc;
    border-color: #0066cc;
}

.btn-outline-primary:hover {
    background-color: #0066cc;
    border-color: #0066cc;
}

/* Form Controls */
.form-select, .form-control {
    border-radius: 8px;
    border: 1px solid #e0e0e0;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.form-select:focus, .form-control:focus {
    border-color: #0066cc;
    box-shadow: 0 0 0 0.2rem rgba(0, 102, 204, 0.15);
}

/* Cards */
.card {
    border-radius: 12px;
    border: 1px solid #f0f0f0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.card-header {
    border-bottom: 1px solid #f0f0f0;
    padding: 1.25rem 1.5rem;
}

/* View Toggle */
.view-toggle .btn-group .btn {
    border-radius: 6px;
    padding: 0.375rem 0.75rem;
}

.view-toggle .btn.active {
    background-color: #0066cc;
    border-color: #0066cc;
    color: white;
}

/* Responsive Design */
@media (max-width: 768px) {
    .content-header {
        text-align: center;
    }
    
    .header-actions {
        width: 100%;
        justify-content: center;
    }
    
    .stats-card {
        padding: 1.25rem;
    }
    
    .stats-number {
        font-size: 1.5rem;
    }
}

/* Dashboard Sidebar Enhancements */
.dashboard-sidebar {
    position: sticky;
    top: 2rem;
}

/* Animation */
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

.dashboard-main-content > * {
    animation: fadeInUp 0.5s ease forwards;
}

.dashboard-main-content > *:nth-child(2) {
    animation-delay: 0.1s;
}

.dashboard-main-content > *:nth-child(3) {
    animation-delay: 0.2s;
}

.dashboard-main-content > *:nth-child(4) {
    animation-delay: 0.3s;
}
</style>

<!--=============================
    REVIEWS DASHBOARD END
==============================-->
@endsection

@push('scripts')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
    
    <script>
        // Enhanced DataTable styling
        $(document).ready(function() {
            // Add custom styling to DataTable elements
            $('.dataTables_wrapper').addClass('modern-datatable');
            $('.dataTables_filter input').addClass('form-control form-control-sm').attr('placeholder', 'Search reviews...');
            $('.dataTables_length select').addClass('form-select form-select-sm');
            $('.dataTables_info').addClass('text-muted small');
            $('.dataTables_paginate .paginate_button').addClass('btn btn-sm');
            $('.dataTables_paginate .paginate_button.current').addClass('btn-primary');
            $('.dataTables_paginate .paginate_button:not(.current)').addClass('btn-outline-secondary');
        });
    </script>
@endpush