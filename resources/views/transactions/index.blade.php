<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transaksi - DANAWISE</title>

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

        .table th {
            color: #64748b;
            font-size: 13px;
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

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold">Daftar Transaksi</h3>
                    <p class="text-muted">Kelola pemasukan dan pengeluaran Anda.</p>
                </div>

                <a href="{{ route('transactions.create') }}"
                   class="btn btn-success">
                    <i class="bi bi-plus-circle"></i>
                    Tambah Transaksi
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

                        
            {{-- PANEL PENCARIAN DAN FILTER --}}
            <div class="card p-4 mb-4">
                <h5 class="fw-bold mb-3">
                    <i class="bi bi-funnel me-2"></i>
                    Pencarian dan Filter Transaksi
                </h5>

                <form action="{{ route('transactions.index') }}" method="GET">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Cari Keterangan</label>
                            <input type="text"
                                name="q"
                                class="form-control"
                                placeholder="Masukkan keterangan transaksi..."
                                value="{{ request('q') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <select name="category_id" class="form-select">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Jenis Transaksi</label>
                            <select name="type" class="form-select">
                                <option value="">Semua Jenis</option>
                                <option value="income" {{ request('type') == 'income' ? 'selected' : '' }}>
                                    Pemasukan
                                </option>
                                <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>
                                    Pengeluaran
                                </option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tanggal Awal</label>
                            <input type="date"
                                name="tanggal_awal"
                                class="form-control"
                                value="{{ request('tanggal_awal') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date"
                                name="tanggal_akhir"
                                class="form-control"
                                value="{{ request('tanggal_akhir') }}">
                        </div>

                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-search me-1"></i>
                                Cari Transaksi
                            </button>

                            <a href="{{ route('transactions.index') }}"
                            class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>
                                Reset Filter
                            </a>
                        </div>

                    </div>
                </form>
            </div>

            {{-- TABEL TRANSAKSI --}}
            <div class="card p-4">
                <div class="table-responsive">

                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th>Kategori</th>
                                <th>Jenis</th>
                                <th>Nominal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($transactions as $index => $transaction)
                                <tr>
                                    <td>{{ $transactions->firstItem() + $index }}</td>

                                    <td>
                                        {{ $transaction->transaction_date->format('d/m/Y') }}
                                    </td>

                                    <td>
                                        {{ $transaction->description ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $transaction->category->name ?? '-' }}
                                    </td>

                                    <td>
                                        @if($transaction->type == 'income')
                                            <span class="badge bg-success">Pemasukan</span>
                                        @else
                                            <span class="badge bg-danger">Pengeluaran</span>
                                        @endif
                                    </td>

                                    <td class="fw-bold">
                                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <a href="{{ route('transactions.edit', $transaction->id) }}"
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('transactions.destroy', $transaction->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        Belum ada transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $transactions->links() }}
            </div>

        </div>
    </div>
</div>

</body>
</html>
