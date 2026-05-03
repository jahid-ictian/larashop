@extends('layouts.app')

@section('title', 'Checkout - LaraShop')

@section('content')
    <div class="mb-4">
        <h1 class="h2 mb-2">💳 Checkout</h1>
        <p class="text-muted">Complete your purchase</p>
    </div>

    <div class="row g-4">
        <!-- Order Summary (Left Column) -->
        <div class="col-md-6">
            <div class="order-summary">
                <h5 class="mb-4">Order Summary</h5>

                <!-- Order Items -->
                @foreach ($cart as $item)
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div>
                            <strong>{{ $item['name'] }}</strong>
                            <div class="text-muted small">Qty: {{ $item['quantity'] }}</div>
                        </div>
                        <span>${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                    </div>
                @endforeach

                <!-- Subtotal -->
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <strong>${{ number_format($subtotal, 2) }}</strong>
                </div>

                <div class="d-flex justify-content-between mb-4 pb-3 border-bottom">
                    <span>Shipping:</span>
                    <strong>Free</strong>
                </div>

                <!-- Total -->
                <div class="d-flex justify-content-between">
                    <span class="h5">Total:</span>
                    <span class="h5" style="color: #28a745;"><strong>${{ number_format($subtotal, 2) }}</strong></span>
                </div>
            </div>
        </div>

        <!-- Checkout Form (Right Column) -->
        <div class="col-md-6">
            <div class="checkout-form">
                <h5 class="mb-4">Billing Details</h5>

                <form action="{{ route('checkout.store') }}" method="POST" novalidate>
                    @csrf

                    <!-- Customer Name -->
                    <div class="mb-3">
                        <label for="customer_name" class="form-label">Full Name *</label>
                        <input type="text" class="form-control @error('customer_name') is-invalid @enderror" 
                               id="customer_name" name="customer_name" value="{{ old('customer_name') }}" 
                               placeholder="John Doe" required>
                        @error('customer_name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" 
                               placeholder="john@example.com" required>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Shipping Address -->
                    <div class="mb-4">
                        <label for="shipping_address" class="form-label">Shipping Address *</label>
                        <textarea class="form-control @error('shipping_address') is-invalid @enderror" 
                                  id="shipping_address" name="shipping_address" rows="4" 
                                  placeholder="Enter your complete shipping address..." 
                                  required>{{ old('shipping_address') }}</textarea>
                        @error('shipping_address')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-lg">
                            ✓ Place Order
                        </button>
                        <a href="/cart" class="btn btn-outline-secondary">
                            ← Back to Cart
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
