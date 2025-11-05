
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
        content: "🛒";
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
        content: "📦";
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

    textarea.form-control-custom {
        min-height: 100px;
        resize: vertical;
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

    .file-upload-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
        width: 100%;
    }

    .file-upload-input {
        position: absolute;
        left: -9999px;
    }

    .file-upload-label {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 20px;
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        border: 2px dashed #60a5fa;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
        color: #1e40af;
    }

    .file-upload-label:hover {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        border-color: #2563eb;
        color: #2563eb;
    }

    .file-upload-label::before {
        content: "📁";
        font-size: 18px;
    }

    .image-preview {
        margin-top: 16px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
        max-width: 120px;
        border: 3px solid #e5e7eb;
    }

    .image-preview:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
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

    .section-divider {
        height: 1px;
        background: linear-gradient(to right, transparent, #e5e7eb, transparent);
        margin: 32px 0;
    }

    .rental-section {
        background: #fefce8;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        border-left: 4px solid #eab308;
    }

    .section-title {
        color: #ca8a04;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title::before {
        content: "🏷️";
        font-size: 20px;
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

    .form-check-custom {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: #374151;
    }

    .form-check-input-custom {
        width: 18px;
        height: 18px;
        border: 2px solid #e5e7eb;
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .form-check-input-custom:checked {
        background-color: #2563eb;
        border-color: #2563eb;
    }

    .form-check-input-custom:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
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
    }
</style>

<!-- Main Content -->
<div class="content">
    <div class="container-xxl">
        <div class="page-header">
            <h4 class="page-title">Product Management</h4>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card form-card">
                    <div class="card-header card-header-custom">
                        <h5 class="card-title-custom">Edit Product</h5>
                    </div>
                    <div class="card-body form-body">
                        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <!-- Basic Information Section -->
                            <div class="info-section">
                                <div class="info-section-title">Basic Information</div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label-custom" for="image">Image</label>
                                        <div class="file-upload-wrapper">
                                            <input type="file" id="image" name="image" class="file-upload-input" accept="image/png,image/jpeg,image/gif" aria-label="Upload product image">
                                            <label for="image" class="file-upload-label">Choose Image File</label>
                                        </div>
                                        @error('image')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                        <img id="showImage" src="{{ asset($product->thumb_image) }}" alt="Image Preview" class="image-preview">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label-custom" for="name">Name</label>
                                        <input type="text" id="name" name="name" class="form-control-custom" value="{{ old('name', $product->name) }}" placeholder="Enter product name">
                                        @error('name')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label-custom" for="main-category">Category</label>
                                        <select id="main-category" class="form-control-custom main-category" name="category">
                                            <option value="">Select</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('category')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label-custom" for="sub-category">Sub Category</label>
                                        <select id="sub-category" class="form-control-custom sub-category" name="sub_category">
                                            <option value="">Select</option>
                                            @foreach ($subCategories as $subCategory)
                                                <option value="{{ $subCategory->id }}" {{ old('sub_category', $product->sub_category_id) == $subCategory->id ? 'selected' : '' }}>{{ $subCategory->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('sub_category')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label-custom" for="child-category">Child Category</label>
                                        <select id="child-category" class="form-control-custom child-category" name="child_category">
                                            <option value="">Select</option>
                                            @foreach ($childCategories as $childCategory)
                                                <option value="{{ $childCategory->id }}" {{ old('child_category', $product->child_category_id) == $childCategory->id ? 'selected' : '' }}>{{ $childCategory->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('child_category')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label-custom" for="brand">Brand</label>
                                        <select id="brand" class="form-control-custom" name="brand">
                                            <option value="">Select</option>
                                            @foreach ($brands as $brand)
                                                <option value="{{ $brand->id }}" {{ old('brand', $product->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('brand')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label-custom" for="sku">SKU</label>
                                        <input type="text" id="sku" name="sku" class="form-control-custom" value="{{ old('sku', $product->sku) }}" placeholder="Enter SKU">
                                        @error('sku')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Pricing Information -->
                            <div class="info-section">
                                <div class="info-section-title">Pricing Information</div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label-custom" for="price">Price</label>
                                        <input type="number" step="0.01" id="price" name="price" class="form-control-custom" value="{{ old('price', $product->price) }}" placeholder="0.00">
                                        @error('price')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label-custom" for="offer_price">Offer Price</label>
                                        <input type="number" step="0.01" id="offer_price" name="offer_price" class="form-control-custom" value="{{ old('offer_price', $product->offer_price) }}" placeholder="0.00">
                                        @error('offer_price')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label-custom" for="offer_start_date">Offer Start Date</label>
                                        <input type="text" id="offer_start_date" name="offer_start_date" class="form-control-custom datepicker" value="{{ old('offer_start_date', $product->offer_start_date) }}" placeholder="Select date">
                                        @error('offer_start_date')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label-custom" for="offer_end_date">Offer End Date</label>
                                        <input type="text" id="offer_end_date" name="offer_end_date" class="form-control-custom datepicker" value="{{ old('offer_end_date', $product->offer_end_date) }}" placeholder="Select date">
                                        @error('offer_end_date')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Rental Information -->
                            <div class="rental-section rental-fields" style="display: {{ old('product_type', $product->product_type) == 'rent' || old('is_rentable', $product->is_rentable) ? 'block' : 'none' }};">
                                <div class="section-title">Rental Information</div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label-custom" for="rent_price_1_month">Rent Price (1 Month)</label>
                                        <input type="number" step="0.01" id="rent_price_1_month" name="rent_price_1_month" class="form-control-custom" value="{{ old('rent_price_1_month', $product->rent_price_1_month) }}" placeholder="0.00">
                                        @error('rent_price_1_month')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label-custom" for="rent_price_6_months">Rent Price (6 Months)</label>
                                        <input type="number" step="0.01" id="rent_price_6_months" name="rent_price_6_months" class="form-control-custom" value="{{ old('rent_price_6_months', $product->rent_price_6_months) }}" placeholder="0.00">
                                        @error('rent_price_6_months')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label-custom" for="rent_price_12_months">Rent Price (12 Months)</label>
                                        <input type="number" step="0.01" id="rent_price_12_months" name="rent_price_12_months" class="form-control-custom" value="{{ old('rent_price_12_months', $product->rent_price_12_months) }}" placeholder="0.00">
                                        @error('rent_price_12_months')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label-custom" for="rent_qty">Rental Stock Quantity</label>
                                        <input type="number" min="0" id="rent_qty" name="rent_qty" class="form-control-custom" value="{{ old('rent_qty', $product->rent_qty) }}" placeholder="0">
                                        @error('rent_qty')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Information -->
                            <div class="info-section">
                                <div class="info-section-title">Additional Information</div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label-custom" for="qty">Stock Quantity</label>
                                        <input type="number" min="0" id="qty" name="qty" class="form-control-custom" value="{{ old('qty', $product->qty) }}" placeholder="0">
                                        @error('qty')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label-custom" for="video_link">Video Link</label>
                                        <input type="text" id="video_link" name="video_link" class="form-control-custom" value="{{ old('video_link', $product->video_link) }}" placeholder="Enter video URL">
                                        @error('video_link')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group full-width">
                                        <label class="form-label-custom" for="short_description">Short Description</label>
                                        <textarea id="short_description" name="short_description" class="form-control-custom">{{ old('short_description', $product->short_description) }}</textarea>
                                        @error('short_description')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group full-width">
                                        <label class="form-label-custom" for="long_description">Long Description</label>
                                        <textarea id="long_description" name="long_description" class="form-control-custom summernote">{{ old('long_description', $product->long_description) }}</textarea>
                                        @error('long_description')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Product Details -->
                            <div class="info-section">
                                <div class="info-section-title">Product Details</div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label-custom" for="product_type">Product Type</label>
                                        <select id="product_type" class="form-control-custom product-type" name="product_type">
                                            <option value="" {{ old('product_type', $product->product_type) == '' ? 'selected' : '' }}>Select</option>
                                            <option value="new_arrival" {{ old('product_type', $product->product_type) == 'new_arrival' ? 'selected' : '' }}>New Arrival</option>
                                            <option value="featured_product" {{ old('product_type', $product->product_type) == 'featured_product' ? 'selected' : '' }}>Featured</option>
                                            <option value="top_product" {{ old('product_type', $product->product_type) == 'top_product' ? 'selected' : '' }}>Top Product</option>
                                            <option value="best_product" {{ old('product_type', $product->product_type) == 'best_product' ? 'selected' : '' }}>Best Product</option>
                                            <option value="rent" {{ old('product_type', $product->product_type) == 'rent' ? 'selected' : '' }}>Rent</option>
                                            <option value="buy" {{ old('product_type', $product->product_type) == 'buy' ? 'selected' : '' }}>Buy</option>
                                        </select>
                                        @error('product_type')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label-custom">Is Featured</label>
                                        <div class="form-check-custom">
                                            <input type="checkbox" class="form-check-input-custom" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_featured">Mark as Featured Product</label>
                                        </div>
                                        @error('is_featured')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label-custom">Is Rentable</label>
                                        <div class="form-check-custom">
                                            <input type="checkbox" class="form-check-input-custom" name="is_rentable" id="is_rentable" value="1" {{ old('is_rentable', $product->is_rentable) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_rentable">Mark as Rentable Product</label>
                                        </div>
                                        @error('is_rentable')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label-custom" for="status">Status</label>
                                        <select id="status" class="form-control-custom" name="status">
                                            <option value="1" {{ old('status', $product->status) == '1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('status', $product->status) == '0' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('status')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- SEO Information -->
                            <div class="info-section">
                                <div class="info-section-title">SEO Information</div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label-custom" for="seo_title">SEO Title</label>
                                        <input type="text" id="seo_title" name="seo_title" class="form-control-custom" value="{{ old('seo_title', $product->seo_title) }}" placeholder="Enter SEO title">
                                        @error('seo_title')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group full-width">
                                        <label class="form-label-custom" for="seo_description">SEO Description</label>
                                        <textarea id="seo_description" name="seo_description" class="form-control-custom">{{ old('seo_description', $product->seo_description) }}</textarea>
                                        @error('seo_description')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <button type="submit" class="submit-btn">Update Product</button>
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
<script>
$(document).ready(function(){
    // Image preview
    $('#image').change(function(e){
        var reader = new FileReader();
        reader.onload = function(e){
            $('#showImage').attr('src', e.target.result).show();
        };
        reader.readAsDataURL(e.target.files[0]);
    });

    // Show/hide rental fields based on product type or is_rentable
    $('body').on('change', '.product-type, input[name="is_rentable"]', function(e){
        let productType = $('.product-type').val();
        let isRentable = $('input[name="is_rentable"]').is(':checked');
        if (productType === 'rent' || isRentable) {
            $('.rental-fields').show();
        } else {
            $('.rental-fields').hide();
            $('input[name="rent_price_1_month"]').val('');
            $('input[name="rent_price_6_months"]').val('');
            $('input[name="rent_price_12_months"]').val('');
            $('input[name="rent_qty"]').val('');
        }
    });

    // Trigger change event on page load to handle existing product type or is_rentable
    if ($('.product-type').val() === 'rent' || $('input[name="is_rentable"]').is(':checked')) {
        $('.rental-fields').show();
    }

    // Category and subcategory AJAX
    $('body').on('change', '.main-category', function(e){
        let id = $(this).val();
        $.ajax({
            method: 'GET',
            url: "{{ route('admin.product.get-subcategories') }}",
            data: { id: id },
            success: function(data){
                $('.sub-category').html('<option value="">Select</option>');
                $.each(data, function(i, item){
                    $('.sub-category').append(`<option value="${item.id}" ${item.id == "{{ old('sub_category', $product->sub_category_id) }}" ? "selected" : ""}>${item.name}</option>`);
                });
            },
            error: function(xhr, status, error){
                console.log(error);
            }
        });
    });

    $('body').on('change', '.sub-category', function(e){
        let id = $(this).val();
        $.ajax({
            method: 'GET',
            url: "{{ route('admin.product.get-child-categories') }}",
            data: { id: id },
            success: function(data){
                $('.child-category').html('<option value="">Select</option>');
                $.each(data, function(i, item){
                    $('.child-category').append(`<option value="${item.id}" ${item.id == "{{ old('child_category', $product->child_category_id) }}" ? "selected" : ""}>${item.name}</option>`);
                });
            },
            error: function(xhr, status, error){
                console.log(error);
            }
        });
    });
});
</script>
@endpush
