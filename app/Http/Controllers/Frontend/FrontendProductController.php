<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ChildCategory;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\SubCategory;
use App\Models\BannerSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class FrontendProductController extends Controller
{
    public function productsIndex(Request $request)
    {
        if($request->has('category')){
            $category = Category::where('slug', $request->category)->firstOrFail();
            $products = Product::withAvg('reviews', 'rating')->withCount('reviews')
            ->with(['variants', 'category', 'productImageGalleries'])
            ->where([
                'category_id' => $category->id,
                'status' => 1,
                'is_approved' => 1
            ])
            ->when($request->has('range'), function($query) use ($request){
                $price = explode(';', $request->range);
                $from = $price[0];
                $to = $price[1];

                return $query->where('price', '>=', $from)->where('price', '<=', $to);
            })
            ->paginate(12);
        }elseif($request->has('subcategory')){
            $category = SubCategory::where('slug', $request->subcategory)->firstOrFail();
            $products = Product::withAvg('reviews', 'rating')->withCount('reviews')
            ->with(['variants', 'category', 'productImageGalleries'])
            ->where([
                'sub_category_id' => $category->id,
                'status' => 1,
                'is_approved' => 1
            ])
            ->when($request->has('range'), function($query) use ($request){
                $price = explode(';', $request->range);
                $from = $price[0];
                $to = $price[1];

                return $query->where('price', '>=', $from)->where('price', '<=', $to);
            })
            ->paginate(12);
        }elseif($request->has('childcategory')){
            $category = ChildCategory::where('slug', $request->childcategory)->firstOrFail();

            $products = Product::withAvg('reviews', 'rating')->withCount('reviews')
            ->with(['variants', 'category', 'productImageGalleries'])
            ->where([
                'child_category_id' => $category->id,
                'status' => 1,
                'is_approved' => 1
            ])
            ->when($request->has('range'), function($query) use ($request){
                $price = explode(';', $request->range);
                $from = $price[0];
                $to = $price[1];

                return $query->where('price', '>=', $from)->where('price', '<=', $to);
            })
            ->paginate(12);
        }elseif($request->has('brand')){
           $brand = Brand::where('slug', $request->brand)->firstOrFail();

            $products = Product::withAvg('reviews', 'rating')->withCount('reviews')
            ->with(['variants', 'category', 'productImageGalleries'])
            ->where([
                'brand_id' => $brand->id,
                'status' => 1,
                'is_approved' => 1
            ])
            ->when($request->has('range'), function($query) use ($request){
                $price = explode(';', $request->range);
                $from = $price[0];
                $to = $price[1];

                return $query->where('price', '>=', $from)->where('price', '<=', $to);
            })
            ->paginate(12);
        }elseif($request->has('search')){
            $products = Product::withAvg('reviews', 'rating')->withCount('reviews')
            ->with(['variants', 'category', 'productImageGalleries'])
            ->where(['status' => 1, 'is_approved' => 1])
            ->where(function ($query) use ($request){
                $query->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('long_description', 'like', '%'.$request->search.'%')
                    ->orWhereHas('category', function($query) use ($request){
                        $query->where('name', 'like', '%'.$request->search.'%')
                            ->orWhere('long_description', 'like', '%'.$request->search.'%');
                    });
            })
            ->paginate(12);

        }else {
            $products = Product::withAvg('reviews', 'rating')->withCount('reviews')
            ->with(['variants', 'category', 'productImageGalleries'])
            ->where(['status' => 1, 'is_approved' => 1])->orderBy('id', 'DESC')->paginate(12);
        }

        $categories = Category::where(['status' => 1])->get();
        $brands = Brand::where(['status' => 1])->get();
        // banner ad
        // $productpage_banner_section = Adverisement::where('key', 'productpage_banner_section')->first();
        // $productpage_banner_section = json_decode($productpage_banner_section?->value);

        return view('frontend.pages.product', compact('products', 'categories', 'brands', ));
    }
    /** Show product detail page */
    public function showProduct(string $slug)
    {
        $product = Product::with(['vendor', 'category', 'productImageGalleries', 'variants', 'brand'])->where('slug', $slug)->where('status', 1)->first();
        $reviews = ProductReview::where('product_id', $product->id)->where('status', 1)->paginate(10);
        return view('frontend.pages.product-detail', compact('product', 'reviews'));
    }

    public function chageListView(Request $request)
    {
       Session::put('product_list_style', $request->style);
    }

public function buyProducts(Request $request)
    {
        $query = Product::where('is_rentable', 0) // Explicitly exclude rentable products
            ->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews'])
            ->where('status', 1)
            ->where('is_approved', 1);

        // Apply filters
        if ($request->has('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->has('brand')) {
            $query->whereHas('brand', function ($q) use ($request) {
                $q->where('slug', $request->brand);
            });
        }

        if ($request->has('range')) {
            $priceRange = explode(';', $request->range);
            $query->where(function ($q) use ($priceRange) {
                $q->whereBetween('price', [$priceRange[0], $priceRange[1]])
                  ->orWhere(function ($q) use ($priceRange) {
                      $q->whereNotNull('offer_price')
                        ->whereBetween('offer_price', [$priceRange[0], $priceRange[1]]);
                  });
            });
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('status', 1)->get();
        $brands = Brand::where('status', 1)->get();
        $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];
        
        // Get type-based products for sections like new arrival, featured, etc. (Buy products only)
        $typeBaseProducts = $this->getTypeBaseProductForBuy();

        return view('frontend.products.buy-products', compact('products', 'categories', 'brands', 'settings', 'typeBaseProducts'));
    }

    public function rentProducts(Request $request)
    {
        $query = Product::forRent()->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews']);

        // Apply filters
        if ($request->has('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->has('brand')) {
            $query->whereHas('brand', function ($q) use ($request) {
                $q->where('slug', $request->brand);
            });
        }

        if ($request->has('range')) {
            $priceRange = explode(';', $request->range);
            $query->whereBetween('rent_price_1_month', [$priceRange[0], $priceRange[1]])
                  ->orWhereBetween('rent_price_6_months', [$priceRange[0], $priceRange[1]])
                  ->orWhereBetween('rent_price_12_months', [$priceRange[0], $priceRange[1]]);
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('status', 1)->get();
        $brands = Brand::where('status', 1)->get();
        $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];
        
        // Get type-based products for sections like new arrival, featured, etc.
        $typeBaseProducts = $this->getTypeBaseProduct();
        
        // $productpage_banner_section = BannerSection::first();

        return view('frontend.products.rent-products', compact('products', 'categories', 'brands', 'settings', 'typeBaseProducts'));
    }

    public function getTypeBaseProduct()
    {
        $typeBaseProducts = [];
        $types = ['new_arrival', 'featured_product', 'top_product', 'best_product', 'rent', 'buy'];
    
        foreach ($types as $type) {
            $typeBaseProducts[$type] = Product::withAvg('reviews', 'rating')
                ->withCount('reviews')
                ->with(['variants', 'category', 'productImageGalleries'])
                ->where(['product_type' => $type, 'is_approved' => 1, 'status' => 1])
                ->orderBy('id', 'DESC')
                ->take(8)
                ->get();
        }
    
        return $typeBaseProducts;
    }

    public function getTypeBaseProductForBuy()
    {
        $typeBaseProducts = [];
        $types = ['new_arrival', 'featured_product', 'top_product', 'best_product'];
    
        foreach ($types as $type) {
            $typeBaseProducts[$type] = Product::withAvg('reviews', 'rating')
                ->withCount('reviews')
                ->with(['variants', 'category', 'productImageGalleries'])
                ->where(['product_type' => $type, 'is_approved' => 1, 'status' => 1])
                ->where('is_rentable', 0) // Only buy products (non-rentable)
                ->orderBy('id', 'DESC')
                ->take(8)
                ->get();
        }
    
        return $typeBaseProducts;
    }

    public function changeProductListView(Request $request)
    {
        $request->session()->put('product_list_style', $request->style);
        return response()->json(['status' => 'success']);
    }
    public function productDetail(string $slug)
{
    $product = Product::with(['vendor', 'category', 'productImageGalleries', 'variants', 'brand'])
        ->where('slug', $slug)
        ->where('status', 1)
        ->firstOrFail();
    $reviews = ProductReview::where('product_id', $product->id)
        ->where('status', 1)
        ->paginate(10);
    return view('frontend.pages.product-detail', compact('product', 'reviews'));
}


public function buy(Request $request)
{
    $query = Product::where('is_rentable', 0); // Only buyable products

    // Apply category filter if present
    if ($request->has('category')) {
        $query->whereHas('category', function ($q) use ($request) {
            $q->where('slug', $request->category);
        });
    }

    // Apply brand filter if present
    if ($request->has('brand')) {
        $query->whereHas('brand', function ($q) use ($request) {
            $q->where('slug', $request->brand);
        });
    }

    // Apply price range filter if present
    if ($request->has('range')) {
        $priceRange = explode(';', $request->range);
        $query->whereBetween('price', [$priceRange[0], $priceRange[1]]);
    }

    // Fetch products with pagination
    $products = $query->with(['category', 'brand', 'variants', 'productImageGalleries', 'reviews'])
                     ->paginate(12); // Adjust pagination as needed

    // Fetch categories and brands for sidebar filters
    $categories = \App\Models\Category::all();
    $brands = \App\Models\Brand::all();

    // Fetch banner section if needed
    // $productpage_banner_section = \App\Models\BannerSection::first(); // Adjust as per your model

    return view('frontend.products.buy', compact('products', 'categories', 'brands', 'productpage_banner_section'));
}



// Add these methods to your FrontendProductController class

/**
 * Show furniture on rent products
 */
public function furnitureOnRent(Request $request)
{
    // Get furniture category - assuming you have a 'furniture' category
    $furnitureCategory = Category::where('slug', 'furniture')->first();
    
    $query = Product::forRent()
        ->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews'])
        ->where('category_id', $furnitureCategory->id ?? null);

    // Apply subcategory filter if present
    if ($request->has('subcategory')) {
        $query->whereHas('subCategory', function ($q) use ($request) {
            $q->where('slug', $request->subcategory);
        });
    }

    // Apply brand filter if present
    if ($request->has('brand')) {
        $query->whereHas('brand', function ($q) use ($request) {
            $q->where('slug', $request->brand);
        });
    }

    // Apply price range filter if present
    if ($request->has('range')) {
        $priceRange = explode(';', $request->range);
        $query->where(function($q) use ($priceRange) {
            $q->whereBetween('rent_price_1_month', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_6_months', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_12_months', [$priceRange[0], $priceRange[1]]);
        });
    }

    // Apply room type filter if present
    if ($request->has('room_type')) {
        $query->where('room_type', $request->room_type);
    }

    $products = $query->paginate(12)->withQueryString();
    
    // Get furniture subcategories for filtering
    $subcategories = SubCategory::where('category_id', $furnitureCategory->id ?? 0)
        ->where('status', 1)
        ->get();
    
    $brands = Brand::where('status', 1)->get();
    $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];

    return view('frontend.products.furniture-on-rent', compact(
        'products', 
        'subcategories', 
        'brands', 
        'settings',
        'furnitureCategory'
    ));
}

/**
 * Show furniture by specific room category
 */
public function furnitureByCategory($category, Request $request)
{
    $subcategory = SubCategory::where('slug', $category)->firstOrFail();
    
    $query = Product::forRent()
        ->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews'])
        ->where('sub_category_id', $subcategory->id);

    // Apply brand filter if present
    if ($request->has('brand')) {
        $query->whereHas('brand', function ($q) use ($request) {
            $q->where('slug', $request->brand);
        });
    }

    // Apply price range filter if present
    if ($request->has('range')) {
        $priceRange = explode(';', $request->range);
        $query->where(function($q) use ($priceRange) {
            $q->whereBetween('rent_price_1_month', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_6_months', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_12_months', [$priceRange[0], $priceRange[1]]);
        });
    }

    $products = $query->paginate(12)->withQueryString();
    $brands = Brand::where('status', 1)->get();
    $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];

    return view('frontend.products.furniture-category', compact(
        'products', 
        'subcategory', 
        'brands', 
        'settings'
    ));
}

/**
 * Show appliances on rent products
 */
public function appliances(Request $request)
{
    // Get appliances category
    $appliancesCategory = Category::where('slug', 'appliances')->first();
    
    $query = Product::forRent()
        ->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews'])
        ->where('category_id', $appliancesCategory->id ?? null);

    // Apply subcategory filter if present
    if ($request->has('subcategory')) {
        $query->whereHas('subCategory', function ($q) use ($request) {
            $q->where('slug', $request->subcategory);
        });
    }

    // Apply brand filter if present
    if ($request->has('brand')) {
        $query->whereHas('brand', function ($q) use ($request) {
            $q->where('slug', $request->brand);
        });
    }

    // Apply price range filter if present
    if ($request->has('range')) {
        $priceRange = explode(';', $request->range);
        $query->where(function($q) use ($priceRange) {
            $q->whereBetween('rent_price_1_month', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_6_months', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_12_months', [$priceRange[0], $priceRange[1]]);
        });
    }

    // Apply appliance type filter if present
    if ($request->has('appliance_type')) {
        $query->where('appliance_type', $request->appliance_type);
    }

    $products = $query->paginate(12)->withQueryString();
    
    // Get appliance subcategories for filtering
    $subcategories = SubCategory::where('category_id', $appliancesCategory->id ?? 0)
        ->where('status', 1)
        ->get();
    
    $brands = Brand::where('status', 1)->get();
    $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];

    return view('frontend.products.appliances', compact(
        'products', 
        'subcategories', 
        'brands', 
        'settings',
        'appliancesCategory'
    ));
}
public function appliancesOnRent(Request $request)
{
    // Get appliances category
    $appliancesCategory = Category::where('slug', 'appliances')->first();
    
    $query = Product::forRent()
        ->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews'])
        ->where('category_id', $appliancesCategory->id ?? null);

    // Apply subcategory filter if present
    if ($request->has('subcategory')) {
        $query->whereHas('subCategory', function ($q) use ($request) {
            $q->where('slug', $request->subcategory);
        });
    }

    // Apply brand filter if present
    if ($request->has('brand')) {
        $query->whereHas('brand', function ($q) use ($request) {
            $q->where('slug', $request->brand);
        });
    }

    // Apply price range filter if present
    if ($request->has('range')) {
        $priceRange = explode(';', $request->range);
        $query->where(function($q) use ($priceRange) {
            $q->whereBetween('rent_price_1_month', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_6_months', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_12_months', [$priceRange[0], $priceRange[1]]);
        });
    }

    // Apply appliance type filter if present
    if ($request->has('appliance_type')) {
        $query->where('appliance_type', $request->appliance_type);
    }

    $products = $query->paginate(12)->withQueryString();
    
    // Get appliance subcategories for filtering
    $subcategories = SubCategory::where('category_id', $appliancesCategory->id ?? 0)
        ->where('status', 1)
        ->get();
    
    $brands = Brand::where('status', 1)->get();
    $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];

    return view('frontend.products.appliances-on-rent', compact(
        'products', 
        'subcategories', 
        'brands', 
        'settings',
        'appliancesCategory'
    ));
}

