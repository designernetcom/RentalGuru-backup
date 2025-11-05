
@extends('admin.layouts.master')

@section('content')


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
                        <h5 class="card-title-custom">Create Category</h5>
                    </div>
                    <div class="card-body form-body">
                        <form action="{{ route('admin.category.store') }}" method="POST">
                            @csrf
                            <!-- Category Information -->
                            <div class="info-section">
                                <div class="info-section-title">Category Information</div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label-custom" for="icon">Icon</label>
                                        <div>
                                            <button class="iconpicker-btn" data-icon="{{ old('icon') }}" data-selected-class="btn-danger" data-unselected-class="btn-info" role="iconpicker" name="icon" aria-label="Select category icon"></button>
                                            @error('icon')
                                                <span class="error-message">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label-custom" for="name">Name</label>
                                        <input type="text" id="name" name="name" class="form-control-custom" value="{{ old('name') }}" placeholder="Enter category name">
                                        @error('name')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label-custom" for="status">Status</label>
                                        <select id="status" class="form-control-custom" name="status">
                                            <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('status', 0) == 0 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('status')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <button type="submit" class="submit-btn">Create Category</button>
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
