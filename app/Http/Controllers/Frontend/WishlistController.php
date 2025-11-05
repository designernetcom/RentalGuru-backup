<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlistProducts = Wishlist::with('product')
            ->where('user_id', Auth::user()->id)
            ->orderBy('id', 'DESC')
            ->get();

        return view('frontend.pages.wishlist', compact('wishlistProducts'));
    }

    public function addToWishlist(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'message' => 'Please login to add a product to your wishlist!']);
        }

        $wishlistCount = Wishlist::where(['product_id' => $request->id, 'user_id' => Auth::user()->id])->count();
        if ($wishlistCount > 0) {
            return response()->json(['status' => 'error', 'message' => 'This product is already in your wishlist!']);
        }

        $wishlist = new Wishlist();
        $wishlist->product_id = $request->id;
        $wishlist->user_id = Auth::user()->id;
        $wishlist->save();

        $count = Wishlist::where('user_id', Auth::user()->id)->count();

        return response()->json(['status' => 'success', 'message' => 'Product added to wishlist!', 'count' => $count]);
    }

    public function destroy(string $id)
    {
        $wishlistProduct = Wishlist::where('id', $id)->firstOrFail();

        if ($wishlistProduct->user_id !== Auth::user()->id) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        $wishlistProduct->delete();

        toastr()->success('Product removed successfully', 'Success');

        return redirect()->back();
    }
}