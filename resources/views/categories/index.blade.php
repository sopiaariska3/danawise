<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kategori - DANAWISE</title>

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
        .sidebar a:hover, .sidebar a.active {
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

            <a href="{{ route('categories.index') }}" class="active">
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

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold">Kategori Keuangan</h3>
                    <p class="text-muted mb-0">
                        Kelola kategori pemasukan dan pengeluaran Anda.
                    </p>
                </div>

                <a href="{{ route('categories.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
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

            <div class="card main-card">
                <div class="card-body p-4">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kategori</th>
                                    <th>Jenis</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($categories as $category)
                                    <tr>
                                        <td>{{ $categories->firstItem() + $loop->index }}</td>

                                        <td class="fw-semibold">
                                            {{ $category->name }}
                                        </td>

                                        <td>
                                            @if($category->type === 'income')
                                                <span class="badge bg-success">
                                                    Pemasukan
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    Pengeluaran
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            <a href="{{ route('categories.edit', $category->id) }}"
                                               class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('categories.destroy', $category->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            Belum ada kategori. Silakan tambahkan kategori pertama Anda.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $categories->links() }}
                    </div>

                </div>
            </div>

        </main>
    </div>
</div>

</body>
</html>
