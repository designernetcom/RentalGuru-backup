<?php

use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\VendorController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\FlashSaleController;
use App\Http\Controllers\Frontend\FrontendProductController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\UserAddressController;
use App\Http\Controllers\Frontend\UserDashboardController;
use App\Http\Controllers\Frontend\UserProfileController;
use App\Http\Controllers\Frontend\CheckOutController;
use App\Http\Controllers\Frontend\NewsletterController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Frontend\ProductTrackController;
use App\Http\Controllers\Frontend\ReviewController;
use App\Http\Controllers\Frontend\UserMessageController;
use App\Http\Controllers\Frontend\UserOrderController;
use App\Http\Controllers\Frontend\UserVendorReqeustController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('flash-sale', [FlashSaleController::class, 'index'])->name('flash-sale');

/** Product route */
Route::get('products', [FrontendProductController::class, 'productsIndex'])->name('products.index');
Route::get('product-detail/{slug}', [FrontendProductController::class, 'showProduct'])->name('product-detail');
Route::get('change-product-list-view', [FrontendProductController::class, 'chageListView'])->name('change-product-list-view');

/** Advanced Search Routes */
Route::get('search-suggestions', [FrontendProductController::class, 'searchSuggestions'])->name('search.suggestions');
Route::get('ajax-search', [FrontendProductController::class, 'ajaxSearch'])->name('search.ajax');


/** Cart routes */
Route::post('add-to-cart', [CartController::class, 'addToCart'])->name('add-to-cart');
Route::get('cart-details', [CartController::class, 'cartDetails'])->name('cart-details');
Route::post('cart/update-quantity', [CartController::class, 'updateProductQty'])->name('cart.update-quantity');
Route::post('cart/update-rental-duration', [CartController::class, 'updateRentalDuration'])->name('cart.update-rental-duration');
Route::post('cart/check-item', [CartController::class, 'checkCartItem'])->name('cart.check-item');
Route::get('clear-cart', [CartController::class, 'clearCart'])->name('clear.cart');
Route::get('cart/remove-product/{rowId}', [CartController::class, 'removeProduct'])->name('cart.remove-product');
Route::get('cart-count', [CartController::class, 'getCartCount'])->name('cart-count');
Route::get('cart-products', [CartController::class, 'getCartProducts'])->name('cart-products');
Route::post('cart/remove-sidebar-product', [CartController::class, 'removeSidebarProduct'])->name('cart.remove-sidebar-product');
Route::get('cart/sidebar-product-total', [CartController::class, 'cartTotal'])->name('cart.sidebar-product-total');

Route::get('apply-coupon', [CartController::class, 'applyCoupon'])->name('apply-coupon');
Route::get('coupon-calculation', [CartController::class, 'couponCalculation'])->name('coupon-calculation');

/** Newsletter routes */

Route::post('newsletter-request', [NewsletterController::class, 'newsLetterRequset'])->name('newsletter-request');
Route::get('newsletter-verify/{token}', [NewsletterController::class, 'newsLetterEmailVarify'])->name('newsletter-verify');

/** vendor page routes */
Route::get('vendor', [HomeController::class, 'vendorPage'])->name('vendor.index');
Route::get('vendor-product/{id}', [HomeController::class, 'vendorProductsPage'])->name('vendor.products');

/** about page route */
Route::get('about', [PageController::class, 'about'])->name('about');
/** about page route */
Route::get('how-it-works', [PageController::class, 'howitworks'])->name('how-it-works');
/** terms and conditions page route */
Route::get('terms-and-conditions', [PageController::class, 'termsAndCondition'])->name('terms-and-conditions');


/** terms and conditions page route */
Route::get('privacy-policy', [PageController::class, 'privacyPolicy'])->name('privacy-policy');
/** contact route */


Route::get('shipping', [PageController::class, 'Shipping'])->name('shipping');


Route::get('contact', [PageController::class, 'contact'])->name('contact');
Route::post('contact', [PageController::class, 'handleContactForm'])->name('handle-contact-form');

/** Product track route */
Route::get('product-traking', [ProductTrackController::class, 'index'])->name('product-traking.index');