/**
 * Show appliances by specific category
 */
public function appliancesByCategory($category, Request $request)
{
    $subcategory = SubCategory::where('slug', $category)->firstOrFail();
    
    $query = Product::forRent()
        ->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews'])
        ->where('sub_category_id', $subcategory->id);

    // Apply brand filter if present
    if ($request->has('brand')) {
        $query->whereHas('brand', function ($q) use ($request) {
            $q->where('slug', $request->brand);
        });
    }

    // Apply price range filter if present
    if ($request->has('range')) {
        $priceRange = explode(';', $request->range);
        $query->where(function($q) use ($priceRange) {
            $q->whereBetween('rent_price_1_month', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_6_months', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_12_months', [$priceRange[0], $priceRange[1]]);
        });
    }

    $products = $query->paginate(12)->withQueryString();
    $brands = Brand::where('status', 1)->get();
    $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];

    return view('frontend.products.appliances-category', compact(
        'products', 
        'subcategory', 
        'brands', 
        'settings'
    ));
}

/**
 * Show fitness equipment on rent products
 */
public function fitnessEquipmentOnRent(Request $request)
{
    // Get fitness category
    $fitnessCategory = Category::where('slug', 'fitness')->first();
    
    $query = Product::forRent()
        ->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews'])
        ->where('category_id', $fitnessCategory->id ?? null);

    // Apply subcategory filter if present
    if ($request->has('subcategory')) {
        $query->whereHas('subCategory', function ($q) use ($request) {
            $q->where('slug', $request->subcategory);
        });
    }

    // Apply brand filter if present
    if ($request->has('brand')) {
        $query->whereHas('brand', function ($q) use ($request) {
            $q->where('slug', $request->brand);
        });
    }

    // Apply price range filter if present
    if ($request->has('range')) {
        $priceRange = explode(';', $request->range);
        $query->where(function($q) use ($priceRange) {
            $q->whereBetween('rent_price_1_month', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_6_months', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_12_months', [$priceRange[0], $priceRange[1]]);
        });
    }

    // Apply equipment type filter if present
    if ($request->has('equipment_type')) {
        $query->where('equipment_type', $request->equipment_type);
    }

    $products = $query->paginate(12)->withQueryString();
    
    // Get fitness subcategories for filtering
    $subcategories = SubCategory::where('category_id', $fitnessCategory->id ?? 0)
        ->where('status', 1)
        ->get();
    
    $brands = Brand::where('status', 1)->get();
    $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];

    return view('frontend.products.fitness-equipment-on-rent', compact(
        'products', 
        'subcategories', 
        'brands', 
        'settings',
        'fitnessCategory'
    ));
}

