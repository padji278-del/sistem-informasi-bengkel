
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Servis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-header bg-warning">
            <h4 class="mb-0">Edit Servis Kendaraan</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('services.update', $service) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Kendaraan</label>
                    <select name="vehicle_id" class="form-select" required>
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}"
                                {{ old('vehicle_id', $service->vehicle_id) == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->plate_number }} -
                                {{ $vehicle->brand }} {{ $vehicle->model }}
                                ({{ $vehicle->customer->name }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mekanik</label>
                    <select name="mechanic_id" class="form-select">
                        <option value="">-- Pilih Mekanik --</option>
                        @foreach($mechanics as $mechanic)
                            <option value="{{ $mechanic->id }}"
                                {{ old('mechanic_id', $service->mechanic_id) == $mechanic->id ? 'selected' : '' }}>
                                {{ $mechanic->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kode Servis</label>
                    <input type="text" name="service_code" class="form-control"
                           value="{{ old('service_code', $service->service_code) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keluhan</label>
                    <textarea name="complaint" class="form-control"
                              rows="3" required>{{ old('complaint', $service->complaint) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="description" class="form-control"
                              rows="3">{{ old('description', $service->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Biaya Servis</label>
                    <input type="number" name="service_cost" class="form-control"
                           value="{{ old('service_cost', $service->service_cost) }}"
                           min="0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        @foreach(['menunggu', 'dikerjakan', 'selesai'] as $status)
                            <option value="{{ $status }}"
                                {{ old('status', $service->status) == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Servis</label>
                    <input type="date" name="service_date" class="form-control"
                           value="{{ old('service_date', $service->service_date->format('Y-m-d')) }}"
                           required>
                </div>

                <button type="submit" class="btn btn-warning">Update Servis</button>
                <a href="{{ route('services.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
