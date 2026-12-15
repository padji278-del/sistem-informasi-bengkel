
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Kendaraan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 700px;">
        <div class="card-body p-4">

            <h3 class="fw-bold mb-4">Tambah Kendaraan</h3>

            <form action="{{ route('vehicles.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pemilik Kendaraan</label>
                    <select name="customer_id" class="form-select" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}"
                                {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Polisi</label>
                    <input type="text" name="plate_number" class="form-control"
                           value="{{ old('plate_number') }}" placeholder="BK 1234 ABC" required>
                    @error('plate_number')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Merek Kendaraan</label>
                    <input type="text" name="brand" class="form-control"
                           value="{{ old('brand') }}" placeholder="Honda" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Model Kendaraan</label>
                    <input type="text" name="model" class="form-control"
                           value="{{ old('model') }}" placeholder="Vario 125" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kendaraan</label>
                    <select name="type" class="form-select">
                        <option value="">-- Pilih Jenis --</option>
                        <option value="Motor">Motor</option>
                        <option value="Mobil">Mobil</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun Kendaraan</label>
                    <input type="text" name="year" class="form-control"
                           value="{{ old('year') }}" placeholder="2022" maxlength="4">
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Kendaraan
                </button>

                <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
