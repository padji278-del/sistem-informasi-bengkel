
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Bengkel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: #101114;
            color: #f5f5f5;
            font-family: Arial, sans-serif;
        }

        .page-title {
            font-weight: 800;
            letter-spacing: 1px;
        }

        .text-muted {
            color: #999 !important;
        }

        .main-card, .stat-card {
            background: #191a1f;
            border: 1px solid #303137;
            border-radius: 14px;
        }

        .stat-card {
            height: 100%;
            padding: 24px;
            border-left: 4px solid #e52b2b;
        }

        .stat-icon {
            font-size: 28px;
            color: #ff4545;
        }

        .stat-value {
            font-size: 26px;
            font-weight: 800;
            color: white;
        }

        .btn-racing {
            background: #e52b2b;
            color: white;
            border: none;
            font-weight: 600;
        }

        .btn-racing:hover {
            background: #c91f1f;
            color: white;
        }

        .btn-back {
            background: #303137;
            color: white;
            border: 1px solid #45464d;
        }

        .btn-back:hover {
            background: #44454c;
            color: white;
        }

        .form-control {
            background: #25262c;
            color: white;
            border: 1px solid #45464d;
        }

        .form-control:focus {
            background: #25262c;
            color: white;
            border-color: #e52b2b;
            box-shadow: 0 0 0 .2rem rgba(229, 43, 43, .15);
        }

        .form-control::-webkit-calendar-picker-indicator {
            filter: invert(1);
        }

        .form-label {
            color: #ddd;
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: #eee;
            --bs-table-hover-bg: #25262c;
            --bs-table-hover-color: white;
            border-color: #303137;
        }

        .table thead th {
            background: #292a30;
            color: #ff4545;
            border-color: #3a3b42;
            padding: 15px;
            white-space: nowrap;
        }

        .table td {
            padding: 14px;
            vertical-align: middle;
        }

        .invoice-code {
            color: #ff5555;
            font-weight: bold;
        }

        .status-paid {
            background: #164b32;
            color: #7df0ad;
        }

        .status-unpaid {
            background: #493b20;
            color: #ffd36b;
        }

        .status-paid, .status-unpaid {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
    </style>
</head>

<body>
<div class="container-fluid px-4 px-lg-5 py-5">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <p class="text-danger fw-bold mb-1">
                <i class="fa-solid fa-screwdriver-wrench"></i> BENGKEL MANAGEMENT
            </p>
            <h2 class="page-title">LAPORAN BENGKEL</h2>
            <p class="text-muted mb-0">Ringkasan pendapatan dan aktivitas servis bengkel.</p>
        </div>

        <a href="{{ route('dashboard') }}" class="btn btn-back px-4 py-2">
            <i class="fa-solid fa-arrow-left"></i> Dashboard
        </a>
    </div>

    <!-- FILTER TANGGAL -->
    <div class="main-card mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">
                <i class="fa-solid fa-calendar-days text-danger"></i>
                Filter Tanggal Transaksi
            </h5>

            <form action="{{ route('reports.index') }}" method="GET">
                <div class="row align-items-end">
                    <div class="col-md-5 mb-3">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date" name="start_date"
                               class="form-control"
                               value="{{ $startDate }}">
                    </div>

                    <div class="col-md-5 mb-3">
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date" name="end_date"
                               class="form-control"
                               value="{{ $endDate }}">
                    </div>

                    <div class="col-md-2 mb-3">
                        <button type="submit" class="btn btn-racing w-100">
                            <i class="fa-solid fa-filter"></i> Filter
                        </button>
                    </div>
                </div>
            </form>

            <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-rotate-left"></i> Reset Filter
            </a>
        </div>
    </div>

    <!-- RINGKASAN LAPORAN -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Total Pendapatan</span>
                    <i class="fa-solid fa-wallet stat-icon"></i>
                </div>
                <div class="stat-value">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </div>
                <small class="text-muted">Total pembayaran tercatat</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Jumlah Transaksi</span>
                    <i class="fa-solid fa-receipt stat-icon"></i>
                </div>
                <div class="stat-value">
                    {{ $jumlahTransaksi }}
                </div>
                <small class="text-muted">Transaksi pada periode terpilih</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Jumlah Servis</span>
                    <i class="fa-solid fa-car stat-icon"></i>
                </div>
                <div class="stat-value">
                    {{ $jumlahServis }}
                </div>
                <small class="text-muted">Servis pada periode terpilih</small>
            </div>
        </div>

    </div>

    <!-- RIWAYAT TRANSAKSI -->
    <div class="main-card shadow-lg">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h5 class="fw-bold mb-0">
                    <i class="fa-solid fa-file-invoice-dollar text-danger"></i>
                    Riwayat Transaksi
                </h5>

                <span class="text-muted small">
                    {{ $transactions->count() }} transaksi ditemukan
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Invoice</th>
                            <th>Pelanggan</th>
                            <th>Kendaraan</th>
                            <th>Total Biaya</th>
                            <th>Dibayar</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transactions as $transaction)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="invoice-code">
                                    {{ $transaction->invoice_number }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $transaction->service->vehicle->customer->name }}
                                </td>

                                <td>
                                    {{ $transaction->service->vehicle->plate_number }}
                                </td>

                                <td class="text-nowrap">
                                    Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                                </td>

                                <td class="text-nowrap">
                                    Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($transaction->payment_status == 'lunas')
                                        <span class="status-paid">
                                            <i class="fa-solid fa-check-circle"></i> Lunas
                                        </span>
                                    @else
                                        <span class="status-unpaid">
                                            <i class="fa-solid fa-clock"></i>
                                            {{ ucfirst(str_replace('_', ' ', $transaction->payment_status)) }}
                                        </span>
                                    @endif
                                </td>

                                <td class="text-nowrap">
                                    {{ $transaction->transaction_date->format('d-m-Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="fa-solid fa-file-invoice fa-2x mb-2"></i>
                                    <br>
                                    Belum ada transaksi pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>
</body>
</html>
