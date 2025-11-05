@php
    $address = json_decode($order->order_address);
    $shipping = json_decode($order->shpping_method);
    $coupon = json_decode($order->coupon);
@endphp

@extends('admin.layouts.master')

@section('content')
<style>
    .invoice-container {
        background-color: #f8f9fa;
        min-height: 100vh;
        padding: 20px 0;
    }
    
    .invoice-wrapper {
        max-width: 1000px;
        margin: 0 auto;
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }
    
    .invoice-header {
        background: linear-gradient(135deg, #232F3E 0%, #131A22 100%);
        color: white;
        padding: 25px 30px;
        position: relative;
    }
    
    .invoice-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #FF9900 0%, #FFB84D 100%);
    }
    
    .invoice-logo {
        font-size: 28px;
        font-weight: 700;
        color: #FF9900;
        margin-bottom: 5px;
    }
    
    .invoice-title {
        font-size: 16px;
        color: #DDD;
        margin: 0;
    }
    
    .invoice-number {
        position: absolute;
        right: 30px;
        top: 50%;
        transform: translateY(-50%);
        text-align: right;
    }
    
    .invoice-number h3 {
        font-size: 20px;
        margin: 0;
        color: #FF9900;
    }
    
    .invoice-number p {
        margin: 0;
        color: #DDD;
        font-size: 14px;
    }
    
    .invoice-content {
        padding: 30px;
    }
    
    .order-summary {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 25px;
        border-left: 4px solid #FF9900;
    }
    
    .summary-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    
    .summary-title {
        font-size: 18px;
        font-weight: 600;
        color: #232F3E;
        margin: 0;
    }
    
    .order-date {
        color: #666;
        font-size: 14px;
    }
    
    .address-section {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 25px;
        margin-bottom: 30px;
    }
    
    .address-card {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 20px;
        border: 1px solid #e9ecef;
    }
    
    .address-card h4 {
        color: #232F3E;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 12px;
        padding-bottom: 8px;
        border-bottom: 2px solid #FF9900;
    }
    
    .address-card p {
        margin: 8px 0;
        color: #495057;
        font-size: 14px;
        line-height: 1.5;
    }
    
    .payment-status {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .payment-complete {
        background: #d4edda;
        color: #155724;
    }
    
    .payment-pending {
        background: #fff3cd;
        color: #856404;
    }
    
    .items-table {
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
    }
    
    .table-header {
        background: #f8f9fa;
        padding: 15px 20px;
        border-bottom: 2px solid #FF9900;
    }
    
    .table-header h4 {
        margin: 0;
        color: #232F3E;
        font-size: 16px;
        font-weight: 600;
    }
    
    .items-table table {
        width: 100%;
        margin: 0;
    }
    
    .items-table th {
        background: #f8f9fa;
        padding: 15px 20px;
        font-weight: 600;
        color: #232F3E;
        border: none;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .items-table td {
        padding: 15px 20px;
        border-bottom: 1px solid #f1f3f4;
        vertical-align: top;
    }
    
    .product-link {
        color: #007185;
        text-decoration: none;
        font-weight: 500;
    }
    
    .product-link:hover {
        text-decoration: underline;
        color: #C7511F;
    }
    
    .variant-info {
        background: #f8f9fa;
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 13px;
        margin-top: 5px;
    }
    
    .variant-item {
        margin: 2px 0;
        color: #495057;
    }
    
    .price-cell {
        font-weight: 600;
        color: #B12704;
    }
    
    .total-section {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 25px;
        border: 2px solid #e9ecef;
    }
    
    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #dee2e6;
    }
    
    .total-row:last-child {
        border-bottom: none;
        padding-top: 15px;
        margin-top: 10px;
        border-top: 2px solid #232F3E;
    }
    
    .total-label {
        font-size: 16px;
        color: #495057;
    }
    
    .total-value {
        font-size: 16px;
        font-weight: 600;
        color: #232F3E;
    }
    
    .grand-total .total-label,
    .grand-total .total-value {
        font-size: 20px;
        font-weight: 700;
        color: #B12704;
    }
    
    .status-controls {
        background: white;
        border-radius: 8px;
        padding: 25px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
    }
    
    .status-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }
    
    .status-group {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }
    
    .status-group label {
        font-weight: 600;
        color: #232F3E;
        margin-bottom: 10px;
        display: block;
    }
    
    .status-select {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #ddd;
        border-radius: 6px;
        background: white;
        font-size: 14px;
        transition: border-color 0.3s ease;
    }
    
    .status-select:focus {
        outline: none;
        border-color: #FF9900;
        box-shadow: 0 0 0 3px rgba(255, 153, 0, 0.1);
    }
    
    .action-buttons {
        text-align: center;
        padding: 20px 0;
    }
    
    .print-btn {
        background: linear-gradient(135deg, #FF9900 0%, #FFB84D 100%);
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 8px rgba(255, 153, 0, 0.3);
    }
    
    .print-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(255, 153, 0, 0.4);
    }
    
    .print-btn i {
        margin-right: 8px;
    }
    
    @media print {
        .invoice-container {
            background: white;
            padding: 0;
        }
        
        .status-controls,
        .action-buttons {
            display: none !important;
        }
        
        .invoice-wrapper {
            box-shadow: none;
            max-width: none;
        }
    }
    
    @media (max-width: 768px) {
        .address-section {
            grid-template-columns: 1fr;
        }
        
        .status-grid {
            grid-template-columns: 1fr;
        }
        
        .invoice-number {
            position: static;
            transform: none;
            text-align: left;
            margin-top: 15px;
        }
        
        .summary-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .items-table {
            overflow-x: auto;
        }
    }
