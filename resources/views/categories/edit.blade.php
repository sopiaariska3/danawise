<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Kategori - DANAWISE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            background: #172554;
            color: white;
            padding: 25px 18px;
        }
        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 7px;
        }
        .sidebar a:hover {
            background: #047857;
            color: white;
        }
        .content {
            padding: 35px;
        }
        .main-card {
            border: 0;
            border-radius: 15px;
            box-shadow: 0 4px 18px rgba(0,0,0,.04);
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-2 sidebar">
            <h4 class="fw-bold mb-1">DANAWISE</h4>
            <small class="text-secondary">Manage Money, Live Wisely</small>
            <hr>

            <a href="{{ route('dashboard') }}">
                <i class="bi bi-grid me-2"></i> Dashboard
            </a>

            <a href="{{ route('transactions.index') }}">
                <i class="bi bi-arrow-left-right me-2"></i> Transaksi
            </a>

            <a href="{{ route('categories.index') }}">
                <i class="bi bi-tags me-2"></i> Kategori
            </a>

            <hr>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-light w-100" type="submit">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </button>
            </form>
        </aside>

        <main class="col-md-10 content">

            <h3 class="fw-bold mb-1">Edit Kategori</h3>
            <p class="text-muted mb-4">
                Perbarui informasi kategori keuangan Anda.
            </p>

            <div class="card main-card">
                <div class="card-body p-4">

                    <form action="{{ route('categories.update', $category->id) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Kategori
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $category->name) }}">

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Jenis Kategori
                            </label>

                            <select name="type"
                                    class="form-select @error('type') is-invalid @enderror">

                                <option value="income"
                                    {{ old('type', $category->type) == 'income' ? 'selected' : '' }}>
                                    Pemasukan
                                </option>

                                <option value="expense"
                                    {{ old('type', $category->type) == 'expense' ? 'selected' : '' }}>
                                    Pengeluaran
                                </option>
                            </select>

                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>

                            <a href="{{ route('categories.index') }}"
                               class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </main>
    </div>
</div>

</body>
</html>
