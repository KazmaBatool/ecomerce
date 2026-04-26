@extends('layout')

@section('content')

<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1"><i class="fas fa-tachometer-alt"></i> My Dashboard</h2>
                    <p class="text-muted mb-0">Welcome back, <strong>{{ Auth::user()->name }}</strong>!</p>
                </div>
                <div class="text-end">
                    <p class="text-muted mb-0">Last login: {{ now()->format('M d, Y - H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card p-4 text-center border-primary">
                <h5 class="text-primary mb-3"><i class="fas fa-shopping-bag"></i></h5>
                <h6 class="text-muted">Total Orders</h6>
                <h2 class="text-primary mb-0">
                    @php
                        $orderCount = Auth::user()->orders()->count();
                    @endphp
                    {{ $orderCount }}
                </h2>
                <small class="text-muted">All your orders</small>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card p-4 text-center border-success">
                <h5 class="text-success mb-3"><i class="fas fa-check-circle"></i></h5>
                <h6 class="text-muted">Completed</h6>
                <h2 class="text-success mb-0">
                    @php
                        $completedCount = Auth::user()->orders()->where('status', 'complete')->count();
                    @endphp
                    {{ $completedCount }}
                </h2>
                <small class="text-muted">Delivered orders</small>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card p-4 text-center border-warning">
                <h5 class="text-warning mb-3"><i class="fas fa-hourglass-half"></i></h5>
                <h6 class="text-muted">Pending</h6>
                <h2 class="text-warning mb-0">
                    @php
                        $pendingCount = Auth::user()->orders()->where('status', 'pending')->count();
                    @endphp
                    {{ $pendingCount }}
                </h2>
                <small class="text-muted">In progress</small>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card p-4 text-center border-info">
                <h5 class="text-info mb-3"><i class="fas fa-envelope"></i></h5>
                <h6 class="text-muted">Messages</h6>
                <h2 class="text-info mb-0">
                    @php
                        $contactCount = Auth::user()->contacts()->count();
                    @endphp
                    {{ $contactCount }}
                </h2>
                <small class="text-muted">Conversations with admin</small>
            </div>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab">
                <i class="fas fa-shopping-bag"></i> My Orders
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="messages-tab" data-bs-toggle="tab" data-bs-target="#messages" type="button" role="tab">
                <i class="fas fa-comments"></i> Messages ({{ $contactCount }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings" type="button" role="tab">
                <i class="fas fa-cogs"></i> Settings
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content">
        <!-- Orders Tab -->
        <div class="tab-pane fade show active" id="orders" role="tabpanel">
            <div class="card">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-shopping-bag"></i> Your Orders</h5>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newOrderModal">
                        <i class="fas fa-plus"></i> New Order
                    </button>
                </div>

                @if(Auth::user()->orders()->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Order ID</th>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                    <th>Ordered Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(Auth::user()->orders()->latest()->paginate(10) as $order)
                                    <tr>
                                        <td><strong>#{{ $order->id }}</strong></td>
                                        <td>{{ $order->product_name }}</td>
                                        <td><span class="badge bg-secondary">{{ $order->quantity }}</span></td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'pending' => 'warning',
                                                    'confirmed' => 'info',
                                                    'shipped' => 'primary',
                                                    'complete' => 'success',
                                                    'cancelled' => 'danger'
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td><small class="text-muted">{{ $order->created_at->format('M d, Y - H:i') }}</small></td>
                                        <td>
                                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#orderModal{{ $order->id }}" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <form method="POST" action="/orders/{{ $order->id }}" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this order?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Order Detail Modal -->
                                    <div class="modal fade" id="orderModal{{ $order->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Order Details - #{{ $order->id }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <h6 class="text-muted mb-3">Order Information</h6>
                                                            <p><strong>Order ID:</strong> #{{ $order->id }}</p>
                                                            <p><strong>Product:</strong> {{ $order->product_name }}</p>
                                                            <p><strong>Quantity:</strong> {{ $order->quantity }} units</p>
                                                            <p><strong>Order Date:</strong> {{ $order->created_at->format('F d, Y - H:i A') }}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h6 class="text-muted mb-3">Order Status</h6>
                                                            <p>
                                                                <strong>Current Status:</strong><br>
                                                                <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }} p-2">
                                                                    {{ ucfirst($order->status) }}
                                                                </span>
                                                            </p>
                                                            <div class="mt-3">
                                                                <p class="text-muted small">
                                                                    @if($order->status === 'pending')
                                                                        <i class="fas fa-hourglass-start"></i> Awaiting confirmation from admin
                                                                    @elseif($order->status === 'confirmed')
                                                                        <i class="fas fa-check"></i> Order confirmed, preparing for shipment
                                                                    @elseif($order->status === 'shipped')
                                                                        <i class="fas fa-truck"></i> Your order is on the way
                                                                    @elseif($order->status === 'complete')
                                                                        <i class="fas fa-check-circle"></i> Order delivered successfully
                                                                    @elseif($order->status === 'cancelled')
                                                                        <i class="fas fa-times"></i> Order has been cancelled
                                                                    @endif
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Status Timeline -->
                                                    <hr>
                                                    <h6 class="text-muted mb-3">Order Timeline</h6>
                                                    <div class="timeline">
                                                        <div class="timeline-item">
                                                            <div class="timeline-marker bg-primary"></div>
                                                            <div class="timeline-content">
                                                                <strong>Order Placed</strong>
                                                                <small class="text-muted d-block">{{ $order->created_at->format('M d, Y - H:i A') }}</small>
                                                            </div>
                                                        </div>
                                                        @if(in_array($order->status, ['confirmed', 'shipped', 'complete']))
                                                            <div class="timeline-item">
                                                                <div class="timeline-marker bg-info"></div>
                                                                <div class="timeline-content">
                                                                    <strong>Order Confirmed</strong>
                                                                    <small class="text-muted d-block">{{ $order->updated_at->format('M d, Y - H:i A') }}</small>
                                                                </div>
                                                            </div>
                                                        @endif
                                                        @if(in_array($order->status, ['shipped', 'complete']))
                                                            <div class="timeline-item">
                                                                <div class="timeline-marker bg-warning"></div>
                                                                <div class="timeline-content">
                                                                    <strong>Order Shipped</strong>
                                                                    <small class="text-muted d-block">{{ $order->updated_at->format('M d, Y - H:i A') }}</small>
                                                                </div>
                                                            </div>
                                                        @endif
                                                        @if($order->status === 'complete')
                                                            <div class="timeline-item">
                                                                <div class="timeline-marker bg-success"></div>
                                                                <div class="timeline-content">
                                                                    <strong>Order Delivered</strong>
                                                                    <small class="text-muted d-block">{{ $order->updated_at->format('M d, Y - H:i A') }}</small>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info p-5 text-center mb-0">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <h5 class="mt-3">No Orders Yet</h5>
                        <p class="text-muted">You haven't placed any orders yet. Create your first order now!</p>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newOrderModal">
                            <i class="fas fa-plus"></i> Place Order
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <!-- Messages Tab -->
        <div class="tab-pane fade" id="messages" role="tabpanel">
            <div class="card">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-comments"></i> Contact Messages</h5>
                    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#newMessageModal">
                        <i class="fas fa-plus"></i> New Message
                    </button>
                </div>

                @if(Auth::user()->contacts()->count() > 0)
                    <div class="p-4">
                        @foreach(Auth::user()->contacts()->latest()->paginate(5) as $contact)
                            <div class="card mb-3 border-{{ $contact->reply ? 'success' : 'warning' }}">
                                <div class="card-header bg-light">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1"><i class="fas fa-envelope"></i> Message #{{ $contact->id }}</h6>
                                            <small class="text-muted">{{ $contact->created_at->format('M d, Y - H:i A') }}</small>
                                        </div>
                                        <div>
                                            @if($contact->reply)
                                                <span class="badge bg-success"><i class="fas fa-check"></i> Replied</span>
                                            @else
                                                <span class="badge bg-warning"><i class="fas fa-clock"></i> Pending</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h6 class="text-muted mb-2">Your Message:</h6>
                                    <div class="p-3 bg-light rounded mb-3">
                                        <p class="mb-0">{{ $contact->message }}</p>
                                    </div>

                                    @if($contact->reply)
                                        <h6 class="text-muted mb-2"><i class="fas fa-reply"></i> Admin Reply:</h6>
                                        <div class="p-3 bg-success bg-opacity-10 rounded">
                                            <p class="mb-0">{{ $contact->reply }}</p>
                                            <small class="text-muted d-block mt-2">
                                                Replied: {{ $contact->updated_at->format('M d, Y - H:i A') }}
                                            </small>
                                        </div>
                                    @else
                                        <div class="alert alert-warning mb-0">
                                            <i class="fas fa-hourglass-half"></i> Waiting for admin reply...
                                        </div>
                                    @endif
                                </div>
                                <div class="card-footer">
                                    <form method="POST" action="/contacts/{{ $contact->id }}" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this message?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info p-5 text-center mb-0">
                        <i class="fas fa-envelope-open-text fa-3x mb-3"></i>
                        <h5 class="mt-3">No Messages Yet</h5>
                        <p class="text-muted">You haven't sent any messages to admin. Contact us with your questions!</p>
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#newMessageModal">
                            <i class="fas fa-pen"></i> Send Message
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <!-- Settings Tab -->
        <div class="tab-pane fade" id="settings" role="tabpanel">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-user-circle"></i> Profile Information</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
                            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                            <p><strong>Account Type:</strong> <span class="badge bg-primary">Customer</span></p>
                            <p><strong>Member Since:</strong> {{ Auth::user()->created_at->format('F d, Y') }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Account Statistics</h5>
                        </div>
                        <div class="card-body">
                            <p>
                                <strong>Total Orders:</strong>
                                <span class="badge bg-info">{{ Auth::user()->orders()->count() }}</span>
                            </p>
                            <p>
                                <strong>Completed Orders:</strong>
                                <span class="badge bg-success">{{ Auth::user()->orders()->where('status', 'complete')->count() }}</span>
                            </p>
                            <p>
                                <strong>Total Messages:</strong>
                                <span class="badge bg-warning">{{ Auth::user()->contacts()->count() }}</span>
                            </p>
                            <p>
                                <strong>Messages Replied:</strong>
                                <span class="badge bg-primary">{{ Auth::user()->contacts()->whereNotNull('reply')->count() }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- New Order Modal -->
<div class="modal fade" id="newOrderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Place New Order</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/order">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>Product Name</strong></label>
                        <input type="text" name="product_name" class="form-control @error('product_name') is-invalid @enderror" 
                               placeholder="Enter product name" value="{{ old('product_name') }}" required>
                        @error('product_name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Quantity</strong></label>
                        <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                               placeholder="Enter quantity" value="{{ old('quantity') }}" min="1" max="1000" required>
                        @error('quantity')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-shopping-cart"></i> Place Order</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- New Message Modal -->
<div class="modal fade" id="newMessageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-pen"></i> Send Message to Admin</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/contact">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>Your Message</strong></label>
                        <textarea name="message" class="form-control @error('message') is-invalid @enderror" 
                                  placeholder="Type your message..." rows="5" value="{{ old('message') }}" required></textarea>
                        @error('message')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Send Message</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .timeline {
        position: relative;
        padding: 20px 0;
    }
    .timeline-item {
        display: flex;
        margin-bottom: 20px;
    }
    .timeline-marker {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        margin-right: 20px;
        flex-shrink: 0;
    }
    .timeline-content {
        flex: 1;
    }
</style>

@endsection