</style>

<div class="invoice-container">
    <div class="invoice-wrapper">
        <!-- Invoice Header -->
        <div class="invoice-header">
            <div class="invoice-logo">Your Store</div>
            <p class="invoice-title">Tax Invoice/Bill of Supply/Cash Memo</p>
            <div class="invoice-number">
                <h3>Order #{{$order->invocie_id}}</h3>
                <p>{{date('d F, Y', strtotime($order->created_at))}}</p>
            </div>
        </div>

        <div class="invoice-content">
            <!-- Order Summary -->
            <div class="order-summary">
                <div class="summary-header">
                    <h3 class="summary-title">Order Summary</h3>
                    <span class="order-date">Placed on {{date('d F, Y', strtotime($order->created_at))}}</span>
                </div>
                <p style="margin: 0; color: #666; font-size: 14px;">
                    All items in this order are non-returnable as per our policy.
                </p>
            </div>

            <!-- Address Information -->
            <div class="address-section">
                <div class="address-card">
                    <h4>Billing Address</h4>
                    <p><strong>{{$address->name}}</strong></p>
                    <p>{{$address->address}}</p>
                    <p>{{$address->city}}, {{$address->state}} {{$address->zip}}</p>
                    <p>{{$address->country}}</p>
                    <p><strong>Phone:</strong> {{$address->phone}}</p>
                    <p><strong>Email:</strong> {{$address->email}}</p>
                </div>

                <div class="address-card">
                    <h4>Shipping Address</h4>
                    <p><strong>{{$address->name}}</strong></p>
                    <p>{{$address->address}}</p>
                    <p>{{$address->city}}, {{$address->state}} {{$address->zip}}</p>
                    <p>{{$address->country}}</p>
                    <p><strong>Phone:</strong> {{$address->phone}}</p>
                </div>

                <div class="address-card">
                    <h4>Payment Information</h4>
                    <p><strong>Method:</strong> {{$order->payment_method}}</p>
                    @if($order->transaction)
                        <p><strong>Transaction ID:</strong> {{$order->transaction->transaction_id}}</p>
                    @endif
                    <p><strong>Status:</strong> 
                        <span class="payment-status {{ $order->payment_status === 1 ? 'payment-complete' : 'payment-pending' }}">
                            {{ $order->payment_status === 1 ? 'Completed' : 'Pending' }}
                        </span>
                    </p>
                </div>
            </div>

            <!-- Items Table -->
            <div class="items-table">
                <div class="table-header">
                    <h4>Order Items</h4>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Product Details</th>
                            <th>Vendor</th>
                            <th style="width: 100px;">Unit Price</th>
                            <th style="width: 80px;">Qty</th>
                            <th style="width: 120px;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->orderProducts as $product)
                        @php
                            $variants = json_decode($product->variants);
                        @endphp
                        <tr>
                            <td>{{$loop->iteration}}</td>
                            <td>
                                @if (isset($product->product->slug))
                                    <a href="{{route('product-detail', $product->product->slug)}}" target="_blank" class="product-link">
                                        {{$product->product_name}}
                                    </a>
                                @else
                                    <span class="product-name">{{$product->product_name}}</span>
                                @endif
                                
                                @if($variants && count($variants) > 0)
                                    <div class="variant-info">
                                        @foreach ($variants as $key => $variant)
                                            <div class="variant-item">
                                                <strong>{{$key}}:</strong> {{$variant->name}} 
                                                <span class="price-cell">({{$settings->currency_icon}}{{$variant->price}})</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td>{{$product->vendor->shop_name}}</td>
                            <td class="price-cell">{{$settings->currency_icon}}{{number_format($product->unit_price, 2)}}</td>
                            <td style="text-align: center;">{{$product->qty}}</td>
                            <td class="price-cell">{{$settings->currency_icon}}{{number_format(($product->unit_price * $product->qty) + $product->variant_total, 2)}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Status Controls (Admin Only) -->
            <div class="status-controls">
                <h4 style="margin-bottom: 20px; color: #232F3E;">Order Management</h4>
                <div class="status-grid">
                    <div class="status-group">
                        <label for="payment_status">Payment Status</label>
                        <select id="payment_status" class="status-select" data-id="{{$order->id}}">
                            <option {{$order->payment_status === 0 ? 'selected': ''}} value="0">Pending</option>
                            <option {{$order->payment_status === 1 ? 'selected': ''}} value="1">Completed</option>
                        </select>
                    </div>

                    <div class="status-group">
                        <label for="order_status">Order Status</label>
                        <select id="order_status" class="status-select" data-id="{{$order->id}}">
                            @foreach (config('order_status.order_status_admin') as $key => $orderStatus)
                                <option {{$order->order_status === $key ? 'selected' : ''}} value="{{$key}}">
                                    {{$orderStatus['status']}}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Total Section -->
            <div class="total-section">
                <div class="total-row">
                    <span class="total-label">Subtotal:</span>
                    <span class="total-value">{{$settings->currency_icon}}{{number_format($order->sub_total, 2)}}</span>
                </div>
                
                <div class="total-row">
                    <span class="total-label">Shipping:</span>
                    <span class="total-value">{{$settings->currency_icon}}{{number_format(@$shipping->cost ?? 0, 2)}}</span>
                </div>
                
                @if(@$coupon->discount > 0)
                <div class="total-row">
                    <span class="total-label">Coupon Discount:</span>
                    <span class="total-value" style="color: #007600;">-{{$settings->currency_icon}}{{number_format(@$coupon->discount, 2)}}</span>
                </div>
                @endif
                
                <div class="total-row grand-total">
                    <span class="total-label">Grand Total:</span>
                    <span class="total-value">{{$settings->currency_icon}}{{number_format($order->amount, 2)}}</span>
                </div>
            </div>

            <!-- Print Button -->
            <div class="action-buttons">
                <button class="print-btn print_invoice">
                    <i class="fas fa-print"></i>
                    Print Invoice
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function(){
        $('#order_status').on('change', function(){
            let status = $(this).val();
            let id = $(this).data('id');

            $.ajax({
                method: 'GET',
                url: "{{route('admin.order.status')}}",
                data: {status: status, id:id},
                success: function(data){
                    if(data.status === 'success'){
                        toastr.success(data.message)
                    }
                },
                error: function(data){
                    console.log(data);
                }
            })
        })

        $('#payment_status').on('change', function(){
            let status = $(this).val();
            let id = $(this).data('id');

            $.ajax({
                method: 'GET',
                url: "{{route('admin.payment.status')}}",
                data: {status: status, id:id},
                success: function(data){
                    if(data.status === 'success'){
                        toastr.success(data.message)
                    }
                },
                error: function(data){
                    console.log(data);
                }
            })
        })

        $('.print_invoice').on('click', function(){
            window.print();
        })
    })
</script>
@endpush