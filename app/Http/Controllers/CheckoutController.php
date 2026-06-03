<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Item;
use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    // Kumpulkan item yang akan dibeli (mode beli-langsung atau dari keranjang)
    private function collect($request, $uid, &$buyNow)
    {
        $buyId  = (int) $request->get('buy', 0);
        $buyNow = $buyId > 0;
        $items  = collect();

        if ($buyNow) {
            $it = Item::where('item_id', $buyId)->where('status', 'active')
                      ->whereIn('type', ['sell', 'both'])->where('seller_id', '<>', $uid)->first();
            if ($it) {
                $items->push((object) [
                    'item_id' => $it->item_id, 'item_name' => $it->item_name,
                    'price' => $it->price, 'quantity' => 1, 'image' => $it->image,
                ]);
            }
        } else {
            $rows = Cart::with('item')->where('user_id', $uid)
                        ->whereHas('item', fn($q) => $q->where('status', 'active'))->get();
            foreach ($rows as $r) {
                $items->push((object) [
                    'item_id' => $r->item->item_id, 'item_name' => $r->item->item_name,
                    'price' => $r->item->price, 'quantity' => $r->quantity, 'image' => $r->item->image,
                ]);
            }
        }
        return [$items, $buyId];
    }

    // Tampilkan halaman checkout
    public function show(Request $request)
    {
        $me  = Auth::user();
        $uid = $me->user_id;
        [$cartItems, $buyId] = $this->collect($request, $uid, $buyNow);

        if ($cartItems->isEmpty()) {
            return $buyNow
                ? redirect()->route('everstyle')->with('flash', ['msg' => 'Produk tidak tersedia untuk dibeli.', 'type' => 'error'])
                : redirect()->route('cart');
        }

        $subtotal = $cartItems->sum(fn($c) => $c->price * $c->quantity);
        $ship  = EVERWEAR_SHIPPING_FEE;
        $svc   = EVERWEAR_SERVICE_FEE;
        $grand = $subtotal + $ship + $svc;
        $addrList = Address::where('user_id', $uid)->orderByDesc('is_primary')->orderBy('address_id')->get();

        return view('pages.checkout', compact('cartItems', 'subtotal', 'ship', 'svc', 'grand', 'addrList', 'buyNow', 'buyId', 'me'));
    }

    // Proses checkout
    public function process(Request $request)
    {
        $me  = Auth::user();
        $uid = $me->user_id;
        [$cartItems, $buyId] = $this->collect($request, $uid, $buyNow);

        if ($cartItems->isEmpty()) return redirect()->route('cart');

        $subtotal = $cartItems->sum(fn($c) => $c->price * $c->quantity);
        $ship  = EVERWEAR_SHIPPING_FEE;
        $svc   = EVERWEAR_SERVICE_FEE;
        $grand = $subtotal + $ship + $svc;

        $addrId  = (int) $request->get('address_id', 0);
        $method  = $request->get('method', '');
        $channel = trim($request->get('channel', ''));
        $chosen  = Address::where('address_id', $addrId)->where('user_id', $uid)->first();

        $errors = [];
        if (!$chosen) $errors[] = 'Pilih alamat pengiriman.';
        if ($method === '') $errors[] = 'Pilih metode pembayaran.';
        $needChannel = in_array($method, ['transfer', 'ewallet']);
        if ($needChannel && $channel === '') $errors[] = 'Pilih bank / e-wallet.';
        if ($needChannel && !in_array($channel, payment_channels($method))) $errors[] = 'Pilihan tidak valid.';
        if ($method === 'wallet' && $me->wallet_balance < $grand)
            $errors[] = 'Saldo dompet tidak cukup. Saldo: ' . rupiah($me->wallet_balance);

        if ($errors) {
            return back()->withInput()->with('flash', ['msg' => implode(' ', $errors), 'type' => 'error']);
        }

        $orderId = DB::transaction(function () use ($uid, $me, $cartItems, $subtotal, $ship, $svc, $grand, $method, $channel, $needChannel, $chosen, $buyNow, $buyId) {
            $points   = (int) floor($subtotal / 10000);
            $shipText = $chosen->label . ' - ' . $chosen->recipient . ' (' . $chosen->phone . '), '
                      . $chosen->full_address . ($chosen->city ? ', ' . $chosen->city : '');
            $instant  = in_array($method, ['wallet', 'cod']);
            $payStatus = $instant ? 'paid' : 'menunggu';
            $payCode   = $instant ? null : make_payment_code($method, $channel);
            $channelSave = $needChannel ? $channel : ($method === 'qris' ? 'QRIS' : null);

            $order = Order::create([
                'buyer_id' => $uid, 'order_type' => 'buy', 'total_amount' => $grand,
                'shipping_fee' => $ship, 'service_fee' => $svc, 'payment_method' => $method,
                'payment_channel' => $channelSave, 'payment_code' => $payCode, 'payment_status' => $payStatus,
                'order_status' => 'diproses', 'shipping_status' => 'diproses',
                'shipping_address' => $shipText, 'points_earned' => $points,
            ]);

            foreach ($cartItems as $c) {
                OrderItem::create([
                    'order_id' => $order->order_id, 'item_id' => $c->item_id,
                    'quantity' => $c->quantity, 'unit_price' => $c->price,
                ]);
                Item::where('item_id', $c->item_id)->update(['status' => 'sold']);
            }

            if ($method === 'wallet') $me->decrement('wallet_balance', $grand);
            if ($instant) $me->increment('everpoints', $points);

            if ($buyNow) Cart::where('user_id', $uid)->where('item_id', $buyId)->delete();
            else         Cart::where('user_id', $uid)->delete();

            notify_user($uid, 'Pesanan dibuat',
                $instant ? "Pembayaran diterima. Kamu mendapat $points EverPoints."
                         : "Pesanan dibuat. Selesaikan pembayaran dengan kode yang diberikan.", 'success');

            return $order->order_id;
        });

        return redirect()->route('payment.success', $orderId);
    }

    // Halaman hasil / instruksi pembayaran
    public function paymentSuccess($order)
    {
        $uid = Auth::id();
        $o = Order::where('order_id', $order)->where('buyer_id', $uid)->first();
        if (!$o) return redirect()->route('dashboard');

        $items = OrderItem::with('item')->where('order_id', $o->order_id)->get();
        return view('pages.payment_success', compact('o', 'items'));
    }
}