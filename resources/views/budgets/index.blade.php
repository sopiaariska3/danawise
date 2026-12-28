<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Anggaran Bulanan - DANAWISE</title>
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
            padding: 25px;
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
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Anggaran Bulanan</h3>
            <p class="text-secondary mb-0">
                Kelola batas pengeluaran keuangan Anda.
            </p>
        </div>

        <a href="{{ route('budgets.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i> Tambah Anggaran
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="content-card">
        <h5 class="fw-bold mb-3">Daftar Anggaran</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kategori</th>
                        <th>Bulan</th>
                        <th>Tahun</th>
                        <th>Jumlah Anggaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($budgets as $budget)
                        <tr>
                            <td>{{ $budgets->firstItem() + $loop->index }}</td>
                            <td>{{ $budget->category->name }}</td>
                            <td>
                                {{ \Carbon\Carbon::create()->month($budget->month)->translatedFormat('F') }}
                            </td>
                            <td>{{ $budget->year }}</td>
                            <td class="fw-semibold text-success">
                                Rp{{ number_format($budget->amount, 0, ',', '.') }}
                            </td>
                            <td>
                                <a href="{{ route('budgets.edit', $budget->id) }}"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('budgets.destroy', $budget->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus anggaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">
                                Belum ada anggaran bulanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $budgets->links() }}
    </div>
</main>

</body>
</html>
