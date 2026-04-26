@extends('layout')

@section('content')
<div class="bg-gradient-to-r from-blue-600 to-indigo-700 py-16 text-white text-center">
    <h1 class="text-4xl md:text-6xl font-bold mb-4">Welcome to Your Premium Store</h1>
    <p class="text-lg md:text-2xl mb-8">Discover the best products, exclusive offers, and seamless shopping experience.</p>
    <a href="/products" class="inline-block bg-white text-blue-700 font-semibold px-8 py-3 rounded shadow hover:bg-blue-100 transition">Shop Now</a>
</div>

<div class="container mx-auto py-12">
    <h2 class="text-3xl font-bold mb-6 text-center">Featured Products</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        <!-- Example featured product cards -->
        <div class="bg-white rounded-lg shadow-lg p-6 hover:scale-105 transition">
            <img src="https://via.placeholder.com/300" alt="Product" class="w-full h-48 object-cover rounded mb-4">
            <h3 class="text-xl font-semibold mb-2">Product Name</h3>
            <p class="text-gray-600 mb-2">$99.99</p>
            <a href="/products/1" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">View</a>
        </div>
        <div class="bg-white rounded-lg shadow-lg p-6 hover:scale-105 transition">
            <img src="https://via.placeholder.com/300" alt="Product" class="w-full h-48 object-cover rounded mb-4">
            <h3 class="text-xl font-semibold mb-2">Product Name</h3>
            <p class="text-gray-600 mb-2">$79.99</p>
            <a href="/products/2" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">View</a>
        </div>
        <div class="bg-white rounded-lg shadow-lg p-6 hover:scale-105 transition">
            <img src="https://via.placeholder.com/300" alt="Product" class="w-full h-48 object-cover rounded mb-4">
            <h3 class="text-xl font-semibold mb-2">Product Name</h3>
            <p class="text-gray-600 mb-2">$59.99</p>
            <a href="/products/3" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">View</a>
        </div>
    </div>

    <h2 class="text-3xl font-bold mb-6 text-center">Shop by Category</h2>
    <div class="flex flex-wrap justify-center gap-6">
        <!-- Example categories -->
        <a href="/products?category=electronics" class="bg-indigo-100 text-indigo-700 px-6 py-3 rounded-lg font-semibold shadow hover:bg-indigo-200 transition">Electronics</a>
        <a href="/products?category=fashion" class="bg-pink-100 text-pink-700 px-6 py-3 rounded-lg font-semibold shadow hover:bg-pink-200 transition">Fashion</a>
        <a href="/products?category=home" class="bg-green-100 text-green-700 px-6 py-3 rounded-lg font-semibold shadow hover:bg-green-200 transition">Home</a>
        <a href="/products?category=beauty" class="bg-yellow-100 text-yellow-700 px-6 py-3 rounded-lg font-semibold shadow hover:bg-yellow-200 transition">Beauty</a>
    </div>
</div>
@endsection