/**
 * Show fitness equipment by specific category
 */
public function fitnessByCategory($category, Request $request)
{
    $subcategory = SubCategory::where('slug', $category)->firstOrFail();
    
    $query = Product::forRent()
        ->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews'])
        ->where('sub_category_id', $subcategory->id);

    // Apply brand filter if present
    if ($request->has('brand')) {
        $query->whereHas('brand', function ($q) use ($request) {
            $q->where('slug', $request->brand);
        });
    }

    // Apply price range filter if present
    if ($request->has('range')) {
        $priceRange = explode(';', $request->range);
        $query->where(function($q) use ($priceRange) {
            $q->whereBetween('rent_price_1_month', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_6_months', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_12_months', [$priceRange[0], $priceRange[1]]);
        });
    }

    $products = $query->paginate(12)->withQueryString();
    $brands = Brand::where('status', 1)->get();
    $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];

    return view('frontend.products.fitness-category', compact(
        'products', 
        'subcategory', 
        'brands', 
        'settings'
    ));
}

/**
 * Show specific room furniture (Bedroom, Living Room, etc.)
 */
public function bedroomFurniture(Request $request)
{
    return $this->getRoomFurniture('bedroom', $request);
}

public function livingRoomFurniture(Request $request)
{
    return $this->getRoomFurniture('living-room', $request);
}

