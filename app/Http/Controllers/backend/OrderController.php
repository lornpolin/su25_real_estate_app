<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $orders = Order::with(['user', 'property', 'agent'])
            ->when(!$user->isAdmin(), fn ($query) => $query->where('agent_id', $user->id))
            ->latest()
            ->paginate(12);

        return view('Backend.order.index', compact('orders'));
    }
}
