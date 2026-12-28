<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | DANAWISE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #f3f7f8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            padding: 38px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 35px rgba(0,0,0,.07);
        }

        .brand {
            color: #087f69;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand-icon {
            background: #e0f5ef;
            color: #087f69;
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            font-size: 27px;
            margin: auto auto 15px;
        }

        .form-control {
            padding: 12px;
            border-radius: 10px;
        }

        .btn-login {
            background: #087f69;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #066653;
            color: white;
        }
    </style>
</head>
<body>

<div class="login-card">

    <div class="text-center mb-4">
        <div class="brand-icon">
            <i class="bi bi-wallet2"></i>
        </div>

        <div class="brand">DANAWISE</div>
        <p class="text-muted small">Manage Money, Live Wisely.</p>

        <h5 class="fw-bold mt-4">Selamat Datang Kembali!</h5>
        <p class="text-muted small">Silakan login ke akun Anda.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email"
                class="form-control"
                placeholder="Masukkan email"
                value="{{ old('email') }}"
                required autofocus>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Password</label>
            <input type="password" name="password"
                class="form-control"
                placeholder="Masukkan password"
                required>
        </div>

        <button type="submit" class="btn btn-login w-100">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            Login
        </button>
    </form>

    <div class="text-center mt-4">
        <p class="small text-muted">
            Belum memiliki akun?
            <a href="{{ route('register') }}"
               class="text-decoration-none fw-bold"
               style="color:#087f69">
                Daftar Sekarang
            </a>
        </p>
    </div>

    <div class="text-center mt-3">
        <small class="text-muted">
            &copy; 2026 DANAWISE. All Rights Reserved.
        </small>
    </div>

</div>

</body>
</html>
