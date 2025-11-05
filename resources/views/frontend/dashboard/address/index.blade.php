@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || My Addresses
@endsection

@section('content')
<style>
    * {
        box-sizing: border-box;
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

    .address-stats {
        display: flex;
        gap: 20px;
        margin-top: 15px;
        position: relative;
        z-index: 2;
    }

    .stat-item {
        background: rgba(255,255,255,0.2);
        padding: 10px 20px;
        border-radius: 20px;
        backdrop-filter: blur(10px);
    }

    .stat-number {
        font-size: 20px;
        font-weight: 700;
        margin: 0;
    }

    .stat-label {
        font-size: 12px;
        opacity: 0.9;
        margin-top: 2px;
    }

    .wsus__dashboard_add {
        padding: 40px;
    }

    /* Address Cards */
    .address-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }

    .wsus__dash_add_single {
        background: white;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        border: 2px solid #f1f3f4;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .wsus__dash_add_single::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .wsus__dash_add_single:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.15);
        border-color: #667eea;
    }

    .wsus__dash_add_single:hover::before {
        opacity: 1;
    }

    .wsus__dash_add_single h4 {
        color: #2c3e50;
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 20px 0;
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f1f3f4;
    }

    .address-type-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .wsus__dash_add_single ul {
        list-style: none;
        padding: 0;
        margin: 0 0 25px 0;
    }

    .wsus__dash_add_single ul li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 12px;
        padding: 8px 0;
        border-bottom: 1px solid #f8f9fa;
    }

    .wsus__dash_add_single ul li:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }

    .wsus__dash_add_single ul li span {
        color: #667eea;
        font-weight: 600;
        font-size: 14px;
        text-transform: capitalize;
        min-width: 80px;
        flex-shrink: 0;
    }

    .wsus__dash_add_single ul li::before {
        content: '';
        width: 6px;
        height: 6px;
        background: #667eea;
        border-radius: 50%;
        margin-top: 8px;
        flex-shrink: 0;
    }

    .address-value {
        color: #2c3e50;
        font-size: 14px;
        line-height: 1.5;
        word-break: break-word;
    }

    /* Action Buttons */
    .wsus__address_btn {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #f1f3f4;
    }

    .wsus__address_btn a {
        padding: 10px 20px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-width: 100px;
        justify-content: center;
    }

    .wsus__address_btn a.edit {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        border: none;
    }

    .wsus__address_btn a.edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
        color: white;
        text-decoration: none;
    }

    .wsus__address_btn a.del {
        background: white;
        color: #dc3545;
        border: 2px solid #dc3545;
    }

    .wsus__address_btn a.del:hover {
        background: #dc3545;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(220, 53, 69, 0.3);
    }

    /* Add New Address Button */
    .add-address-section {
        text-align: center;
        padding: 40px 0;
    }

    .add_address_btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 18px 40px;
        border-radius: 15px;
        font-size: 16px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    }

    .add_address_btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
        color: white;
        text-decoration: none;
    }

    .add_address_btn i {
        font-size: 18px;
        background: rgba(255,255,255,0.2);
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Default Address Badge */
    .default-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        color: #856404;
        padding: 6px 12px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
    }

    /* Empty State */
    .empty-addresses {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }

    .empty-addresses i {
        font-size: 80px;
        margin-bottom: 20px;
        color: #e9ecef;
    }

    .empty-addresses h3 {
        font-size: 24px;
        margin-bottom: 10px;
        color: #2c3e50;
    }

    .empty-addresses p {
        font-size: 16px;
        margin-bottom: 30px;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Quick Actions */
    .quick-actions {
        background: #f8f9fa;
        padding: 25px;
        border-radius: 15px;
        margin-bottom: 30px;
        border: 1px solid #e9ecef;
    }

    .quick-actions h5 {
        color: #2c3e50;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .action-buttons {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .action-btn {
        background: white;
        color: #667eea;
        border: 2px solid #667eea;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }

    .action-btn:hover {
        background: #667eea;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .dashboard-header {
            padding: 25px 20px;
        }

        .wsus__dashboard_add {
            padding: 20px;
        }

        .address-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .wsus__dash_add_single {
            padding: 20px;
        }

        .wsus__address_btn {
            flex-direction: column;
        }

        .wsus__address_btn a {
            width: 100%;
        }

        .address-stats {
            flex-direction: column;
            gap: 10px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .action-btn {
            text-align: center;
            justify-content: center;
        }
    }

    /* Animations */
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

    /* Loading states */
    .address-loading {
        background: linear-gradient(90deg, #f1f3f4 25%, rgba(241, 243, 244, 0.5) 50%, #f1f3f4 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
        border-radius: 20px;
        height: 300px;
    }

    @keyframes loading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }

    /* Confirmation Dialog Styles */
    .custom-confirm {
        background: rgba(0,0,0,0.8);
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .custom-confirm.show {
        opacity: 1;
        visibility: visible;
    }

    .confirm-dialog {
        background: white;
        border-radius: 20px;
        padding: 30px;
        max-width: 400px;
        text-align: center;
        transform: scale(0.8);
        transition: transform 0.3s ease;
    }

    .custom-confirm.show .confirm-dialog {
        transform: scale(1);
    }

    .confirm-icon {
        font-size: 50px;
        color: #ff6b6b;
        margin-bottom: 20px;
    }

    .confirm-title {
        font-size: 20px;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 10px;
    }

    .confirm-message {
        color: #6c757d;
        margin-bottom: 25px;
        line-height: 1.5;
    }

    .confirm-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
    }

    .confirm-btn {
        padding: 12px 25px;
        border-radius: 10px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        min-width: 100px;
    }

    .confirm-btn.cancel {
        background: #6c757d;
        color: white;
    }

    .confirm-btn.confirm {
        background: #dc3545;
        color: white;
    }

    .confirm-btn:hover {
        transform: translateY(-2px);
        opacity: 0.9;
    }
</style>

<!-- <section id="wsus__breadcrumb">
    <div class="wsus_breadcrumb_overlay">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h4><i class="fas fa-user-circle me-2"></i>User Dashboard</h4>
                    <ul>
                        <li><a href="{{route('home')}}"><i class="fas fa-home"></i> Home</a></li>
                        <li><a href="{{route('user.dashboard')}}">Dashboard</a></li>
                        <li><a href="#">Addresses</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section> -->

<section id="wsus__dashboard">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-3 col-xxl-3 col-lg-3">
                @include('frontend.dashboard.layouts.sidebar')
            </div>
            <div class="col-xl-9 col-xxl-9 col-lg-9">
                <div class="dashboard_content fade-in">
                    <!-- Dashboard Header -->
                    <div class="dashboard-header">
                        <h3><i class="fas fa-map-marker-alt"></i> My Addresses</h3>
                        <div class="address-stats">
                            <div class="stat-item">
                                <div class="stat-number">{{ count($addresses) }}</div>
                                <div class="stat-label">Total Addresses</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">{{ $addresses->where('type', 'home')->count() }}</div>
                                <div class="stat-label">Home Addresses</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">{{ $addresses->where('type', 'office')->count() }}</div>
                                <div class="stat-label">Office Addresses</div>
                            </div>
                        </div>
                    </div>

                    <div class="wsus__dashboard_add">
                        <!-- Quick Actions -->
                        <div class="quick-actions slide-in">
                            <h5><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                            <div class="action-buttons">
                                <a href="{{route('user.address.create')}}" class="action-btn">
                                    <i class="fas fa-plus"></i>
                                    Add New Address
                                </a>
                                <a href="#" class="action-btn" onclick="setDefaultAddress()">
                                    <i class="fas fa-star"></i>
                                    Set Default
                                </a>
                                <a href="#" class="action-btn" onclick="exportAddresses()">
                                    <i class="fas fa-download"></i>
                                    Export Addresses
                                </a>
                            </div>
                        </div>

                        <!-- Address Cards -->
                        @if(count($addresses) > 0)
                            <div class="address-grid">
                                @foreach ($addresses as $index => $address)
                                <div class="wsus__dash_add_single slide-in" style="animation-delay: {{ $index * 0.1 }}s">
                                    @if($loop->first)
                                        <div class="default-badge">
                                            <i class="fas fa-star me-1"></i>Default
                                        </div>
                                    @endif
                                    
                                    <h4>
                                        <i class="fas fa-{{ $address->type === 'home' ? 'home' : ($address->type === 'office' ? 'building' : 'map-marker-alt') }}"></i>
                                        {{ ucfirst($address->type ?? 'Billing') }} Address
                                        <span class="address-type-badge">{{ ucfirst($address->type ?? 'Primary') }}</span>
                                    </h4>
                                    
                                    <ul>
                                        <li>
                                            <span><i class="fas fa-user me-1"></i>Name:</span>
                                            <div class="address-value">{{ $address->name }}</div>
                                        </li>
                                        <li>
                                            <span><i class="fas fa-phone me-1"></i>Phone:</span>
                                            <div class="address-value">{{ $address->phone }}</div>
                                        </li>
                                        <li>
                                            <span><i class="fas fa-envelope me-1"></i>Email:</span>
                                            <div class="address-value">{{ $address->email }}</div>
                                        </li>
                                        <li>
                                            <span><i class="fas fa-globe me-1"></i>Country:</span>
                                            <div class="address-value">{{ $address->country }}</div>
                                        </li>
                                        <li>
                                            <span><i class="fas fa-map me-1"></i>State:</span>
                                            <div class="address-value">{{ $address->state }}</div>
                                        </li>
                                        <li>
                                            <span><i class="fas fa-city me-1"></i>City:</span>
                                            <div class="address-value">{{ $address->city }}</div>
                                        </li>
                                        <li>
                                            <span><i class="fas fa-mail-bulk me-1"></i>ZIP:</span>
                                            <div class="address-value">{{ $address->zip }}</div>
                                        </li>
                                        <li>
                                            <span><i class="fas fa-map-marker-alt me-1"></i>Address:</span>
                                            <div class="address-value">{{ $address->address }}</div>
                                        </li>
                                    </ul>
                                    
                                    <div class="wsus__address_btn">
                                        <a href="{{route('user.address.edit', $address->id)}}" class="edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="#" class="del delete-item" data-url="{{route('user.address.destroy', $address->id)}}" data-name="{{ $address->name }}">
                                            <i class="fas fa-trash-alt"></i> Delete
                                        </a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-addresses">
                                <i class="fas fa-map-marker-alt"></i>
                                <h3>No Addresses Found</h3>
                                <p>You haven't added any addresses yet. Add your first address to get started with deliveries.</p>
                                <a href="{{route('user.address.create')}}" class="add_address_btn">
                                    <i class="fas fa-plus"></i>
                                    Add Your First Address
                                </a>
                            </div>
                        @endif

                        <!-- Add New Address Button (if addresses exist) -->
                        @if(count($addresses) > 0)
                            <div class="add-address-section">
                                <a href="{{route('user.address.create')}}" class="add_address_btn">
                                    <i class="fas fa-plus"></i>
                                    Add New Address
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Custom Confirmation Dialog -->
<div class="custom-confirm" id="deleteConfirmDialog">
    <div class="confirm-dialog">
        <div class="confirm-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <h3 class="confirm-title">Delete Address</h3>
        <p class="confirm-message">Are you sure you want to delete this address? This action cannot be undone.</p>
        <div class="confirm-buttons">
            <button class="confirm-btn cancel" onclick="hideDeleteConfirm()">Cancel</button>
            <button class="confirm-btn confirm" onclick="confirmDelete()">Delete</button>
        </div>
    </div>
</div>

<script>
let deleteUrl = '';
let addressName = '';

document.addEventListener('DOMContentLoaded', function() {
    // Handle delete button clicks
    document.querySelectorAll('.delete-item').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            deleteUrl = this.dataset.url;
            addressName = this.dataset.name;
            showDeleteConfirm();
        });
    });

    // Add stagger animation to address cards
    const addressCards = document.querySelectorAll('.wsus__dash_add_single');
    addressCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Add ripple effect to buttons
    document.querySelectorAll('.add_address_btn, .edit, .del, .action-btn').forEach(button => {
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
});

