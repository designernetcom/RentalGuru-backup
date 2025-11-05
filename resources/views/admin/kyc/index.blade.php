@extends('admin.layouts.master')

@push('styles')
<style>
.stats-card {
    border-radius: 15px;
    border: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-5px);
}

.stats-card .card-body {
    padding: 2rem;
}

.stats-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.filter-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    border: none;
    color: white;
}

.filter-card .form-control, .filter-card .form-select {
    border-radius: 8px;
    border: none;
    background: rgba(255,255,255,0.9);
}

.kyc-table {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.status-badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.action-buttons .btn {
    border-radius: 8px;
    margin: 0 2px;
    transition: all 0.3s ease;
}
</style>
@endpush

@section('content')
<section class="section">
    <div class="section-header">
        <h1><i class="fas fa-shield-alt"></i> KYC Management Center</h1>
        <div class="section-header-button">
            <a href="{{ route('admin.kyc.export.csv') }}" class="btn btn-success">
                <i class="fas fa-download"></i> Export CSV
            </a>
        </div>
    </div>

    <div class="section-body">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6">
                <div class="card stats-card">
                    <div class="card-body text-center">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-1 text-primary">{{ $stats['total'] }}</h3>
                                <p class="mb-0 text-muted">Total KYC</p>
                            </div>
                            <div class="stats-icon" style="background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card stats-card">
                    <div class="card-body text-center">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-1 text-warning">{{ $stats['pending'] }}</h3>
                                <p class="mb-0 text-muted">Pending Review</p>
                            </div>
                            <div class="stats-icon bg-warning">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card stats-card">
                    <div class="card-body text-center">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-1 text-success">{{ $stats['approved'] }}</h3>
                                <p class="mb-0 text-muted">Approved</p>
                            </div>
                            <div class="stats-icon bg-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card stats-card">
                    <div class="card-body text-center">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-1 text-danger">{{ $stats['rejected'] }}</h3>
                                <p class="mb-0 text-muted">Rejected</p>
                            </div>
                            <div class="stats-icon bg-danger">
                                <i class="fas fa-times-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card filter-card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.kyc.index') }}">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" class="form-control" placeholder="Name, Email, Aadhar, PAN..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>All Status</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">User Type</label>
                            <select name="user_type" class="form-select">
                                <option value="" {{ request('user_type') === '' ? 'selected' : '' }}>All Types</option>
                                <option value="registered" {{ request('user_type') === 'registered' ? 'selected' : '' }}>Registered</option>
                                <option value="guest" {{ request('user_type') === 'guest' ? 'selected' : '' }}>Guest</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">From Date</label>
                            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">To Date</label>
                            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-light">
                                    <i class="fas fa-search"></i>
                                </button>
                                <a href="{{ route('admin.kyc.index') }}" class="btn btn-outline-light">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- KYC Table -->
        <div class="card kyc-table">
            <div class="card-header">
                <h4><i class="fas fa-list"></i> KYC Submissions ({{ $kycs->total() }} total)</h4>
            </div>
            <div class="card-body p-0">
                @if(session('success'))
                    <div class="alert alert-success m-3">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'full_name', 'sort_direction' => request('sort_direction') === 'asc' ? 'desc' : 'asc']) }}" class="text-decoration-none text-dark">
                                        Name <i class="fas fa-sort text-muted"></i>
                                    </a>
                                </th>
                                <th>User Details</th>
                                <th>Documents</th>
                                <th>Status</th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'submitted_at', 'sort_direction' => request('sort_direction') === 'asc' ? 'desc' : 'asc']) }}" class="text-decoration-none text-dark">
                                        Submitted <i class="fas fa-sort text-muted"></i>
                                    </a>
                                </th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kycs as $kyc)
                            <tr>
                                <td>
                                    <strong>{{ $kyc->id }}</strong>
                                    @if($kyc->temp_password)
                                        <br><small class="text-muted">{{ $kyc->temp_password }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm bg-primary text-white rounded-circle me-2">
                                            {{ substr($kyc->full_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <strong>{{ $kyc->full_name }}</strong>
                                            <br><small class="text-muted">{{ $kyc->email ?? ($kyc->user ? $kyc->user->email : 'N/A') }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($kyc->user)
                                        <span class="badge bg-info text-white mb-1">Registered User</span><br>
                                        <small>{{ $kyc->user->email }}</small>
                                    @else
                                        <span class="badge bg-secondary mb-1">Guest User</span><br>
                                        <small>{{ $kyc->email }}</small>
                                        @if($kyc->phone)
                                            <br><small class="text-muted">{{ $kyc->phone }}</small>
                                        @endif
                                        @if($kyc->email_verified_at)
                                            <br><span class="badge bg-success">Email Verified</span>
                                        @else
                                            <br><span class="badge bg-warning">Email Pending</span>
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    <small class="d-block">
                                        <i class="fas fa-id-card text-info"></i> 
                                        {{ substr($kyc->aadhar_number, 0, 4) }}****{{ substr($kyc->aadhar_number, -4) }}
                                    </small>
                                    <small class="d-block">
                                        <i class="fas fa-credit-card text-warning"></i> 
                                        {{ substr($kyc->pan_number, 0, 3) }}***{{ substr($kyc->pan_number, -2) }}
                                    </small>
                                    <small class="text-muted">{{ Str::limit($kyc->address, 30) }}</small>
                                </td>
                                <td>
                                    @if($kyc->status === 'pending')
                                        <span class="status-badge bg-warning text-dark">
                                            <i class="fas fa-clock"></i> Pending
                                        </span>
                                    @elseif($kyc->status === 'approved')
                                        <span class="status-badge bg-success text-white">
                                            <i class="fas fa-check"></i> Approved
                                        </span>
                                    @else
                                        <span class="status-badge bg-danger text-white">
                                            <i class="fas fa-times"></i> Rejected
                                        </span>
                                    @endif
                                    
                                    @if($kyc->reviewed_at)
                                        <br><small class="text-muted">{{ $kyc->reviewed_at->format('M d, Y') }}</small>
                                    @endif
                                </td>
                                <td>
                                    {{ $kyc->submitted_at ? $kyc->submitted_at->format('M d, Y') : 'N/A' }}
                                    @if($kyc->submitted_at)
                                        <br><small class="text-muted">{{ $kyc->submitted_at->format('H:i') }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.kyc.view', $kyc->id) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        @if($kyc->status === 'pending')
                                            <button type="button" class="btn btn-sm btn-outline-success" onclick="approveKYC({{ $kyc->id }})" title="Approve">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="rejectKYC({{ $kyc->id }})" title="Reject">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        @elseif($kyc->status === 'rejected')
                                            <button type="button" class="btn btn-sm btn-outline-success" onclick="approveKYC({{ $kyc->id }})" title="Approve">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No KYC submissions found matching your criteria.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($kycs->hasPages())
                    <div class="card-footer">
                        {{ $kycs->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Quick Action Modals -->
<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-check-circle text-success"></i> Approve KYC</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to approve this KYC submission?</p>
                <p class="text-muted">The user will be notified via email about the approval.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="approveForm" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> Approve KYC
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-times-circle text-danger"></i> Reject KYC</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Please provide a reason for rejecting this KYC submission:</p>
                    <div class="form-group">
                        <label>Rejection Reason <span class="text-danger">*</span></label>
                        <textarea name="rejection_reason" class="form-control" rows="4" placeholder="Please provide detailed feedback for the user..." required></textarea>
                    </div>
                    <p class="text-muted mt-2">The user will receive an email with this feedback.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times"></i> Reject KYC
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function approveKYC(id) {
    document.getElementById('approveForm').action = `{{ route('admin.kyc.approve', '') }}/${id}`;
    new bootstrap.Modal(document.getElementById('approveModal')).show();
}

function rejectKYC(id) {
    document.getElementById('rejectForm').action = `{{ route('admin.kyc.reject', '') }}/${id}`;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}

// Auto-hide alerts after 5 seconds
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);
</script>
@endpush