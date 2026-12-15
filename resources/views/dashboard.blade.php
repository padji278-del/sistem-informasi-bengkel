
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | GARAGE MOTOR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #101114;
            color: #f5f5f5;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #191a1f;
            border-right: 1px solid #303137;
            position: fixed;
            padding: 25px 15px;
        }

        .brand {
            color: #ff3030;
            font-size: 22px;
            font-weight: 900;
            letter-spacing: 1px;
            margin-bottom: 40px;
        }

        .menu-title {
            color: #777;
            font-size: 11px;
            margin: 25px 12px 10px;
            letter-spacing: 2px;
        }

        .sidebar a {
            display: block;
            padding: 13px;
            color: #bdbdc4;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 7px;
            transition: .2s;
        }

        .sidebar a:hover {
            background: #e52b2b;
            color: white;
        }

        .sidebar a i {
            width: 25px;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar, .stat-card, .menu-card {
            background: #191a1f;
            border: 1px solid #303137;
            border-radius: 12px;
        }

        .topbar {
            padding: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            padding: 23px;
            transition: .2s;
        }

        .stat-card:hover, .menu-card:hover {
            transform: translateY(-4px);
            border-color: #e52b2b;
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            background: #382020;
            color: #ff3939;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 20px;
        }

        .stat-number {
            font-size: 30px;
            font-weight: bold;
            margin-top: 15px;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 20px;
        }

        .menu-card {
            display: block;
            padding: 25px;
            text-decoration: none;
            color: white;
            height: 100%;
            transition: .2s;
        }

        .menu-card i {
            color: #ff3939;
            font-size: 28px;
            margin-bottom: 18px;
        }

        .menu-card p {
            color: #999;
            margin-bottom: 0;
            font-size: 14px;
        }

        .accent {
            color: #ff3939;
        }

        .logout-btn {
            background: #e52b2b;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px;
            width: 100%;
            text-align: left;
            margin-top: 10px;
            transition: .2s;
        }

        .logout-btn:hover {
            background: #bd2020;
        }

        footer {
            color: #777;
            border-top: 1px solid #303137;
            padding-top: 20px;
        }

        @media(max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <i class="fas fa-gauge-high"></i> GARAGE MOTOR
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <a href="{{ route('dashboard') }}">
        <i class="fas fa-house"></i> Dashboard
    </a>

    <a href="{{ route('customers.index') }}">
        <i class="fas fa-users"></i> Pelanggan
    </a>

    <a href="{{ route('vehicles.index') }}">
        <i class="fas fa-motorcycle"></i> Kendaraan
    </a>

    <a href="{{ route('mechanics.index') }}">
        <i class="fas fa-user-gear"></i> Mekanik
    </a>

    <div class="menu-title">OPERASIONAL</div>

    <a href="{{ route('services.index') }}">
        <i class="fas fa-screwdriver-wrench"></i> Data Servis
    </a>

    <a href="{{ route('transactions.index') }}">
        <i class="fas fa-money-bill-transfer"></i> Transaksi
    </a>

    <a href="{{ route('reports.index') }}">
        <i class="fas fa-chart-line"></i> Laporan
    </a>

    <div class="menu-title">AKUN ADMIN</div>

    <div class="text-secondary px-3 py-2">
        <i class="fas fa-user-shield accent"></i>
        {{ Auth::user()->name }}
        <div class="small ms-4">Administrator</div>
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-btn">
            <i class="fas fa-right-from-bracket me-2"></i>
            Logout
        </button>
    </form>

</aside>

<main class="main">

    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">
                Dashboard <span class="accent">Overview</span>
            </h4>
            <small class="text-secondary">
                Sistem Informasi Bengkel Kendaraan
            </small>
        </div>

        <div class="text-secondary">
            <i class="fas fa-calendar-days accent"></i>
            {{ date('d F Y') }}
        </div>
    </div>

    <h5 class="section-title">
        <i class="fas fa-chart-pie accent"></i>
        Statistik Bengkel
    </h5>

    <div class="row g-3 mb-5">

        <div class="col-md-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="text-secondary mt-3">Total Pelanggan</div>
                <div class="stat-number">{{ $totalCustomers }}</div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-motorcycle"></i></div>
                <div class="text-secondary mt-3">Total Kendaraan</div>
                <div class="stat-number">{{ $totalVehicles }}</div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-user-gear"></i></div>
                <div class="text-secondary mt-3">Total Mekanik</div>
                <div class="stat-number">{{ $totalMechanics }}</div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-screwdriver-wrench"></i></div>
                <div class="text-secondary mt-3">Total Servis</div>
                <div class="stat-number">{{ $totalServices }}</div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-receipt"></i></div>
                <div class="text-secondary mt-3">Total Transaksi</div>
                <div class="stat-number">{{ $totalTransactions }}</div>
            </div>
        </div>

    </div>

    <h5 class="section-title">
        <i class="fas fa-toolbox accent"></i>
        Manajemen Bengkel
    </h5>

    <div class="row g-3">

        <div class="col-md-6 col-xl-4">
            <a href="{{ route('customers.index') }}" class="menu-card">
                <i class="fas fa-users"></i>
                <h5>Data Pelanggan</h5>
                <p>Kelola informasi pelanggan bengkel.</p>
            </a>
        </div>

        <div class="col-md-6 col-xl-4">
            <a href="{{ route('vehicles.index') }}" class="menu-card">
                <i class="fas fa-motorcycle"></i>
                <h5>Data Kendaraan</h5>
                <p>Kelola kendaraan milik pelanggan.</p>
            </a>
        </div>

        <div class="col-md-6 col-xl-4">
            <a href="{{ route('mechanics.index') }}" class="menu-card">
                <i class="fas fa-user-gear"></i>
                <h5>Data Mekanik</h5>
                <p>Kelola mekanik dan keahliannya.</p>
            </a>
        </div>

        <div class="col-md-6 col-xl-4">
            <a href="{{ route('services.index') }}" class="menu-card">
                <i class="fas fa-screwdriver-wrench"></i>
                <h5>Data Servis</h5>
                <p>Kelola perawatan dan perbaikan kendaraan.</p>
            </a>
        </div>

        <div class="col-md-6 col-xl-4">
            <a href="{{ route('transactions.index') }}" class="menu-card">
                <i class="fas fa-money-bill-transfer"></i>
                <h5>Transaksi</h5>
                <p>Kelola pembayaran dan invoice pelanggan.</p>
            </a>
        </div>

        <div class="col-md-6 col-xl-4">
            <a href="{{ route('reports.index') }}" class="menu-card">
                <i class="fas fa-chart-line"></i>
                <h5>Laporan Bengkel</h5>
                <p>Lihat pendapatan dan riwayat transaksi.</p>
            </a>
        </div>

    </div>

    <footer class="text-center mt-5">
        <small>GARAGE MOTOR &copy; {{ date('Y') }} | Automotive Management System</small>
    </footer>

</main>

</body>
</html>
