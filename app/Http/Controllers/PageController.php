<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Order;
use App\Models\Wardrobe;
use App\Models\EvercareRequest;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function dashboard()
    {
        $me  = Auth::user();
        $uid = $me->user_id;

        $orders    = Order::where('buyer_id', $uid)->count();
        $wardrobeN = Wardrobe::where('user_id', $uid)->count();
        $saved     = EvercareRequest::where('user_id', $uid)->count();

        $recs = Item::where('status', 'active')
                    ->where('seller_id', '<>', $uid)
                    ->inRandomOrder()->limit(4)->get();

        return view('pages.dashboard', compact('me', 'orders', 'wardrobeN', 'saved', 'recs'));
    }
}