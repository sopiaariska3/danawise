<?php

namespace App\Http\Controllers;

use App\Exports\TransactionsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();

        $periode = $request->input('periode', 'bulan');

        $tanggalAwal = match ($periode) {
            'hari' => Carbon::today(),
            'tahun' => Carbon::now()->startOfYear(),
            default => Carbon::now()->startOfMonth(),
        };

        $tanggalAkhir = match ($periode) {
            'hari' => Carbon::today()->endOfDay(),
            'tahun' => Carbon::now()->endOfYear(),
            default => Carbon::now()->endOfMonth(),
        };

        $transaksi = Transaction::with('category')
            ->where('user_id', $userId)
            ->whereBetween('transaction_date', [
                $tanggalAwal->toDateString(),
                $tanggalAkhir->toDateString(),
            ])
            ->orderByDesc('transaction_date')
            ->get();

        $totalPemasukan = $transaksi
            ->where('type', 'income')
            ->sum('amount');

        $totalPengeluaran = $transaksi
            ->where('type', 'expense')
            ->sum('amount');

        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('reports.index', compact(
            'transaksi',
            'periode',
            'tanggalAwal',
            'tanggalAkhir',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo'
        ));
        }

        public function downloadPdf(Request $request)
        {
            $userId = auth()->id();

            $periode = $request->input('periode', 'bulan');

            $tanggalAwal = match ($periode) {
                'hari' => Carbon::today(),
                'tahun' => Carbon::now()->startOfYear(),
                default => Carbon::now()->startOfMonth(),
            };

            $tanggalAkhir = match ($periode) {
                'hari' => Carbon::today()->endOfDay(),
                'tahun' => Carbon::now()->endOfYear(),
                default => Carbon::now()->endOfMonth(),
            };

            $transaksi = Transaction::with('category')
                ->where('user_id', $userId)
                ->whereBetween('transaction_date', [
                    $tanggalAwal->toDateString(),
                    $tanggalAkhir->toDateString(),
                ])
                ->orderByDesc('transaction_date')
                ->get();

            $totalPemasukan = $transaksi
                ->where('type', 'income')
                ->sum('amount');

            $totalPengeluaran = $transaksi
                ->where('type', 'expense')
                ->sum('amount');

            $saldo = $totalPemasukan - $totalPengeluaran;

            $pdf = Pdf::loadView('reports.pdf', compact(
                'transaksi',
                'periode',
                'tanggalAwal',
                'tanggalAkhir',
                'totalPemasukan',
                'totalPengeluaran',
                'saldo'
            ));

            return $pdf->download('Laporan-Keuangan-DANAWISE.pdf');
        }

        public function downloadExcel(Request $request)
        {
            $userId = auth()->id();
            $periode = $request->input('periode', 'bulan');

            $tanggalAwal = match ($periode) {
                'hari' => Carbon::today(),
                'tahun' => Carbon::now()->startOfYear(),
                default => Carbon::now()->startOfMonth(),
            };

            $tanggalAkhir = match ($periode) {
                'hari' => Carbon::today()->endOfDay(),
                'tahun' => Carbon::now()->endOfYear(),
                default => Carbon::now()->endOfMonth(),
            };

            $transaksi = Transaction::with('category')
                ->where('user_id', $userId)
                ->whereBetween('transaction_date', [
                    $tanggalAwal->toDateString(),
                    $tanggalAkhir->toDateString(),
                ])
                ->orderByDesc('transaction_date')
                ->get();

            return Excel::download(
                new TransactionsExport($transaksi),
                'Laporan-Keuangan-DANAWISE.xlsx'
            );
        }

}
