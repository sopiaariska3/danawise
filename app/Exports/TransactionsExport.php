<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransactionsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $transaksi;

    public function __construct(Collection $transaksi)
    {
        $this->transaksi = $transaksi;
    }

    public function collection()
    {
        return $this->transaksi;
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Kategori',
            'Jenis Transaksi',
            'Jumlah (Rp)',
            'Keterangan',
        ];
    }

    public function map($transaksi): array
    {
        return [
            $transaksi->transaction_date->format('d/m/Y'),
            $transaksi->category->name ?? '-',
            $transaksi->type === 'income' ? 'Pemasukan' : 'Pengeluaran',
            $transaksi->amount,
            $transaksi->description ?? '-',
        ];
    }
}
