<!DOCTYPE html>
<html>
<head>
    <title>LAAM Fashion Store</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f2f3f5;
            font-family: 'Inter', sans-serif;
        }
        .top-strip {
            background: #171717;
            color: #f9fafb;
            text-align: center;
            font-size: 0.8rem;
            padding: 6px 12px;
            letter-spacing: 0.3px;
        }
        .store-header {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
        }
        .brand-name {
            font-size: 1.75rem;
            font-weight: 600;
            letter-spacing: 4px;
            color: #111827;
            text-decoration: none;
        }
        .search-box {
            border: 1px solid #d1d5db;
            border-radius: 999px;
            padding: 8px 14px;
            background: #f9fafb;
        }
        .search-box input {
            border: none;
            background: transparent;
            width: 100%;
            outline: none;
            font-size: 0.95rem;
        }
        .header-links a {
            text-decoration: none;
            color: #374151;
            font-weight: 500;
            margin-right: 14px;
        }
        .header-links a:hover {
            color: #111827;
        }
        .page-shell {
            max-width: 1260px;
            margin: 24px auto;
            padding: 0 16px;
        }
        .content-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
            padding: 24px;
        }
        .alert {
            margin-bottom: 20px;
            border-radius: 12px;
        }
        .user-info {
            color: #4b5563;
            font-weight: 500;
        }
        @media (max-width: 768px) {
            .brand-name {
                font-size: 1.3rem;
                letter-spacing: 2px;
            }
        }
    </style>
</head>
<body>
<div class="top-strip">
    40% Cashback on JazzCash BNPL | Free Shipping on App | T&Cs Apply
</div>

<header class="store-header">
    <div class="container-fluid px-4 py-3">
        <div class="row align-items-center g-3">
            <div class="col-lg-2 col-md-3 col-12">
                <a class="brand-name" href="/">LAAM</a>
            </div>
            <div class="col-lg-6 col-md-5 col-12">
                <form action="/products" method="GET" class="search-box d-flex align-items-center gap-2">
                    <i class="fas fa-search text-muted"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search for party wear lehenga">
                </form>
            </div>
            <div class="col-lg-4 col-md-4 col-12">
                <div class="d-flex align-items-center justify-content-md-end flex-wrap gap-3">
                    <div class="header-links">
                        <a href="/products">Shop</a>
                        <a href="/collections">Collections</a>
                        <a href="/contact">Contact</a>
                    </div>
                    <a href="/wishlist" class="text-dark text-decoration-none"><i class="far fa-heart"></i></a>
                    <a href="/cart" class="text-dark text-decoration-none"><i class="fas fa-bag-shopping"></i></a>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="page-shell">
    <div class="content-card">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="d-flex align-items-center gap-2">
                @auth
                    <span class="user-info">
                        <i class="fas fa-user"></i> {{ Auth::user()->name }}
                        @if(Auth::user()->role === 'admin')
                            <span class="badge bg-warning ms-2">Admin</span>
                        @endif
                    </span>
                    <a href="/dashboard" class="btn btn-sm btn-outline-secondary">Dashboard</a>
                    @if(Auth::user()->role === 'admin')
                        <a href="/admin" class="btn btn-sm btn-warning">Admin Panel</a>
                    @endif
                    <form method="POST" action="/logout" style="display: inline;">
                        @csrf
                        <button class="btn btn-sm btn-danger"><i class="fas fa-sign-out-alt"></i> Logout</button>
                    </form>
                @else
                    <a href="/login" class="btn btn-sm btn-dark">Login</a>
                    <a href="/register" class="btn btn-sm btn-outline-dark">Register</a>
                @endauth
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-times-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

</script>
<script type="module" src="/resources/js/app.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>