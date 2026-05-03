<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Display the checkout form.
     */
    public function index(): View
    {
        $cart = session('cart', []);

        // Redirect to home if cart is empty
        if (empty($cart)) {
            return redirect('/')->with('error', 'Your cart is empty!');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        return view('checkout.index', compact('cart', 'subtotal'));
    }

    /**
     * Store the order to the database.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'shipping_address' => 'required|string|min:10',
        ]);

        $cart = session('cart', []);

        // Calculate total price
        $totalPrice = 0;
        foreach ($cart as $item) {
            $totalPrice += $item['price'] * $item['quantity'];
        }

        // Create order
        $order = Order::create([
            'customer_name' => $request->customer_name,
            'email' => $request->email,
            'shipping_address' => $request->shipping_address,
            'total_price' => $totalPrice,
        ]);

        // Create order items
        foreach ($cart as $productId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'product_name' => $item['name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
            ]);
        }

        // Clear cart session
        session()->forget('cart');

        return redirect("/order-confirmation/{$order->id}");
    }

    /**
     * Display order confirmation page.
     */
    public function confirmation(Order $order): View
    {
        $orderItems = $order->orderItems;
        return view('checkout.confirmation', compact('order', 'orderItems'));
    }
}