public function kitchenDiningFurniture(Request $request)
{
    return $this->getRoomFurniture('kitchen-dining', $request);
}

public function wfhFurniture(Request $request)
{
    return $this->getRoomFurniture('work-from-home', $request);
}

public function babyFurniture(Request $request)
{
    return $this->getRoomFurniture('baby-furniture', $request);
}

/**
 * Helper method to get furniture by room type
 */
private function getRoomFurniture($roomType, Request $request)
{
    $subcategory = SubCategory::where('slug', $roomType)->firstOrFail();
    
    $query = Product::forRent()
        ->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews'])
        ->where('sub_category_id', $subcategory->id);

    // Apply brand filter if present
    if ($request->has('brand')) {
        $query->whereHas('brand', function ($q) use ($request) {
            $q->where('slug', $request->brand);
        });
    }

    // Apply price range filter if present
    if ($request->has('range')) {
        $priceRange = explode(';', $request->range);
        $query->where(function($q) use ($priceRange) {
            $q->whereBetween('rent_price_1_month', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_6_months', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_12_months', [$priceRange[0], $priceRange[1]]);
        });
    }

    // Apply furniture type filter if present
    if ($request->has('furniture_type')) {
        $query->where('furniture_type', $request->furniture_type);
    }

    $products = $query->paginate(12)->withQueryString();
    $brands = Brand::where('status', 1)->get();
    $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];

    return view('frontend.products.room-furniture', compact(
        'products', 
        'subcategory', 
        'brands', 
        'settings',
        'roomType'
    ));
}

