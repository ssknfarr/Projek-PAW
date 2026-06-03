<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Wardrobe;
use Illuminate\Support\Facades\Auth;

class CatalogController extends Controller
{
    // EverStyle: katalog jual + filter
    public function everstyle(Request $request)
    {
        $cat  = $request->get('cat', 'Semua');
        $cond = $request->get('cond', 'Semua Kondisi');
        $min  = $request->get('min');
        $max  = $request->get('max');
        $sort = $request->get('sort', 'Terbaru');
        $q    = trim($request->get('q', ''));

        $query = Item::where('status', 'active')->whereIn('type', ['sell', 'both']);

        if ($cat !== 'Semua' && $cat !== 'Semua Kategori') $query->where('category', $cat);
        if ($cond !== 'Semua Kondisi') $query->where('condition_level', $cond);
        if ($min !== null && $min !== '') $query->where('price', '>=', (float) $min);
        if ($max !== null && $max !== '') $query->where('price', '<=', (float) $max);
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('item_name', 'like', "%$q%")->orWhere('brand', 'like', "%$q%");
            });
        }

        if ($sort === 'Harga Terendah') $query->orderBy('price', 'asc');
        elseif ($sort === 'Harga Tertinggi') $query->orderBy('price', 'desc');
        else $query->orderByDesc('created_at');

        $items = $query->get();
        $cats  = ['Semua', 'Atasan', 'Bawahan', 'Outer', 'Dress'];

        return view('pages.everstyle', compact('items', 'cats', 'cat', 'cond', 'sort', 'q'));
    }

    // EverRent: katalog sewa
    public function everrent()
    {
        $items = Item::where('status', 'active')->whereIn('type', ['rent', 'both'])
                     ->orderByDesc('created_at')->get();
        return view('pages.everrent', compact('items'));
    }

    // Detail produk
    public function product($id)
    {
        $uid = Auth::id();
        $it  = Item::with('seller')->find($id);

        if (!$it) {
            return redirect()->route('everstyle')
                ->with('flash', ['msg' => 'Produk tidak ditemukan.', 'type' => 'error']);
        }

        $isOwner = ((int) $it->seller_id === (int) $uid);
        $inWish  = Wardrobe::where('user_id', $uid)->where('item_id', $id)->exists();
        $reviews = Review::with('user')->where('item_id', $id)->orderByDesc('created_at')->get();
        $avg     = Review::where('item_id', $id)->selectRaw('ROUND(AVG(rating),1) a, COUNT(*) c')->first();

        return view('pages.product', compact('it', 'isOwner', 'inWish', 'reviews', 'avg'));
    }

    // Tambah ulasan
    public function reviewAdd(Request $request)
    {
        $itemId  = (int) $request->item_id;
        $rating  = max(1, min(5, (int) $request->get('rating', 5)));
        $comment = trim($request->get('comment', ''));

        if ($comment !== '') {
            Review::create([
                'user_id' => Auth::id(), 'item_id' => $itemId,
                'rating'  => $rating, 'comment' => $comment,
            ]);
        }

        return redirect()->route('product', $itemId)
            ->with('flash', ['msg' => 'Ulasan terkirim. Terima kasih!', 'type' => 'success']);
    }
}