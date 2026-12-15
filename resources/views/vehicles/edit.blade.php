
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Kendaraan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 700px;">
        <div class="card-body p-4">

            <h3 class="fw-bold mb-4">Edit Kendaraan</h3>

            <form action="{{ route('vehicles.update', $vehicle->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Pemilik Kendaraan</label>
                    <select name="customer_id" class="form-select" required>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}"
                                {{ old('customer_id', $vehicle->customer_id) == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Polisi</label>
                    <input type="text" name="plate_number" class="form-control"
                           value="{{ old('plate_number', $vehicle->plate_number) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Merek</label>
                    <input type="text" name="brand" class="form-control"
                           value="{{ old('brand', $vehicle->brand) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Model</label>
                    <input type="text" name="model" class="form-control"
                           value="{{ old('model', $vehicle->model) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kendaraan</label>
                    <select name="type" class="form-select">
                        <option value="Motor" {{ $vehicle->type == 'Motor' ? 'selected' : '' }}>Motor</option>
                        <option value="Mobil" {{ $vehicle->type == 'Mobil' ? 'selected' : '' }}>Mobil</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun</label>
                    <input type="text" name="year" class="form-control"
                           value="{{ old('year', $vehicle->year) }}" maxlength="4">
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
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