/**
 * Show products by city and category
 */
public function cityFurniture($city, Request $request)
{
    $furnitureCategory = Category::where('slug', 'furniture')->first();
    
    $query = Product::forRent()
        ->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews'])
        ->where('category_id', $furnitureCategory->id ?? null)
        ->where('available_cities', 'LIKE', '%' . $city . '%'); // Assuming you have city availability

    // Apply other filters
    if ($request->has('subcategory')) {
        $query->whereHas('subCategory', function ($q) use ($request) {
            $q->where('slug', $request->subcategory);
        });
    }

    if ($request->has('brand')) {
        $query->whereHas('brand', function ($q) use ($request) {
            $q->where('slug', $request->brand);
        });
    }

    if ($request->has('range')) {
        $priceRange = explode(';', $request->range);
        $query->where(function($q) use ($priceRange) {
            $q->whereBetween('rent_price_1_month', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_6_months', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_12_months', [$priceRange[0], $priceRange[1]]);
        });
    }

    $products = $query->paginate(12)->withQueryString();
    $subcategories = SubCategory::where('category_id', $furnitureCategory->id ?? 0)->where('status', 1)->get();
    $brands = Brand::where('status', 1)->get();
    $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];

    return view('frontend.products.city-furniture', compact(
        'products', 
        'subcategories', 
        'brands', 
        'settings',
        'city',
        'furnitureCategory'
    ));
}

public function cityAppliances($city, Request $request)
{
    $appliancesCategory = Category::where('slug', 'appliances')->first();
    
    $query = Product::forRent()
        ->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews'])
        ->where('category_id', $appliancesCategory->id ?? null)
        ->where('available_cities', 'LIKE', '%' . $city . '%');

    // Apply filters similar to cityFurniture method
    // ... (same filtering logic)

    $products = $query->paginate(12)->withQueryString();
    $subcategories = SubCategory::where('category_id', $appliancesCategory->id ?? 0)->where('status', 1)->get();
    $brands = Brand::where('status', 1)->get();
    $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];

    return view('frontend.products.city-appliances', compact(
        'products', 
        'subcategories', 
        'brands', 
        'settings',
        'city',
        'appliancesCategory'
    ));
}


