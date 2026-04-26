extends('layouts.app')

@section('title', 'Cart Checkout')

@section('content')
<div class="container my-5">
    <div class="row">
        <!-- Main Checkout Content -->
        <div class="col-md-8">
            <h1 class="mb-4">
                <i class="fas fa-shopping-cart"></i> Checkout
            </h1>

            <!-- Display Validation Errors -->
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <h4 class="alert-heading"><i class="fas fa-exclamation-circle"></i> Errors</h4>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Cart Items Review -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-list"></i> Order Items</h5>
                </div>
                <div class="card-body">
                    @if (!empty($cartItems) && count($cartItems) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-end">Price</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cartItems as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if (!empty($item['image']))
                                                        <img src="{{ $item['image'] }}" 
                                                             alt="{{ $item['name'] }}" 
                                                             class="img-thumbnail me-3" 
                                                             width="60" height="60"
                                                             onerror="this.src='"'"'https://via.placeholder.com/60'"'"'">
                                                    @else
                                                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center me-3" 
                                                             style="width: 60px; height: 60px;">
                                                            <i class="fas fa-image"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <h6 class="mb-0 fw-bold">{{ $item['"'"'name'"'"'] }}</h6>
                                                        @if (!empty($item['sku']))
                                                            <small class="text-muted">SKU: {{ $item['sku'] }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-info">{{ $item['quantity'] }}</span>
                                            </td>
                                            <td class="text-end">
                                                ${{ number_format($item['price'], 2) }}
                                            </td>
                                            <td class="text-end fw-bold">
                                                ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-warning" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> Your cart is empty.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Delivery Information Form -->
            <form action="{{ route('"'"'checkout.store'"'"') }}" method="POST" id="checkoutForm">
                @csrf
                
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-truck"></i> Delivery Information</h5>
                    </div>
                    <div class="card-body">
                        <!-- Customer Name -->
                        <div class="mb-3">
                            <label for="customer_name" class="form-label">
                                <i class="fas fa-user"></i> Full Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('"'"'customer_name'"'"') is-invalid @enderror" 
                                   id="customer_name" 
                                   name="customer_name" 
                                   value="{{ old('"'"'customer_name'"'"', auth()->user()->name ?? '"'"''"'"') }}"
                                   placeholder="Enter your full name"
                                   required>
                            @error('"'"'customer_name'"'"')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="mb-3">
                            <label for="phone" class="form-label">
                                <i class="fas fa-phone"></i> Phone Number <span class="text-danger">*</span>
                            </label>
                            <input type="tel" 
                                   class="form-control @error('"'"'phone'"'"') is-invalid @enderror" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('"'"'phone'"'"', auth()->user()->phone ?? '"'"''"'"') }}"
                                   placeholder="e.g., +1 (555) 123-4567"
                                   required>
                            @error('"'"'phone'"'"')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Address -->
                        <div class="mb-3">
                            <label for="address" class="form-label">
                                <i class="fas fa-map-marker-alt"></i> Delivery Address <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('"'"'address'"'"') is-invalid @enderror" 
                                      id="address" 
                                      name="address" 
                                      rows="3" 
                                      placeholder="Enter your complete delivery address (Street, City, State, ZIP)"
                                      required>{{ old('"'"'address'"'"', auth()->user()->address ?? '"'"''"'"') }}</textarea>
                            @error('"'"'address'"'"')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Additional Notes (Optional) -->
                        <div class="mb-3">
                            <label for="notes" class="form-label">
                                <i class="fas fa-sticky-note"></i> Additional Instructions (Optional)
                            </label>
                            <textarea class="form-control" 
                                      id="notes" 
                                      name="notes" 
                                      rows="2" 
                                      placeholder="e.g., Leave at front door, deliver after 5 PM, etc.">{{ old('"'"'notes'"'"') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Terms and Conditions -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="fas fa-file-contract"></i> Terms & Conditions</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3" style="max-height: 200px; overflow-y: auto; border: 1px solid #dee2e6; padding: 12px; border-radius: 4px; background-color: #f8f9fa;">
                            <h6>Terms of Service</h6>
                            <p class="small">By placing this order, you agree to our terms and conditions. Please review our complete terms of service before checkout. We ensure secure payment processing and timely delivery. Your information is protected and will not be shared with third parties.</p>
                            <h6>Return Policy</h6>
                            <p class="small">Products can be returned within 30 days of purchase in original condition. Return shipping may apply for non-defective items.</p>
                            <h6>Privacy Policy</h6>
                            <p class="small">Your personal information is kept confidential and secure. For more details, please visit our privacy policy page.</p>
                        </div>

                        <div class="form-check">
                            <input type="checkbox" 
                                   class="form-check-input @error('"'"'terms_accepted'"'"') is-invalid @enderror" 
                                   id="terms_accepted" 
                                   name="terms_accepted" 
                                   value="1"
                                   {{ old('"'"'terms_accepted'"'"') ? '"'"'checked'"'"' : '"'"''"'"' }}
                                   required>
                            <label class="form-check-label" for="terms_accepted">
                                I agree to the <strong>Terms and Conditions</strong> and <strong>Privacy Policy</strong> <span class="text-danger">*</span>
                            </label>
                            @error('"'"'terms_accepted'"'"')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-credit-card"></i> Payment Method</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-2">
                            <input type="radio" 
                                   class="form-check-input" 
                                   id="payment_method_card" 
                                   name="payment_method" 
                                   value="card"
                                   {{ old('"'"'payment_method'"'"', '"'"'card'"'"') === '"'"'card'"'"' ? '"'"'checked'"'"' : '"'"''"'"' }}>
                            <label class="form-check-label" for="payment_method_card">
                                <i class="fas fa-credit-card"></i> Credit/Debit Card
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input type="radio" 
                                   class="form-check-input" 
                                   id="payment_method_transfer" 
                                   name="payment_method" 
                                   value="transfer"
                                   {{ old('"'"'payment_method'"'"') === '"'"'transfer'"'"' ? '"'"'checked'"'"' : '"'"''"'"' }}>
                            <label class="form-check-label" for="payment_method_transfer">
                                <i class="fas fa-university"></i> Bank Transfer
                            </label>
                        </div>
                        <div class="form-check">
                            <input type="radio" 
                                   class="form-check-input" 
                                   id="payment_method_cod" 
                                   name="payment_method" 
                                   value="cod"
                                   {{ old('"'"'payment_method'"'"') === '"'"'cod'"'"' ? '"'"'checked'"'"' : '"'"''"'"' }}>
                            <label class="form-check-label" for="payment_method_cod">
                                <i class="fas fa-money-bill"></i> Cash on Delivery
                            </label>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Order Summary Sidebar -->
        <div class="col-md-4">
            <div class="card shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-clipboard-list"></i> Order Summary</h5>
                </div>
                <div class="card-body">
                    <!-- Items Count -->
                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                        <span>Items Count:</span>
                        <span class="badge bg-primary fs-6">
                            @php
                                $itemCount = collect($cartItems ?? [])->sum('"'"'quantity'"'"') ?? 0;
                            @endphp
                            {{ $itemCount }}
                        </span>
                    </div>

                    <!-- Subtotal -->
                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                        <span>Subtotal:</span>
                        <span>
                            @php
                                $subtotal = collect($cartItems ?? [])->sum(function($item) {
                                    return $item['"'"'price'"'"'] * $item['"'"'quantity'"'"'];
                                }) ?? 0;
                            @endphp
                            ${{ number_format($subtotal, 2) }}
                        </span>
                    </div>

                    <!-- Shipping Cost -->
                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                        <span>
                            <i class="fas fa-shipping-fast"></i> Shipping:
                        </span>
                        <span>
                            @php
                                $shipping = $shippingCost ?? 10.00;
                            @endphp
                            ${{ number_format($shipping, 2) }}
                        </span>
                    </div>

                    <!-- Tax (if applicable) -->
                    @if (!empty($taxRate) && $taxRate > 0)
                        <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                            <span>Tax ({{ $taxRate }}%):</span>
                            <span>
                                @php
                                    $tax = ($subtotal * $taxRate) / 100;
                                @endphp
                                ${{ number_format($tax, 2) }}
                            </span>
                        </div>
                    @endif

                    <!-- Grand Total -->
                    <div class="d-flex justify-content-between mb-4 pt-3">
                        <span class="h5 fw-bold">Grand Total:</span>
                        <span class="h5 fw-bold text-success">
                            @php
                                $tax = !empty($taxRate) ? ($subtotal * $taxRate) / 100 : 0;
                                $grandTotal = $subtotal + $shipping + $tax;
                            @endphp
                            ${{ number_format($grandTotal, 2) }}
                        </span>
                    </div>

                    <!-- Shipping Info -->
                    <div class="alert alert-info mb-4" role="alert">
                        <h6 class="alert-heading mb-2">
                            <i class="fas fa-info-circle"></i> Shipping Information
                        </h6>
                        <small>
                            <p class="mb-1"><strong>Estimated Delivery:</strong> 3-5 Business Days</p>
                            <p class="mb-1"><strong>Tracking:</strong> You'"'"'ll receive tracking info via email</p>
                            <p class="mb-0"><strong>Free Shipping:</strong> On orders over $50</p>
                        </small>
                    </div>

                    <!-- Secure Payment Badge -->
                    <div class="text-center mb-3">
                        <small class="text-muted">
                            <i class="fas fa-lock text-success"></i> Secure Payment Processing
                        </small>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            form="checkoutForm" 
                            class="btn btn-success btn-lg w-100 fw-bold"
                            @if (empty($cartItems) || count($cartItems) === 0) disabled @endif>
                        <i class="fas fa-check-circle"></i> Place Order
                    </button>

                    <!-- Continue Shopping Link -->
                    <a href="{{ route('"'"'shop'"'"') ?? '"'"'#'"'"' }}" class="btn btn-outline-secondary btn-sm w-100 mt-2">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border: none;
        border-radius: 8px;
    }

    .card-header {
        border-radius: 8px 8px 0 0 !important;
        padding: 15px 20px;
    }

    .table-hover tbody tr:hover {
        background-color: #f5f5f5;
    }

    .sticky-top {
        z-index: 100;
    }

    .btn-group-vertical .btn {
        border-radius: 6px;
        margin-bottom: 8px;
    }

    .form-control:focus,
    .form-check-input:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .is-invalid {
        border-color: #dc3545 !important;
    }

    .invalid-feedback {
        color: #dc3545;
        font-size: 0.875em;
        margin-top: 0.25rem;
    }

    @media (max-width: 768px) {
        .sticky-top {
            position: static !important;
            margin-top: 30px;
        }
    }
</style>
@endsection

