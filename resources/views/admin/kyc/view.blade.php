@extends('admin.layouts.master')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>KYC Details</h1>
    </div>

    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>KYC Submission #{{ $kyc->id }}</h4>
                        <div class="card-header-action">
                            <a href="{{ route('admin.kyc.index') }}" class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-striped">
                                    <tr>
                                        <th width="30%">Status:</th>
                                        <td>
                                            <span class="badge badge-{{ $kyc->status === 'approved' ? 'success' : ($kyc->status === 'rejected' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($kyc->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Full Name:</th>
                                        <td>{{ $kyc->full_name }}</td>
                                    </tr>
                                    @if($kyc->user)
                                        <tr>
                                            <th>User Email:</th>
                                            <td>{{ $kyc->user->email }}</td>
                                        </tr>
                                    @else
                                        <tr>
                                            <th>Guest Email:</th>
                                            <td>{{ $kyc->email }}</td>
                                        </tr>
                                        <tr>
                                            <th>Phone:</th>
                                            <td>{{ $kyc->phone }}</td>
                                        </tr>
                                        <tr>
                                            <th>Guest Submission:</th>
                                            <td>
                                                <span class="badge badge-info">Yes</span>
                                                @if($kyc->email_verified_at)
                                                    <span class="badge badge-success ml-1">Email Verified</span>
                                                @else
                                                    <span class="badge badge-warning ml-1">Email Not Verified</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @if($kyc->temp_password)
                                            <tr>
                                                <th>Reference ID:</th>
                                                <td>{{ $kyc->temp_password }}</td>
                                            </tr>
                                        @endif
                                    @endif
                                    <tr>
                                        <th>Aadhar Number:</th>
                                        <td>{{ substr($kyc->aadhar_number, 0, 4) . ' **** ' . substr($kyc->aadhar_number, -4) }}</td>
                                    </tr>
                                    <tr>
                                        <th>PAN Number:</th>
                                        <td>{{ substr($kyc->pan_number, 0, 3) . '***' . substr($kyc->pan_number, -2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Address:</th>
                                        <td>{{ $kyc->address }}</td>
                                    </tr>
                                    <tr>
                                        <th>Submitted At:</th>
                                        <td>{{ $kyc->submitted_at ? $kyc->submitted_at->format('d M Y H:i') : 'N/A' }}</td>
                                    </tr>
                                    @if($kyc->reviewed_at)
                                        <tr>
                                            <th>Reviewed At:</th>
                                            <td>{{ $kyc->reviewed_at->format('d M Y H:i') }}</td>
                                        </tr>
                                    @endif
                                    @if($kyc->rejection_reason)
                                        <tr>
                                            <th>Rejection Reason:</th>
                                            <td><span class="text-danger">{{ $kyc->rejection_reason }}</span></td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6>Documents</h6>
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label><strong>Aadhar Card:</strong></label>
                                        @if($kyc->aadhar_card_path)
                                            <div class="mt-2">
                                                <a href="{{ Storage::url($kyc->aadhar_card_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i> View Aadhar Card
                                                </a>
                                            </div>
                                        @else
                                            <p class="text-muted">Not uploaded</p>
                                        @endif
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label><strong>PAN Card:</strong></label>
                                        @if($kyc->pan_card_path)
                                            <div class="mt-2">
                                                <a href="{{ Storage::url($kyc->pan_card_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i> View PAN Card
                                                </a>
                                            </div>
                                        @else
                                            <p class="text-muted">Not uploaded</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($kyc->status === 'pending')
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card border-0" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 15px;">
                                        <div class="card-body text-center">
                                            <h5 class="text-primary mb-3">
                                                <i class="fas fa-gavel"></i> Review Actions
                                            </h5>
                                            <p class="text-muted mb-4">Please review the documents and user information before making a decision.</p>
                                            
                                            <div class="d-flex justify-content-center gap-3">
                                                <button type="button" class="btn btn-success btn-lg px-4" onclick="approveKYC()" style="border-radius: 25px;">
                                                    <i class="fas fa-check-circle"></i> Approve KYC
                                                </button>
                                                <button type="button" class="btn btn-danger btn-lg px-4" onclick="rejectKYC()" style="border-radius: 25px;">
                                                    <i class="fas fa-times-circle"></i> Reject KYC
                                                </button>
                                            </div>
                                            
                                            <div class="mt-3">
                                                <small class="text-muted">
                                                    <i class="fas fa-envelope"></i> User will be automatically notified via email
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @elseif($kyc->status === 'rejected')
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card border-danger" style="border-radius: 15px;">
                                        <div class="card-body text-center">
                                            <h5 class="text-danger mb-3">
                                                <i class="fas fa-exclamation-triangle"></i> KYC Previously Rejected
                                            </h5>
                                            <p class="text-muted mb-4">You can re-approve this KYC if the issues have been resolved.</p>
                                            
                                            <button type="button" class="btn btn-success btn-lg px-4" onclick="approveKYC()" style="border-radius: 25px;">
                                                <i class="fas fa-redo"></i> Re-approve KYC
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card border-success" style="border-radius: 15px;">
                                        <div class="card-body text-center">
                                            <h5 class="text-success mb-2">
                                                <i class="fas fa-check-circle"></i> KYC Approved
                                            </h5>
                                            <p class="text-muted mb-0">This KYC has been successfully approved and the user has been notified.</p>
                                            @if($kyc->reviewed_at)
                                                <small class="text-muted d-block mt-2">
                                                    Approved on {{ $kyc->reviewed_at->format('M d, Y H:i') }}
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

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
                <p class="text-muted">The user will be notified via email about the approval and will gain full access to all platform features.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.kyc.approve', $kyc->id) }}" method="POST" class="d-inline">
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
            <form action="{{ route('admin.kyc.reject', $kyc->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Please provide detailed feedback for the user:</p>
                    <div class="form-group mb-3">
                        <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                        <textarea name="rejection_reason" class="form-control" rows="5" placeholder="Please provide detailed feedback explaining what needs to be corrected. The user will receive this message via email." required></textarea>
                        <div class="form-text">Be specific about what documents or information need to be corrected.</div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> <strong>Note:</strong> The user will receive an email notification with this feedback and can resubmit their documents.
                    </div>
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

<script>
function approveKYC() {
    new bootstrap.Modal(document.getElementById('approveModal')).show();
}

function rejectKYC() {
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}
</script>
@endsection