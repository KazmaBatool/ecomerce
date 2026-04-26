@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="fas fa-credit-card"></i> Checkout</h2>
        <p class="text-muted mb-0">Complete your order for <strong>{{ $product->name }}</strong>.</p>
    </div>
    <a href="/products/{{ $product->id }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Product</a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card p-4">
            <h4>Order Details</h4>
            <div class="mb-3">
                <strong>Product:</strong> {{ $product->name }}
            </div>
            <div class="mb-3">
                <strong>Price:</strong> Rs {{ number_format($product->price, 2) }}
            </div>
            <div class="mb-3">
                <strong>Available stock:</strong> {{ $product->stock }}</div>

            <form method="POST" action="/order">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                @if($errors->any())
                    <div class="alert alert-danger mb-3">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success mb-3">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required>
                    @error('customer_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="4" required>{{ old('address') }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', 1) }}" min="1" max="{{ $product->stock }}" required>
                    @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-success w-100">
                    <i class="fas fa-check-circle"></i> Place Order Now
                </button>
            </form>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4 bg-light">
            <h5 class="mb-3">Need help?</h5>
            <p class="text-muted">If you have questions before ordering, please visit our contact page and send a message.</p>
            <a href="/contact" class="btn btn-primary w-100"><i class="fas fa-envelope"></i> Contact Support</a>
        </div>
    </div>
</div>
@endsection
