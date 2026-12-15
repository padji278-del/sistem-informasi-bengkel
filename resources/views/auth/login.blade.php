
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Bengkel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #101114;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            color: #fff;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #191a1f;
            border: 1px solid #303137;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 15px 40px rgba(0,0,0,.4);
        }

        .logo {
            color: #ff4545;
            font-size: 42px;
            text-align: center;
        }

        .form-control {
            background: #101114;
            border: 1px solid #444;
            color: white;
            padding: 12px;
        }

        .form-control:focus {
            background: #101114;
            color: white;
            border-color: #e52b2b;
            box-shadow: none;
        }

        .form-control::placeholder {
            color: #999;
        }

        .btn-login {
            background: #e52b2b;
            color: white;
            width: 100%;
            padding: 12px;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #c91f1f;
            color: white;
        }

        .form-label {
            color: #ddd;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="logo">⚙</div>

    <h3 class="text-center fw-bold mt-2">BENGKEL MOTOR</h3>

    <p class="text-center text-secondary mb-4">
        Sistem Informasi Bengkel Kendaraan
    </p>

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email Admin</label>
            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Masukkan email"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required
            >
        </div>

        <button type="submit" class="btn btn-login">
            LOGIN
        </button>
    </form>

    <p class="text-center text-secondary mt-4 mb-0">
        © {{ date('Y') }} Sistem Informasi Bengkel
    </p>

</div>

</body>
</html>