// Confirmation dialog functions
function showDeleteConfirm() {
    const dialog = document.getElementById('deleteConfirmDialog');
    const message = dialog.querySelector('.confirm-message');
    message.textContent = `Are you sure you want to delete the address for "${addressName}"? This action cannot be undone.`;
    dialog.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function hideDeleteConfirm() {
    const dialog = document.getElementById('deleteConfirmDialog');
    dialog.classList.remove('show');
    document.body.style.overflow = '';
}

function confirmDelete() {
    if (deleteUrl) {
        // Add loading state
        const confirmBtn = document.querySelector('.confirm-btn.confirm');
        confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Deleting...';
        confirmBtn.disabled = true;
        
        // Simulate delete request (replace with actual AJAX call)
        window.location.href = deleteUrl;
    }
}

// Additional utility functions
function setDefaultAddress() {
    // Implementation for setting default address
    showNotification('Feature coming soon!', 'info');
}

function exportAddresses() {
    // Implementation for exporting addresses
    showNotification('Export feature coming soon!', 'info');
}

function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#d4edda' : type === 'info' ? '#d1ecf1' : '#f8d7da'};
        color: ${type === 'success' ? '#155724' : type === 'info' ? '#0c5460' : '#721c24'};
        padding: 15px 20px;
        border-radius: 10px;
        border-left: 4px solid ${type === 'success' ? '#28a745' : type === 'info' ? '#17a2b8' : '#dc3545'};
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        z-index: 9999;
        max-width: 350px;
        transform: translateX(100%);
        transition: transform 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
    `;
    
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'info' ? 'info-circle' : 'exclamation-circle'}"></i>
        <span>${message}</span>
        <button onclick="this.parentElement.remove()" style="
            background: none;
            border: none;
            color: inherit;
            font-size: 18px;
            cursor: pointer;
            margin-left: auto;
            opacity: 0.7;
        ">&times;</button>
    `;
    
    document.body.appendChild(notification);
    
    // Trigger animation
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    // Auto remove after 4 seconds
    setTimeout(() => {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => notification.remove(), 300);
    }, 4000);
}

