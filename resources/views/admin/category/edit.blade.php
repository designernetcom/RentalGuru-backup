
@extends('admin.layouts.master')

@section('content')
<style>
    .content {
        background: linear-gradient(135deg, #f0f9ff 0%, #dbeafe 100%);
        min-height: 100vh;
        padding: 20px 0;
    }

    .page-header {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
        padding: 24px 32px;
        margin-bottom: 24px;
        border-left: 4px solid #2563eb;
    }

    .page-title {
        color: #1e293b;
        font-size: 28px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-title::before {
        content: "📋";
        font-size: 32px;
    }

    .form-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.1);
        border: none;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .form-card:hover {
        box-shadow: 0 8px 35px rgba(0, 0, 0, 0.15);
        transform: translateY(-2px);
    }

    .card-header-custom {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        padding: 24px 32px;
        border-bottom: none;
    }

    .card-title-custom {
        font-size: 22px;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-title-custom::before {
        content: "📋";
        font-size: 24px;
    }

    .form-body {
        padding: 32px;
        background: white;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-label-custom {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
        font-size: 14px;
        display: block;
        position: relative;
    }

    .form-label-custom::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -4px;
        width: 0;
        height: 2px;
        background: #2563eb;
        transition: width 0.3s ease;
    }

    .form-control-custom {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #f9fafb;
        width: 100%;
    }

    .form-control-custom:focus {
        outline: none;
        border-color: #2563eb;
        background: white;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        transform: translateY(-1px);
    }

    .form-control-custom:focus + .form-label-custom::after,
    .form-group:focus-within .form-label-custom::after {
        width: 30px;
    }

    select.form-control-custom {
        appearance: none;
        background-image: url("data:image/svg+xml;utf8,<svg fill='black' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/><path d='M0 0h24v24H0z' fill='none'/></svg>");
        background-repeat: no-repeat;
        background-position: right 12px center;
    }

    .error-message {
        color: #dc2626;
        font-size: 12px;
        margin-top: 4px;
        display: block;
        font-weight: 500;
    }

    .submit-btn {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: white;
        padding: 16px 40px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(5, 150, 105, 0.3);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .submit-btn:hover {
        background: linear-gradient(135deg, #047857 0%, #065f46 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(5, 150, 105, 0.4);
    }

    .submit-btn::before {
        content: "💾";
        font-size: 18px;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
        margin-bottom: 24px;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    .info-section {
        background: #eff6ff;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        border-left: 4px solid #2563eb;
    }

    .info-section-title {
        color: #1d4ed8;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-section-title::before {
        content: "ℹ️";
        font-size: 20px;
    }

    .iconpicker-btn {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border: none;
        color: white;
        padding: 12px 20px;
        border-radius: 12px;
        font-weight: 500;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .iconpicker-btn:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }

    .iconpicker-btn.btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }

    .iconpicker-btn.btn-danger:hover {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
    }

    .iconpicker-btn.btn-info {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }

    .iconpicker-btn.btn-info:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }

    .iconpicker-btn::before {
        content: "🎨";
        font-size: 16px;
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }

        .form-body {
            padding: 20px;
        }

        .page-header {
            padding: 20px;
        }
    }

    @media (max-width: 576px) {
        .form-body {
            padding: 16px;
        }

        .page-title {
            font-size: 24px;
        }

        .card-title-custom {
            font-size: 18px;
        }

        .submit-btn {
            padding: 12px 30px;
            font-size: 14px;
        }
    }
</style>

<!-- Main Content -->
<div class="content">
    <div class="container-xxl">
        <div class="page-header">
            <h4 class="page-title">Category Management</h4>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card form-card">
                    <div class="card-header card-header-custom">
                        <h5 class="card-title-custom">Edit Category</h5>
                    </div>
                    <div class="card-body form-body">
                        <form action="{{ route('admin.category.update', $category->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <!-- Category Information -->
                            <div class="info-section">
                                <div class="info-section-title">Category Information</div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label-custom" for="icon">Icon</label>
                                        <div>
                                            <button class="iconpicker-btn" data-icon="{{ old('icon', $category->icon) }}" data-selected-class="btn-danger" data-unselected-class="btn-info" role="iconpicker" name="icon" aria-label="Select category icon"></button>
                                            @error('icon')
                                                <span class="error-message">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label-custom" for="name">Name</label>
                                        <input type="text" id="name" name="name" class="form-control-custom" value="{{ old('name', $category->name) }}" placeholder="Enter category name">
                                        @error('name')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label-custom" for="status">Status</label>
                                        <select id="status" class="form-control-custom" name="status">
                                            <option value="1" {{ old('status', $category->status) == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('status', $category->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('status')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <button type="submit" class="submit-btn">Update Category</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@endpush
