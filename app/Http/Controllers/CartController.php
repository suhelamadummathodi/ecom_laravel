<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Str;

class CartController extends Controller
{
    //
    public function index()
    {
        
        $cartItems = Cart::with('products')->where('user_id', auth()->id())->get();
        return view('cart.index', compact('cartItems'));
    }

    public function update_cart(Request $request)
    {
        print("hiii");
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:0',
        ]);

        // create a new cart if not already exists
        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $request->product_id)
            ->first();
        if ($cartItem) {
            // If it exists, update the quantity
            $cartItem->quantity = $request->quantity;
            
            if ($cartItem->quantity < 1) {
                print("Deleting cart item");
                $cartItem->delete();
                if($cart->items()->count() === 0){
                    print("Deleting cart");
                    $cart->delete();
                }
                return redirect()->route('cart.index')->with('success', 'Product removed from cart.');
            }
            $cartItem->save();
            // Update the total price of the cart
            $cart->total_price = $cart->total();
            $cart->save();
            return redirect()->route('cart.index')->with('success', 'Product quantity updated in cart.');
        }
        $product = Product::find($request->product_id);
        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'price' => $product->price
        ]);
        // Update the total price of the cart
        $cart->total_price = $cart->total();
        $cart->save();
        return redirect()->route('cart.index')->with('success', 'Product added to cart successfully.');
    }

   
    public function checkout(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|max:255',
        ]);

        $cart = Cart::where('user_id', auth()->id())->first();
        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Create the order
        $order = Order::create([
            'user_id' => auth()->id(),
            'order_number' => strtoupper(Str::random(10)), // You can use a better order number logic if needed
            'order_date' => now(),
            'status' => 'pending',
            'shipping_address' => $request->shipping_address,
            'billing_address' => $request->shipping_address, // Or a separate field if collected
            'payment_method' => 'credit_card', // Or collect from user
            'total_price' => $cart->total_price,
        ]);

        // Insert order items
        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->price,
            ]);
        }

        // Clear the cart
        $cart->items()->delete();
        $cart->delete();

        return redirect()->route('orders.index')->with('success', 'Checkout successful. Your order has been placed.');
    }

        
}
