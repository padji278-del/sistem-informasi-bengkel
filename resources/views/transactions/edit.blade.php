
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm">
        <div class="card-header bg-warning">
            <h4 class="mb-0">Edit Transaksi Pembayaran</h4>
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

            <form action="{{ route('transactions.update', $transaction) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nomor Invoice</label>
                    <input type="text" class="form-control"
                           value="{{ $transaction->invoice_number }}" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Total Biaya Servis</label>
                    <input type="text" class="form-control"
                           value="Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}"
                           disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Dibayar (Rp)</label>
                    <input type="number" name="paid_amount"
                           class="form-control"
                           value="{{ old('paid_amount', $transaction->paid_amount) }}"
                           min="0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Metode Pembayaran</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="tunai" {{ $transaction->payment_method == 'tunai' ? 'selected' : '' }}>Tunai</option>
                        <option value="transfer" {{ $transaction->payment_method == 'transfer' ? 'selected' : '' }}>Transfer</option>
                        <option value="qris" {{ $transaction->payment_method == 'qris' ? 'selected' : '' }}>QRIS</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Transaksi</label>
                    <input type="date" name="transaction_date"
                           class="form-control"
                           value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}"
                           required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>
        </div>
    </div>

</div>
</body>
</html>
