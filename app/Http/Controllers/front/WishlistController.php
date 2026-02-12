<?php
namespace App\Http\Controllers\Front;


use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $page_heading='Wishlist | Flowermart';
        $wishlists = Wishlist::with('product')->where('user_id', Auth::id())->paginate(6);
        return view('front_end.userdashboard.wishlist',compact('wishlists','page_heading'));
    }

    public function store(Request $request)
    {
        $exists = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($exists) {
            return response()->json(['message' => 'Already in wishlist'], 409);
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
        ]);

        return response()->json(['message' => 'Added to wishlist','count'=>getWishlistCount()]);
    }

    public function destroy($id)
    {
        Wishlist::where('user_id', Auth::id())->where('product_id', $id)->delete();
          $notification=array(
                    'alert-type'=>'success',
                    'messege'=>'Item removed from wishlist',

                 );
            return redirect()->back()->with($notification);
    }

    public function clear()
    {
        Wishlist::where('user_id', Auth::id())->delete();
        return response()->json(['message' => 'Wishlist cleared']);
    }
}
