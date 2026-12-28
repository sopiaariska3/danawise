<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Anggaran - DANAWISE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #14213d;
            position: fixed;
            padding: 25px 18px;
            color: white;
        }
        .brand {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 35px;
        }
        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 9px;
            margin-bottom: 8px;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #10b981;
            color: white;
        }
        .main-content {
            margin-left: 250px;
            padding: 35px;
        }
        .content-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            max-width: 750px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }
        @media(max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">
        <i class="bi bi-wallet2"></i> DANAWISE
    </div>

    <a href="{{ route('dashboard') }}">
        <i class="bi bi-grid me-2"></i> Dashboard
    </a>

    <a href="{{ route('transactions.index') }}">
        <i class="bi bi-arrow-left-right me-2"></i> Transaksi
    </a>

    <a href="{{ route('categories.index') }}">
        <i class="bi bi-tags me-2"></i> Kategori
    </a>

    <a href="{{ route('budgets.index') }}" class="active">
        <i class="bi bi-wallet me-2"></i> Anggaran
    </a>

    <hr>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-outline-light w-100" type="submit">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </button>
    </form>
</aside>

<main class="main-content">
    <div class="mb-4">
        <h3 class="fw-bold">Tambah Anggaran</h3>
        <p class="text-secondary">Tentukan batas pengeluaran bulanan Anda.</p>
    </div>

    <div class="content-card">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('budgets.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori Pengeluaran</label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Bulan</label>
                <select name="month" class="form-select" required>
                    <option value="">-- Pilih Bulan --</option>
                    @foreach(range(1, 12) as $bulan)
                        <option value="{{ $bulan }}"
                            {{ old('month', date('n')) == $bulan ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tahun</label>
                <input type="number"
                       name="year"
                       class="form-control"
                       min="2020"
                       max="2100"
                       value="{{ old('year', date('Y')) }}"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Jumlah Anggaran (Rp)</label>
                <input type="number"
                       name="amount"
                       class="form-control"
                       min="1"
                       placeholder="Contoh: 500000"
                       value="{{ old('amount') }}"
                       required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i> Simpan Anggaran
                </button>

                <a href="{{ route('budgets.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</main>

</body>
</html>
