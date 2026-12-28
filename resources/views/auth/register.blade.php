<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi | DANAWISE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #f3f7f8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            font-family: Arial, sans-serif;
        }

        .register-card {
            width: 100%;
            max-width: 450px;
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

        .btn-register {
            background: #087f69;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-register:hover {
            background: #066653;
            color: white;
        }
    </style>
</head>
<body>

<div class="register-card">

    <div class="text-center mb-4">
        <div class="brand-icon">
            <i class="bi bi-wallet2"></i>
        </div>

        <div class="brand">DANAWISE</div>
        <p class="text-muted small">Manage Money, Live Wisely.</p>

        <h5 class="fw-bold mt-4">Buat Akun Baru</h5>
        <p class="text-muted small">Mulai kelola keuangan Anda bersama kami.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Lengkap</label>
            <input type="text" name="name"
                class="form-control"
                placeholder="Masukkan nama lengkap"
                value="{{ old('name') }}"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email"
                class="form-control"
                placeholder="Masukkan email"
                value="{{ old('email') }}"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>
            <input type="password" name="password"
                class="form-control"
                placeholder="Minimal 8 karakter"
                required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Konfirmasi Password</label>
            <input type="password" name="password_confirmation"
                class="form-control"
                placeholder="Ulangi password"
                required>
        </div>

        <button type="submit" class="btn btn-register w-100">
            <i class="bi bi-person-plus me-2"></i>
            Daftar Sekarang
        </button>
    </form>

    <div class="text-center mt-4">
        <p class="small text-muted">
            Sudah memiliki akun?
            <a href="{{ route('login') }}"
               class="text-decoration-none fw-bold"
               style="color:#087f69">
                Login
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
