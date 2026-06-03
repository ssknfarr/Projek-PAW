<?php

namespace App\Http\Controllers;

use App\Models\EvercareRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvercareController extends Controller
{
    public function index()
    {
        $history = EvercareRequest::where('user_id', Auth::id())->orderByDesc('created_at')->get();
        return view('pages.evercare', compact('history'));
    }

    public function store(Request $request)
    {
        $me  = Auth::user();
        $uid = $me->user_id;
        $count = max(1, (int) $request->get('item_count', 1));
        $type  = trim($request->get('item_type', ''));
        $addr  = trim($request->get('pickup_address', ''));
        $date  = $request->get('scheduled_pickup');

        $errors = [];
        if ($type === '') $errors[] = 'Jenis pakaian wajib diisi.';
        if ($addr === '') $errors[] = 'Alamat penjemputan wajib diisi.';
        if (!strtotime($date)) $errors[] = 'Tanggal penjemputan tidak valid.';
        if ($errors) {
            return back()->withInput()->with('flash', ['msg' => implode(' ', $errors), 'type' => 'error']);
        }

        $points = $count * 15;
        EvercareRequest::create([
            'user_id' => $uid, 'item_count' => $count, 'item_type' => $type,
            'pickup_address' => $addr, 'scheduled_pickup' => $date,
            'status' => 'dijadwalkan', 'points_awarded' => $points,
        ]);
        $me->increment('everpoints', $points);
        notify_user($uid, 'Pengajuan EverCare diterima',
            "Kurir akan menjemput $count pakaian. Kamu mendapat $points EverPoints.", 'success');

        return redirect()->route('evercare')
            ->with('flash', ['msg' => "Pengajuan daur ulang berhasil! Kamu mendapat $points EverPoints.", 'type' => 'success']);
    }
}