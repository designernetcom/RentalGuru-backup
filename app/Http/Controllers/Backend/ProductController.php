<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Adverisement;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductVariantItem;
use Illuminate\Http\Request;
use Cart;
use Illuminate\Support\Facades\Session;
use App\DataTables\ProductDataTable;

use App\Models\Brand;
use App\Models\Category;
use App\Models\ChildCategory;
use App\Models\Order;
use App\Models\OrderProduct;

use App\Models\ProductImageGallery;
use App\Models\ProductVariant;
use App\Models\SubCategory;
use App\Traits\ImageUploadTrait;

use Illuminate\Support\Facades\Auth;
use Str;

class ProductController extends Controller
{
    use ImageUploadTrait;
    /**
     * Display a listing of the resource.
     */

   public function index(ProductDataTable $dataTable)
   {
       return $dataTable->render('admin.product.index');
   }

   /**
    * Show the form for creating a new resource.
    */
   public function create()
   {
       $categories = Category::all();
       $brands = Brand::all();
       return view('admin.product.create', compact('categories', 'brands'));
   }

   /**
    * Store a newly created resource in storage.
    */
    public function store(Request $request)
    {
        $rules = [
            'image' => ['required', 'image', 'max:3000'],
            'name' => ['required', 'max:200'],
            'category' => ['required'],
            'brand' => ['required'],
            'price' => ['required'],
            'qty' => ['required'],
            'short_description' => ['required', 'max:600'],
            'long_description' => ['required'],
            'seo_title' => ['nullable', 'max:200'],
            'seo_description' => ['nullable', 'max:250'],
            'status' => ['required'],
            'product_type' => ['required'],
            'is_rentable' => ['nullable', 'boolean'],
            'rent_qty' => ['nullable', 'integer', 'min:0'],
        ];

        // Add conditional validation for rental prices
        if ($request->product_type === 'rent' || $request->is_rentable) {
            $rules['rent_price_1_month'] = ['required', 'numeric', 'min:0', 'max:999999.99'];
            $rules['rent_price_6_months'] = ['required', 'numeric', 'min:0', 'max:999999.99'];
            $rules['rent_price_12_months'] = ['required', 'numeric', 'min:0', 'max:999999.99'];
            $rules['rent_qty'] = ['required', 'integer', 'min:0'];
        } else {
            $rules['rent_price_1_month'] = ['nullable', 'numeric', 'min:0', 'max:999999.99'];
            $rules['rent_price_6_months'] = ['nullable', 'numeric', 'min:0', 'max:999999.99'];
            $rules['rent_price_12_months'] = ['nullable', 'numeric', 'min:0', 'max:999999.99'];
        }

        $request->validate($rules);

        /** Handle the image upload */
        $imagePath = $this->uploadImage($request, 'image', 'uploads');

        $product = new Product();
        $product->thumb_image = $imagePath;
        $product->name = $request->name;
        $product->slug = Str::slug($request->name);
        $product->vendor_id = Auth::user()->vendor->id;
        $product->category_id = $request->category;
        $product->sub_category_id = $request->sub_category;
        $product->child_category_id = $request->child_category;
        $product->brand_id = $request->brand;
        $product->qty = $request->qty;
        $product->short_description = $request->short_description;
        $product->long_description = $request->long_description;
        $product->video_link = $request->video_link;
        $product->sku = $request->sku;
        $product->price = $request->price;
        $product->offer_price = $request->offer_price;
        $product->offer_start_date = $request->offer_start_date;
        $product->offer_end_date = $request->offer_end_date;
        $product->product_type = $request->product_type;
        $product->status = $request->status;
        $product->is_approved = 1;
        $product->is_featured = $request->is_featured ?? ($request->product_type === 'featured_product' ? 1 : 0);
        $product->seo_title = $request->seo_title;
        $product->seo_description = $request->seo_description;
        $product->is_rentable = $request->is_rentable ?? 0;
        $product->rent_price_1_month = $request->rent_price_1_month;
        $product->rent_price_6_months = $request->rent_price_6_months;
        $product->rent_price_12_months = $request->rent_price_12_months;
        $product->rent_qty = $request->rent_qty;
        $product->save();

        toastr('Created Successfully!', 'success');

        return redirect()->route('admin.products.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rules = [
            'image' => ['nullable', 'image', 'max:3000'],
            'name' => ['required', 'max:200'],
            'category' => ['required'],
            'brand' => ['required'],
            'price' => ['required'],
            'qty' => ['required'],
            'short_description' => ['required', 'max:600'],
            'long_description' => ['required'],
            'seo_title' => ['nullable', 'max:200'],
            'seo_description' => ['nullable', 'max:250'],
            'status' => ['required'],
            'product_type' => ['required'],
            'is_rentable' => ['nullable', 'boolean'],
            'rent_qty' => ['nullable', 'integer', 'min:0'],
        ];

        if ($request->product_type === 'rent' || $request->is_rentable) {
            $rules['rent_price_1_month'] = ['required', 'numeric', 'min:0', 'max:999999.99'];
            $rules['rent_price_6_months'] = ['required', 'numeric', 'min:0', 'max:999999.99'];
            $rules['rent_price_12_months'] = ['required', 'numeric', 'min:0', 'max:999999.99'];
            $rules['rent_qty'] = ['required', 'integer', 'min:0'];
        } else {
            $rules['rent_price_1_month'] = ['nullable', 'numeric', 'min:0', 'max:999999.99'];
            $rules['rent_price_6_months'] = ['nullable', 'numeric', 'min:0', 'max:999999.99'];
            $rules['rent_price_12_months'] = ['nullable', 'numeric', 'min:0', 'max:999999.99'];
        }

        $request->validate($rules);

        $product = Product::findOrFail($id);

        /** Handle the image upload if provided */
        if ($request->hasFile('image')) {
            $imagePath = $this->uploadImage($request, 'image', 'uploads');
            $product->thumb_image = $imagePath;
        }

        $product->name = $request->name;
        $product->slug = Str::slug($request->name);
        $product->vendor_id = Auth::user()->vendor->id;
        $product->category_id = $request->category;
        $product->sub_category_id = $request->sub_category;
        $product->child_category_id = $request->child_category;
        $product->brand_id = $request->brand;
        $product->qty = $request->qty;
        $product->short_description = $request->short_description;
        $product->long_description = $request->long_description;
        $product->video_link = $request->video_link;
        $product->sku = $request->sku;
        $product->price = $request->price;
        $product->offer_price = $request->offer_price;
        $product->offer_start_date = $request->offer_start_date;
        $product->offer_end_date = $request->offer_end_date;
        $product->product_type = $request->product_type;
        $product->status = $request->status;
        $product->is_approved = 1;
        $product->is_featured = $request->product_type === 'featured_product' ? 1 : 0;
        $product->seo_title = $request->seo_title;
        $product->seo_description = $request->seo_description;
        $product->is_rentable = $request->is_rentable ?? 0;
        $product->rent_price_1_month = $request->rent_price_1_month;
        $product->rent_price_6_months = $request->rent_price_6_months;
        $product->rent_price_12_months = $request->rent_price_12_months;
        $product->rent_qty = $request->rent_qty;
        $product->save();

        toastr('Updated Successfully!', 'success');

        return redirect()->route('admin.products.index');
    }

