<?php

namespace App\Http\Controllers\Frontend;

use App\DataTables\UserOrderDataTable;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserOrderController extends Controller
{
    /**
     * Display user's orders with statistics
     */
    public function index(UserOrderDataTable $dataTable)
    {
        $stats = $this->getUserOrderStats();
        return $dataTable->render('frontend.dashboard.order.index', $stats);
    }

    /**
     * Display specific order details page
     */
    public function show(string $id)
    {
        $order = Order::with('user')
            ->where('user_id', Auth::id())
            ->findOrFail($id);
        
        return view('frontend.dashboard.order.show', compact('order'));
    }

    /**
     * Get order details for AJAX modal requests
     */
    public function getOrderDetails(string $id): JsonResponse
    {
        try {
            $order = Order::with('user')
                ->where('user_id', Auth::id())
                ->findOrFail($id);

            $orderData = [
                'id' => $order->id,
                'invocie_id' => $order->invocie_id, // Using your field name
                'order_status' => $order->order_status,
                'payment_status' => $order->payment_status,
                'payment_method' => $order->payment_method,
                'currency_icon' => $order->currency_icon,
                'amount' => number_format($order->amount, 2),
                'sub_total' => number_format($order->sub_total, 2),
                'product_qty' => $order->product_qty,
                'created_at' => $order->created_at->toISOString(),
                'updated_at' => $order->updated_at->toISOString(),
                'can_cancel' => $this->canCancelOrder($order),
                
                // Address information (parse from text field)
                'address' => $this->parseOrderAddress($order->order_address),
                
                // Shipping method information
                'shipping_method' => $this->parseShippingMethod($order->shpping_method),
                
                // Coupon information
                'coupon' => $this->parseCoupon($order->coupon),
                
                // Order timeline
                'timeline' => $this->getOrderTimeline($order),
            ];

            return response()->json([
                'success' => true,
                'order' => $orderData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found or access denied.'
            ], 404);
        }
    }

    /**
     * Get user's order statistics
     */
    private function getUserOrderStats(): array
    {
        $userId = Auth::id();
        
        return [
            'totalOrders' => Order::where('user_id', $userId)->count(),
            'pendingOrders' => Order::where('user_id', $userId)->where('order_status', 'pending')->count(),
            'processingOrders' => Order::where('user_id', $userId)->where('order_status', 'processed_and_ready_to_ship')->count(),
            'shippedOrders' => Order::where('user_id', $userId)->whereIn('order_status', ['shipped', 'out_for_delivery'])->count(),
            'deliveredOrders' => Order::where('user_id', $userId)->where('order_status', 'delivered')->count(),
            'canceledOrders' => Order::where('user_id', $userId)->where('order_status', 'canceled')->count(),
            'completedOrders' => Order::where('user_id', $userId)->where('order_status', 'delivered')->count(),
            'totalSpent' => Order::where('user_id', $userId)->where('payment_status', 1)->sum('amount'),
            'averageOrderValue' => Order::where('user_id', $userId)->where('payment_status', 1)->avg('amount') ?? 0,
            'lastOrderDate' => Order::where('user_id', $userId)->latest()->first()?->created_at,
            'monthlyOrders' => $this->getMonthlyOrderStats($userId),
            'recentOrders' => Order::where('user_id', $userId)->latest()->take(5)->get(),
        ];
    }

    /**
     * Get monthly order statistics for the user
     */
    private function getMonthlyOrderStats(int $userId): array
    {
        $monthlyStats = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthName = $date->format('M Y');
            
            $orderCount = Order::where('user_id', $userId)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
                
            $totalSpent = Order::where('user_id', $userId)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->where('payment_status', 1)
                ->sum('amount');
            
            $monthlyStats[] = [
                'month' => $monthName,
                'orders' => $orderCount,
                'spent' => floatval($totalSpent)
            ];
        }
        
        return $monthlyStats;
    }

    /**
     * Cancel an order
     */
    public function cancelOrder(Request $request, string $id): JsonResponse
    {
        try {
            $order = Order::where('user_id', Auth::id())->findOrFail($id);
            
            // Check if order can be cancelled
            if (!$this->canCancelOrder($order)) {
                return response()->json([
                    'success' => false,
                    'message' => 'This order cannot be cancelled at this stage.'
                ], 400);
            }

            // Validate the cancellation reason
            $request->validate([
                'reason' => 'required|string|max:500'
            ]);

            // Update order status
            $order->update([
                'order_status' => 'canceled'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Order has been cancelled successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel order. Please try again.'
            ], 500);
        }
    }

    /**
     * Check if order can be cancelled
     */
    private function canCancelOrder(Order $order): bool
    {
        return in_array($order->order_status, ['pending', 'processed_and_ready_to_ship']);
    }

    /**
     * Parse order address from text field
     */
    private function parseOrderAddress($addressData)
    {
        if (is_array($addressData)) {
            return $addressData;
        }

        // If it's stored as JSON string
        if (is_string($addressData)) {
            $decoded = json_decode($addressData, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }
        }

        return null;
    }

    /**
     * Parse shipping method from text field
     */
    private function parseShippingMethod($shippingData)
    {
        if (is_array($shippingData)) {
            return $shippingData;
        }

        if (is_string($shippingData)) {
            $decoded = json_decode($shippingData, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }
        }

        return ['method' => $shippingData ?? 'N/A'];
    }

    /**
     * Parse coupon from text field
     */
    private function parseCoupon($couponData)
    {
        if (is_array($couponData)) {
            return $couponData;
        }

        if (is_string($couponData)) {
            $decoded = json_decode($couponData, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }
        }

        return null;
    }

    /**
     * Get order timeline for tracking
     */
    private function getOrderTimeline(Order $order): array
    {
        $timeline = [
            [
                'status' => 'pending',
                'title' => 'Order Placed',
                'description' => 'Your order has been placed successfully',
                'date' => $order->created_at,
                'completed' => true,
                'icon' => 'fas fa-shopping-cart'
            ]
        ];

        // Add other timeline items based on order status
        $statusOrder = ['pending', 'processed_and_ready_to_ship', 'shipped', 'out_for_delivery', 'delivered'];
        $currentStatusIndex = array_search($order->order_status, $statusOrder);

        $statusLabels = [
            'processed_and_ready_to_ship' => 'Order Processing',
            'shipped' => 'Order Shipped',
            'out_for_delivery' => 'Out for Delivery',
            'delivered' => 'Delivered'
        ];

        foreach ($statusOrder as $index => $status) {
            if ($status === 'pending') continue; // Already added above

            $timeline[] = [
                'status' => $status,
                'title' => $statusLabels[$status] ?? ucwords(str_replace('_', ' ', $status)),
                'description' => 'Your order is ' . str_replace('_', ' ', $status),
                'date' => $currentStatusIndex >= $index ? $order->updated_at : null,
                'completed' => $currentStatusIndex >= $index,
                'icon' => $this->getStatusIcon($status)
            ];
        }

        // Handle canceled orders
        if ($order->order_status === 'canceled') {
            $timeline[] = [
                'status' => 'canceled',
                'title' => 'Order Canceled',
                'description' => 'Your order has been canceled',
                'date' => $order->updated_at,
                'completed' => true,
                'icon' => 'fas fa-times-circle',
                'type' => 'danger'
            ];
        }

        return $timeline;
    }

    /**
     * Get status icon
     */
    private function getStatusIcon($status)
    {
        $icons = [
            'pending' => 'fas fa-clock',
            'processed_and_ready_to_ship' => 'fas fa-cog',
            'shipped' => 'fas fa-shipping-fast',
            'out_for_delivery' => 'fas fa-truck',
            'delivered' => 'fas fa-check-circle',
            'canceled' => 'fas fa-times-circle'
        ];

        return $icons[$status] ?? 'fas fa-circle';
    }

    /**
     * Export user's orders to CSV
     */
    public function exportOrders(Request $request)
    {
        $query = Order::where('user_id', Auth::id());
        
        // Apply filters if provided
        if ($request->has('status') && $request->status !== '') {
            $query->where('order_status', $request->status);
        }
        
        if ($request->has('date_from') && $request->date_from !== '') {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to !== '') {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->get();

        $filename = 'my_orders_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Order ID',
                'Invoice ID',
                'Order Status',
                'Payment Status',
                'Amount',
                'Items',
                'Order Date',
                'Payment Method'
            ]);

            // CSV data
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->id,
                    $order->invocie_id,
                    ucwords(str_replace('_', ' ', $order->order_status)),
                    $order->payment_status ? 'Paid' : 'Pending',
                    $order->currency_icon . number_format($order->amount, 2),
                    $order->product_qty,
                    $order->created_at->format('Y-m-d H:i:s'),
                    $order->payment_method ?? 'N/A'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}