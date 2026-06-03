<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RentController extends Controller
{
    public function show($id)
    {
        $it = Item::where('item_id', $id)->where('status', 'active')
                  ->whereIn('type', ['rent', 'both'])->first();
        if (!$it) {
            return redirect()->route('everrent')
                ->with('flash', ['msg' => 'Item sewa tidak ditemukan.', 'type' => 'error']);
        }
        return view('pages.rent', compact('it'));
    }

    public function process(Request $request, $id)
    {
        $me  = Auth::user();
        $uid = $me->user_id;
        $it  = Item::where('item_id', $id)->where('status', 'active')
                   ->whereIn('type', ['rent', 'both'])->first();
        if (!$it) {
            return redirect()->route('everrent')
                ->with('flash', ['msg' => 'Item sewa tidak ditemukan.', 'type' => 'error']);
        }

        $start  = $request->get('start_date');
        $end    = $request->get('end_date');
        $method = $request->get('method', '');
        $d1 = strtotime($start);
        $d2 = strtotime($end);

        $errors = [];
        if (!$d1 || !$d2) $errors[] = 'Tanggal sewa tidak valid.';
        elseif ($d2 < $d1) $errors[] = 'Tanggal selesai harus setelah tanggal mulai.';
        if ($method === '') $errors[] = 'Pilih metode pembayaran.';

        if (!$errors) {
            $days  = (int) round(($d2 - $d1) / 86400) + 1;
            $total = $days * (float) $it->rent_price_per_day;
            if ($method === 'wallet' && $me->wallet_balance < $total)
                $errors[] = 'Saldo dompet tidak cukup. Saldo: ' . rupiah($me->wallet_balance);

            if (!$errors) {
                $orderId = DB::transaction(function () use ($uid, $me, $it, $id, $start, $end, $days, $total, $method) {
                    $points = (int) floor($total / 10000);
                    $order = Order::create([
                        'buyer_id' => $uid, 'order_type' => 'rent', 'total_amount' => $total,
                        'payment_method' => $method, 'payment_status' => 'paid',
                        'order_status' => 'disewa', 'points_earned' => $points,
                    ]);
                    Rental::create([
                        'order_id' => $order->order_id, 'item_id' => $id, 'renter_id' => $uid,
                        'start_date' => $start, 'end_date' => $end, 'days' => $days,
                        'total_price' => $total, 'status' => 'aktif',
                    ]);
                    OrderItem::create([
                        'order_id' => $order->order_id, 'item_id' => $id,
                        'quantity' => $days, 'unit_price' => $it->rent_price_per_day,
                    ]);
                    Item::where('item_id', $id)->update(['status' => 'rented']);
                    if ($method === 'wallet') $me->decrement('wallet_balance', $total);
                    $me->increment('everpoints', $points);
                    notify_user($uid, 'Penyewaan berhasil', "Booking sewa $days hari berhasil. +$points EverPoints.", 'success');
                    return $order->order_id;
                });
                return redirect()->route('payment.success', $orderId);
            }
        }
        return back()->withInput()->with('flash', ['msg' => implode(' ', $errors), 'type' => 'error']);
    }
}