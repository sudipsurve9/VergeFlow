<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class NotificationController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->orderByDesc('updated_at')->limit(50)->get();
        return view('admin.notifications.index', compact('orders'));
    }
}
