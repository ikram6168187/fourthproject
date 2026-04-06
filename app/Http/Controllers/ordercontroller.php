<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
     
 

    // Place Order
    public function placeOrder(Request $request)
{
    $user = Auth::user();
    $selected = $request->selected_items;
    $quantities = $request->quantity;

    if (!$selected) {
        return back()->with('error','Please select at least one item.');
    }

    $cartItems = CartItem::whereIn('id', $selected)
                          ->where('user_id', $user->id)
                          ->with('item')
                          ->get();

    if ($cartItems->isEmpty()) {
        return back()->with('error','Your cart is empty!');
    }

   $total = 0;

foreach ($cartItems as $cart) {
    $qty = $quantities[$cart->id] ?? 1;

    // safe price selection
    $price = $cart->item->sale_rate ?? $cart->price;

    $total += $price * $qty;
}


    DB::beginTransaction();
    try {
        // 1) Create Order
        $order = Order::create([
            'user_id' => $user->id,
            'total_amount' => $total,
            'discount' => 0,
            'final_amount' => $total,
            'status' => 'pending',
        ]);

        // 2) Create Order Items
        foreach($cartItems as $cart){
            $qty = isset($quantities[$cart->id]) ? $quantities[$cart->id] : 1;

            OrderItem::create([
                'order_id' => $order->id,
                'item_id' => $cart->item_id,
                'quantity' => $qty,
                // use correct price
                  'price' => $cart->item->sale_rate ?? $cart->price,
            ]);
        }

        // 3) Clear cart
        CartItem::whereIn('id', $selected)->delete();

        DB::commit();
      //  return redirect()->route('orders.my')->with('success','Order placed successfully!');
        return back()->with('success', 'Your order has been placed successfully!');

    } catch (\Exception $e){
        DB::rollBack();
        return back()->with('error','Error: '.$e->getMessage());
        

    }
}


    // User Orders Page
    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();
        return view('items.my', compact('orders'));
    }

    // View Single Order (User)
    public function viewOrder($id)
    {
        $order = Order::with('items.item')->where('user_id', Auth::id())->findOrFail($id);
        return view('items.view', compact('order'));
    }

    // Admin: All Orders
    public function allOrders()
    {
        $orders = Order::with('user','items.item')->latest()->get();
        return view('items.manageorder', compact('orders'));
    }

    // Admin: Update Order Status
    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();
        return back()->with('success','Order status updated!');
    }
    public function adminViewOrder($id)
{
    $order = Order::with('items.item', 'user')->findOrFail($id);

    return view('items.view', compact('order'));
}

}