public function bikesOnRent(Request $request)
{
    // Get bikes category
    $bikesCategory = Category::where('slug', 'bikes')->first();
    
    $query = Product::forRent()
        ->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews'])
        ->where('category_id', $bikesCategory->id ?? null);

    // Apply subcategory filter if present
    if ($request->has('subcategory')) {
        $query->whereHas('subCategory', function ($q) use ($request) {
            $q->where('slug', $request->subcategory);
        });
    }

    // Apply brand filter if present
    if ($request->has('brand')) {
        $query->whereHas('brand', function ($q) use ($request) {
            $q->where('slug', $request->brand);
        });
    }

    // Apply price range filter if present
    if ($request->has('range')) {
        $priceRange = explode(';', $request->range);
        $query->where(function($q) use ($priceRange) {
            $q->whereBetween('rent_price_1_month', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_6_months', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_12_months', [$priceRange[0], $priceRange[1]]);
        });
    }

    // Apply bike type filter if present
    if ($request->has('bike_type')) {
        $query->where('bike_type', $request->bike_type);
    }

    // Apply engine capacity filter if present
    if ($request->has('engine_capacity')) {
        $query->where('engine_capacity', $request->engine_capacity);
    }

    // Apply fuel type filter if present
    if ($request->has('fuel_type')) {
        $query->where('fuel_type', $request->fuel_type);
    }

    $products = $query->paginate(12)->withQueryString();
    
    // Get bike subcategories for filtering
    $subcategories = SubCategory::where('category_id', $bikesCategory->id ?? 0)
        ->where('status', 1)
        ->get();
    
    $brands = Brand::where('status', 1)->get();
    $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];

    return view('frontend.products.bikes-on-rent', compact(
        'products', 
        'subcategories', 
        'brands', 
        'settings',
        'bikesCategory'
    ));
}

/**
 * Show bikes by specific category
 */
public function bikesByCategory($category, Request $request)
{
    $subcategory = SubCategory::where('slug', $category)->firstOrFail();
    
    $query = Product::forRent()
        ->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews'])
        ->where('sub_category_id', $subcategory->id);

    // Apply brand filter if present
    if ($request->has('brand')) {
        $query->whereHas('brand', function ($q) use ($request) {
            $q->where('slug', $request->brand);
        });
    }

    // Apply price range filter if present
    if ($request->has('range')) {
        $priceRange = explode(';', $request->range);
        $query->where(function($q) use ($priceRange) {
            $q->whereBetween('rent_price_1_month', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_6_months', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_12_months', [$priceRange[0], $priceRange[1]]);
        });
    }

    // Apply bike type filter if present
    if ($request->has('bike_type')) {
        $query->where('bike_type', $request->bike_type);
    }

    // Apply engine capacity filter if present
    if ($request->has('engine_capacity')) {
        $query->where('engine_capacity', $request->engine_capacity);
    }

    // Apply fuel type filter if present
    if ($request->has('fuel_type')) {
        $query->where('fuel_type', $request->fuel_type);
    }

    $products = $query->paginate(12)->withQueryString();
    $brands = Brand::where('status', 1)->get();
    $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];

    return view('frontend.products.bikes-category', compact(
        'products', 
        'subcategory', 
        'brands', 
        'settings'
    ));
}

/**
 * Show specific bike types
 */
public function motorcyclesOnRent(Request $request)
{
    return $this->getBikesByType('motorcycles', $request);
}

public function scootersOnRent(Request $request)
{
    return $this->getBikesByType('scooters', $request);
}

public function electricBikesOnRent(Request $request)
{
    return $this->getBikesByType('electric-bikes', $request);
}

public function bicyclesOnRent(Request $request)
{
    return $this->getBikesByType('bicycles', $request);
}

public function sportseBikesOnRent(Request $request)
{
    return $this->getBikesByType('sports-bikes', $request);
}

public function cruiserBikesOnRent(Request $request)
{
    return $this->getBikesByType('cruiser-bikes', $request);
}

/**
 * Helper method to get bikes by type
 */