   /**
    * Display the specified resource.
    */
   public function show(string $id)
   {
       //
   }

   /**
    * Show the form for editing the specified resource.
    */
   public function edit(string $id)
   {
       $product = Product::findOrFail($id);
       $subCategories = SubCategory::where('category_id', $product->category_id)->get();
       $childCategories = ChildCategory::where('sub_category_id', $product->sub_category_id)->get();
       $categories = Category::all();
       $brands = Brand::all();
       return view('admin.product.edit', compact('product', 'categories', 'brands', 'subCategories', 'childCategories'));
   }

   /**
    * Update the specified resource in storage.
    */


   /**
    * Remove the specified resource from storage.
    */
   public function destroy(string $id)
   {
       $product = Product::findOrFail($id);
       if(OrderProduct::where('product_id',$product->id)->count() > 0){
           return response(['status' => 'error', 'message' => 'This product have orders can\'t delete it.']);
       }

       /** Delte the main product image */
       $this->deleteImage($product->thumb_image);

       /** Delete product gallery images */
       $galleryImages = ProductImageGallery::where('product_id', $product->id)->get();
       foreach($galleryImages as $image){
           $this->deleteImage($image->image);
           $image->delete();
       }

       /** Delete product variants if exist */
       $variants = ProductVariant::where('product_id', $product->id)->get();

       foreach($variants as $variant){
           $variant->productVariantItems()->delete();
           $variant->delete();
       }

       $product->delete();

       return response(['status' => 'success', 'message' => 'Deleted Successfully!']);
   }

