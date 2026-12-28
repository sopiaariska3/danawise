<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Transaksi - DANAWISE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #142d4e;
            color: white;
            padding: 25px 18px;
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
            padding: 12px;
            border-radius: 9px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #087f70;
            color: white;
        }

        .content {
            padding: 35px;
        }

        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .form-control, .form-select {
            padding: 11px;
            border-radius: 9px;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-2 sidebar">
            <div class="brand">
                <i class="bi bi-wallet2"></i> DANAWISE
            </div>

            <a href="{{ route('dashboard') }}">
                <i class="bi bi-grid"></i> Dashboard
            </a>

            <a href="{{ route('transactions.index') }}" class="active">
                <i class="bi bi-arrow-left-right"></i> Transaksi
            </a>

            <a href="#">
                <i class="bi bi-tags"></i> Kategori
            </a>

            <a href="#">
                <i class="bi bi-piggy-bank"></i> Anggaran
            </a>

            <a href="#">
                <i class="bi bi-file-earmark-bar-graph"></i> Laporan
            </a>

            <hr>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-light w-100">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>

        <div class="col-md-10 content">

            <div class="mb-4">
                <a href="{{ route('transactions.index') }}"
                   class="text-decoration-none text-success">
                    <i class="bi bi-arrow-left"></i> Kembali ke Transaksi
                </a>

                <h3 class="fw-bold mt-3">Tambah Transaksi</h3>
                <p class="text-muted">
                    Catat pemasukan atau pengeluaran keuangan Anda.
                </p>
            </div>

            <div class="card p-4">

                <form action="{{ route('transactions.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jenis Transaksi</label>

                        <select name="type" id="type" class="form-select" required>
                            <option value="">-- Pilih Jenis Transaksi --</option>
                            <option value="income" {{ old('type') == 'income' ? 'selected' : '' }}>
                                Pemasukan
                            </option>
                            <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>
                                Pengeluaran
                            </option>
                        </select>

                        @error('type')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori</label>

                        <select name="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                    ({{ $category->type == 'income' ? 'Pemasukan' : 'Pengeluaran' }})
                                </option>
                            @endforeach
                        </select>

                        @error('category_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        @if($categories->isEmpty())
                            <small class="text-danger">
                                Belum ada kategori. Kategori perlu dibuat terlebih dahulu.
                            </small>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nominal (Rp)</label>

                        <input type="number"
                               name="amount"
                               class="form-control"
                               placeholder="Contoh: 50000"
                               min="1"
                               value="{{ old('amount') }}"
                               required>

                        @error('amount')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Transaksi</label>

                        <input type="date"
                               name="transaction_date"
                               class="form-control"
                               value="{{ old('transaction_date', date('Y-m-d')) }}"
                               required>

                        @error('transaction_date')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Deskripsi</label>

                        <textarea name="description"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Masukkan keterangan transaksi">{{ old('description') }}</textarea>

                        @error('description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-save"></i> Simpan Transaksi
                        </button>

                        <a href="{{ route('transactions.index') }}"
                           class="btn btn-secondary px-4">
                            Batal
                        </a>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

</body>
</html>