/** blog routes */
Route::get('blog-details/{slug}', [BlogController::class, 'blogDetails'])->name('blog-details');
Route::get('blog', [BlogController::class, 'blog'])->name('blog');

/** Product routes */
Route::get('show-product-modal/{id}', [HomeController::class, 'ShowProductModal'])->name('show-product-modal');
/** add product in wishlist */
Route::get('wishlist/add-product', [WishlistController::class, 'addToWishlist'])->name('wishlist.store');







Route::group(['middleware' =>['auth', 'verified'], 'prefix' => 'user', 'as' => 'user.'], function(){
    Route::get('dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('profile', [UserProfileController::class, 'index'])->name('profile'); // user.profile
    Route::put('profile', [UserProfileController::class, 'updateProfile'])->name('profile.update'); // user.profile.update
    Route::post('profile', [UserProfileController::class, 'updatePassword'])->name('profile.update.password');

    /** Message Route */
    Route::get('messages', [UserMessageController::class, 'index'])->name('messages.index');
    Route::post('send-message', [UserMessageController::class, 'sendMessage'])->name('send-message');
    Route::get('get-messages', [UserMessageController::class, 'getMessages'])->name('get-messages');

    /** User Address Route */
    Route::resource('address', UserAddressController::class);
    /** Order Routes */
    Route::get('orders', [UserOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/show/{id}', [UserOrderController::class, 'show'])->name('orders.show');

    /** Wishlist routes */
    Route::get('wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::get('wishlist/remove-product/{id}', [WishlistController::class, 'destory'])->name('wishlist.destory');

    Route::get('reviews', [ReviewController::class, 'index'])->name('review.index');

    /** Vendor request route */
    Route::get('vendor-request', [UserVendorReqeustController::class, 'index'])->name('vendor-request.index');
    Route::post('vendor-request', [UserVendorReqeustController::class, 'create'])->name('vendor-request.create');

    /** product review routes */
    Route::post('review', [ReviewController::class, 'create'])->name('review.create');

    /** blog comment routes */
    Route::post('blog-comment', [BlogController::class, 'comment'])->name('blog-comment');

    /** Checkout routes */
    Route::get('checkout', [CheckOutController::class, 'index'])->name('checkout');
    Route::post('checkout/address-create', [CheckOutController::class, 'createAddress'])->name('checkout.address.create');
    Route::post('checkout/form-submit', [CheckOutController::class, 'checkOutFormSubmit'])->name('checkout.form-submit');

    /** Payment Routes */
    Route::get('payment', [PaymentController::class, 'index'])->name('payment');
    Route::get('payment-success', [PaymentController::class, 'paymentSuccess'])->name('payment.success');
    

    /** Paypal routes */
    Route::get('paypal/payment', [PaymentController::class, 'payWithPaypal'])->name('paypal.payment');
    Route::get('paypal/success', [PaymentController::class, 'paypalSuccess'])->name('paypal.success');
    Route::get('paypal/cancel', [PaymentController::class, 'paypalCancel'])->name('paypal.cancel');

    /** Stripe routes */
    Route::post('stripe/payment', [PaymentController::class, 'payWithStripe'])->name('stripe.payment');

    /** Razorpay routes */
    Route::post('razorpay/payment', [PaymentController::class, 'payWithRazorPay'])->name('razorpay.payment');

    /** COD routes */
    Route::get('cod/payment', [PaymentController::class, 'payWithCod'])->name('cod.payment');
});


Route::post('/cart/add-to-cart', [CartController::class, 'addToCart'])->name('cart.add-to-cart');
Route::get('/cart/get-count', [CartController::class, 'getCartCount'])->name('cart.get-count');


Route::get('/rent-products', [FrontendProductController::class, 'rentProducts'])->name('rent-products');
Route::get('/product/get-stock', [FrontendProductController::class, 'getStock'])->name('product.get-stock');

Route::post('/cart/add-to-cart', [CartController::class, 'addToCart'])->name('cart.add-to-cart');
Route::get('/cart/get-count', [CartController::class, 'getCartCount'])->name('cart.get-count');
Route::get('/rent-products', [FrontendProductController::class, 'rentProducts'])->name('rent-products');


Route::post('/wishlist/store', [WishlistController::class, 'store'])->name('user.wishlist.store')->middleware('auth');


Route::get('/wishlist', [WishlistController::class, 'index'])->name('user.wishlist.index')->middleware('auth');
Route::post('/wishlist/store', [WishlistController::class, 'store'])->name('user.wishlist.store')->middleware('auth');
Route::delete('/wishlist/{id}', [WishlistController::class, 'destroy'])->name('user.wishlist.destroy')->middleware('auth');


Route::post('/cart/add-to-cart', [CartController::class, 'addToCart'])->name('cart.add-to-cart');
Route::get('/cart/get-count', [CartController::class, 'getCartCount'])->name('cart.get-count');
Route::get('/product/get-stock', [FrontendProductController::class, 'getStock'])->name('product.get-stock');
Route::get('/rent-products', [FrontendProductController::class, 'rentProducts'])->name('rent-products');

// routes/web.php
use App\Http\Controllers\LocationController;

Route::post('/set-location', [LocationController::class, 'setLocation'])->name('set-location');


Route::delete('/wishlist/destroy/{id}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');


Route::get('/products/buy', [FrontendProductController::class, 'buyProducts'])->name('products.buy');
Route::get('/products/rent', [FrontendProductController::class, 'rentProducts'])->name('products.rent');
Route::get('/change-product-list-view', [FrontendProductController::class, 'changeProductListView'])->name('change-product-list-view');
Route::get('/product/{slug}', [FrontendProductController::class, 'productDetail'])->name('product-detail');



// Furniture rental routes
Route::get('/furniture-rent', [FrontendProductController::class, 'furnitureRent'])->name('furniture.index');
Route::get('/furniture-on-rent', [FrontendProductController::class, 'furnitureOnRent'])->name('furniture.rent');
Route::get('/furniture-on-rent/{category}', [FrontendProductController::class, 'furnitureByCategory'])->name('furniture.category');
Route::get('/furniture-on-rent/{category}/{subcategory}', [FrontendProductController::class, 'furnitureBySubcategory'])->name('furniture.subcategory');

// Appliances rental routes
Route::get('/appliances', [FrontendProductController::class, 'appliances'])->name('appliances.index');
Route::get('/appliances-on-rent', [FrontendProductController::class, 'appliancesOnRent'])->name('appliances.rent');
Route::get('/appliances-on-rent/{category}', [FrontendProductController::class, 'appliancesByCategory'])->name('appliances.category');
Route::get('/appliances-on-rent/{category}/{subcategory}', [FrontendProductController::class, 'appliancesBySubcategory'])->name('appliances.subcategory');

// Electronics rental routes
Route::get('/electronics-on-rent', [FrontendProductController::class, 'electronicsOnRent'])->name('electronics.rent');
Route::get('/electronics-on-rent/{category}', [FrontendProductController::class, 'electronicsByCategory'])->name('electronics.category');
Route::get('/electronics-on-rent/{category}/{subcategory}', [FrontendProductController::class, 'electronicsBySubcategory'])->name('electronics.subcategory');

// Fitness equipment rental routes
Route::get('/fitness-on-rent', [FrontendProductController::class, 'fitnessOnRent'])->name('fitness.rent');
Route::get('/fitness-on-rent/{category}', [FrontendProductController::class, 'fitnessByCategory'])->name('fitness.category');

// Baby & Kids rental routes
Route::get('/baby-kids-on-rent', [FrontendProductController::class, 'babyKidsOnRent'])->name('babykids.rent');
Route::get('/baby-kids-on-rent/{category}', [FrontendProductController::class, 'babyKidsByCategory'])->name('babykids.category');

// Bikes rental routes
Route::get('/bikes', [FrontendProductController::class, 'bikes'])->name('bikes.index');
Route::get('/bikes-on-rent', [FrontendProductController::class, 'bikesOnRent'])->name('bikes.rent');
Route::get('/bikes-on-rent/{category}', [FrontendProductController::class, 'bikesByCategory'])->name('bikes.category');

// Specific furniture room-based routes
Route::get('/bedroom-furniture-on-rent', [FrontendProductController::class, 'bedroomFurniture'])->name('bedroom.furniture');
Route::get('/living-room-furniture-on-rent', [FrontendProductController::class, 'livingRoomFurniture'])->name('livingroom.furniture');
Route::get('/kitchen-dining-furniture-on-rent', [FrontendProductController::class, 'kitchenDiningFurniture'])->name('kitchendining.furniture');
Route::get('/work-from-home-furniture-on-rent', [FrontendProductController::class, 'wfhFurniture'])->name('wfh.furniture');
Route::get('/baby-furniture-on-rent', [FrontendProductController::class, 'babyFurniture'])->name('baby.furniture');

// Package routes
Route::get('/packages', [FrontendProductController::class, 'packages'])->name('packages.index');
Route::get('/packages-on-rent', [FrontendProductController::class, 'packagesRent'])->name('packages.rent');
Route::get('/packages/{type}', [FrontendProductController::class, 'packagesByType'])->name('packages.type');


// blog

Route::get('/blog', [FrontendProductController::class, 'blogs'])->name('blog');


// Individual product routes
Route::get('/product/{slug}', [FrontendProductController::class, 'showProduct'])->name('product.show');
Route::get('/furniture/{slug}', [FrontendProductController::class, 'showFurniture'])->name('furniture.show');
Route::get('/appliance/{slug}', [FrontendProductController::class, 'showAppliance'])->name('appliance.show');
Route::get('/electronic/{slug}', [FrontendProductController::class, 'showElectronic'])->name('electronic.show');

// Search and filter routes
Route::get('/search', [FrontendProductController::class, 'search'])->name('products.search');
Route::get('/filter', [FrontendProductController::class, 'filter'])->name('products.filter');

// Location-based routes
Route::get('/{city}/furniture-on-rent', [FrontendProductController::class, 'cityFurniture'])->name('city.furniture');
Route::get('/{city}/appliances-on-rent', [FrontendProductController::class, 'cityAppliances'])->name('city.appliances');
Route::get('/{city}/electronics-on-rent', [FrontendProductController::class, 'cityElectronics'])->name('city.electronics');

// API routes for AJAX calls
Route::prefix('api')->group(function () {
    Route::get('/products/suggestions', [FrontendProductController::class, 'getProductSuggestions'])->name('api.products.suggestions');
    Route::get('/products/filter-options', [FrontendProductController::class, 'getFilterOptions'])->name('api.products.filter-options');
    Route::post('/products/quick-view', [FrontendProductController::class, 'quickView'])->name('api.products.quick-view');
});

// Breadcrumb-friendly routes with multiple parameters
Route::get('/rent/{category}/{subcategory}/{product}', [FrontendProductController::class, 'showProductDetail'])->name('rent.product.detail');
Route::get('/buy/{category}/{subcategory}/{product}', [FrontendProductController::class, 'showBuyProductDetail'])->name('buy.product.detail');





// Main bikes on rent routes
Route::get('/bikes-on-rent', [FrontendProductController::class, 'bikesOnRent'])->name('bikes.rent');
Route::get('/bikes/{category}', [FrontendProductController::class, 'bikesByCategory'])->name('bikes.category');

// Specific bike types routes
Route::get('/motorcycles-on-rent', [FrontendProductController::class, 'motorcyclesOnRent'])->name('motorcycles.rent');
Route::get('/scooters-on-rent', [FrontendProductController::class, 'scootersOnRent'])->name('scooters.rent');
Route::get('/electric-bikes-on-rent', [FrontendProductController::class, 'electricBikesOnRent'])->name('electric-bikes.rent');
Route::get('/bicycles-on-rent', [FrontendProductController::class, 'bicyclesOnRent'])->name('bicycles.rent');
Route::get('/sports-bikes-on-rent', [FrontendProductController::class, 'sportseBikesOnRent'])->name('sports-bikes.rent');
Route::get('/cruiser-bikes-on-rent', [FrontendProductController::class, 'cruiserBikesOnRent'])->name('cruiser-bikes.rent');

// Purpose-based bike rental routes
Route::get('/daily-commute-bikes', [FrontendProductController::class, 'dailyCommuteBikes'])->name('bikes.daily-commute');
Route::get('/weekend-ride-bikes', [FrontendProductController::class, 'weekendRideBikes'])->name('bikes.weekend-ride');
Route::get('/long-trip-bikes', [FrontendProductController::class, 'longTripBikes'])->name('bikes.long-trip');
Route::get('/adventure-bikes', [FrontendProductController::class, 'adventureBikes'])->name('bikes.adventure');

// City-based bike rental routes
Route::get('/bikes-on-rent-in-{city}', [FrontendProductController::class, 'cityBikes'])->name('bikes.city');

// Alternative city routes for major cities (more SEO friendly)
Route::get('/bikes-on-rent-in-mumbai', [FrontendProductController::class, 'cityBikes'])->defaults('city', 'mumbai')->name('bikes.mumbai');
Route::get('/bikes-on-rent-in-delhi', [FrontendProductController::class, 'cityBikes'])->defaults('city', 'delhi')->name('bikes.delhi');
Route::get('/bikes-on-rent-in-bangalore', [FrontendProductController::class, 'cityBikes'])->defaults('city', 'bangalore')->name('bikes.bangalore');
Route::get('/bikes-on-rent-in-pune', [FrontendProductController::class, 'cityBikes'])->defaults('city', 'pune')->name('bikes.pune');
Route::get('/bikes-on-rent-in-hyderabad', [FrontendProductController::class, 'cityBikes'])->defaults('city', 'hyderabad')->name('bikes.hyderabad');
Route::get('/bikes-on-rent-in-chennai', [FrontendProductController::class, 'cityBikes'])->defaults('city', 'chennai')->name('bikes.chennai');
Route::get('/bikes-on-rent-in-kolkata', [FrontendProductController::class, 'cityBikes'])->defaults('city', 'kolkata')->name('bikes.kolkata');
Route::get('/bikes-on-rent-in-ahmedabad', [FrontendProductController::class, 'cityBikes'])->defaults('city', 'ahmedabad')->name('bikes.ahmedabad');
Route::get('/bikes-on-rent-in-jaipur', [FrontendProductController::class, 'cityBikes'])->defaults('city', 'jaipur')->name('bikes.jaipur');
Route::get('/bikes-on-rent-in-goa', [FrontendProductController::class, 'cityBikes'])->defaults('city', 'goa')->name('bikes.goa');

// Combined city and bike type routes
Route::get('/motorcycles-on-rent-in-{city}', [FrontendProductController::class, 'cityBikes'])
    ->defaults('subcategory', 'motorcycles')
    ->name('motorcycles.city');

Route::get('/scooters-on-rent-in-{city}', [FrontendProductController::class, 'cityBikes'])
    ->defaults('subcategory', 'scooters')
    ->name('scooters.city');

Route::get('/electric-bikes-on-rent-in-{city}', [FrontendProductController::class, 'cityBikes'])
    ->defaults('subcategory', 'electric-bikes')
    ->name('electric-bikes.city');

Route::get('/bicycles-on-rent-in-{city}', [FrontendProductController::class, 'cityBikes'])
    ->defaults('subcategory', 'bicycles')
    ->name('bicycles.city');

// Brand-specific bike routes
Route::get('/bikes/{brand}/rent', [FrontendProductController::class, 'bikesOnRent'])->name('bikes.brand.rent');

// Engine capacity based routes
Route::get('/bikes-under-100cc', [FrontendProductController::class, 'bikesOnRent'])
    ->defaults('engine_capacity', 'under-100cc')
    ->name('bikes.under-100cc');

Route::get('/bikes-100cc-to-150cc', [FrontendProductController::class, 'bikesOnRent'])
    ->defaults('engine_capacity', '100cc-150cc')
    ->name('bikes.100cc-150cc');

Route::get('/bikes-150cc-to-250cc', [FrontendProductController::class, 'bikesOnRent'])
    ->defaults('engine_capacity', '150cc-250cc')
    ->name('bikes.150cc-250cc');

Route::get('/bikes-above-250cc', [FrontendProductController::class, 'bikesOnRent'])
    ->defaults('engine_capacity', 'above-250cc')
    ->name('bikes.above-250cc');

// Fuel type based routes
Route::get('/petrol-bikes-on-rent', [FrontendProductController::class, 'bikesOnRent'])
    ->defaults('fuel_type', 'petrol')
    ->name('bikes.petrol');

Route::get('/electric-bikes-rental', [FrontendProductController::class, 'bikesOnRent'])
    ->defaults('fuel_type', 'electric')
    ->name('bikes.electric');

Route::get('/hybrid-bikes-on-rent', [FrontendProductController::class, 'bikesOnRent'])
    ->defaults('fuel_type', 'hybrid')
    ->name('bikes.hybrid');

// Transmission type routes
Route::get('/automatic-bikes-on-rent', [FrontendProductController::class, 'bikesOnRent'])
    ->defaults('transmission', 'automatic')
    ->name('bikes.automatic');

Route::get('/manual-bikes-on-rent', [FrontendProductController::class, 'bikesOnRent'])
    ->defaults('transmission', 'manual')
    ->name('bikes.manual');

// Budget-based routes
Route::get('/budget-bikes-on-rent', [FrontendProductController::class, 'bikesOnRent'])
    ->defaults('range', '0;2000')
    ->name('bikes.budget');

Route::get('/premium-bikes-on-rent', [FrontendProductController::class, 'bikesOnRent'])
    ->defaults('range', '5000;20000')
    ->name('bikes.premium');

Route::get('/luxury-bikes-on-rent', [FrontendProductController::class, 'bikesOnRent'])
    ->defaults('range', '20000;100000')
    ->name('bikes.luxury');

// Duration-based landing pages
Route::get('/bikes-on-rent-monthly', [FrontendProductController::class, 'bikesOnRent'])
    ->defaults('duration', 'monthly')
    ->name('bikes.monthly');

Route::get('/bikes-on-rent-weekly', [FrontendProductController::class, 'bikesOnRent'])
    ->defaults('duration', 'weekly')
    ->name('bikes.weekly');

Route::get('/bikes-on-rent-daily', [FrontendProductController::class, 'bikesOnRent'])
    ->defaults('duration', 'daily')
    ->name('bikes.daily');

// Special occasion routes
Route::get('/wedding-bikes-on-rent', [FrontendProductController::class, 'bikesOnRent'])
    ->defaults('occasion', 'wedding')
    ->name('bikes.wedding');

Route::get('/corporate-bikes-on-rent', [FrontendProductController::class, 'bikesOnRent'])
    ->defaults('occasion', 'corporate')
    ->name('bikes.corporate');

Route::get('/tourism-bikes-on-rent', [FrontendProductController::class, 'bikesOnRent'])
    ->defaults('occasion', 'tourism')
    ->name('bikes.tourism');

// Route groups for better organization
Route::group(['prefix' => 'rent', 'as' => 'rent.'], function () {
    Route::get('/bikes', [FrontendProductController::class, 'bikesOnRent'])->name('bikes');
    Route::get('/motorcycles', [FrontendProductController::class, 'motorcyclesOnRent'])->name('motorcycles');
    Route::get('/scooters', [FrontendProductController::class, 'scootersOnRent'])->name('scooters');
    Route::get('/electric-bikes', [FrontendProductController::class, 'electricBikesOnRent'])->name('electric-bikes');
    Route::get('/bicycles', [FrontendProductController::class, 'bicyclesOnRent'])->name('bicycles');
});

Route::get('/agreement', [FrontendProductController::class, 'aggreement'])->name('aggreement.index');

Route::get('/carpenter', [FrontendProductController::class, 'carpenter'])->name('carpenter.rent');
Route::get('/painter', [FrontendProductController::class, 'painter'])->name('painter.rent');
Route::get('/cleaning', [FrontendProductController::class, 'cleaning'])->name('cleaning.rent');


