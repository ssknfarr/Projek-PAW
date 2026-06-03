<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    private array $flow = ['diproses', 'dikemas', 'dikirim', 'diterima'];

    public function index()
    {
        $uid    = Auth::id();
        $orders = Order::where('buyer_id', $uid)->orderByDesc('created_at')->get();
        $flow   = $this->flow;

        $itemsByOrder = [];
        foreach ($orders as $o) {
            $itemsByOrder[$o->order_id] = OrderItem::with('item')->where('order_id', $o->order_id)->get();
        }

        return view('pages.orders', compact('orders', 'flow', 'itemsByOrder'));
    }

    public function advance($id)
    {
        $uid = Auth::id();
        $o   = Order::where('order_id', $id)->where('buyer_id', $uid)->first();
        if ($o) {
            $i = array_search($o->shipping_status, $this->flow);
            if ($i === false) $i = 0;
            if ($i < count($this->flow) - 1) {
                $next = $this->flow[$i + 1];
                $o->shipping_status = $next;
                if ($next === 'diterima') $o->order_status = 'selesai';
                $o->save();
                return redirect()->route('orders')
                    ->with('flash', ['msg' => 'Status pengiriman diperbarui: ' . ucfirst($next), 'type' => 'success']);
            }
        }
        return redirect()->route('orders');
    }

    public function pay($id)
    {
        $uid = Auth::id();
        $o   = Order::where('order_id', $id)->where('buyer_id', $uid)->first();
        if ($o && $o->payment_status !== 'paid') {
            $o->payment_status = 'paid';
            $o->save();
            $pts = (int) $o->points_earned;
            Auth::user()->increment('everpoints', $pts);
            notify_user($uid, 'Pembayaran lunas',
                'Pesanan EVW-' . str_pad($o->order_id, 5, '0', STR_PAD_LEFT) . " telah dibayar. +$pts EverPoints.", 'success');
            return redirect()->route('orders')
                ->with('flash', ['msg' => 'Pembayaran dikonfirmasi. Pesanan diproses.', 'type' => 'success']);
        }
        return redirect()->route('orders');
    }
}