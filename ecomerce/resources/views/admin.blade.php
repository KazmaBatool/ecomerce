@extends('layout')

@section('content')
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="fas fa-crown"></i> Admin Panel</h2>
        <p class="text-muted mb-0">Manage products, orders, customers, and admin users with live tables.</p>
    </div>
    <div>
        <a href="/" class="btn btn-outline-secondary"><i class="fas fa-home"></i> Frontpage</a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card p-4 border-primary">
            <h6 class="text-primary mb-2"><i class="fas fa-box-open"></i> Total Products</h6>
            <h3 class="mb-0">{{ $stats['total_products'] }}</h3>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card p-4 border-info">
            <h6 class="text-info mb-2"><i class="fas fa-shopping-bag"></i> Total Orders</h6>
            <h3 class="mb-0">{{ $stats['total_orders'] }}</h3>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card p-4 border-warning">
            <h6 class="text-warning mb-2"><i class="fas fa-list-alt"></i> Total Order Items</h6>
            <h3 class="mb-0">{{ $stats['total_order_items'] }}</h3>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card p-4 border-success">
            <h6 class="text-success mb-2"><i class="fas fa-users"></i> Customers</h6>
            <h3 class="mb-0">{{ $stats['total_users'] }}</h3>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card p-4 border-danger">
            <h6 class="text-danger mb-2"><i class="fas fa-user-shield"></i> Admins</h6>
            <h3 class="mb-0">{{ $stats['total_admins'] }}</h3>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card p-4 border-secondary">
            <h6 class="text-secondary mb-2"><i class="fas fa-envelope"></i> Messages</h6>
            <h3 class="mb-0">{{ $stats['total_messages'] }}</h3>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card p-4 border-warning">
            <h6 class="text-warning mb-2"><i class="fas fa-clock"></i> Pending Orders</h6>
            <h3 class="mb-0">{{ $stats['pending_orders'] }}</h3>
        </div>
    </div>
</div>

<ul class="nav nav-tabs mb-3" id="adminTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab">Products</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab">Orders</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="order-items-tab" data-bs-toggle="tab" data-bs-target="#order-items" type="button" role="tab">Order Items</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button" role="tab">Customers</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="admins-tab" data-bs-toggle="tab" data-bs-target="#admins" type="button" role="tab">Admins</button>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="products" role="tabpanel">
        <div class="card p-3">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="products-table" style="width:100%;">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="orders" role="tabpanel">
        <div class="card p-3">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="orders-table" style="width:100%;">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Product</th>
                            <th>Items</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="order-items" role="tabpanel">
        <div class="card p-3">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="order-items-table" style="width:100%;">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Order</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="users" role="tabpanel">
        <div class="card p-3">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="users-table" style="width:100%;">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Orders</th>
                            <th>Messages</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="admins" role="tabpanel">
        <div class="card p-3">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="admins-table" style="width:100%;">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Orders</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('#products-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/admin/products/data',
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            responsive: true,
            columns: [
                { data: 'id', width: '5%' },
                { data: 'name', width: '20%' },
                { data: 'description', width: '30%' },
                { data: 'price', width: '10%' },
                { data: 'stock', width: '10%' },
                { data: 'created_at', width: '15%' },
                { data: 'actions', orderable: false, searchable: false, width: '10%' },
            ],
            order: [[0, 'desc']],
            language: {
                search: "Search products:",
                lengthMenu: "Show _MENU_ products per page",
                info: "Showing _START_ to _END_ of _TOTAL_ products",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                },
                processing: '<i class="fas fa-spinner fa-spin"></i> Loading...'
            }
        });

        $('#orders-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/admin/orders/data',
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            responsive: true,
            columns: [
                { data: 'id', width: '5%' },
                { data: 'customer', width: '15%' },
                { data: 'product_name', name: 'product_name', width: '20%' },
                { data: 'items', orderable: false, searchable: false, width: '10%' },
                { data: 'status', width: '10%' },
                { data: 'created_at', width: '15%' },
                { data: 'actions', orderable: false, searchable: false, width: '10%' },
            ],
            order: [[0, 'desc']],
            language: {
                search: "Search orders:",
                lengthMenu: "Show _MENU_ orders per page",
                info: "Showing _START_ to _END_ of _TOTAL_ orders",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                },
                processing: '<i class="fas fa-spinner fa-spin"></i> Loading...'
            }
        });

        $('#order-items-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/admin/order-items/data',
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            responsive: true,
            columns: [
                { data: 'id', width: '5%' },
                { data: 'order', width: '10%' },
                { data: 'product', width: '30%' },
                { data: 'quantity', width: '10%' },
                { data: 'price', width: '15%' },
                { data: 'created_at', width: '15%' },
            ],
            order: [[0, 'desc']],
            language: {
                search: "Search order items:",
                lengthMenu: "Show _MENU_ order items per page",
                info: "Showing _START_ to _END_ of _TOTAL_ order items",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                },
                processing: '<i class="fas fa-spinner fa-spin"></i> Loading...'
            }
        });

        $('#users-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/admin/users/data',
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            responsive: true,
            columns: [
                { data: 'id', width: '5%' },
                { data: 'name', width: '20%' },
                { data: 'email', width: '25%' },
                { data: 'orders_count', width: '10%' },
                { data: 'contacts_count', width: '10%' },
                { data: 'joined', width: '15%' },
                { data: 'actions', orderable: false, searchable: false, width: '15%' },
            ],
            order: [[0, 'desc']],
            language: {
                search: "Search customers:",
                lengthMenu: "Show _MENU_ customers per page",
                info: "Showing _START_ to _END_ of _TOTAL_ customers",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                },
                processing: '<i class="fas fa-spinner fa-spin"></i> Loading...'
            }
        });

        $('#admins-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/admin/admins/data',
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            responsive: true,
            columns: [
                { data: 'id', width: '5%' },
                { data: 'name', width: '20%' },
                { data: 'email', width: '25%' },
                { data: 'orders_count', width: '10%' },
                { data: 'joined', width: '15%' },
                { data: 'actions', orderable: false, searchable: false, width: '15%' },
            ],
            order: [[0, 'desc']],
            language: {
                search: "Search admins:",
                lengthMenu: "Show _MENU_ admins per page",
                info: "Showing _START_ to _END_ of _TOTAL_ admins",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                },
                processing: '<i class="fas fa-spinner fa-spin"></i> Loading...'
            }
        });
    });
</script>
@endsection
