<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellController extends Controller
{
    public function create()
    {
        return view('pages.sell');
    }

    public function store(Request $request)
    {
        $uid  = Auth::id();
        $type = $request->get('type', 'sell');

        $rules = [
            'item_name' => 'required|string|max:150',
            'category'  => 'required|not_in:Pilih Kategori',
            'foto'      => 'nullable|image|max:5120',
        ];
        if ($type === 'sell') $rules['price'] = 'required|numeric|min:1';
        if ($type === 'rent') $rules['rent_price'] = 'required|numeric|min:1';

        $request->validate($rules, [
            'item_name.required' => 'Nama produk wajib diisi.',
            'category.required'  => 'Pilih kategori produk.',
            'category.not_in'    => 'Pilih kategori produk.',
            'price.required'     => 'Harga jual harus lebih dari 0.',
            'rent_price.required'=> 'Harga sewa per hari harus lebih dari 0.',
            'foto.image'         => 'Foto tidak valid (maks 5MB, format gambar).',
            'foto.max'           => 'Foto tidak valid (maks 5MB, format gambar).',
        ]);

        $item = Item::create([
            'seller_id' => $uid,
            'item_name' => trim($request->item_name),
            'category'  => $request->category,
            'size'      => $request->get('size'),
            'condition_level' => $request->get('condition_level', 'Baik'),
            'brand'       => trim($request->get('brand', '')),
            'description' => trim($request->get('description', '')),
            'price'       => (float) $request->get('price', 0),
            'rent_price_per_day' => (float) $request->get('rent_price', 0),
            'type'   => $type,
            'status' => 'pending',
        ]);

        $imgPath = 'assets/img/placeholder.svg';
        if ($request->hasFile('foto')) {
            $fn = 'item_' . $uid . '_' . time() . '.' . $request->file('foto')->getClientOriginalExtension();
            $request->file('foto')->move(public_path('uploads'), $fn);
            $imgPath = 'uploads/' . $fn;
        }
        ItemImage::create(['item_id' => $item->item_id, 'image_url' => $imgPath, 'is_primary' => 1]);

        notify_user($uid, 'Produk diajukan',
            'Produk "' . $item->item_name . '" menunggu verifikasi kurator.', 'info');

        return redirect()->route('sell.success', $item->item_id);
    }

    public function success($id)
    {
        $it = Item::where('item_id', $id)->where('seller_id', Auth::id())->first();
        if (!$it) return redirect()->route('everstyle');
        return view('pages.sell_success', compact('it'));
    }

    public function approve($id)
    {
        $uid = Auth::id();
        Item::where('item_id', $id)->where('seller_id', $uid)->where('status', 'pending')
            ->update(['status' => 'active']);
        notify_user($uid, 'Produk disetujui',
            'Produk kamu lolos verifikasi dan kini tampil di katalog EverStyle.', 'success');
        return redirect()->route('everstyle')
            ->with('flash', ['msg' => 'Produk berhasil diverifikasi & tampil di katalog!', 'type' => 'success']);
    }
}