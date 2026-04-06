<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\CartItem;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    // Admin - Create New Item
    public function create()
    {
        return view('items.create');
    }

    // Admin - Store Item
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'purchase_rate' => 'nullable|numeric',
            'sale_rate' => 'nullable|numeric',
            'tax' => 'nullable|numeric',
            'net_rate' => 'nullable|numeric',
            'category' => 'nullable|string',
            'quantity' => 'nullable|integer',
            'unit' => 'nullable|string',
            'barcode' => 'nullable|string',
            'pct_code' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('items', 'public');
        }

        Item::create($validated);

        return redirect()->back()->with('success', 'Item Registered Successfully!');
    }

    // Show All Items
    public function index()
    {
        $items = Item::all();
       return view('items.index', [
        'items' => $items
    ]);
    }

    // Edit Item (Admin only)
    public function edit($id)
    {
        $item = Item::findOrFail($id);
        return view('items.edit', compact('item'));
    }

    // Update Item
    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'purchase_rate' => 'nullable|numeric',
            'sale_rate' => 'nullable|numeric',
            'tax' => 'nullable|numeric',
            'net_rate' => 'nullable|numeric',
            'category' => 'nullable|string',
            'quantity' => 'nullable|integer',
            'unit' => 'nullable|string',
            'barcode' => 'nullable|string',
            'pct_code' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($item->image && Storage::disk('public')->exists($item->image)) {
                Storage::disk('public')->delete($item->image);
            }
            $validated['image'] = $request->file('image')->store('items', 'public');
        }

        $item->update($validated);

        return redirect()->route('items.index')->with('success', 'Item updated successfully!');
    }

    // Delete Item
    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Item deleted successfully!');
    }

    // Add to Cart (User-specific)
   public function addToCart($id)
{
    // 1️⃣ Item check karo — agar exist nahi karta to 404 error (Laravel auto handle karega)
    $item = Item::findOrFail($id);

    // 2️⃣ Current logged-in user
    $user = auth()->user();

    // 3️⃣ Check if item already exists in this user's cart
    $existingItem = CartItem::where('item_id', $id)
                            ->where('user_id', $user->id)
                            ->first();

    if ($existingItem) {
        // Agar already hai to sirf quantity +1 kar do (optional but realistic)
        $existingItem->increment('quantity');
        return redirect()->back()->with('info', 'Item quantity increased in your cart!');
    }

    // 4️⃣ Otherwise, naya item create karo
    CartItem::create([
        'user_id' => $user->id,
        'item_id' => $item->id,
        'name' => $item->name,
        'price' => $item->sale_rate ?? 0,
        'image' => $item->image,
        'quantity' => 1, // always start with 1
    ]);

    return redirect()->back()->with('success', 'Item added to your cart!');
}

    // Show Cart (User-specific)
  public function showCart()
{
    $user = auth()->user();

    // Fetch all items in user's cart (with item details)
    $cartItems = CartItem::where('user_id', $user->id)->get();

    // (Optional) Total price calculate
    $total = $cartItems->sum(fn($item) => $item->price * ($item->quantity ?? 1));

    return view('items.cart', compact('cartItems', 'total'));
}

    // Remove Item from Cart
    public function removeFromCart($id)
    {
        $cartItem = CartItem::findOrFail($id);
        $cartItem->delete();

        return redirect()->route('cart.show')->with('success', 'Item removed from cart!');
    }

    // Buy Items (clear user cart)
  //  public function buy()
    //{
        //$user = auth()->user();
      //  CartItem::where('user_id', $user->id)->delete();
        //return back()->with('success', 'Purchase successful!');
    //}

    // Role-based Dashboard
    public function dashboard()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $items = Item::all();
            return view('admin.dashboard', compact('items'));
        } else {
            $items = Item::all();
            return view('items.dashboard', compact('items'));
        }
    }
}
