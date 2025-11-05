<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Adverisement;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductVariantItem;
use Illuminate\Http\Request;
use Cart;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    /** Show cart page */
    public function cartDetails()
    {
        $cartItems = Cart::content();

        if (count($cartItems) === 0) {
            Session::forget('coupon');
            toastr('Please add some products in your cart for view the cart page', 'warning', 'Cart is empty!');
            return redirect()->route('home');
        }

        $cartpage_banner_section = Adverisement::where('key', 'cartpage_banner_section')->first();
        $cartpage_banner_section = json_decode($cartpage_banner_section?->value);

        // Fetch settings and address for header
        $settings = class_exists(\App\Models\Setting::class)
            ? \App\Models\Setting::first() ?? (object) [
                'contact_email' => 'contact@example.com',
                'contact_phone' => '123-456-7890',
                'currency_icon' => '$'
            ]
            : (object) [
                'contact_email' => 'contact@example.com',
                'contact_phone' => '123-456-7890',
                'currency_icon' => '$'
            ];
        $address = auth()->check() ? \App\Models\UserAddress::where('user_id', auth()->user()->id)->first() : null;

        return view('frontend.pages.cart-detail', compact('cartItems', 'cartpage_banner_section', 'settings', 'address'));
    }

    /**
     * Calculate rental price based on duration with discount tiers
     */
    private function calculateRentalPrice($baseMonthlyPrice, $duration)
    {
        $totalPrice = $baseMonthlyPrice * $duration;
        $discountPercent = 0;
        
        // Apply progressive discounts for longer rentals
        if ($duration >= 24) {
            $discountPercent = 25; // 25% discount for 24+ months
        } elseif ($duration >= 12) {
            $discountPercent = 20; // 20% discount for 12+ months
        } elseif ($duration >= 6) {
            $discountPercent = 10; // 10% discount for 6+ months
        } elseif ($duration >= 3) {
            $discountPercent = 5; // 5% discount for 3+ months
        }
        
        if ($discountPercent > 0) {
            $totalPrice = $totalPrice * (1 - $discountPercent / 100);
        }
        
        return [
            'total_price' => round($totalPrice, 2),
            'monthly_price' => round($totalPrice / $duration, 2),
            'discount_percent' => $discountPercent,
            'original_total' => $baseMonthlyPrice * $duration
        ];
    }

    /** Add item to cart */
    public function addToCart(Request $request)
    {
        // Validate request
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'qty' => 'integer|min:1',
            'rental_duration' => 'nullable|integer|min:1|max:36'
        ]);

        // Fetch product
        $product = Product::findOrFail($request->input('product_id'));

        // Check product quantity
        if ($product->qty === 0) {
            return response()->json(['status' => 'error', 'message' => 'Product stock out']);
        } elseif ($product->qty < $request->input('qty', 1)) {
            return response()->json(['status' => 'error', 'message' => 'Quantity not available in our stock']);
        }

        // Initialize variables
        $variants = [];
        $variantTotalAmount = 0;
        $productPrice = 0;
        $isRental = false;
        $rentalDuration = null;
        $qty = $request->input('qty', 1);
        $requestedDuration = $request->input('rental_duration');

        // Handle product variants
        if ($request->has('variants_items')) {
            foreach ($request->input('variants_items', []) as $item_id) {
                $variantItem = ProductVariantItem::find($item_id);
                if ($variantItem) {
                    $variants[$variantItem->productVariant->name]['name'] = $variantItem->name;
                    $variants[$variantItem->productVariant->name]['price'] = $variantItem->price;
                    $variantTotalAmount += $variantItem->price;
                }
            }
        }

        $pricingDetails = [];

        // Determine if this is a rental or purchase
        if ($product->is_rentable) {
            $isRental = true;
            // Default to 1-month rental if rentable
            $rentalDuration = $requestedDuration && $requestedDuration >= 1 && $requestedDuration <= 36 ? $requestedDuration : 1;

            // Check if product has rental pricing
            if ($product->rent_price_1_month === null) {
                return response()->json(['status' => 'error', 'message' => 'This product is not available for rent']);
            }

            // Use rental price (1-month base price with discounts applied)
            $pricingDetails = $this->calculateRentalPrice($product->rent_price_1_month, $rentalDuration);
            $productPrice = $pricingDetails['total_price'];

        } else {
            // Use purchase price
            $productPrice = ($product->offer_price !== null && $product->offer_price > 0) 
                ? $product->offer_price 
                : $product->price;
        }

        // Generate unique cart ID for rental items to separate different durations
        $cartId = $isRental 
            ? $product->id . '_rental_' . $rentalDuration 
            : $product->id . '_purchase';

        // Check if item already exists in cart
        $existingItem = Cart::search(function ($cartItem, $rowId) use ($cartId) {
            return $cartItem->options->cart_identifier === $cartId;
        });

        if ($existingItem->isNotEmpty()) {
            // Update quantity of existing item
            $existingRowId = $existingItem->keys()->first();
            $existingCartItem = Cart::get($existingRowId);
            $newQty = $existingCartItem->qty + $qty;
            
            if ($product->qty < $newQty) {
                return response()->json(['status' => 'error', 'message' => 'Not enough stock available']);
            }
            
            Cart::update($existingRowId, $newQty);
            $message = $isRental ? 'Rental quantity updated successfully!' : 'Purchase quantity updated successfully!';
        } else {
            // Add new item to cart
            $cartData = [
                'id' => $cartId, // Use unique ID for different rental periods
                'name' => $product->name,
                'qty' => $qty,
                'price' => $productPrice + $variantTotalAmount,
                'weight' => 10,
                'options' => [
                    'product_id' => $product->id, // Keep original product ID for reference
                    'variants' => $variants,
                    'variants_total' => $variantTotalAmount,
                    'image' => $product->thumb_image,
                    'slug' => $product->slug,
                    'is_rental' => $isRental,
                    'rental_duration' => $rentalDuration,
                    'rental_duration_text' => $isRental ? ($rentalDuration == 1 ? '1 Month' : $rentalDuration . ' Months') : null,
                    'cart_identifier' => $cartId,
                    'base_monthly_price' => $isRental ? $product->rent_price_1_month : null,
                    'pricing_details' => $pricingDetails,
                    'is_offer_price' => (!$isRental && $product->offer_price !== null && $product->offer_price > 0),
                ],
            ];

            Cart::add($cartData);
            $message = $isRental 
                ? "Added to cart as {$rentalDuration}-month rental successfully!" 
                : 'Added to cart successfully!';
        }

        return response()->json([
            'status' => 'success', 
            'message' => $message,
            'cart_count' => Cart::content()->count(),
            'pricing_details' => $pricingDetails
        ]);
    }

    /** Update product quantity */
    public function updateProductQty(Request $request)
    {
        $cartItem = Cart::get($request->rowId);
        $productId = $cartItem->options->product_id ?? $cartItem->id;
        
        // Handle both rental and purchase items
        if (is_string($productId) && strpos($productId, '_') !== false) {
            $productId = explode('_', $productId)[0];
        }
        
        $product = Product::findOrFail($productId);

        // Check product quantity
        if ($product->qty === 0) {
            return response(['status' => 'error', 'message' => 'Product stock out']);
        } elseif ($product->qty < $request->quantity) {
            return response(['status' => 'error', 'message' => 'Quantity not available in our stock']);
        }

        Cart::update($request->rowId, $request->quantity);
        $productTotal = $this->getProductTotal($request->rowId);

        return response([
            'status' => 'success', 
            'message' => 'Product Quantity Updated!', 
            'product_total' => $productTotal
        ]);
    }

    /** Update rental duration for existing cart item */
    public function updateRentalDuration(Request $request)
    {
        $request->validate([
            'rowId' => 'required|string',
            'rental_duration' => 'required|integer|min:1|max:36'
        ]);

        $cartItem = Cart::get($request->rowId);
        $productId = $cartItem->options->product_id ?? explode('_', $cartItem->id)[0];
        $product = Product::findOrFail($productId);

        if (!$cartItem->options->is_rental) {
            return response()->json(['status' => 'error', 'message' => 'This item is not a rental']);
        }

        $newDuration = $request->rental_duration;
        $baseMonthlyPrice = $product->rent_price_1_month;
        $pricingDetails = $this->calculateRentalPrice($baseMonthlyPrice, $newDuration);

        // Update cart item options
        $options = $cartItem->options->toArray();
        $options['rental_duration'] = $newDuration;
        $options['rental_duration_text'] = $newDuration == 1 ? '1 Month' : $newDuration . ' Months';
        $options['pricing_details'] = $pricingDetails;

        // Update cart with new price and options
        Cart::update($request->rowId, [
            'price' => $pricingDetails['total_price'] + $cartItem->options->variants_total,
            'options' => $options
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Rental duration updated successfully!',
            'pricing_details' => $pricingDetails,
            'product_total' => $this->getProductTotal($request->rowId)
        ]);
    }

    /** Get product total */
    public function getProductTotal($rowId)
    {
        $product = Cart::get($rowId);
        $total = ($product->price + $product->options->variants_total) * $product->qty;
        return $total;
    }

    /** Get cart total amount */
    public function cartTotal()
    {
        $total = 0;
        foreach (Cart::content() as $product) {
            $total += $this->getProductTotal($product->rowId);
        }

        return $total;
    }

    /** Get cart subtotal (without GST) */
    public function cartSubtotal()
    {
        return $this->cartTotal();
    }

    /** Get GST amount (18% of subtotal) */
    public function getGST()
    {
        $subtotal = $this->cartSubtotal();
        return $subtotal * 0.18;
    }

    /** Get cart total with GST */
    public function cartTotalWithGST()
    {
        $subtotal = $this->cartSubtotal();
        $gst = $this->getGST();
        return $subtotal + $gst;
    }

    /** Get totals with GST breakdown for AJAX requests */
    public function getTotalsWithGST()
    {
        $subtotal = $this->cartSubtotal();
        $gst = $this->getGST();
        $total = $this->cartTotalWithGST();

        return response()->json([
            'status' => 'success',
            'subtotal' => $subtotal,
            'gst_amount' => $gst,
            'gst_percentage' => 18,
            'total' => $total,
            'formatted' => [
                'subtotal' => '₹' . number_format($subtotal, 2),
                'gst_amount' => '₹' . number_format($gst, 2),
                'total' => '₹' . number_format($total, 2)
            ]
        ]);
    }

    /** Get cart summary with rental details */
    public function getCartSummary()
    {
        $cartItems = Cart::content();
        $subtotal = $this->cartSubtotal();
        $gst = $this->getGST();
        $totalWithGST = $this->cartTotalWithGST();
        
        $summary = [
            'total_items' => $cartItems->count(),
            'subtotal' => $subtotal,
            'gst_amount' => $gst,
            'gst_percentage' => 18,
            'total_with_gst' => $totalWithGST,
            'rental_items' => 0,
            'purchase_items' => 0,
            'total_rental_months' => 0,
            'items' => []
        ];

        foreach ($cartItems as $item) {
            $itemData = [
                'rowId' => $item->rowId,
                'name' => $item->name,
                'qty' => $item->qty,
                'price' => $item->price,
                'total' => $this->getProductTotal($item->rowId),
                'is_rental' => $item->options->is_rental,
            ];

            if ($item->options->is_rental) {
                $summary['rental_items']++;
                $summary['total_rental_months'] += $item->options->rental_duration * $item->qty;
                $itemData['rental_duration'] = $item->options->rental_duration;
                $itemData['rental_duration_text'] = $item->options->rental_duration_text;
                $itemData['monthly_price'] = $item->options->pricing_details['monthly_price'] ?? 0;
                $itemData['discount_percent'] = $item->options->pricing_details['discount_percent'] ?? 0;
            } else {
                $summary['purchase_items']++;
            }

            $summary['items'][] = $itemData;
        }

        return response()->json(['status' => 'success', 'summary' => $summary]);
    }

    /** Clear all cart products */
    public function clearCart()
    {
        Cart::destroy();
        return response(['status' => 'success', 'message' => 'Cart cleared successfully']);
    }

    /** Remove product from cart */
    public function removeProduct($rowId)
    {
        Cart::remove($rowId);
        toastr('Product removed successfully!', 'success', 'Success');
        return redirect()->back();
    }

    /** Get cart count */
    public function getCartCount()
    {
        return Cart::content()->count();
    }

    /** Get all cart products */
    public function getCartProducts()
    {
        return Cart::content();
    }

    /** Remove product from sidebar cart */
    public function removeSidebarProduct(Request $request)
    {
        Cart::remove($request->rowId);
        return response(['status' => 'success', 'message' => 'Product removed successfully!']);
    }

    /** Apply coupon */
    public function applyCoupon(Request $request)
    {
        if ($request->coupon_code === null) {
            return response(['status' => 'error', 'message' => 'Coupon field is required']);
        }

        $coupon = Coupon::where(['code' => $request->coupon_code, 'status' => 1])->first();

        if ($coupon === null) {
            return response(['status' => 'error', 'message' => 'Coupon does not exist!']);
        } elseif ($coupon->start_date > date('Y-m-d')) {
            return response(['status' => 'error', 'message' => 'Coupon not available yet!']);
        } elseif ($coupon->end_date < date('Y-m-d')) {
            return response(['status' => 'error', 'message' => 'Coupon is expired']);
        } elseif ($coupon->total_used >= $coupon->quantity) {
            return response(['status' => 'error', 'message' => 'Coupon usage limit reached']);
        }

        if ($coupon->discount_type === 'amount') {
            Session::put('coupon', [
                'coupon_name' => $coupon->name,
                'coupon_code' => $coupon->code,
                'discount_type' => 'amount',
                'discount' => $coupon->discount
            ]);
        } elseif ($coupon->discount_type === 'percent') {
            Session::put('coupon', [
                'coupon_name' => $coupon->name,
                'coupon_code' => $coupon->code,
                'discount_type' => 'percent',
                'discount' => $coupon->discount
            ]);
        }

        return response(['status' => 'success', 'message' => 'Coupon applied successfully!']);
    }

    /** Calculate coupon discount */
    public function couponCalculation()
    {
        if (Session::has('coupon')) {
            $coupon = Session::get('coupon');
            $subTotal = $this->cartSubtotal();
            $discountAmount = 0;
            
            if ($coupon['discount_type'] === 'amount') {
                $discountAmount = $coupon['discount'];
                $discountedSubtotal = max(0, $subTotal - $discountAmount);
            } elseif ($coupon['discount_type'] === 'percent') {
                $discountAmount = ($subTotal * $coupon['discount'] / 100);
                $discountedSubtotal = $subTotal - $discountAmount;
            }
            
            // Apply GST on discounted subtotal
            $gst = $discountedSubtotal * 0.18;
            $totalWithGST = $discountedSubtotal + $gst;
            
            return response([
                'status' => 'success', 
                'cart_subtotal' => $discountedSubtotal,
                'gst_amount' => $gst,
                'cart_total' => $totalWithGST, 
                'discount' => $discountAmount
            ]);
        } else {
            $subtotal = $this->cartSubtotal();
            $gst = $this->getGST();
            $total = $this->cartTotalWithGST();
            
            return response([
                'status' => 'success', 
                'cart_subtotal' => $subtotal,
                'gst_amount' => $gst,
                'cart_total' => $total, 
                'discount' => 0
            ]);
        }
    }

    /** Get rental pricing for a product and duration */
    public function getRentalPricing(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'duration' => 'required|integer|min:1|max:36'
        ]);

        $product = Product::findOrFail($request->product_id);
        
        if ($product->rent_price_1_month === null) {
            return response()->json(['status' => 'error', 'message' => 'This product is not available for rent']);
        }

        $pricingDetails = $this->calculateRentalPrice($product->rent_price_1_month, $request->duration);
        
        return response()->json([
            'status' => 'success',
            'pricing' => $pricingDetails,
            'duration_text' => $request->duration == 1 ? '1 Month' : $request->duration . ' Months'
        ]);
    }
}
