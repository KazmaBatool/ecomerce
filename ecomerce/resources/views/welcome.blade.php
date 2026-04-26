@extends('layout')

@section('content')
<div class="row g-4">
    <div class="col-lg-3">
        <div class="border rounded-4 p-3 h-100">
            <h6 class="fw-bold mb-3">Shop By Category</h6>
            <div class="list-group list-group-flush">
                <a href="/products?category=women" class="list-group-item list-group-item-action border-0 px-0">Women</a>
                <a href="/products?category=men" class="list-group-item list-group-item-action border-0 px-0">Men</a>
                <a href="/products?category=kids" class="list-group-item list-group-item-action border-0 px-0">Kids</a>
                <a href="/products?category=festive" class="list-group-item list-group-item-action border-0 px-0">Festive Wear</a>
                <a href="/products?category=pret" class="list-group-item list-group-item-action border-0 px-0">Pret</a>
                <a href="/products?category=formal" class="list-group-item list-group-item-action border-0 px-0">Formal</a>
                <a href="/products?category=eid" class="list-group-item list-group-item-action border-0 px-0">Eid Collection</a>
                <a href="/collections" class="list-group-item list-group-item-action border-0 px-0 fw-semibold text-danger">View Collections</a>
            </div>
        </div>
    </div>

    <div class="col-lg-9">
        <div class="position-relative rounded-4 overflow-hidden mb-4" style="min-height: 290px;">
            <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1600&q=80" class="w-100 h-100 object-fit-cover position-absolute top-0 start-0" alt="Women Festive Wear">
            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(90deg, rgba(0,0,0,.45) 0%, rgba(0,0,0,.05) 70%);"></div>
            <div class="position-relative text-white p-4 p-md-5">
                <span class="badge text-bg-light text-dark mb-3">New Festive Drop</span>
                <h1 class="display-5 fw-bold">Women Festive Wear</h1>
                <p class="col-md-7">Discover embroidered outfits, premium fabrics, and ready-to-wear looks inspired by your reference style.</p>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="/products" class="btn btn-light btn-lg">View Products</a>
                    <a href="/collections" class="btn btn-outline-light btn-lg">Explore Collections</a>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0">Shop Our Stores</h3>
            <a href="/products" class="text-decoration-none">View all</a>
        </div>
        <div class="row g-3 mb-4">
            @foreach([
                ['Women','https://images.unsplash.com/photo-1495385794356-15371f348c31?auto=format&fit=crop&w=500&q=80','women'],
                ['Men','https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=500&q=80','men'],
                ['Kids','https://images.unsplash.com/photo-1503919545889-aef636e10ad4?auto=format&fit=crop&w=500&q=80','kids'],
                ['West','https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=500&q=80','pret'],
                ['Jewelry','https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=500&q=80','formal'],
                ['Retail','https://images.unsplash.com/photo-1617137968427-85924c800a22?auto=format&fit=crop&w=500&q=80','new']
            ] as $store)
                <div class="col-md-4 col-lg-2 col-6">
                    <a href="/products?category={{ $store[2] }}" class="text-decoration-none text-dark">
                        <div class="text-center">
                            <img src="{{ $store[1] }}" class="rounded-4 mb-2 w-100" style="height: 120px; object-fit: cover;" alt="{{ $store[0] }}">
                            <div class="fw-semibold">{{ $store[0] }}</div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">Trending This Week</h3>
        <a href="/products" class="text-decoration-none">View all products <i class="fas fa-chevron-right"></i></a>
    </div>
    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <img src="{{ $product->image_url ?: 'https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=1000&q=80' }}" class="card-img-top rounded-top-4" style="height: 270px; object-fit: cover;" alt="{{ $product->name }}" onerror="this.src='https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=1000&q=80';">
                    <div class="card-body d-flex flex-column">
                        <h6 class="fw-bold">{{ $product->name }}</h6>
                        <p class="text-muted small mb-2">{{ \Illuminate\Support\Str::limit($product->description ?: 'Premium quality clothing designed for comfort, style, and everyday wear.', 70) }}</p>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="fw-bold">PKR {{ number_format($product->price, 0) }}</span>
                            <a href="/products/{{ $product->id }}" class="btn btn-sm btn-dark rounded-pill px-3">View</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No featured products available yet.</div>
            </div>
        @endforelse
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-4 text-center border-0 rounded-4 bg-light h-100">
            <h5><i class="fas fa-shipping-fast text-danger"></i></h5>
            <h6>Fast Delivery</h6>
            <p class="text-muted small">Quick processing and reliable shipment for every order.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4 text-center border-0 rounded-4 bg-light h-100">
            <h5><i class="fas fa-rotate-left text-danger"></i></h5>
            <h6>Easy Returns</h6>
            <p class="text-muted small">7-day return window and smooth exchange support.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4 text-center border-0 rounded-4 bg-light h-100">
            <h5><i class="fas fa-shield-heart text-danger"></i></h5>
            <h6>Secure Checkout</h6>
            <p class="text-muted small">100% secure checkout with trusted payment options.</p>
        </div>
    </div>
</div>
@endsection
