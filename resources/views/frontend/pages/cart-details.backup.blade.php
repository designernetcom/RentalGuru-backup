@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || Cart Details
@endsection

@section('content')
<style>
    * {
        box-sizing: border-box;
    }

    #wsus__breadcrumb {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 30px 0;
    }

    .wsus_breadcrumb_overlay {
        background: rgba(0,0,0,0.1);
        border-radius: 15px;
        padding: 20px;
    }

    #wsus__breadcrumb h4 {
        color: white;
        font-size: 28px;
        font-weight: 600;
        margin-bottom: 15px;
        text-transform: capitalize;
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
        color: white;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    #wsus__breadcrumb ul li a:hover {
        color: #ffd700;
    }

    #wsus__breadcrumb ul li::after {
        content: '/';
        margin-left: 10px;
        color: rgba(255,255,255,0.5);
    }

    #wsus__breadcrumb ul li:last-child::after {
        display: none;
    }

    /* Modern Cart Styles */
    #wsus__cart_view {
        /* background: #f5f7fa; */
        min-height: 70vh;
        padding: 40px 0;
    }

    .wsus__cart_list {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        margin-bottom: 30px;
    }

    .cart-header-modern {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .cart-title-modern {
        font-size: 18px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .clear_cart {
        background: rgba(255,255,255,0.2) !important;
        border: 1px solid rgba(255,255,255,0.3) !important;
        color: white !important;
        padding: 8px 16px !important;
        border-radius: 20px !important;
        font-size: 12px !important;
        text-decoration: none !important;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .clear_cart:hover {
        background: rgba(255,255,255,0.3) !important;
        color: white !important;
    }

    .table-responsive {
        border-radius: 0;
    }

    .wsus__cart_list table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .wsus__cart_list tbody tr {
        display: grid !important;
        grid-template-columns: 120px 1fr auto auto auto auto 50px;
        gap: 20px;
        padding: 25px;
        border-bottom: 1px solid #f0f0f0;
        align-items: center;
        transition: all 0.3s ease;
    }

    .wsus__cart_list tbody tr:hover {
        background: #fafbfc;
    }

    .wsus__cart_list tbody tr:first-child {
        background: #f8f9fa;
        font-weight: 600;
        color: #495057;
        padding: 15px 25px;
        border-bottom: 2px solid #dee2e6;
    }

    .wsus__cart_list tbody tr:first-child th {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .wsus__cart_list tbody tr:last-child {
        border-bottom: none;
    }

    .wsus__pro_img {
        width: 120px;
    }

    .wsus__pro_img img {
        width: 120px !important;
        height: 120px !important;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .wsus__pro_name {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .wsus__pro_name p {
        font-size: 16px;
        font-weight: 600;
        color: #212121;
        margin: 0;
        line-height: 1.4;
    }

    .wsus__pro_name span {
        background: #e3f2fd;
        color: #1565c0;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        display: inline-block;
        margin-right: 8px;
        margin-bottom: 4px;
    }

    .wsus__pro_type span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fff3e0;
        color: #e65100;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .rental-badge {
        background: #e8f5e8 !important;
        color: #2e7d32 !important;
    }

    .wsus__pro_tk h6 {
        font-size: 16px;
        font-weight: 700;
        color: #212121;
        margin: 0;
    }

    .product_qty_wrapper {
        display: flex;
        align-items: center;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        overflow: hidden;
        width: fit-content;
    }

    .product-decrement,
    .product-increment {
        background: #f5f5f5 !important;
        border: none !important;
        width: 40px !important;
        height: 40px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        cursor: pointer !important;
        font-size: 16px !important;
        font-weight: 600 !important;
        transition: background 0.3s ease !important;
        color: #666 !important;
    }

    .product-decrement:hover,
    .product-increment:hover {
        background: #e0e0e0 !important;
    }

    .product-qty {
        border: none !important;
        width: 50px !important;
        height: 40px !important;
        text-align: center !important;
        font-weight: 600 !important;
        background: white !important;
        color: #333 !important;
    }
    
    /* Rental Duration Selector Styles */
    .rental-duration-wrapper {
        min-width: 200px;
    }
    .rental-duration-select {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border: 2px solid #e1e5e9;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 13px;
        font-weight: 500;
        transition: all 0.3s ease;
        cursor: pointer;
        min-width: 200px;
    }
    .rental-duration-select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        outline: none;
    }
    .rental-duration-select option {
        padding: 8px;
        font-size: 13px;
    }
    .rental-info {
        background: rgba(0, 123, 255, 0.05);
        border-radius: 5px;
        padding: 5px 8px;
        border-left: 3px solid #007bff;
    }
    .monthly-rate {
        font-weight: 600;
        color: #007bff;
    }

    .wsus__pro_icon a {
        color: #878787;
        font-size: 18px;
        padding: 5px;
        transition: color 0.3s ease;
        text-decoration: none;
    }

    .wsus__pro_icon a:hover {
        color: #ff5722;
    }

    /* Empty Cart */
    .empty-cart-modern {
        text-align: center;
        padding: 60px 20px;
        color: #878787;
    }

    .empty-cart-modern i {
        font-size: 80px;
        margin-bottom: 20px;
        color: #e0e0e0;
    }

    .empty-cart-modern h3 {
        font-size: 24px;
        margin-bottom: 10px;
        color: #212121;
    }

    /* Cart Summary Sidebar */
    .wsus__cart_list_footer_button {
        background: white !important;
        border-radius: 16px !important;
        padding: 25px !important;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08) !important;
        position: sticky !important;
        top: 20px !important;
    }

    .wsus__cart_list_footer_button h6 {
        font-size: 20px !important;
        font-weight: 600 !important;
        color: #212121 !important;
        margin-bottom: 20px !important;
        padding-bottom: 15px !important;
        border-bottom: 1px solid #f0f0f0 !important;
        text-transform: capitalize !important;
    }

    .wsus__cart_list_footer_button p {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        margin-bottom: 15px !important;
        font-size: 16px !important;
    }

    .wsus__cart_list_footer_button p.total {
        font-size: 18px !important;
        font-weight: 700 !important;
        color: #212121 !important;
        padding-top: 15px !important;
        border-top: 2px dashed #e0e0e0 !important;
        margin-top: 20px !important;
    }

    .wsus__cart_list_footer_button p span {
        color: #388e3c;
        font-weight: 600;
    }

    #coupon_form {
        margin: 25px 0 !important;
        padding: 20px !important;
        background: #f8f9fa !important;
        border-radius: 12px !important;
        border: 1px dashed #d0d7de !important;
        display: flex !important;
        gap: 10px !important;
    }

    #coupon_form input {
        flex: 1 !important;
        padding: 12px 15px !important;
        border: 1px solid #d0d7de !important;
        border-radius: 8px !important;
        font-size: 14px !important;
        background: white !important;
    }

    #coupon_form button {
        background: #7355b0 !important;
        color: white !important;
        border: none !important;
        padding: 12px 20px !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        transition: background 0.3s ease !important;
        text-decoration: none !important;
        display: inline-block !important;
        text-align: center !important;
    }

    #coupon_form button:hover {
        background: #7355b0 !important;
    }

    .wsus__cart_list_footer_button a {
        width: 100% !important;
        padding: 16px !important;
        border-radius: 12px !important;
        font-size: 16px !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        text-decoration: none !important;
        display: inline-block !important;
        text-align: center !important;
        transition: all 0.3s ease !important;
        margin-bottom: 15px !important;
    }

    .wsus__cart_list_footer_button a:first-of-type {
        background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%) !important;
        color: white !important;
        border: none !important;
    }

    .wsus__cart_list_footer_button a:first-of-type:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 107, 53, 0.3);
    }

    .wsus__cart_list_footer_button a:last-of-type {
        background: white !important;
        color: #2874f0 !important;
        border: 2px solid #2874f0 !important;
        margin-bottom: 0 !important;
    }

    .wsus__cart_list_footer_button a:last-of-type:hover {
        background: #7355b0 !important;
        color: white !important;
    }

    /* Banner Section */
    #wsus__single_banner {
        padding: 40px 0;
    }

    .wsus__single_banner_content {
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: transform 0.3s ease;
        margin-bottom: 20px;
    }

    .wsus__single_banner_content:hover {
        transform: translateY(-5px);
    }

    .wsus__single_banner_content img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .wsus__cart_list tbody tr {
            grid-template-columns: 100px 1fr auto auto auto auto 40px;
            gap: 15px;
        }

        .wsus__pro_img,
        .wsus__pro_img img {
            width: 100px !important;
            height: 100px !important;
        }
    }

    @media (max-width: 768px) {
        .wsus__cart_list tbody tr {
            grid-template-columns: 80px 1fr;
            gap: 15px;
            padding: 20px;
        }

        .wsus__cart_list tbody tr:first-child {
            display: none !important;
        }

        .wsus__pro_img,
        .wsus__pro_img img {
            width: 80px !important;
            height: 80px !important;
        }

        .wsus__pro_type,
        .wsus__pro_tk,
        .wsus__pro_select,
        .wsus__pro_icon {
            grid-column: 1 / -1;
            margin-top: 10px;
        }

        .wsus__pro_select {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .wsus__pro_icon {
            display: flex;
            justify-content: flex-end;
        }

        .cart-header-modern {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
    }

    /* Animations */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .wsus__cart_list tbody tr:not(:first-child) {
        animation: slideIn 0.5s ease-out;
    }

    /* Toast Notifications */
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }

    /* Count Badge */
    .cart-count-badge {
        background: rgba(255,255,255,0.2);
        color: white;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 12px;
        margin-left: 5px;
    }
</style>

<!--============================
    BREADCRUMB START
==============================-->
<!-- <section id="wsus__breadcrumb">
    <div class="wsus_breadcrumb_overlay">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h4><i class="fas fa-shopping-cart"></i> Cart View</h4>
                    <ul>
                        <li><a href="{{route('home')}}"><i class="fas fa-home"></i> Home</a></li>
                        <li><a href="#">Product</a></li>
                        <li>Cart View</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section> -->
<!--============================
    BREADCRUMB END
==============================-->

<!--============================
    CART VIEW PAGE START
==============================-->
<section id="wsus__cart_view">
    <div class="container">
        <div class="row">
            <div class="col-xl-9">
                <div class="wsus__cart_list">
                    <div class="cart-header-modern">
                        <div class="cart-title-modern">
                            <i class="fas fa-box-open"></i>
                            My Cart
                            @if(count($cartItems) > 0)
                                <span class="cart-count-badge">{{array_sum(array_column($cartItems->toArray(), 'qty'))}} items</span>
                            @endif
                        </div>
                        @if(count($cartItems) > 0)
                            <a href="#" class="clear_cart">
                                <i class="fas fa-trash"></i> Clear Cart
                            </a>
                        @endif
                    </div>
                    
                    <div class="table-responsive">
                        <table>
                            <tbody>
                                <tr class="d-flex">
                                    <th class="wsus__pro_img">Product Item</th>
                                    <th class="wsus__pro_name">Product Details</th>
                                    <th class="wsus__pro_type">Type</th>
                                    <th class="wsus__pro_tk">Unit Price</th>
                                    <th class="wsus__pro_tk">Total</th>
                                     <th class="wsus__pro_select">
                    @php
                        $hasRental = $cartItems->contains(function($item) {
                            return $item->options->is_rental;
                        });
                        $hasPurchase = $cartItems->contains(function($item) {
                            return !$item->options->is_rental;
                        });
                    @endphp
                    @if($hasRental && $hasPurchase)
                        Qty/Duration
                    @elseif($hasRental)
                        Rent Duration
                    @else
                        Quantity
                    @endif
                </th>
                                    <th class="wsus__pro_icon">Remove</th>
                                </tr>
                                
                                @forelse ($cartItems as $item)
                                <tr class="d-flex">
                                    <td class="wsus__pro_img">
                                        <img src="{{asset($item->options->image)}}" alt="product" class="img-fluid w-100">
                                    </td>
                                    <td class="wsus__pro_name">
                                        <p>{!! $item->name !!}</p>
                                        @foreach ($item->options->variants as $key => $variant)
                                            <span>{{$key}}: {{$variant['name']}} ({{$settings->currency_icon}}{{number_format($variant['price'], 2)}})</span>
                                        @endforeach
                                    </td>
                                    <td class="wsus__pro_type">
                                        @if($item->options->is_rental)
                                            <span class="rental-badge">
                                                <i class="fas fa-calendar-alt"></i>
                                                Rental: {{ucfirst(str_replace('_', ' ', $item->options->rental_period))}}
                                            </span>
                                        @else
                                            <span>
                                                <i class="fas fa-shopping-bag"></i>
                                                Purchase
                                            </span>
                                        @endif
                                    </td>
                                    <td class="wsus__pro_tk">
                                        <h6>{{$settings->currency_icon}}{{number_format($item->price, 2)}}</h6>
                                    </td>
                                    <td class="wsus__pro_tk">
                                        @if($item->options->is_rental)
                                            <h6 id="{{$item->rowId}}">{{$settings->currency_icon}}{{number_format($item->price + $item->options->variants_total, 2)}}</h6>
                                        @else
                                            <h6 id="{{$item->rowId}}">{{$settings->currency_icon}}{{number_format(($item->price + $item->options->variants_total) * $item->qty, 2)}}</h6>
                                        @endif
                                    </td>
                                    <td class="wsus__pro_select">
                                        @if($item->options->is_rental)
                                            <!-- Rental Duration Selector -->
                                            <div class="rental-duration-wrapper">
                                                <select class="rental-duration-select form-select" 
                                                        data-rowid="{{$item->rowId}}" 
                                                        data-product-id="{{$item->options->product_id}}"
                                                        data-base-price="{{$item->options->base_monthly_price ?? ($item->price / ($item->options->rental_duration ?? 1))}}">
                                                    <option value="1" {{ ($item->options->rental_duration ?? 1) == 1 ? 'selected' : '' }}>
                                                        1 Month - {{$settings->currency_icon}}{{ number_format($item->options->base_monthly_price ?? ($item->price / ($item->options->rental_duration ?? 1)), 2) }}
                                                    </option>
                                                    <option value="6" {{ ($item->options->rental_duration ?? 1) == 6 ? 'selected' : '' }}>
                                                        6 Months - {{$settings->currency_icon}}{{ number_format(($item->options->base_monthly_price ?? ($item->price / ($item->options->rental_duration ?? 1))) * 6 * 0.90, 2) }} 
                                                        <span style="color: green;">(10% off)</span>
                                                    </option>
                                                    <option value="12" {{ ($item->options->rental_duration ?? 1) == 12 ? 'selected' : '' }}>
                                                        12 Months - {{$settings->currency_icon}}{{ number_format(($item->options->base_monthly_price ?? ($item->price / ($item->options->rental_duration ?? 1))) * 12 * 0.80, 2) }} 
                                                        <span style="color: green;">(20% off)</span>
                                                    </option>
                                                    <option value="18" {{ ($item->options->rental_duration ?? 1) == 18 ? 'selected' : '' }}>
                                                        18 Months - {{$settings->currency_icon}}{{ number_format(($item->options->base_monthly_price ?? ($item->price / ($item->options->rental_duration ?? 1))) * 18 * 0.75, 2) }} 
                                                        <span style="color: green;">(25% off)</span>
                                                    </option>
                                                    <option value="36" {{ ($item->options->rental_duration ?? 1) == 36 ? 'selected' : '' }}>
                                                        36 Months - {{$settings->currency_icon}}{{ number_format(($item->options->base_monthly_price ?? ($item->price / ($item->options->rental_duration ?? 1))) * 36 * 0.70, 2) }} 
                                                        <span style="color: green;">(30% off)</span>
                                                    </option>
                                                </select>
                                                <!-- Rental Info Display -->
                                                <div class="rental-info mt-2">
                                                    <small class="text-muted">
                                                        <i class="fas fa-info-circle"></i> 
                                                        Monthly: <span class="monthly-rate">{{$settings->currency_icon}}{{ number_format(($item->price / ($item->options->rental_duration ?? 1)), 2) }}</span>
                                                    </small>
                                                </div>
                                            </div>
                                        @else
                                            <!-- Regular Quantity Selector for Purchase Items -->
                                            <div class="product_qty_wrapper">
                                                <button class="btn btn-danger product-decrement">−</button>
                                                <input class="product-qty" data-rowid="{{$item->rowId}}" type="text" min="1" max="100" value="{{$item->qty}}" readonly />
                                                <button class="btn btn-success product-increment">+</button>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="wsus__pro_icon">
                                        <a href="{{route('cart.remove-product', $item->rowId)}}">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-cart-modern">
                                            <i class="fas fa-shopping-cart"></i>
                                            <h3>Your cart is empty</h3>
                                            <p>Looks like you haven't added anything to your cart yet.</p>
                                            <a href="{{route('home')}}" class="common_btn mt-3">
                                                <i class="fas fa-shopping-bag"></i> Start Shopping
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3">
                <div class="wsus__cart_list_footer_button" id="sticky_sidebar">
                    <h6><i class="fas fa-calculator"></i> Price Details</h6>
                    
                    <p>Subtotal: <span id="sub_total">{{$settings->currency_icon}}{{getCartTotal()}}</span></p>
                    <p>Delivery Charges: <span style="color: #388e3c;">FREE</span></p>
                    <p>Coupon Discount: <span id="discount">-{{$settings->currency_icon}}{{getCartDiscount()}}</span></p>
                    <p class="total">
                        <span>Total Amount:</span> 
                        <span id="cart_total">{{$settings->currency_icon}}{{getMainCartTotal()}}</span>
                    </p>
                    
                    <form id="coupon_form">
                        <input type="text" placeholder="Enter coupon code" name="coupon_code" value="{{session()->has('coupon') ? session()->get('coupon')['coupon_code'] : ''}}">
                        <button type="submit" class="common_btn">Apply</button>
                    </form>
                    
                    <a class="common_btn mt-4 w-100 text-center" href="{{route('user.checkout')}}">
                        <i class="fas fa-lock"></i> PLACE ORDER
                    </a>
                    <a class="common_btn mt-1 w-100 text-center" href="{{route('home')}}">
                        <i class="fas fa-arrow-left"></i> CONTINUE SHOPPING
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- @if(isset($cartpage_banner_section))
<section id="wsus__single_banner">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-6">
                <div class="wsus__single_banner_content">
                    @if ($cartpage_banner_section->banner_one->status == 1)
                    <a href="{{$cartpage_banner_section->banner_one->banner_url}}">
                        <img class="img-fluid" src="{{asset($cartpage_banner_section->banner_one->banner_image)}}" alt="">
                    </a>
                    @endif
                </div>
            </div>
            <div class="col-xl-6 col-lg-6">
                <div class="wsus__single_banner_content single_banner_2">
                    @if ($cartpage_banner_section->banner_two->status == 1)
                    <a href="{{$cartpage_banner_section->banner_two->banner_url}}">
                        <img class="img-fluid" src="{{asset($cartpage_banner_section->banner_two->banner_image)}}" alt="">
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endif -->
<!--============================
    CART VIEW PAGE END
==============================-->
@endsection

@push('scripts')
<script>
    $(document).ready(function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Update cart count display
        function updateCartCount() {
            const totalItems = $('.product-qty').toArray().reduce((sum, input) => sum + parseInt($(input).val() || 0), 0);
            $('.cart-count-badge').text(totalItems + ' items');
        }

        // Increment product quantity
        $('.product-increment').on('click', function(){
            let input = $(this).siblings('.product-qty');
            let quantity = parseInt(input.val()) + 1;
            let rowId = input.data('rowid');
            
            if(quantity <= 100) {
                input.val(quantity);
                updateQuantity(rowId, quantity);
            }
        });

        // Decrement product quantity
        $('.product-decrement').on('click', function(){
            let input = $(this).siblings('.product-qty');
            let quantity = parseInt(input.val()) - 1;
            let rowId = input.data('rowid');
            
            if(quantity < 1){
                quantity = 1;
            }
            input.val(quantity);
            updateQuantity(rowId, quantity);
        });

        // Quantity update function with modern UI feedback
        function updateQuantity(rowId, quantity) {
            const row = $(`#${rowId}`).closest('tr');
            row.addClass('loading');
            
            $.ajax({
                url: "{{route('cart.update-quantity')}}",
                method: 'POST',
                data: {
                    rowId: rowId,
                    quantity: quantity,
                    _token: "{{csrf_token()}}"
                },
                success: function(data){
                    row.removeClass('loading');
                    if(data.status === 'success'){
                        let productId = '#'+rowId;
                        let totalAmount = "{{$settings->currency_icon}}"+data.product_total;
                        $(productId).text(totalAmount);
                        renderCartSubTotal();
                        calculateCouponDescount();
                        updateCartCount();
                        showToast(data.message, 'success');
                    } else if (data.status === 'error'){
                        showToast(data.message, 'error');
                    }
                },
                error: function(xhr, status, error){
                    row.removeClass('loading');
                    showToast('An error occurred while updating quantity.', 'error');
                }
            });
        }

        // Clear cart with modern confirmation
        $('.clear_cart').on('click', function(e){
            e.preventDefault();
            Swal.fire({
                title: 'Clear Your Cart?',
                text: "This will remove all items from your cart. This action cannot be undone.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff6b35',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Clear Cart',
                cancelButtonText: 'Keep Items',
                customClass: {
                    popup: 'modern-swal'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'get',
                        url: "{{route('clear.cart')}}",
                        success: function(data){
                            if(data.status === 'success'){
                                Swal.fire({
                                    title: 'Cart Cleared!',
                                    text: 'All items have been removed from your cart.',
                                    icon: 'success',
                                    confirmButtonColor: '#2874f0'
                                }).then(() => {
                                    window.location.reload();
                                });
                            }
                        },
                        error: function(xhr, status, error){
                            showToast('Error clearing cart. Please try again.', 'error');
                        }
                    });
                }
            });
        });

        // Get subtotal of cart and put it on dom
        function renderCartSubTotal(){
            $.ajax({
                method: 'GET',
                url: "{{ route('cart.sidebar-product-total') }}",
                success: function(data) {
                    $('#sub_total').text("{{$settings->currency_icon}}"+data);
                },
                error: function(data) {
                    console.log('Error fetching subtotal:', data);
                }
            });
        }

        // Apply coupon on cart with improved UX
        $('#coupon_form').on('submit', function(e){
            e.preventDefault();
            let formData = $(this).serialize();
            const submitBtn = $(this).find('button[type="submit"]');
            const originalText = submitBtn.text();
            
            submitBtn.text('Applying...').prop('disabled', true);
            
            $.ajax({
                method: 'POST',
                url: "{{ route('apply-coupon') }}",
                data: formData,
                success: function(data) {
                    submitBtn.text(originalText).prop('disabled', false);
                    if(data.status === 'error'){
                        showToast(data.message, 'error');
                    } else if (data.status === 'success'){
                        calculateCouponDescount();
                        showToast(data.message, 'success');
                    }
                },
                error: function(data) {
                    submitBtn.text(originalText).prop('disabled', false);
                    showToast('Error applying coupon. Please try again.', 'error');
                }
            });
        });

        // Calculate discount amount
        function calculateCouponDescount(){
            $.ajax({
                method: 'GET',
                url: "{{ route('coupon-calculation') }}",
                success: function(data) {
                    if(data.status === 'success'){
                        $('#discount').text('-{{$settings->currency_icon}}'+data.discount);
                        $('#cart_total').text('{{$settings->currency_icon}}'+data.cart_total);
                    }
                },
                error: function(data) {
                    console.log('Error calculating discount:', data);
                }
            });
        }

        // Modern toast notification system
        function showToast(message, type = 'success') {
            // Remove existing toasts
            $('.custom-toast').remove();
            
            const toastClass = type === 'error' ? 'toast-error' : 'toast-success';
            const iconClass = type === 'error' ? 'fas fa-exclamation-circle' : 'fas fa-check-circle';
            const bgColor = type === 'error' ? '#ff5722' : '#4caf50';
            
            const toast = $(`
                <div class="custom-toast ${toastClass}" style="
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: ${bgColor};
                    color: white;
                    padding: 15px 20px;
                    border-radius: 10px;
                    z-index: 9999;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
                    transform: translateX(100%);
                    transition: transform 0.3s ease;
                    max-width: 350px;
                    font-size: 14px;
                    font-weight: 500;
                ">
                    <i class="${iconClass}"></i>
                    <span>${message}</span>
                    <button onclick="$(this).parent().remove()" style="
                        background: none;
                        border: none;
                        color: white;
                        font-size: 18px;
                        cursor: pointer;
                        margin-left: 10px;
                        opacity: 0.7;
                    ">&times;</button>
                </div>
            `);
            
            $('body').append(toast);
            
            // Trigger animation
            setTimeout(() => {
                toast.css('transform', 'translateX(0)');
            }, 100);
            
            // Auto remove after 4 seconds
            setTimeout(() => {
                toast.css('transform', 'translateX(100%)');
                setTimeout(() => toast.remove(), 300);
            }, 4000);
        }

        // Handle item removal with confirmation
        $('.wsus__pro_icon a').on('click', function(e) {
            e.preventDefault();
            const href = $(this).attr('href');
            const itemRow = $(this).closest('tr');
            const itemName = itemRow.find('.wsus__pro_name p').text().trim();
            
            Swal.fire({
                title: 'Remove Item?',
                text: `Are you sure you want to remove "${itemName}" from your cart?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ff6b35',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Remove',
                cancelButtonText: 'Keep Item'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });

        // Initialize cart count
        updateCartCount();

        // Function to handle rental duration AJAX update
        function updateRentalDurationAjax(select, rowId, newDuration, basePrice, currencyIcon, row) {
            // Calculate new pricing with discounts
            let discountPercent = 0;
            if (newDuration >= 36) {
                discountPercent = 30;
            } else if (newDuration >= 18) {
                discountPercent = 25;
            } else if (newDuration >= 12) {
                discountPercent = 20;
            } else if (newDuration >= 6) {
                discountPercent = 10;
            }
            
            const originalTotal = basePrice * newDuration;
            const discountAmount = originalTotal * (discountPercent / 100);
            const finalTotal = originalTotal - discountAmount;
            const monthlyPrice = finalTotal / newDuration;
            
            // Update the monthly rate display immediately
            select.siblings('.rental-info').find('.monthly-rate').text(currencyIcon + monthlyPrice.toFixed(2));
            
            // Send AJAX request to update cart
            $.ajax({
                url: "{{route('cart.update-rental-duration')}}",
                method: 'POST',
                data: {
                    rowId: rowId,
                    duration: newDuration,
                    _token: "{{csrf_token()}}"
                },
                success: function(data) {
                    row.removeClass('loading');
                    select.prop('disabled', false);
                    
                    if(data.status === 'success') {
                        console.log('Rental Duration Update Success:', data);
                        
                        // Update the total price display
                        let productId = '#' + rowId;
                        let totalAmount = currencyIcon + data.product_total;
                        console.log('Updating element:', productId, 'with amount:', totalAmount);
                        $(productId).text(totalAmount);
                        
                        // Verify the update
                        console.log('Element text after update:', $(productId).text());
                        
                        // Update cart totals
                        renderCartSubTotal();
                        calculateCouponDescount();
                        
                        // Show success message
                        showToast(data.message, 'success');
                        
                        // Add a visual effect to show the change
                        $(productId).addClass('price-animation');
                        setTimeout(function() {
                            $(productId).removeClass('price-animation');
                        }, 300);
                        
                        // Update the stored original duration
                        select.data('original-duration', newDuration);
                        
                    } else if(data.status === 'error') {
                        console.log('Rental Duration Update Error:', data);
                        showToast(data.message, 'error');
                        
                        // Handle specific error actions
                        if (data.action === 'refresh') {
                            setTimeout(function() {
                                window.location.reload();
                            }, 2000);
                        } else if (data.action === 'remove') {
                            setTimeout(function() {
                                window.location.href = "{{ route('cart-details') }}";
                            }, 2000);
                        } else {
                            // Revert the selection if there was an error
                            select.val(select.data('original-duration') || 1);
                        }
                    }
                },
                error: function(xhr, status, error) {
                    row.removeClass('loading');
                    select.prop('disabled', false);
                    
                    console.log('AJAX Error:', xhr.responseText, status, error);
                    
                    if (xhr.status === 404) {
                        showToast('Cart item not found. Refreshing page...', 'error');
                        setTimeout(function() {
                            window.location.reload();
                        }, 2000);
                    } else if (xhr.status === 422) {
                        showToast('Invalid data. Please try again.', 'error');
                    } else {
                        showToast('Connection error. Please check your internet and try again.', 'error');
                    }
                    
                    // Revert the selection
                    select.val(select.data('original-duration') || 1);
                    
                    // Revert the monthly rate display
                    const originalMonthlyPrice = basePrice;
                    select.siblings('.rental-info').find('.monthly-rate').text(currencyIcon + originalMonthlyPrice.toFixed(2));
                }
            });
        }

        // Rental Duration Change Handler
        $('.rental-duration-select').on('change', function() {
            const select = $(this);
            const rowId = select.data('rowid');
            const newDuration = parseInt(select.val());
            const basePrice = parseFloat(select.data('base-price'));
            const currencyIcon = '{{$settings->currency_icon}}';
            
            // Add loading state
            const row = select.closest('tr');
            row.addClass('loading');
            select.prop('disabled', true);
            
            // First check if cart item still exists
            $.ajax({
                url: "{{route('cart.check-item')}}",
                method: 'POST',
                data: {
                    rowId: rowId,
                    _token: "{{csrf_token()}}"
                },
                success: function(checkResponse) {
                    if (!checkResponse.exists) {
                        row.removeClass('loading');
                        select.prop('disabled', false);
                        showToast('Cart item no longer exists. Refreshing page...', 'error');
                        setTimeout(function() {
                            window.location.reload();
                        }, 2000);
                        return;
                    }
                    
                    // Proceed with duration update if item exists
                    updateRentalDurationAjax(select, rowId, newDuration, basePrice, currencyIcon, row);
                },
                error: function() {
                    // If check fails, proceed anyway (fallback)
                    updateRentalDurationAjax(select, rowId, newDuration, basePrice, currencyIcon, row);
                }
            });
        });
        
        // Store original duration values for error recovery
        $('.rental-duration-select').each(function() {
            $(this).data('original-duration', $(this).val());
        });

        // Add loading states for quantity buttons
        $('.product-increment, .product-decrement').on('click', function() {
            $(this).prop('disabled', true);
            setTimeout(() => {
                $(this).prop('disabled', false);
            }, 1000);
        });

        // Enhanced sticky sidebar
        if ($('#sticky_sidebar').length) {
            const sidebar = $('#sticky_sidebar');
            const sidebarTop = sidebar.offset().top - 20;
            
            $(window).scroll(function() {
                const scrollTop = $(window).scrollTop();
                if (scrollTop > sidebarTop) {
                    sidebar.css({
                        'position': 'fixed',
                        'top': '20px',
                        'width': sidebar.parent().width() + 'px'
                    });
                } else {
                    sidebar.css({
                        'position': 'relative',
                        'top': 'auto',
                        'width': 'auto'
                    });
                }
            });
        }

        // Add ripple effect to buttons
        $('.common_btn, .product-increment, .product-decrement').on('click', function(e) {
            const button = $(this);
            const ripple = $('<span class="ripple"></span>');
            
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.css({
                width: size + 'px',
                height: size + 'px',
                left: x + 'px',
                top: y + 'px',
                position: 'absolute',
                background: 'rgba(255,255,255,0.3)',
                borderRadius: '50%',
                transform: 'scale(0)',
                animation: 'ripple 0.6s linear',
                pointerEvents: 'none'
            });
            
            button.css('position', 'relative').css('overflow', 'hidden').append(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });

        // Add ripple animation CSS
        const rippleStyle = $(`
            <style>
                @keyframes ripple {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
                .loading {
                    position: relative;
                    opacity: 0.7;
                    pointer-events: none;
                }
                .loading::after {
                    content: '';
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    width: 20px;
                    height: 20px;
                    margin: -10px 0 0 -10px;
                    border: 2px solid #f3f3f3;
                    border-top: 2px solid #2874f0;
                    border-radius: 50%;
                    animation: spin 1s linear infinite;
                    z-index: 999;
                }
                @keyframes spin {
                    0% { transform: rotate(0deg); }
                    100% { transform: rotate(360deg); }
                }
                .modern-swal .swal2-popup {
                    border-radius: 16px;
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                }
                .price-animation {
                    animation: priceChange 0.3s ease !important;
                }
                @keyframes priceChange {
                    0% { transform: scale(1); }
                    50% { transform: scale(1.05); }
                    100% { transform: scale(1); }
                }
            </style>
        `);
        $('head').append(rippleStyle);
    });
</script>
@endpush