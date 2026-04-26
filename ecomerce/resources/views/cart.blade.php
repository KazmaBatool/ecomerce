extends('layout')
@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-6">Shopping Cart</h1>
    <div class="bg-white rounded-lg shadow p-6">
        @if(empty($cart))
            <p class="text-gray-600 text-lg">Your cart is empty.</p>
            <a href="/products" class="mt-4 inline-block bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Continue Shopping</a>
        @else
            <table class="min-w-full mb-6">
                <thead>
                    <tr>
                        <th class="text-left py-2">Product</th>
                        <th class="text-left py-2">Price</th>
                        <th class="text-left py-2">Qty</th>
                        <th class="text-left py-2">Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotal = 0; @endphp
                    @foreach($cart as $item)
                        @php $total = $item['price'] * $item['qty']; $grandTotal += $total; @endphp
                        <tr>
                            <td class="py-2 flex items-center gap-3">
                                <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="w-12 h-12 object-cover rounded">
                                <span>{{ $item['name'] }}</span>
                            </td>
                            <td class="py-2">Rs {{ number_format($item['price'], 2) }}</td>
                            <td class="py-2">{{ $item['qty'] }}</td>
                            <td class="py-2">Rs {{ number_format($total, 2) }}</td>
                            <td class="py-2">
                                <button class="bg-red-500 text-white px-3 py-1 rounded remove-cart-item-btn" data-product-id="{{ $item['id'] }}">Remove</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="flex justify-between items-center mb-6">
                <div class="text-xl font-bold">Grand Total: Rs {{ number_format($grandTotal, 2) }}</div>
            </div>
            <div class="flex gap-3 justify-end">
                <form method="POST" action="/cart/clear" style="display: inline;">
                    @csrf
                    <button class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400 transition">Clear Cart</button>
                </form>
                <a href="{{ route('cart.checkout') }}" class="bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600 transition">Proceed to Checkout</a>
            </div>
        @endif
    </div>
</div>
@endsection
