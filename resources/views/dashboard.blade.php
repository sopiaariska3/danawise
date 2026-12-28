<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | DANAWISE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: #f4f7fa;
            font-family: Arial, sans-serif;
            color: #243047;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #14243b;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 18px;
            color: white;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            color: #38c9a3;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .sidebar .subtitle {
            color: #aab6c7;
            font-size: 11px;
            margin-bottom: 40px;
        }

        .menu-label {
            color: #8290a5;
            font-size: 11px;
            font-weight: bold;
            margin: 25px 12px 12px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 9px;
            text-decoration: none;
            color: #bdc8d8;
            font-size: 14px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: #087f69;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .welcome {
            font-size: 25px;
            font-weight: 700;
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 15px;
            padding: 23px;
            height: 100%;
            box-shadow: 0 4px 15px rgba(0,0,0,.035);
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 21px;
            margin-bottom: 18px;
        }

        .stat-title {
            color: #8490a2;
            font-size: 13px;
        }

        .stat-value {
            font-size: 22px;
            font-weight: 700;
            margin-top: 7px;
            overflow-wrap: anywhere;
        }

        .content-card {
            background: white;
            padding: 24px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.035);
            height: 100%;
        }

        .section-title {
            font-size: 17px;
            font-weight: 700;
        }

        .table th {
            color: #8290a5;
            font-size: 12px;
            font-weight: 600;
            border-bottom: 1px solid #edf0f4;
        }

        .table td {
            font-size: 13px;
            vertical-align: middle;
            padding-top: 15px;
            padding-bottom: 15px;
        }

        .badge-income {
            background: #e1f7ef;
            color: #087f69;
        }

        .badge-expense {
            background: #fde9e9;
            color: #d64c4c;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e0f5ef;
            color: #087f69;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 20px 10px;
            }

            .sidebar .brand {
                font-size: 12px;
                text-align: center;
            }

            .sidebar .subtitle,
            .sidebar .menu-label,
            .sidebar a span {
                display: none;
            }

            .sidebar a {
                justify-content: center;
                padding: 14px 5px;
            }

            .main-content {
                margin-left: 75px;
                padding: 18px 12px;
            }

            .welcome {
                font-size: 19px;
            }

            .stat-value {
                font-size: 17px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        <i class="bi bi-wallet2"></i> DANAWISE
    </div>

    <div class="subtitle">Manage Money, Live Wisely.</div>

    <div class="menu-label">MENU UTAMA</div>

    <a href="{{ route('dashboard') }}" class="active">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('transactions.index') }}">
        <i class="bi bi-arrow-left-right"></i>
        Transaksi
    </a>

    <a href="{{ route('categories.index') }}">
        <i class="bi bi-tags"></i> Kategori
    </a>

    <a href="{{ route('budgets.index') }}">
        <i class="bi bi-wallet"></i>
        Anggaran
    </a>

    <a href="{{ route('reports.index') }}"
        class="sidebar-link">
        <i class="bi bi-file-earmark-bar-graph"></i>
        <span>Laporan</span>
    </a>

    <div class="menu-label">AKUN</div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit"
            class="btn text-start w-100 text-white-50"
            style="font-size:14px">
            <i class="bi bi-box-arrow-right me-2"></i>
            <span>Logout</span>
        </button>
    </form>

</aside>

