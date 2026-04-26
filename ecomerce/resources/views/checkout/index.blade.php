@extends('layout')
@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-6 text-center">Checkout</h1>
    <div id="checkout-app" class="max-w-2xl mx-auto">
        <!-- Stepper -->
        <div class="flex justify-between mb-8">
            <div class="flex-1 text-center">
                <div :class="step >= 1 ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-500'" class="w-10 h-10 rounded-full mx-auto flex items-center justify-center font-bold mb-2">1</div>
                <div class="text-xs font-semibold">Shipping</div>
            </div>
            <div class="flex-1 text-center">
                <div :class="step >= 2 ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-500'" class="w-10 h-10 rounded-full mx-auto flex items-center justify-center font-bold mb-2">2</div>
                <div class="text-xs font-semibold">Summary</div>
            </div>
            <div class="flex-1 text-center">
                <div :class="step >= 3 ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-500'" class="w-10 h-10 rounded-full mx-auto flex items-center justify-center font-bold mb-2">3</div>
                <div class="text-xs font-semibold">Payment</div>
            </div>
            <div class="flex-1 text-center">
                <div :class="step >= 4 ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-500'" class="w-10 h-10 rounded-full mx-auto flex items-center justify-center font-bold mb-2">4</div>
                <div class="text-xs font-semibold">Confirmation</div>
            </div>
        </div>

        <!-- Step 1: Shipping Address -->
        <form id="shipping-form" class="space-y-4" style="display:none;">
            <div>
                <label class="block font-semibold mb-1">Full Name</label>
                <input type="text" name="customer_name" class="w-full border rounded px-4 py-2" required>
            </div>
            <div>
                <label class="block font-semibold mb-1">Phone</label>
                <input type="text" name="phone" class="w-full border rounded px-4 py-2" required>
            </div>
            <div>
                <label class="block font-semibold mb-1">Address</label>
                <textarea name="address" class="w-full border rounded px-4 py-2" required></textarea>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">Continue</button>
        </form>

        <!-- Step 2: Order Summary -->
        <div id="summary-step" style="display:none;">
            <h2 class="text-xl font-bold mb-4">Order Summary</h2>
            <div id="summary-items"></div>
            <button id="to-payment-btn" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition mt-4">Continue to Payment</button>
        </div>

        <!-- Step 3: Payment Method -->
        <div id="payment-step" style="display:none;">
            <h2 class="text-xl font-bold mb-4">Payment Method</h2>
            <div class="space-y-3">
                <label class="flex items-center gap-2">
                    <input type="radio" name="payment_method" value="cod" checked>
                    <span>Cash on Delivery</span>
                </label>
                <label class="flex items-center gap-2 opacity-50 cursor-not-allowed">
                    <input type="radio" name="payment_method" value="online" disabled>
                    <span>Online Payment (Coming Soon)</span>
                </label>
            </div>
            <button id="place-order-btn" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition mt-4">Place Order</button>
        </div>

        <!-- Step 4: Confirmation -->
        <div id="confirmation-step" style="display:none;">
            <h2 class="text-xl font-bold mb-4">Order Placed Successfully!</h2>
            <div id="order-details"></div>
            <a href="/orders" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition mt-4 inline-block">View My Orders</a>
        </div>
    </div>
</div>
<script type="module">
let step = 1;
const cart = @json(session('cart', []));
const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function showStep(n) {
    document.getElementById('shipping-form').style.display = n === 1 ? '' : 'none';
    document.getElementById('summary-step').style.display = n === 2 ? '' : 'none';
    document.getElementById('payment-step').style.display = n === 3 ? '' : 'none';
    document.getElementById('confirmation-step').style.display = n === 4 ? '' : 'none';
}

showStep(step);

// Step 1: Shipping
document.getElementById('shipping-form').onsubmit = function(e) {
    e.preventDefault();
    const form = e.target;
    window.shippingData = {
        customer_name: form.customer_name.value,
        phone: form.phone.value,
        address: form.address.value
    };
    step = 2;
    showStep(step);
    renderSummary();
};

// Step 2: Summary
function renderSummary() {
    let html = `<table class='min-w-full mb-4'><thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th></tr></thead><tbody>`;
    let grandTotal = 0;
    Object.values(cart).forEach(item => {
        let total = item.price * item.qty;
        grandTotal += total;
        html += `<tr><td>${item.name}</td><td>Rs ${item.price.toFixed(2)}</td><td>${item.qty}</td><td>Rs ${total.toFixed(2)}</td></tr>`;
    });
    html += `</tbody></table><div class='text-right font-bold text-lg'>Grand Total: Rs ${grandTotal.toFixed(2)}</div>`;
    document.getElementById('summary-items').innerHTML = html;
}
document.getElementById('to-payment-btn').onclick = function() {
    step = 3;
    showStep(step);
};

// Step 3: Payment
document.getElementById('place-order-btn').onclick = function() {
    const payment_method = document.querySelector('input[name="payment_method"]:checked').value;
    fetch('/order', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            ...window.shippingData,
            payment_method,
            cart: cart
        })
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            step = 4;
            showStep(step);
            document.getElementById('order-details').innerHTML = `<div class='mb-2'>Order ID: <b>${data.order_id}</b></div><div>Total: <b>Rs ${data.total}</b></div>`;
        } else {
            alert(data.message || 'Order failed.');
        }
    });
};
</script>
@endsection