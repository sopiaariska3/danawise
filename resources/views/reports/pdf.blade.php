<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan DANAWISE</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #263238;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #087f70;
            padding-bottom: 15px;
        }

        .header h1 {
            color: #087f70;
            margin-bottom: 5px;
        }

        .summary {
            width: 100%;
            margin-bottom: 20px;
        }

        .summary td {
            width: 33.33%;
            padding: 12px;
            border: 1px solid #ddd;
        }

        .label {
            color: #666;
            font-size: 10px;
        }

        .value {
            font-size: 14px;
            font-weight: bold;
            margin-top: 7px;
        }

        table.transactions {
            width: 100%;
            border-collapse: collapse;
        }

        .transactions th {
            background: #142b49;
            color: white;
            padding: 9px;
        }

        .transactions td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .income {
            color: green;
        }

        .expense {
            color: red;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            color: #777;
            font-size: 10px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>DANAWISE</h1>
        <p>Manage Money, Live Wisely.</p>
        <h3>LAPORAN KEUANGAN PRIBADI</h3>
        <p>
            Periode:
            {{ $tanggalAwal->format('d/m/Y') }}
            - {{ $tanggalAkhir->format('d/m/Y') }}
        </p>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="label">Total Pemasukan</div>
                <div class="value income">
                    Rp{{ number_format($totalPemasukan, 0, ',', '.') }}
                </div>
            </td>
            <td>
                <div class="label">Total Pengeluaran</div>
                <div class="value expense">
                    Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}
                </div>
            </td>
            <td>
                <div class="label">Selisih Periode</div>
                <div class="value">
                    Rp{{ number_format($saldo, 0, ',', '.') }}
                </div>
            </td>
        </tr>
    </table>

    <h3>Detail Transaksi</h3>

    <table class="transactions">
        <thead>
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
                    <td>{{ $item->transaction_date->format('d/m/Y') }}</td>
                    <td>{{ $item->category->name }}</td>
                    <td>
                        {{ $item->type == 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                    </td>
                    <td>
                        Rp{{ number_format($item->amount, 0, ',', '.') }}
                    </td>
                    <td>{{ $item->description ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">
                        Tidak ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Laporan dibuat oleh sistem DANAWISE.
    </div>

</body>
</html>