   public function changeStatus(Request $request)
   {
       $product = Product::findOrFail($request->id);
       $product->status = $request->status == 'true' ? 1 : 0;
       $product->save();

       return response(['message' => 'Status has been updated!']);
   }

   /**
    * Get all product sub categores
    */

   public function getSubCategories(Request $request)
   {
       $subCategories = SubCategory::where('category_id', $request->id)->get();

       return $subCategories;
   }

   public function getChildCategories(Request $request)
   {
       $childCategories = ChildCategory::where('sub_category_id', $request->id)->get();

       return $childCategories;
   }

    /**
     * Show the form for creating a new resource.
     */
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

        return view('frontend.pages.cart-detail', compact('cartItems', 'cartpage_banner_section'));
    }

    /** Add item to cart */
    public function addToCart(Request $request)
    {
        $product = Product::findOrFail($request->product_id);

        // Check product quantity
        $stockField = $request->has('rental_period') ? 'rent_qty' : 'qty';
        if ($product->$stockField === null || $product->$stockField === 0) {
            return response(['status' => 'error', 'message' => 'Product stock out']);
        } elseif ($product->$stockField < $request->qty) {
            return response(['status' => 'error', 'message' => 'Quantity not available in our stock']);
        }

        $variants = [];
        $variantTotalAmount = 0;

        if ($request->has('variants_items')) {
            foreach ($request->variants_items as $item_id) {
                $variantItem = ProductVariantItem::find($item_id);
                $variants[$variantItem->productVariant->name]['name'] = $variantItem->name;
                $variants[$variantItem->productVariant->name]['price'] = $variantItem->price;
                $variantTotalAmount += $variantItem->price;
            }
        }

        /** Determine price (purchase or rental) */
        $productPrice = 0;
        $isRental = false;
        $rentalPeriod = null;

        if ($request->has('rental_period') && in_array($request->rental_period, ['1_month', '6_months', '12_months'])) {
            $isRental = true;
            $rentalPeriod = $request->rental_period;
            $priceField = 'rent_price_' . $rentalPeriod;
            if ($product->$priceField !== null) {
                $productPrice = $product->$priceField;
            } else {
                return response(['status' => 'error', 'message' => 'Rental price not available for this period']);
            }
        } else {
            // Default to purchase price
            if (checkDiscount($product)) {
                $productPrice = $product->offer_price;
            } else {
                $productPrice = $product->price;
            }
        }

        $cartData = [];
        $cartData['id'] = $product->id;
        $cartData['name'] = $product->name;
        $cartData['qty'] = $request->qty;
        $cartData['price'] = $productPrice;
        $cartData['weight'] = 10;
        $cartData['options']['variants'] = $variants;
        $cartData['options']['variants_total'] = $variantTotalAmount;
        $cartData['options']['image'] = $product->thumb_image;
        $cartData['options']['slug'] = $product->slug;
        $cartData['options']['is_rental'] = $isRental;
        $cartData['options']['rental_period'] = $rentalPeriod;

        Cart::add($cartData);

        return response(['status' => 'success', 'message' => $isRental ? 'Added to cart as rental successfully!' : 'Added to cart successfully!']);
    }

    /** Update product quantity */
    public function updateProductQty(Request $request)
    {
        $productId = Cart::get($request->rowId)->id;
        $product = Product::findOrFail($productId);

        // Check product quantity
        $stockField = Cart::get($request->rowId)->options->is_rental ? 'rent_qty' : 'qty';
        if ($product->$stockField === null || $product->$stockField === 0) {
            return response(['status' => 'error', 'message' => 'Product stock out']);
        } elseif ($product->$stockField < $request->qty) {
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

    public function showProduct(Request $request)
    {
        $products = Product::with(['category', 'productImageGalleries', 'variants', 'brand']);

        if ($request->has('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $products = $products->where('category_id', $category->id);
            }
        }

        if ($request->has('sub_category')) {
            $sub_category = SubCategory::where('slug', $request->sub_category)->first();
            if ($sub_category) {
                $products = $products->where('sub_category_id', $sub_category->id);
            }
        }

        if ($request->has('child_category')) {
            $child_category = ChildCategory::where('slug', $request->child_category)->first();
            if ($child_category) {
                $products = $products->where('child_category_id', $child_category->id);
            }
        }

        if ($request->has('brand')) {
            $brand = Brand::where('slug', $request->brand)->first();
            if ($brand) {
                $products = $products->where('brand_id', $brand->id);
            }
        }

        if ($request->has('range') && $request->range != '') {
            $price = explode(';', $request->range);
            $from = $price[0];
            $to = $price[1];

            $products = $products->where('price', '>=', $from)->where('price', '<=', $to);
        }

        $products = $products->where('status', 1)->latest()->paginate(12);
        $categories = Category::where('status', 1)->get();
        $brands = Brand::where('status', 1)->get();
        $productpage_banner_section = Adverisement::where('key', 'productpage_banner_section')->first();
        $productpage_banner_section = json_decode($productpage_banner_section?->value);

        return view('frontend.pages.product', compact('products', 'categories', 'brands', 'productpage_banner_section'));
    }

    public function changeListView(Request $request)
    {
        session()->put('product_list_style', $request->style);
    }

    public function getStock(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $qty = $request->rental_period ? $product->rent_qty : $product->qty;
        return response()->json(['qty' => $qty]);
    }

    public function rentProducts(Request $request)
    {
        $products = Product::with(['category', 'productImageGalleries', 'variants', 'brand'])
            ->where('status', 1)
            ->where(function ($query) {
                $query->whereNotNull('rent_price_1_month')
                      ->orWhereNotNull('rent_price_6_months')
                      ->orWhereNotNull('rent_price_12_months');
            });

        if ($request->has('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $products = $products->where('category_id', $category->id);
            }
        }

        if ($request->has('sub_category')) {
            $sub_category = SubCategory::where('slug', $request->sub_category)->first();
            if ($sub_category) {
                $products = $products->where('sub_category_id', $sub_category->id);
            }
        }

        if ($request->has('child_category')) {
            $child_category = ChildCategory::where('slug', $request->child_category)->first();
            if ($child_category) {
                $products = $products->where('child_category_id', $child_category->id);
            }
        }

        if ($request->has('brand')) {
            $brand = Brand::where('slug', $request->brand)->first();
            if ($brand) {
                $products = $products->where('brand_id', $brand->id);
            }
        }

        $products = $products->latest()->paginate(12);
        $categories = Category::where('status', 1)->get();
        $brands = Brand::where('status', 1)->get();
        $productpage_banner_section = Adverisement::where('key', 'productpage_banner_section')->first();
        $productpage_banner_section = json_decode($productpage_banner_section?->value);

        return view('frontend.pages.product', compact('products', 'categories', 'brands', 'productpage_banner_section'));
    }
}