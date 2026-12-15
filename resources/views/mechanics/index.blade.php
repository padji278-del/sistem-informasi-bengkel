
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mekanik - Bengkel</title>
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

        .status-active {
            background: #164b32;
            color: #7df0ad;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-other {
            background: #493b20;
            color: #ffd36b;
            padding: 5px 12px;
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
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <p class="text-danger fw-bold mb-1">
                <i class="fa-solid fa-screwdriver-wrench"></i> BENGKEL MANAGEMENT
            </p>
            <h2 class="page-title">DATA MEKANIK</h2>
            <p class="text-muted mb-0">Kelola informasi mekanik bengkel kendaraan.</p>
        </div>

        <a href="{{ route('mechanics.create') }}" class="btn btn-racing px-4 py-2">
            <i class="fa-solid fa-plus"></i> Tambah Mekanik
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
                    <i class="fa-solid fa-users-gear text-danger"></i>
                    Daftar Mekanik
                </h5>
                <span class="text-muted small">
                    Total: {{ $mechanics->count() }} mekanik
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>No. HP</th>
                            <th>Spesialisasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($mechanics as $mechanic)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">
                                    {{ $mechanic->name }}
                                </td>
                                <td>{{ $mechanic->phone ?? '-' }}</td>
                                <td>{{ $mechanic->specialization ?? '-' }}</td>
                                <td>
                                    @if(strtolower($mechanic->status) == 'aktif')
                                        <span class="status-active">
                                            {{ ucfirst($mechanic->status) }}
                                        </span>
                                    @else
                                        <span class="status-other">
                                            {{ ucfirst($mechanic->status) }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('mechanics.edit', $mechanic) }}"
                                       class="btn btn-edit btn-sm">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>

                                    <form action="{{ route('mechanics.destroy', $mechanic) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus mekanik ini?')">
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
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fa-solid fa-user-gear fa-2x mb-2"></i>
                                    <br>
                                    Belum ada data mekanik.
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
