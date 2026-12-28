<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Transaksi - DANAWISE</title>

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

            <h3 class="fw-bold mb-1">Edit Transaksi</h3>
            <p class="text-muted mb-4">
                Perbarui catatan pemasukan atau pengeluaran.
            </p>

            <div class="card main-card">
                <div class="card-body p-4">

                    <form action="{{ route('transactions.update', $transaction->id) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Transaksi</label>
                            <select name="type" class="form-select">
                                <option value="income"
                                    {{ old('type', $transaction->type) == 'income' ? 'selected' : '' }}>
                                    Pemasukan
                                </option>
                                <option value="expense"
                                    {{ old('type', $transaction->type) == 'expense' ? 'selected' : '' }}>
                                    Pengeluaran
                                </option>
                            </select>
                            @error('type')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="category_id" class="form-select">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $transaction->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jumlah Uang (Rp)</label>
                            <input type="number"
                                   name="amount"
                                   class="form-control"
                                   min="1"
                                   value="{{ old('amount', $transaction->amount) }}">
                            @error('amount')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Transaksi</label>
                            <input type="date"
                                   name="transaction_date"
                                   class="form-control"
                                   value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}">
                            @error('transaction_date')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Keterangan</label>
                            <textarea name="description"
                                      class="form-control"
                                      rows="3">{{ old('description', $transaction->description) }}</textarea>
                            @error('description')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>

                        <a href="{{ route('transactions.index') }}"
                           class="btn btn-secondary">
                            Kembali
                        </a>

                    </form>

                </div>
            </div>

        </main>
    </div>
</div>

</body>
</html>
