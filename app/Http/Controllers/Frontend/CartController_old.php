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

    /** Add item to cart */
    public function addToCart(Request $request)
    {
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
        $rentalPeriod = null;
        $qty = $request->input('qty', 1);
        $rentDuration = $request->input('rent_duration'); // e.g., 'buy', '1_month', '6_months', '12_months'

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

        // Determine price based on rent_duration
        if ($rentDuration && in_array($rentDuration, ['1_month', '6_months', '12_months'])) {
            $isRental = true;
            $rentalPeriod = $rentDuration;
            $priceField = 'rent_price_' . $rentalPeriod;
            if ($product->$priceField !== null) {
                // Calculate rental price based on period
                switch ($rentalPeriod) {
                    case '1_month':
                        $productPrice = $product->rent_price_1_month;
                        break;
                    case '6_months':
                        $productPrice = $product->rent_price_6_months * 6;
                        break;
                    case '12_months':
                        $productPrice = $product->rent_price_12_months * 12;
                        break;
                }
            } else {
                return response()->json(['status' => 'error', 'message' => 'Rental price not available for this period']);
            }
        } else {
            // Default to purchase price
            $rentDuration = 'buy';
            $productPrice = $product->price;
        }

        // Prepare cart data
        $cartData = [
            'id' => $product->id,
            'name' => $product->name,
            'qty' => $qty,
            'price' => $productPrice + $variantTotalAmount, // Include variant cost in total price
            'weight' => 10, // Default weight, adjust as needed
            'options' => [
                'variants' => $variants,
                'variants_total' => $variantTotalAmount,
                'image' => $product->thumb_image,
                'slug' => $product->slug,
                'is_rental' => $isRental,
                'rental_period' => $rentalPeriod,
            ],
        ];

        // Add to cart
        Cart::add($cartData);

        // Return success response
        $message = $isRental ? 'Added to cart as rental successfully!' : 'Added to cart successfully!';
        return response()->json(['status' => 'success', 'message' => $message]);
    }

    /** Update product quantity */
    public function updateProductQty(Request $request)
    {
        $productId = Cart::get($request->rowId)->id;
        $product = Product::findOrFail($productId);

        // Check product quantity
        if ($product->qty === 0) {
            return response(['status' => 'error', 'message' => 'Product stock out']);
        } elseif ($product->qty < $request->qty) {
            return response(['status' => 'error', 'message' => 'Quantity not available in our stock']);
        }

        Cart::update($request->rowId, $request->quantity);
        $productTotal = $this->getProductTotal($request->rowId);

        return response(['status' => 'success', 'message' => 'Product Quantity Updated!', 'product_total' => $productTotal]);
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
            $subTotal = $this->cartTotal();
            if ($coupon['discount_type'] === 'amount') {
                $total = max(0, $subTotal - $coupon['discount']);
                return response(['status' => 'success', 'cart_total' => $total, 'discount' => $coupon['discount']]);
            } elseif ($coupon['discount_type'] === 'percent') {
                $discount = ($subTotal * $coupon['discount'] / 100);
                $total = $subTotal - $discount;
                return response(['status' => 'success', 'cart_total' => $total, 'discount' => $discount]);
            }
        } else {
            $total = $this->cartTotal();
            return response(['status' => 'success', 'cart_total' => $total, 'discount' => 0]);
        }
    }
}