private function getBikesByType($bikeType, Request $request)
{
    $subcategory = SubCategory::where('slug', $bikeType)->firstOrFail();
    
    $query = Product::forRent()
        ->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews'])
        ->where('sub_category_id', $subcategory->id);

    // Apply brand filter if present
    if ($request->has('brand')) {
        $query->whereHas('brand', function ($q) use ($request) {
            $q->where('slug', $request->brand);
        });
    }

    // Apply price range filter if present
    if ($request->has('range')) {
        $priceRange = explode(';', $request->range);
        $query->where(function($q) use ($priceRange) {
            $q->whereBetween('rent_price_1_month', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_6_months', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_12_months', [$priceRange[0], $priceRange[1]]);
        });
    }

    // Apply engine capacity filter if present
    if ($request->has('engine_capacity')) {
        $query->where('engine_capacity', $request->engine_capacity);
    }

    // Apply fuel type filter if present
    if ($request->has('fuel_type')) {
        $query->where('fuel_type', $request->fuel_type);
    }

    // Apply transmission filter if present
    if ($request->has('transmission')) {
        $query->where('transmission', $request->transmission);
    }

    $products = $query->paginate(12)->withQueryString();
    $brands = Brand::where('status', 1)->get();
    $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];

    return view('frontend.products.bike-type', compact(
        'products', 
        'subcategory', 
        'brands', 
        'settings',
        'bikeType'
    ));
}

/**
 * Show bikes by city
 */
public function cityBikes($city, Request $request)
{
    $bikesCategory = Category::where('slug', 'bikes')->first();
    
    $query = Product::forRent()
        ->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews'])
        ->where('category_id', $bikesCategory->id ?? null)
        ->where('available_cities', 'LIKE', '%' . $city . '%');

    // Apply subcategory filter if present
    if ($request->has('subcategory')) {
        $query->whereHas('subCategory', function ($q) use ($request) {
            $q->where('slug', $request->subcategory);
        });
    }

    // Apply brand filter if present
    if ($request->has('brand')) {
        $query->whereHas('brand', function ($q) use ($request) {
            $q->where('slug', $request->brand);
        });
    }

    // Apply price range filter if present
    if ($request->has('range')) {
        $priceRange = explode(';', $request->range);
        $query->where(function($q) use ($priceRange) {
            $q->whereBetween('rent_price_1_month', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_6_months', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_12_months', [$priceRange[0], $priceRange[1]]);
        });
    }

    // Apply bike type filter if present
    if ($request->has('bike_type')) {
        $query->where('bike_type', $request->bike_type);
    }

    // Apply engine capacity filter if present
    if ($request->has('engine_capacity')) {
        $query->where('engine_capacity', $request->engine_capacity);
    }

    // Apply fuel type filter if present
    if ($request->has('fuel_type')) {
        $query->where('fuel_type', $request->fuel_type);
    }

    $products = $query->paginate(12)->withQueryString();
    $subcategories = SubCategory::where('category_id', $bikesCategory->id ?? 0)->where('status', 1)->get();
    $brands = Brand::where('status', 1)->get();
    $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];

    return view('frontend.products.city-bikes', compact(
        'products', 
        'subcategories', 
        'brands', 
        'settings',
        'city',
        'bikesCategory'
    ));
}

/**
 * Show bikes for specific purposes/occasions
 */
public function dailyCommuteBikes(Request $request)
{
    return $this->getBikesForPurpose('daily-commute', $request);
}

public function weekendRideBikes(Request $request)
{
    return $this->getBikesForPurpose('weekend-ride', $request);
}

public function longTripBikes(Request $request)
{
    return $this->getBikesForPurpose('long-trip', $request);
}

public function adventureBikes(Request $request)
{
    return $this->getBikesForPurpose('adventure', $request);
}

/**
 * Helper method to get bikes by purpose
 */
private function getBikesForPurpose($purpose, Request $request)
{
    $bikesCategory = Category::where('slug', 'bikes')->first();
    
    $query = Product::forRent()
        ->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews'])
        ->where('category_id', $bikesCategory->id ?? null)
        ->where('purpose', $purpose); // Assuming you have a purpose field

    // Apply filters
    if ($request->has('subcategory')) {
        $query->whereHas('subCategory', function ($q) use ($request) {
            $q->where('slug', $request->subcategory);
        });
    }

    if ($request->has('brand')) {
        $query->whereHas('brand', function ($q) use ($request) {
            $q->where('slug', $request->brand);
        });
    }

    if ($request->has('range')) {
        $priceRange = explode(';', $request->range);
        $query->where(function($q) use ($priceRange) {
            $q->whereBetween('rent_price_1_month', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_6_months', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_12_months', [$priceRange[0], $priceRange[1]]);
        });
    }

    if ($request->has('engine_capacity')) {
        $query->where('engine_capacity', $request->engine_capacity);
    }

    if ($request->has('fuel_type')) {
        $query->where('fuel_type', $request->fuel_type);
    }

    $products = $query->paginate(12)->withQueryString();
    $subcategories = SubCategory::where('category_id', $bikesCategory->id ?? 0)->where('status', 1)->get();
    $brands = Brand::where('status', 1)->get();
    $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];

    return view('frontend.products.bikes-by-purpose', compact(
        'products', 
        'subcategories', 
        'brands', 
        'settings',
        'purpose',
        'bikesCategory'
    ));
}
 

