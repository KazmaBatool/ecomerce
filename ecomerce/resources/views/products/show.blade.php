


@extends('layout')

@section('content')
<div class="py-3">
    @php
        $imageUrl = $product->image_url ?: 'https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=1000&q=80';
        $description = $product->description ?: 'Premium quality clothing designed for comfort, style, and everyday wear.';
    @endphp
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="rounded-4 overflow-hidden">
                <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-100" style="height: 560px; object-fit: cover;" onerror="this.src='https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=1000&q=80';">
            </div>
            <div class="row g-3 mt-2">
                @foreach([1,2,3] as $thumb)
                    <div class="col-4">
                        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-100 rounded-3" style="height: 130px; object-fit: cover;" onerror="this.src='https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=1000&q=80';">
                    </div>
                @endforeach
            </div>
        </div>
        <div class="col-lg-6">
            <span class="badge text-bg-danger mb-2">Best Seller</span>
            <h1 class="fw-bold mb-2">{{ $product->name }}</h1>
            <div class="h4 fw-bold mb-3">PKR {{ number_format($product->price, 0) }}</div>
            <p class="text-muted">{{ $description }}</p>

            <div class="d-flex gap-2 mb-3">
                <span class="badge bg-light text-dark border">Free Delivery</span>
                <span class="badge bg-light text-dark border">Original Brand</span>
                <span class="badge bg-light text-dark border">{{ $product->stock }} in stock</span>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Select Size</label>
                <div class="d-flex flex-wrap gap-2">
                    @foreach(['XS','S','M','L','XL'] as $size)
                        <button type="button" class="btn btn-outline-secondary btn-sm">{{ $size }}</button>
                    @endforeach
                </div>
            </div>

            <div class="d-grid gap-2">
                @if($product->stock <= 0)
                    <div class="alert alert-danger mb-0">This product is currently out of stock.</div>
                @else
                    @auth
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-dark btn-lg w-100">Add to Cart</button>
                        </form>
                        <form action="{{ route('wishlist.add', $product->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-outline-dark btn-lg w-100">Add to Wishlist</button>
                        </form>
                    @else
                        <div class="alert alert-warning mb-0">Please <a href="/login">login</a> to continue shopping.</div>
                    @endauth
                @endif
                <a href="/products" class="btn btn-light border btn-lg">Back to Products</a>
            </div>

            <hr class="my-4">
            <h6 class="fw-bold">Delivery & Returns</h6>
            <p class="text-muted mb-1">Delivered in 2-4 working days across Pakistan.</p>
            <p class="text-muted mb-0">Returns accepted within 7 days in original condition.</p>
        </div>
    </div>
</div>
@endsection
