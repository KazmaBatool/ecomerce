@extends('layout')

@section('content')
<div class="py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h2 class="fw-bold mb-1">Fashion Products</h2>
            <p class="text-muted mb-0">Browse women, men, and kids wear with real catalog photos.</p>
        </div>
        <a href="/" class="btn btn-outline-secondary">Home</a>
    </div>

    <form action="/products" method="GET" class="row g-3 mb-4">
        <div class="col-lg-5">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by name or description..." class="form-control">
        </div>
        <div class="col-lg-3">
            <select name="category" class="form-select">
                <option value="">All Categories</option>
                @foreach(['women' => 'Women', 'men' => 'Men', 'kids' => 'Kids', 'festive' => 'Festive', 'formal' => 'Formal', 'pret' => 'Pret'] as $key => $label)
                    <option value="{{ $key }}" @selected(request('category') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-2">
            <select name="sort" class="form-select">
                <option value="latest" @selected(request('sort', 'latest') === 'latest')>Latest</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Price low to high</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Price high to low</option>
            </select>
        </div>
        <div class="col-lg-2 d-grid">
            <button class="btn btn-dark">Apply</button>
        </div>
    </form>

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <img src="{{ $product->image_url }}" class="card-img-top rounded-top-4" style="height: 280px; object-fit: cover;" alt="{{ $product->name }}">
                    <div class="card-body d-flex flex-column">
                        <h6 class="fw-bold">{{ $product->name }}</h6>
                        <p class="text-muted small">{{ \Illuminate\Support\Str::limit($product->description, 78) }}</p>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold">PKR {{ number_format($product->price, 0) }}</span>
                            <span class="badge bg-{{ $product->stock > 0 ? 'success' : 'danger' }}">{{ $product->stock > 0 ? 'In stock' : 'Sold out' }}</span>
                        </div>
                        <div class="mt-auto d-grid gap-2">
                            @auth
                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-outline-dark w-100" @disabled($product->stock <= 0)>Add to Cart</button>
                                </form>
                            @endauth
                            <a href="/products/{{ $product->id }}" class="btn btn-dark w-100">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-5">
                No products available yet.
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection