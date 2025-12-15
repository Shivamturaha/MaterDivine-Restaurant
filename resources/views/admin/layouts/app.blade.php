<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Feane</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 280px;
            --primary-color: #ffbe33;
            --primary-dark: #e5a82e;
            --dark-color: #1a1a2e;
            --darker-color: #16162a;
            --card-bg: #222831;
            --text-muted: #8b8b9a;
        }
        
        * { font-family: 'Poppins', sans-serif; }
        body { background: linear-gradient(135deg, #1a1a2e 0%, #16162a 100%); min-height: 100vh; }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #222831 0%, #1a1a2e 100%);
            padding: 25px 20px;
            z-index: 1000;
            border-right: 1px solid rgba(255,190,51,0.1);
            overflow-y: auto;
        }
        
        .sidebar .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 25px;
            margin-bottom: 25px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar .brand-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #ffbe33, #ff9500);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }
        
        .sidebar .brand-text {
            color: #fff;
            font-size: 22px;
            font-weight: 700;
        }
        
        .sidebar .brand-text span {
            color: var(--primary-color);
        }
        
        .sidebar .nav-section {
            margin-bottom: 25px;
        }
        
        .sidebar .nav-section-title {
            color: var(--text-muted);
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 15px;
            margin-bottom: 10px;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 12px;
            margin-bottom: 5px;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 500;
        }
        
        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255,190,51,0.1);
            transform: translateX(5px);
        }
        
        .sidebar .nav-link.active {
            color: #222;
            background: linear-gradient(135deg, #ffbe33, #ff9500);
            box-shadow: 0 5px 20px rgba(255,190,51,0.3);
        }
        
        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 25px;
            min-height: 100vh;
        }
        
        /* Top Bar */
        .top-bar {
            background: var(--card-bg);
            padding: 20px 25px;
            margin: -25px -25px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        
        .top-bar h4 {
            color: #fff;
            margin: 0;
            font-weight: 600;
        }
        
        .top-bar .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .top-bar .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #ffbe33, #ff9500);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #222;
            font-weight: 600;
        }
        
        .top-bar .user-name {
            color: #fff;
            font-weight: 500;
        }
        
        .top-bar .user-role {
            color: var(--text-muted);
            font-size: 12px;
        }

        
        /* Cards */
        .card {
            background: var(--card-bg);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            padding: 20px 25px;
            color: #fff;
            font-weight: 600;
        }
        
        .card-body { padding: 25px; }
        
        /* Stat Cards */
        .stat-card {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 25px;
            border: 1px solid rgba(255,255,255,0.05);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            opacity: 0.1;
            transform: translate(30%, -30%);
        }
        
        .stat-card.purple::before { background: #667eea; }
        .stat-card.pink::before { background: #f5576c; }
        .stat-card.blue::before { background: #4facfe; }
        .stat-card.green::before { background: #43e97b; }
        
        .stat-card .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }
        
        .stat-card.purple .stat-icon { background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; }
        .stat-card.pink .stat-icon { background: linear-gradient(135deg, #f093fb, #f5576c); color: #fff; }
        .stat-card.blue .stat-icon { background: linear-gradient(135deg, #4facfe, #00f2fe); color: #fff; }
        .stat-card.green .stat-icon { background: linear-gradient(135deg, #43e97b, #38f9d7); color: #fff; }
        
        .stat-card h3 {
            color: #fff;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-card p {
            color: var(--text-muted);
            margin: 0;
            font-size: 14px;
        }
        
        /* Tables */
        .table {
            color: #fff;
            margin: 0;
        }
        
        .table thead th {
            background: rgba(255,255,255,0.03);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            color: var(--text-muted);
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 15px;
        }
        
        .table tbody td {
            border-bottom: 1px solid rgba(255,255,255,0.03);
            padding: 15px;
            vertical-align: middle;
        }
        
        .table tbody tr:hover {
            background: rgba(255,190,51,0.05);
        }
        
        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, #ffbe33, #ff9500);
            border: none;
            color: #222;
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 10px;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #ff9500, #ffbe33);
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(255,190,51,0.3);
            color: #222;
        }
        
        .btn-outline-danger {
            border-color: #dc3545;
            color: #dc3545;
            border-radius: 10px;
            font-weight: 500;
        }
        
        .btn-outline-danger:hover {
            background: #dc3545;
            color: #fff;
        }
        
        .btn-sm { padding: 6px 15px; font-size: 13px; }
        
        /* Badges */
        .badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 12px;
        }
        
        /* Forms */
        .form-control, .form-select {
            background: rgba(255,255,255,0.05);
            border: 2px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            color: #fff;
            padding: 12px 15px;
        }
        
        .form-select option {
            background: #222831;
            color: #fff;
            padding: 10px;
        }
        
        .form-control:focus, .form-select:focus {
            background: rgba(255,255,255,0.08);
            border-color: var(--primary-color);
            box-shadow: 0 0 20px rgba(255,190,51,0.15);
            color: #fff;
        }
        
        .form-control::placeholder { color: var(--text-muted); }
        
        .form-label {
            color: #fff;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        /* Alerts */
        .alert {
            border-radius: 12px;
            border: none;
            padding: 15px 20px;
        }
        
        .alert-success {
            background: rgba(40,167,69,0.15);
            color: #28a745;
        }
        
        .alert-danger {
            background: rgba(220,53,69,0.15);
            color: #dc3545;
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--darker-color); }
        ::-webkit-scrollbar-thumb { background: #444; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #555; }
        
        /* Back to Site Link */
        .back-to-site {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-muted);
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 12px;
            margin-top: 20px;
            transition: all 0.3s;
            font-size: 14px;
        }
        
        .back-to-site:hover {
            color: var(--primary-color);
            background: rgba(255,190,51,0.1);
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand">
            <div class="brand-icon">🍔</div>
            <div class="brand-text">Feane <span>Admin</span></div>
        </div>
        
        <div class="nav-section">
            <div class="nav-section-title">Main Menu</div>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                    <i class="fas fa-layer-group"></i> Categories
                </a>
                <a class="nav-link {{ request()->routeIs('admin.menu-items.*') ? 'active' : '' }}" href="{{ route('admin.menu-items.index') }}">
                    <i class="fas fa-hamburger"></i> Menu Items
                </a>
            </nav>
        </div>
        
        <div class="nav-section">
            <div class="nav-section-title">Management</div>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                    <i class="fas fa-shopping-bag"></i> Orders
                </a>
                <a class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}" href="{{ route('admin.bookings.index') }}">
                    <i class="fas fa-calendar-alt"></i> Bookings
                </a>
                <a class="nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}" href="{{ route('admin.testimonials.index') }}">
                    <i class="fas fa-star"></i> Testimonials
                </a>
            </nav>
        </div>
        
        <div class="nav-section">
            <div class="nav-section-title">System</div>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </nav>
        </div>
        
        <a href="{{ route('home') }}" class="back-to-site">
            <i class="fas fa-arrow-left"></i> Back to Website
        </a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h4>@yield('page-title', 'Dashboard')</h4>
            <div class="user-info">
                <div class="user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                <div>
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">Administrator</div>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST" class="ms-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show mb-4">
                <i class="fas fa-exclamation-triangle me-2"></i>{{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show mb-4">
                <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
