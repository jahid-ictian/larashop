@extends('layouts.app')

@section('title', 'Products - LaraShop')

@section('content')
    <div class="mb-4">
        <h1 class="h2 mb-4">🏪 Our Products</h1>
        <p class="text-muted">Browse our collection of premium products</p>
    </div>

    <div class="row g-4">
        @foreach ($products as $product)
            <div class="col-md-6 col-lg-4">
                <div class="card product-card h-100">
                    <!-- Product Image -->
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="card-img-top product-image">

                    <!-- Card Body -->
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted flex-grow-1">{{ Str::limit($product->description, 100) }}</p>

                        <!-- Price -->
                        <div class="mb-3">
                            <span class="price">${{ number_format($product->price, 2) }}</span>
                        </div>

                        <!-- Stock Badge -->
                        <div class="mb-3">
                            @if ($product->stock_quantity > 10)
                                <span class="badge bg-success stock-badge">
                                    ✓ In Stock ({{ $product->stock_quantity }})
                                </span>
                            @elseif ($product->stock_quantity > 3)
                                <span class="badge bg-warning stock-badge">
                                    ⚠ Limited Stock ({{ $product->stock_quantity }})
                                </span>
                            @else
                                <span class="badge bg-danger stock-badge">
                                    ❌ Almost Out ({{ $product->stock_quantity }})
                                </span>
                            @endif
                        </div>

                        <!-- Add to Cart Button -->
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-auto">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100" 
                                @if ($product->stock_quantity == 0) disabled @endif>
                                🛒 Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
