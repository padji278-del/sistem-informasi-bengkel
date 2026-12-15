
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transaksi Bengkel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: #101114;
            color: #f5f5f5;
            font-family: Arial, sans-serif;
        }

        .main-card {
            background: #191a1f;
            border: 1px solid #303137;
            border-radius: 14px;
        }

        .page-title {
            font-weight: 800;
            letter-spacing: 1px;
        }

        .text-muted {
            color: #999 !important;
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
            white-space: nowrap;
        }

        .amount {
            white-space: nowrap;
            font-weight: 600;
        }

        .status-paid {
            background: #164b32;
            color: #7df0ad;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-unpaid {
            background: #493b20;
            color: #ffd36b;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .btn-edit {
            background: #d99b21;
            color: #111;
            border: none;
        }

        .btn-delete {
            background: #e52b2b;
            color: white;
            border: none;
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
    </style>
</head>

<body>
<div class="container-fluid px-4 px-lg-5 py-5">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <p class="text-danger fw-bold mb-1">
                <i class="fa-solid fa-screwdriver-wrench"></i> BENGKEL MANAGEMENT
            </p>
            <h2 class="page-title">TRANSAKSI BENGKEL</h2>
            <p class="text-muted mb-0">Kelola pembayaran dan riwayat transaksi pelanggan.</p>
        </div>

        <a href="{{ route('transactions.create') }}" class="btn btn-racing px-4 py-2">
            <i class="fa-solid fa-plus"></i> Tambah Transaksi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="main-card shadow-lg">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">
                    <i class="fa-solid fa-file-invoice-dollar text-danger"></i>
                    Riwayat Transaksi
                </h5>

                <span class="text-muted small">
                    Total: {{ $transactions->count() }} transaksi
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Invoice</th>
                            <th>Kode Servis</th>
                            <th>Pelanggan</th>
                            <th>Kendaraan</th>
                            <th>Total</th>
                            <th>Dibayar</th>
                            <th>Kembalian</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transactions as $transaction)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <span class="invoice-code">
                                        {{ $transaction->invoice_number }}
                                    </span>
                                </td>

                                <td>{{ $transaction->service->service_code }}</td>

                                <td class="fw-semibold">
                                    {{ $transaction->service->vehicle->customer->name }}
                                </td>

                                <td>
                                    {{ $transaction->service->vehicle->plate_number }}
                                    <br>
                                    <small class="text-muted">
                                        {{ $transaction->service->vehicle->brand }}
                                    </small>
                                </td>

                                <td class="amount">
                                    Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                                </td>

                                <td class="amount">
                                    Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}
                                </td>

                                <td class="amount">
                                    Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ strtoupper($transaction->payment_method) }}
                                </td>

                                <td>
                                    @if($transaction->payment_status == 'lunas')
                                        <span class="status-paid">
                                            <i class="fa-solid fa-check-circle"></i> Lunas
                                        </span>
                                    @else
                                        <span class="status-unpaid">
                                            <i class="fa-solid fa-clock"></i> Belum Lunas
                                        </span>
                                    @endif
                                </td>

                                <td class="text-nowrap">
                                    {{ $transaction->transaction_date->format('d-m-Y') }}
                                </td>

                                <td class="text-nowrap">
                                    <a href="{{ route('transactions.edit', $transaction) }}"
                                       class="btn btn-edit btn-sm">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>

                                    <form action="{{ route('transactions.destroy', $transaction) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus transaksi ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-delete btn-sm">
                                            <i class="fa-solid fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted py-4">
                                    <i class="fa-solid fa-file-invoice fa-2x mb-2"></i>
                                    <br>
                                    Belum ada data transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <a href="{{ route('dashboard') }}" class="btn btn-back mt-4">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
    </a>

</div>
</body>
</html>
