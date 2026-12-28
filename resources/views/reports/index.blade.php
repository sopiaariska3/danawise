<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Keuangan - DANAWISE</title>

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
            background: #142b49;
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

        .sidebar a:hover,
        .sidebar a.active {
            background: #087f70;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 35px;
        }

        .content-card {
            background: white;
            border-radius: 15px;
            padding: 24px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .summary-card {
            border: none;
            border-radius: 15px;
            padding: 23px;
            background: white;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            height: 100%;
        }

        .summary-icon {
            font-size: 25px;
            color: #087f70;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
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

    <a href="{{ route('budgets.index') }}">
        <i class="bi bi-wallet me-2"></i> Anggaran
    </a>

    <a href="{{ route('reports.index') }}" class="active">
        <i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan
    </a>

    <a href="{{ route('reports.downloadPdf', ['periode' => $periode]) }}"
        class="btn btn-danger mt-3">
        <i class="bi bi-file-earmark-pdf me-2"></i>
        Download Laporan PDF
    </a>

    <a href="{{ route('reports.downloadExcel', ['periode' => $periode]) }}"
        class="btn btn-success mt-3">
        <i class="bi bi-file-earmark-excel me-2"></i>
        Download Laporan Excel
    </a>

    <hr>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-outline-light w-100">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </button>
    </form>
</div>

<div class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold">Laporan Keuangan</h3>
            <p class="text-muted mb-0">
                Ringkasan pemasukan dan pengeluaran Anda.
            </p>
        </div>
    </div>

    <div class="content-card mb-4">
        <form action="{{ route('reports.index') }}" method="GET">
            <div class="row align-items-end">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Pilih Periode</label>

                    <select name="periode" class="form-select">
                        <option value="hari" {{ $periode == 'hari' ? 'selected' : '' }}>
                            Harian
                        </option>

                        <option value="bulan" {{ $periode == 'bulan' ? 'selected' : '' }}>
                            Bulanan
                        </option>

                        <option value="tahun" {{ $periode == 'tahun' ? 'selected' : '' }}>
                            Tahunan
                        </option>
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-search me-1"></i> Tampilkan
                    </button>
                </div>
            </div>
        </form>

        <div class="small text-muted">
            Periode:
            {{ $tanggalAwal->format('d/m/Y') }}
            sampai
            {{ $tanggalAkhir->format('d/m/Y') }}
        </div>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="summary-card">
                <div class="summary-icon">
                    <i class="bi bi-arrow-down-circle"></i>
                </div>
                <p class="text-muted mt-3 mb-1">Total Pemasukan</p>
                <h4 class="fw-bold text-success">
                    Rp{{ number_format($totalPemasukan, 0, ',', '.') }}
                </h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card">
                <div class="summary-icon">
                    <i class="bi bi-arrow-up-circle"></i>
                </div>
                <p class="text-muted mt-3 mb-1">Total Pengeluaran</p>
                <h4 class="fw-bold text-danger">
                    Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}
                </h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card">
                <div class="summary-icon">
                    <i class="bi bi-wallet2"></i>
                </div>
                <p class="text-muted mt-3 mb-1">Selisih Periode</p>
                <h4 class="fw-bold {{ $saldo >= 0 ? 'text-primary' : 'text-danger' }}">
                    Rp{{ number_format($saldo, 0, ',', '.') }}
                </h4>
            </div>
        </div>

    </div>

    <div class="content-card">
        <h5 class="fw-bold mb-4">Detail Transaksi</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transaksi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $item->transaction_date->format('d/m/Y') }}
                            </td>

                            <td>{{ $item->category->name }}</td>

                            <td>
                                @if($item->type == 'income')
                                    <span class="badge bg-success">Pemasukan</span>
                                @else
                                    <span class="badge bg-danger">Pengeluaran</span>
                                @endif
                            </td>

                            <td class="fw-semibold">
                                Rp{{ number_format($item->amount, 0, ',', '.') }}
                            </td>

                            <td>{{ $item->description ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada transaksi pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