<!-- MAIN CONTENT -->
<main class="main-content">

    <!-- TOPBAR -->
    <div class="topbar">
        <div>
            <div class="welcome">Dashboard</div>
            <div class="text-muted small">
                Ringkasan keuangan pribadi Anda.
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <div class="text-end me-2">
                <div class="fw-bold small">{{ auth()->user()->name }}</div>
                <div class="text-muted" style="font-size:11px">Pengguna</div>
            </div>

            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon" style="background:#e0f5ef;color:#087f69">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div class="stat-title">Total Saldo</div>
                <div class="stat-value">
                    Rp {{ number_format($saldo, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon" style="background:#e4f1ff;color:#3284d6">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div class="stat-title">Total Pemasukan</div>
                <div class="stat-value">
                    Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fde9e9;color:#d64c4c">
                    <i class="bi bi-graph-down-arrow"></i>
                </div>
                <div class="stat-title">Total Pengeluaran</div>
                <div class="stat-value">
                    Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fff3dc;color:#dc9b26">
                    <i class="bi bi-piggy-bank"></i>
                </div>
                <div class="stat-title">Sisa Anggaran Bulan Ini</div>
                <div class="stat-value">
                    Rp {{ number_format($sisaAnggaran, 0, ',', '.') }}
                </div>
            </div>
        </div>

    </div>

    <!-- GRAFIK DAN RINGKASAN -->
    <div class="row g-3 mb-4">

        <div class="col-lg-8">
            <div class="content-card">
                <div class="section-title mb-1">
                    Grafik Keuangan
                </div>
                <p class="text-muted small mb-4">
                    Perbandingan pemasukan dan pengeluaran enam bulan terakhir.
                </p>

                <canvas id="financeChart" height="115"></canvas>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="content-card">
                <div class="section-title mb-3">
                    Ringkasan Bulan Ini
                </div>

                <div class="mb-4">
                    <div class="text-muted small mb-2">Pemasukan</div>
                    <div class="fw-bold fs-5 text-success">
                        Rp {{ number_format($pemasukanBulanan, 0, ',', '.') }}
                    </div>
                </div>

                <hr>

                <div class="mb-4">
                    <div class="text-muted small mb-2">Pengeluaran</div>
                    <div class="fw-bold fs-5 text-danger">
                        Rp {{ number_format($pengeluaranBulanan, 0, ',', '.') }}
                    </div>
                </div>

                <hr>

                <div>
                    <div class="text-muted small mb-2">Total Anggaran</div>
                    <div class="fw-bold fs-5">
                        Rp {{ number_format($totalAnggaran, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

    </div>


    <!-- PERINGATAN ANGGARAN -->
    <div class="content-card mb-4">
        <div class="section-title mb-1">
            <i class="bi bi-shield-check text-success me-2"></i>
            Pemantauan Anggaran
        </div>

        <p class="text-muted small mb-4">
            Status penggunaan anggaran bulan ini.
        </p>

        @forelse($peringatanAnggaran as $budget)

            @if($budget->status_anggaran == 'terlampaui')
                <div class="alert alert-danger">
                    <strong>Anggaran Terlampaui!</strong>
                    Kategori {{ $budget->category->name }}
                    telah melewati batas anggaran.
                </div>
            @elseif($budget->status_anggaran == 'peringatan')
                <div class="alert alert-warning">
                    <strong>Peringatan Anggaran!</strong>
                    Pengeluaran kategori {{ $budget->category->name }}
                    sudah mencapai {{ $budget->persentase }}%.
                </div>
            @else
                <div class="alert alert-success">
                    <strong>Anggaran Aman.</strong>
                    Kategori {{ $budget->category->name }}
                    masih dalam batas anggaran.
                </div>
            @endif

            <div class="mb-4">
                <div class="d-flex justify-content-between mb-2">
                    <strong>{{ $budget->category->name }}</strong>
                    <span>{{ $budget->persentase }}%</span>
                </div>

                <div class="progress" style="height: 12px;">
                    <div class="progress-bar
                        {{ $budget->status_anggaran == 'terlampaui' ? 'bg-danger' : ($budget->status_anggaran == 'peringatan' ? 'bg-warning' : 'bg-success') }}"
                        style="width: {{ min($budget->persentase, 100) }}%">
                    </div>
                </div>

                <div class="small text-muted mt-2">
                    Pengeluaran:
                    Rp{{ number_format($budget->pengeluaran_terpakai, 0, ',', '.') }}
                    <br>
                    Anggaran:
                    Rp{{ number_format($budget->amount, 0, ',', '.') }}
                    <br>
                    Sisa:
                    Rp{{ number_format($budget->sisa_anggaran, 0, ',', '.') }}
                </div>
            </div>

        @empty
            <div class="text-center text-muted py-4">
                <i class="bi bi-wallet2 fs-2"></i>
                <p class="mt-2">Belum ada anggaran bulan ini.</p>

                <a href="{{ route('budgets.create') }}"
                   class="btn btn-success btn-sm">
                    Buat Anggaran
                </a>
            </div>
        @endforelse
    </div>


    <!-- TRANSAKSI TERBARU -->
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <div class="section-title">Transaksi Terbaru</div>
                <div class="text-muted small">
                    Lima aktivitas keuangan terakhir Anda.
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>TANGGAL</th>
                        <th>KATEGORI</th>
                        <th>DESKRIPSI</th>
                        <th>JENIS</th>
                        <th class="text-end">NOMINAL</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transaksiTerbaru as $transaksi)
                        <tr>
                            <td>
                                {{ $transaksi->transaction_date->format('d/m/Y') }}
                            </td>

                            <td class="fw-semibold">
                                {{ $transaksi->category->name }}
                            </td>

                            <td>
                                {{ $transaksi->description ?? '-' }}
                            </td>

                            <td>
                                @if($transaksi->type === 'income')
                                    <span class="badge badge-income">Pemasukan</span>
                                @else
                                    <span class="badge badge-expense">Pengeluaran</span>
                                @endif
                            </td>

                            <td class="text-end fw-bold">
                                @if($transaksi->type === 'income')
                                    <span class="text-success">+</span>
                                @else
                                    <span class="text-danger">-</span>
                                @endif

                                Rp {{ number_format($transaksi->amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-receipt fs-2 d-block mb-2"></i>
                                Belum ada transaksi.
                                <br>
                                Transaksi Anda akan muncul di sini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <div class="text-center text-muted small mt-4">
        &copy; 2026 DANAWISE. Manage Money, Live Wisely.
    </div>

</main>

<!-- CHART -->
<script>
    const ctx = document.getElementById('financeChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [
                {
                    label: 'Pemasukan',
                    data: @json($dataPemasukan),
                    backgroundColor: '#16a085',
                    borderRadius: 6
                },
                {
                    label: 'Pengeluaran',
                    data: @json($dataPengeluaran),
                    backgroundColor: '#ef7676',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                        }
                    }
                }
            }
        }
    });
</script>

</body>
</html>