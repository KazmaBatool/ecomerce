@extends('layout')

@section('content')
<div class="py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Curated Collections</h2>
            <p class="text-muted mb-0">Handpicked fashion edits inspired by modern Pakistani street style.</p>
        </div>
        <a href="/products" class="btn btn-outline-dark">Shop All</a>
    </div>

    @foreach($collections as $title => $items)
        <div class="mb-5">
            <h4 class="fw-bold mb-3">{{ $title }}</h4>
            <div class="row g-4">
                @forelse($items as $product)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <img src="{{ $product->image_url }}" class="card-img-top rounded-top-4" style="height: 280px; object-fit: cover;" alt="{{ $product->name }}">
                            <div class="card-body d-flex flex-column">
                                <h6 class="fw-bold">{{ $product->name }}</h6>
                                <p class="text-muted small">{{ \Illuminate\Support\Str::limit($product->description, 70) }}</p>
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <span class="fw-bold">PKR {{ number_format($product->price, 0) }}</span>
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-dark">View</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-secondary mb-0">No products available in this collection yet.</div>
                    </div>
                @endforelse
            </div>
        </div>
    @endforeach
</div>
@endsection
