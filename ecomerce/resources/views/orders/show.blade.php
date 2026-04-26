@extends('layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-receipt"></i> Order Details</h2>
    <a href="/orders" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Back to Orders</a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card p-4 mb-4">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="text-muted">Order ID</h5>
                    <p class="h5"><strong>#{{ $order->id }}</strong></p>
                </div>
                <div class="col-md-6">
                    <h5 class="text-muted">Status</h5>
                    @php
                        $statusColors = [
                            'pending' => 'warning',
                            'confirmed' => 'info',
                            'shipped' => 'primary',
                            'complete' => 'success',
                            'cancelled' => 'danger'
                        ];
                    @endphp
                    <p class="h5">
                        <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }} p-2">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-6">
                    <h5 class="text-muted">Product Name</h5>
                    <p class="h5">{{ $order->product_name }}</p>
                </div>
                <div class="col-md-6">
                    <h5 class="text-muted">Quantity</h5>
                    <p class="h5">{{ $order->quantity }} units</p>
                </div>
            </div>

            @if($order->items->count())
                <hr>
                <div class="mb-3">
                    <h5 class="text-muted">Order Items</h5>
                    <ul class="list-group">
                        @foreach($order->items as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $item->product?->name ?? 'Product' }}</strong>
                                    <div class="small text-muted">Qty: {{ $item->quantity }}</div>
                                </div>
                                <span class="badge bg-secondary">Rs {{ number_format($item->price, 2) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <hr>
            <div class="row">
                <div class="col-md-6">
                    <h5 class="text-muted">Order Date</h5>
                    <p class="h5">{{ $order->created_at->format('F d, Y') }}</p>
                </div>
                <div class="col-md-6">
                    <h5 class="text-muted">Last Updated</h5>
                    <p class="h5">{{ $order->updated_at->format('F d, Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4">
            <h5 class="mb-3">Order Actions</h5>
            <form method="POST" action="/orders/{{ $order->id }}">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger w-100" onclick="return confirm('Are you sure you want to delete this order?')">
                    <i class="fas fa-trash"></i> Delete Order
                </button>
            </form>
            <a href="/orders" class="btn btn-secondary w-100 mt-2">
                <i class="fas fa-list"></i> All Orders
            </a>
        </div>

        <div class="card p-4 mt-4">
            <h5>Customer Info</h5>
            <p class="text-muted mb-2">Placed by:</p>
            <p class="h6 mb-0">{{ $order->user->name }}</p>
            <p class="small text-muted">{{ $order->user->email }}</p>
        </div>
    </div>
</div>

@endsection
