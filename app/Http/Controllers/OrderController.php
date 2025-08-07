<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    //
    public function index()
    {
        $orders = Order::with('products')->where('user_id', auth()->id())->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('products')->findOrFail($id);
        return view('orders.show', compact('order'));
    }


    public function remove_items(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $request->validate([
            'item_ids' => 'required|array'
        ]);
        foreach ($request->item_ids as $itemId) {
            $orderitem = OrderItem::find($itemId);
            if ($orderitem) {
                $orderitem->delete();   
            }
        }
        if ($order->items->isEmpty()) {
            $order->delete();
            return redirect()->route('orders.index')->with('success', 'Order and items deleted successfully.');
        }
        $order->total_price = $order->totalPrice();
        $order->save();
        return redirect()->route('orders.index')->with('success', 'Order updated successfully.');
    }
    
}
