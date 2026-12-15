
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Tambah Transaksi Pembayaran</h4>
        </div>

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Servis</label>
                    <select name="service_id" class="form-select" required>
                        <option value="">-- Pilih Servis --</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}"
                                data-cost="{{ $service->service_cost }}"
                                {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                {{ $service->service_code }}
                                - {{ $service->vehicle->plate_number }}
                                - {{ $service->vehicle->customer->name }}
                                (Rp {{ number_format($service->service_cost, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Invoice</label>
                    <input type="text" name="invoice_number"
                           class="form-control"
                           value="{{ old('invoice_number') }}"
                           placeholder="Contoh: INV-001" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Dibayar (Rp)</label>
                    <input type="number" name="paid_amount"
                           class="form-control"
                           value="{{ old('paid_amount') }}"
                           min="0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Metode Pembayaran</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="tunai">Tunai</option>
                        <option value="transfer">Transfer</option>
                        <option value="qris">QRIS</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Transaksi</label>
                    <input type="date" name="transaction_date"
                           class="form-control"
                           value="{{ old('transaction_date', date('Y-m-d')) }}"
                           required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Transaksi
                </button>

                <a href="{{ route('transactions.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>
        </div>
    </div>

</div>
</body>
</html>
