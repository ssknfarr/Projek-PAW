<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Item;
use App\Models\Wardrobe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Tampilkan keranjang
    public function index()
    {
        $uid = Auth::id();
        $cartItems = Cart::with('item')
            ->where('user_id', $uid)
            ->whereHas('item', fn($q) => $q->where('status', 'active'))
            ->orderByDesc('added_at')->get();

        $total = $cartItems->sum(fn($c) => $c->item->price * $c->quantity);

        return view('pages.cart', compact('cartItems', 'total'));
    }

    // Tambah ke keranjang
    public function add(Request $request)
    {
        $uid    = Auth::id();
        $itemId = (int) $request->item_id;
        $it     = Item::find($itemId);

        if (!$it || $it->status !== 'active' || $it->type === 'rent' || (int) $it->seller_id === $uid) {
            return redirect()->route('everstyle')
                ->with('flash', ['msg' => 'Produk tidak bisa ditambahkan ke keranjang.', 'type' => 'error']);
        }

        if (Cart::where('user_id', $uid)->where('item_id', $itemId)->exists()) {
            return redirect()->route('cart')
                ->with('flash', ['msg' => 'Produk sudah ada di keranjang.', 'type' => 'info']);
        }

        Cart::create(['user_id' => $uid, 'item_id' => $itemId, 'quantity' => 1]);
        return redirect()->route('cart')
            ->with('flash', ['msg' => 'Ditambahkan ke keranjang.', 'type' => 'success']);
    }

    // Hapus dari keranjang
    public function remove(Request $request)
    {
        Cart::where('user_id', Auth::id())->where('item_id', (int) $request->item_id)->delete();
        return redirect()->route('cart')
            ->with('flash', ['msg' => 'Produk dihapus dari keranjang.', 'type' => 'info']);
    }

    // Toggle wishlist (Wardrobe)
    public function wishlistToggle(Request $request)
    {
        $uid    = Auth::id();
        $itemId = (int) $request->item_id;
        $ex     = Wardrobe::where('user_id', $uid)->where('item_id', $itemId)->first();

        if ($ex) {
            $ex->delete();
            $flash = ['msg' => 'Dihapus dari Wardrobe.', 'type' => 'info'];
        } else {
            Wardrobe::create(['user_id' => $uid, 'item_id' => $itemId]);
            $flash = ['msg' => 'Disimpan ke Wardrobe.', 'type' => 'success'];
        }

        return back()->with('flash', $flash);
    }

    // Halaman Wardrobe (favorit + produk milik sendiri)
    public function wardrobe()
    {
        $uid  = Auth::id();
        $wish = Wardrobe::with('item')->where('user_id', $uid)->orderByDesc('added_at')->get();
        $mine = Item::where('seller_id', $uid)->orderByDesc('created_at')->get();

        return view('pages.wardrobe', compact('wish', 'mine'));
    }
}