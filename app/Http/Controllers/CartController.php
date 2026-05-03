<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display the shopping cart.
     */
    public function index(): View
    {
        $cart = session('cart', []);
        $subtotal = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        return view('cart.index', compact('cart', 'subtotal'));
    }

    /**
     * Add a product to the cart.
     */
    public function add(Product $product): RedirectResponse
    {
        $cart = session('cart', []);

        // Check if product already in cart
        if (isset($cart[$product->id])) {
            // Increment quantity if not exceeding stock
            if ($cart[$product->id]['quantity'] < $product->stock_quantity) {
                $cart[$product->id]['quantity']++;
            } else {
                return redirect()->back()->with('error', 'Cannot add more items. Stock limit reached.');
            }
        } else {
            // Add new product to cart
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image,
            ];
        }

        session(['cart' => $cart]);
        return redirect()->back()->with('success', "{$product->name} added to cart!");
    }

    /**
     * Increase quantity of a product in the cart.
     */
    public function increase($productId): RedirectResponse
    {
        $cart = session('cart', []);

        if (isset($cart[$productId])) {
            $product = Product::find($productId);

            // Check stock limit
            if ($cart[$productId]['quantity'] < $product->stock_quantity) {
                $cart[$productId]['quantity']++;
                session(['cart' => $cart]);
                return redirect('/cart')->with('success', 'Quantity increased!');
            } else {
                return redirect('/cart')->with('error', 'Stock limit reached.');
            }
        }

        return redirect('/cart');
    }

    /**
     * Decrease quantity of a product in the cart.
     */
    public function decrease($productId): RedirectResponse
    {
        $cart = session('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity']--;

            // Remove item if quantity reaches 0
            if ($cart[$productId]['quantity'] <= 0) {
                unset($cart[$productId]);
                session(['cart' => $cart]);
                return redirect('/cart')->with('success', 'Item removed from cart!');
            }

            session(['cart' => $cart]);
            return redirect('/cart')->with('success', 'Quantity decreased!');
        }

        return redirect('/cart');
    }

    /**
     * Remove a product from the cart.
     */
    public function remove($productId): RedirectResponse
    {
        $cart = session('cart', []);

        if (isset($cart[$productId])) {
            $productName = $cart[$productId]['name'];
            unset($cart[$productId]);
            session(['cart' => $cart]);
            return redirect('/cart')->with('success', "{$productName} removed from cart!");
        }

        return redirect('/cart');
    }
}
