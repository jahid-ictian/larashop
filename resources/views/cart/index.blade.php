@extends('layouts.app')

@section('title', 'Shopping Cart - LaraShop')

@section('content')
    <div class="mb-4">
        <h1 class="h2 mb-2">🛒 Shopping Cart</h1>
        <p class="text-muted">Review your items before checkout</p>
    </div>

    @if (empty($cart))
        <!-- Empty Cart State -->
        <div class="empty-cart">
            <div class="empty-cart-icon">🛒</div>
            <h3 class="mb-3">Your cart is empty</h3>
            <p class="text-muted mb-4">Start shopping and add products to your cart</p>
            <a href="/" class="btn btn-primary btn-lg">
                Continue Shopping
            </a>
        </div>
    @else
        <div class="table-responsive order-summary mb-4">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Product</th>
                        <th scope="col">Price</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Total</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cart as $productId => $item)
                        <tr>
                            <!-- Product Image & Name -->
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" 
                                         style="width: 60px; height: 60px; object-fit: cover; border-radius: 0.5rem;">
                                    <div>
                                        <strong>{{ $item['name'] }}</strong>
                                    </div>
                                </div>
                            </td>

                            <!-- Unit Price -->
                            <td>${{ number_format($item['price'], 2) }}</td>

                            <!-- Quantity Controls -->
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <!-- Decrease Button -->
                                    <form action="{{ route('cart.decrease', $productId) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger btn-action">−</button>
                                    </form>

                                    <!-- Quantity Display -->
                                    <span class="badge bg-light text-dark" style="font-size: 1rem; min-width: 2rem; display: block; text-align: center;">
                                        {{ $item['quantity'] }}
                                    </span>

                                    <!-- Increase Button -->
                                    <form action="{{ route('cart.increase', $productId) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success btn-action">+</button>
                                    </form>
                                </div>
                            </td>

                            <!-- Line Total -->
                            <td>
                                <strong>${{ number_format($item['price'] * $item['quantity'], 2) }}</strong>
                            </td>

                            <!-- Remove Button -->
                            <td>
                                <form action="{{ route('cart.remove', $productId) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger btn-action">🗑 Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Cart Summary -->
        <div class="row">
            <div class="col-md-6 offset-md-6">
                <div class="order-summary">
                    <h5 class="mb-4">Order Summary</h5>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <span>Subtotal:</span>
                        <strong>${{ number_format($subtotal, 2) }}</strong>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-4 pb-3 border-bottom">
                        <span>Shipping:</span>
                        <strong>Free</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-4">
                        <span class="h5">Total:</span>
                        <span class="h5" style="color: #28a745;"><strong>${{ number_format($subtotal, 2) }}</strong></span>
                    </div>

                    <!-- Checkout Button -->
                    <a href="/checkout" class="btn btn-success w-100 mb-2" style="padding: 0.75rem;">
                        ✓ Proceed to Checkout
                    </a>

                    <!-- Continue Shopping Link -->
                    <a href="/" class="btn btn-outline-primary w-100">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    @endif
@endsection