public function packages(Request $request)
{
    // Get bikes category
    $packagesCategory = Category::where('slug', 'packages')->first();
    
    $query = Product::forRent()
        ->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews'])
        ->where('category_id', $packagesCategory->id ?? null);

    // Apply subcategory filter if present
    if ($request->has('subcategory')) {
        $query->whereHas('subCategory', function ($q) use ($request) {
            $q->where('slug', $request->subcategory);
        });
    }

    // Apply brand filter if present
    if ($request->has('brand')) {
        $query->whereHas('brand', function ($q) use ($request) {
            $q->where('slug', $request->brand);
        });
    }

    // Apply price range filter if present
    if ($request->has('range')) {
        $priceRange = explode(';', $request->range);
        $query->where(function($q) use ($priceRange) {
            $q->whereBetween('rent_price_1_month', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_6_months', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_12_months', [$priceRange[0], $priceRange[1]]);
        });
    }

    // Apply bike type filter if present
    if ($request->has('bike_type')) {
        $query->where('bike_type', $request->bike_type);
    }

    // Apply engine capacity filter if present
    if ($request->has('engine_capacity')) {
        $query->where('engine_capacity', $request->engine_capacity);
    }

    // Apply fuel type filter if present
    if ($request->has('fuel_type')) {
        $query->where('fuel_type', $request->fuel_type);
    }

    $products = $query->paginate(12)->withQueryString();
    
    // Get bike subcategories for filtering
    $subcategories = SubCategory::where('category_id', $packagesCategory->id ?? 0)
        ->where('status', 1)
        ->get();
    
    $brands = Brand::where('status', 1)->get();
    $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];

    return view('frontend.products.packages', compact(
        'products', 
        'subcategories', 
        'brands', 
        'settings',
        'packagesCategory'
    ));
}
public function packagesRent(Request $request)
{
    // Get bikes category
    $packagesCategory = Category::where('slug', 'packages')->first();
    
    $query = Product::forRent()
        ->with(['category', 'brand', 'productImageGalleries', 'variants.productVariantItems', 'reviews'])
        ->where('category_id', $packagesCategory->id ?? null);

    // Apply subcategory filter if present
    if ($request->has('subcategory')) {
        $query->whereHas('subCategory', function ($q) use ($request) {
            $q->where('slug', $request->subcategory);
        });
    }

    // Apply brand filter if present
    if ($request->has('brand')) {
        $query->whereHas('brand', function ($q) use ($request) {
            $q->where('slug', $request->brand);
        });
    }

    // Apply price range filter if present
    if ($request->has('range')) {
        $priceRange = explode(';', $request->range);
        $query->where(function($q) use ($priceRange) {
            $q->whereBetween('rent_price_1_month', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_6_months', [$priceRange[0], $priceRange[1]])
              ->orWhereBetween('rent_price_12_months', [$priceRange[0], $priceRange[1]]);
        });
    }

    // Apply bike type filter if present
    if ($request->has('bike_type')) {
        $query->where('bike_type', $request->bike_type);
    }

    // Apply engine capacity filter if present
    if ($request->has('engine_capacity')) {
        $query->where('engine_capacity', $request->engine_capacity);
    }

    // Apply fuel type filter if present
    if ($request->has('fuel_type')) {
        $query->where('fuel_type', $request->fuel_type);
    }

    $products = $query->paginate(12)->withQueryString();
    
    // Get bike subcategories for filtering
    $subcategories = SubCategory::where('category_id', $packagesCategory->id ?? 0)
        ->where('status', 1)
        ->get();
    
    $brands = Brand::where('status', 1)->get();
    $settings = (object) ['site_name' => 'YourSite', 'currency_icon' => '$'];

    return view('frontend.products.packages-on-rent', compact(
        'products', 
        'subcategories', 
        'brands', 
        'settings',
        'packagesCategory'
    ));
}


    public function bikes(Request $request)
    {
        return view('frontend.products.bikes');
    }
        public function blogs(Request $request)
    {
        return view('frontend.products.blogs');
    }


    public function aggreement(Request $request)
    {
        return view('frontend.products.agreement');
    }

    //     public function aggreementRent(Request $request)
    // {
    //     return view('frontend.products.agreement');
    // }


     public function carpenter(Request $request)
    {
        return view('frontend.products.carpenter');
    }

    public function cleaning(Request $request)
    {
        return view('frontend.products.cleaning-on-rent');
    }

        public function painter(Request $request)
    {
        return view('frontend.products.painters-on-rent');
    }
            public function furnitureRent()
    {
        return view('frontend.products.furniture-rent');
    }




}
