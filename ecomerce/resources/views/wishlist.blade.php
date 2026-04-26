@extends('layout')
@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-6">Wishlist</h1>
    <div class="bg-white rounded-lg shadow p-6">
        @if(empty($wishlist))
            <p>Your wishlist is empty.</p>
        @else
            <table class="min-w-full mb-6">
                <thead>
                    <tr>
                        <th class="text-left py-2">Product</th>
                        <th class="text-left py-2">Price</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($wishlist as $item)
                        <tr>
                            <td class="py-2 flex items-center gap-3">
                                <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="w-12 h-12 object-cover rounded">
                                <span>{{ $item['name'] }}</span>
                            </td>
                            <td class="py-2">Rs {{ number_format($item['price'], 2) }}</td>
                            <td class="py-2">
                                <button class="bg-red-500 text-white px-3 py-1 rounded remove-wishlist-item-btn" data-product-id="{{ $item['id'] }}">Remove</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <form method="POST" action="/wishlist/clear">
                @csrf
                <button class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400 transition">Clear Wishlist</button>
            </form>
        @endif
    </div>
</div>
@endsection