// Address validation and helper functions
function validateAddress(address) {
    const required = ['name', 'phone', 'email', 'country', 'state', 'city', 'zip', 'address'];
    const missing = required.filter(field => !address[field] || address[field].trim() === '');
    
    if (missing.length > 0) {
        showNotification(`Missing required fields: ${missing.join(', ')}`, 'error');
        return false;
    }
    
    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(address.email)) {
        showNotification('Please enter a valid email address', 'error');
        return false;
    }
    
    // Phone validation (basic)
    const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
    if (!phoneRegex.test(address.phone.replace(/[\s\-\(\)]/g, ''))) {
        showNotification('Please enter a valid phone number', 'error');
        return false;
    }
    
    return true;
}

function formatAddress(address) {
    return `${address.address}, ${address.city}, ${address.state} ${address.zip}, ${address.country}`;
}

function copyAddressToClipboard(address) {
    const formattedAddress = formatAddress(address);
    navigator.clipboard.writeText(formattedAddress).then(() => {
        showNotification('Address copied to clipboard!', 'success');
    }).catch(() => {
        showNotification('Failed to copy address', 'error');
    });
}

// Enhanced address card interactions
function addAddressCardListeners() {
    document.querySelectorAll('.wsus__dash_add_single').forEach(card => {
        // Double-click to copy address
        card.addEventListener('dblclick', function() {
            const addressData = extractAddressFromCard(this);
            copyAddressToClipboard(addressData);
        });
        
        // Context menu for additional options
        card.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            showContextMenu(e, this);
        });
    });
}

