@extends('layouts.app')

@section('title', 'Order Confirmation - LaraShop')

@section('content')
    <!-- Success Alert -->
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center gap-3">
            <div style="font-size: 2rem;">✓</div>
            <div>
                <strong>Order Placed Successfully!</strong>
                <p class="mb-0">Thank you for your purchase. Your order has been confirmed and will be processed shortly.</p>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

    <!-- Order Summary Card -->
    <div class="order-summary mb-4">
        <h4 class="mb-4">📦 Order Details</h4>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="mb-3">
                    <strong class="text-muted d-block small">Order ID</strong>
                    <span class="h5">#{{ $order->id }}</span>
                </div>
                <div class="mb-3">
                    <strong class="text-muted d-block small">Customer Name</strong>
                    <span>{{ $order->customer_name }}</span>
                </div>
                <div class="mb-3">
                    <strong class="text-muted d-block small">Email</strong>
                    <span>{{ $order->email }}</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <strong class="text-muted d-block small">Order Date</strong>
                    <span>{{ $order->created_at->format('M d, Y \a\t h:i A') }}</span>
                </div>
                <div class="mb-3">
                    <strong class="text-muted d-block small">Status</strong>
                    <span class="badge bg-success">Confirmed</span>
                </div>
            </div>
        </div>

        <!-- Shipping Address -->
        <div class="mb-4 p-3 bg-light rounded">
            <strong class="text-muted d-block small mb-2">Shipping Address</strong>
            <p class="mb-0">{{ $order->shipping_address }}</p>
        </div>
    </div>

    <!-- Order Items Table -->
    <div class="order-summary mb-4">
        <h5 class="mb-4">Order Items</h5>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Product</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Unit Price</th>
                        <th scope="col">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orderItems as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->product_name }}</strong>
                            </td>
                            <td>{{ $item->quantity }}</td>
                            <td>${{ number_format($item->unit_price, 2) }}</td>
                            <td><strong>${{ number_format($item->unit_price * $item->quantity, 2) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Order Total -->
        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
            <div style="width: 300px;">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <strong>${{ number_format($order->total_price, 2) }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                    <span>Shipping:</span>
                    <strong>Free</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="h5">Grand Total:</span>
                    <span class="h5" style="color: #28a745;"><strong>${{ number_format($order->total_price, 2) }}</strong></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="d-grid gap-2">
                <a href="/" class="btn btn-primary btn-lg">
                    🛍 Continue Shopping
                </a>
            </div>
        </div>
    </div>

    <!-- Additional Information -->
    <div class="alert alert-info mt-4">
        <strong>📧 Confirmation Email:</strong> A detailed order confirmation has been sent to <strong>{{ $order->email }}</strong>
    </div>
@endsection
