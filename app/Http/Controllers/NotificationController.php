<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $uid = Auth::id();
        Notification::where('user_id', $uid)->update(['is_read' => 1]);
        $notifs = Notification::where('user_id', $uid)->orderByDesc('created_at')->get();
        return view('pages.notifications', compact('notifs'));
    }
}