function extractAddressFromCard(card) {
    const getValue = (label) => {
        const li = Array.from(card.querySelectorAll('li')).find(li => 
            li.querySelector('span').textContent.toLowerCase().includes(label.toLowerCase())
        );
        return li ? li.querySelector('.address-value').textContent : '';
    };
    
    return {
        name: getValue('name'),
        phone: getValue('phone'),
        email: getValue('email'),
        country: getValue('country'),
        state: getValue('state'),
        city: getValue('city'),
        zip: getValue('zip'),
        address: getValue('address')
    };
}

function showContextMenu(event, card) {
    // Remove existing context menu
    const existingMenu = document.querySelector('.context-menu');
    if (existingMenu) {
        existingMenu.remove();
    }
    
    const menu = document.createElement('div');
    menu.className = 'context-menu';
    menu.style.cssText = `
        position: fixed;
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        z-index: 10000;
        padding: 8px 0;
        min-width: 150px;
        border: 1px solid #e9ecef;
    `;
    
    const menuItems = [
        { text: 'Copy Address', icon: 'fas fa-copy', action: () => copyAddressToClipboard(extractAddressFromCard(card)) },
        { text: 'Set as Default', icon: 'fas fa-star', action: () => setAsDefault(card) },
        { text: 'Edit Address', icon: 'fas fa-edit', action: () => editAddress(card) },
        { text: 'Delete Address', icon: 'fas fa-trash', action: () => deleteAddress(card) }
    ];
    
    menuItems.forEach(item => {
        const menuItem = document.createElement('div');
        menuItem.style.cssText = `
            padding: 8px 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #2c3e50;
            transition: background 0.2s ease;
        `;
        menuItem.innerHTML = `<i class="${item.icon}" style="width: 16px;"></i>${item.text}`;
        
        menuItem.addEventListener('mouseenter', () => {
            menuItem.style.background = '#f8f9fa';
        });
        menuItem.addEventListener('mouseleave', () => {
            menuItem.style.background = 'transparent';
        });
        menuItem.addEventListener('click', () => {
            item.action();
            menu.remove();
        });
        
        menu.appendChild(menuItem);
    });
    
    menu.style.left = event.clientX + 'px';
    menu.style.top = event.clientY + 'px';
    
    document.body.appendChild(menu);
    
    // Remove menu when clicking outside
    document.addEventListener('click', function removeMenu() {
        menu.remove();
        document.removeEventListener('click', removeMenu);
    });
}

function setAsDefault(card) {
    showNotification('Setting as default address...', 'info');
    // Implementation for setting default address
}

function editAddress(card) {
    const editBtn = card.querySelector('.edit');
    if (editBtn) {
        editBtn.click();
    }
}

function deleteAddress(card) {
    const deleteBtn = card.querySelector('.delete-item');
    if (deleteBtn) {
        deleteBtn.click();
    }
}

// Initialize enhanced interactions
document.addEventListener('DOMContentLoaded', function() {
    addAddressCardListeners();
    
    // Add keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + N to add new address
        if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
            e.preventDefault();
            const addBtn = document.querySelector('.add_address_btn');
            if (addBtn) {
                addBtn.click();
            }
        }
        
        // Escape to close any open dialogs
        if (e.key === 'Escape') {
            const dialog = document.querySelector('.custom-confirm.show');
            if (dialog) {
                hideDeleteConfirm();
            }
        }
    });
    
    // Add loading animation to page elements
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animation = 'fadeInUp 0.6s ease-out';
            }
        });
    });
    
    document.querySelectorAll('.wsus__dash_add_single, .quick-actions, .add-address-section').forEach(el => {
        observer.observe(el);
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
    
    .context-menu {
        animation: contextMenuSlide 0.2s ease-out;
    }
    
    @keyframes contextMenuSlide {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .wsus__dash_add_single {
        cursor: pointer;
        user-select: none;
    }
    
    .wsus__dash_add_single:hover {
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.15);
    }
    
    /* Tooltip styles */
    [data-tooltip] {
        position: relative;
    }
    
    [data-tooltip]:hover::after {
        content: attr(data-tooltip);
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        background: #2c3e50;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        white-space: nowrap;
        z-index: 1000;
        opacity: 0;
        animation: tooltip 0.3s ease-out forwards;
    }
    
    @keyframes tooltip {
        to {
            opacity: 1;
            transform: translateX(-50%) translateY(-5px);
        }
    }
`;
document.head.appendChild(style);
</script>
@endsection

@push('scripts')
<script>
// Additional functionality for address management
$(document).ready(function() {
    // Success/Error message handling
    @if(session('success'))
        showNotification('{{ session('success') }}', 'success');
    @endif
    
    @if(session('error'))
        showNotification('{{ session('error') }}', 'error');
    @endif
    
    @if($errors->any())
        @foreach($errors->all() as $error)
            showNotification('{{ $error }}', 'error');
        @endforeach
    @endif
    
    // Auto-save address data to localStorage for form recovery
    function saveAddressData(data) {
        localStorage.setItem('tempAddressData', JSON.stringify(data));
    }
    
    function loadAddressData() {
        const data = localStorage.getItem('tempAddressData');
        return data ? JSON.parse(data) : null;
    }
    
    function clearAddressData() {
        localStorage.removeItem('tempAddressData');
    }
    
    // Enhanced search and filter functionality
    function addAddressSearch() {
        const searchInput = $(`
            <div class="address-search" style="margin-bottom: 20px;">
                <input type="text" placeholder="Search addresses..." style="
                    width: 100%;
                    padding: 12px 40px 12px 15px;
                    border: 2px solid #e9ecef;
                    border-radius: 25px;
                    font-size: 14px;
                    background: #f8f9fa;
                    transition: all 0.3s ease;
                ">
                <i class="fas fa-search" style="
                    position: absolute;
                    right: 15px;
                    top: 50%;
                    transform: translateY(-50%);
                    color: #6c757d;
                "></i>
            </div>
        `);
        
        $('.quick-actions').after(searchInput);
        
        searchInput.find('input').on('input', function() {
            const searchTerm = $(this).val().toLowerCase();
            $('.wsus__dash_add_single').each(function() {
                const addressText = $(this).text().toLowerCase();
                if (addressText.includes(searchTerm)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });
    }
    
    // Add search functionality if there are multiple addresses
    if ($('.wsus__dash_add_single').length > 3) {
        addAddressSearch();
    }
    
    // Address analytics
    function trackAddressInteraction(action, addressId = null) {
        // You can send analytics data to your backend here
        console.log(`Address ${action}`, { addressId, timestamp: new Date() });
    }
    
    // Track interactions
    $('.edit').on('click', function() {
        trackAddressInteraction('edit', $(this).closest('.wsus__dash_add_single').index());
    });
    
    $('.delete-item').on('click', function() {
        trackAddressInteraction('delete', $(this).closest('.wsus__dash_add_single').index());
    });
    
    $('.add_address_btn').on('click', function() {
        trackAddressInteraction('add_new');
    });
    
    // Performance optimization
    let resizeTimeout;
    $(window).on('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            // Recalculate layout if needed
            console.log('Layout recalculated');
        }, 250);
    });
});
</script>
@endpush