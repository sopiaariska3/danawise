<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Budget;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        // Total seluruh pemasukan
        $totalPemasukan = Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->sum('amount');

        // Total seluruh pengeluaran
        $totalPengeluaran = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->sum('amount');

        // Saldo
        $saldo = $totalPemasukan - $totalPengeluaran;

        // Pemasukan bulan ini
        $pemasukanBulanan = Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->whereMonth('transaction_date', $bulanIni)
            ->whereYear('transaction_date', $tahunIni)
            ->sum('amount');

        // Pengeluaran bulan ini
        $pengeluaranBulanan = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->whereMonth('transaction_date', $bulanIni)
            ->whereYear('transaction_date', $tahunIni)
            ->sum('amount');

        // Total anggaran bulan ini
        $totalAnggaran = Budget::where('user_id', $userId)
            ->where('month', $bulanIni)
            ->where('year', $tahunIni)
            ->sum('amount');

        // Sisa anggaran
        $sisaAnggaran = $totalAnggaran - $pengeluaranBulanan;

        // Peringatan anggaran berdasarkan kategori
        $peringatanAnggaran = Budget::with('category')
            ->where('user_id', $userId)
            ->where('month', $bulanIni)
            ->where('year', $tahunIni)
            ->get()
            ->map(function ($budget) use ($userId) {

                $terpakai = Transaction::where('user_id', $userId)
                    ->where('category_id', $budget->category_id)
                    ->where('type', 'expense')
                    ->whereMonth('transaction_date', $budget->month)
                    ->whereYear('transaction_date', $budget->year)
                    ->sum('amount');

                $persentase = $budget->amount > 0
                    ? ($terpakai / $budget->amount) * 100
                    : 0;

                $budget->pengeluaran_terpakai = $terpakai;
                $budget->persentase = round($persentase, 1);
                $budget->sisa_anggaran = $budget->amount - $terpakai;

                if ($persentase >= 100) {
                    $budget->status_anggaran = 'terlampaui';
                } elseif ($persentase >= 80) {
                    $budget->status_anggaran = 'peringatan';
                } else {
                    $budget->status_anggaran = 'aman';
                }

                return $budget;
            });

        // Transaksi terbaru
        $transaksiTerbaru = Transaction::with('category')
            ->where('user_id', $userId)
            ->latest('transaction_date')
            ->latest('id')
            ->take(5)
            ->get();

        // Grafik enam bulan terakhir
        $labels = [];
        $dataPemasukan = [];
        $dataPengeluaran = [];

        for ($i = 5; $i >= 0; $i--) {
            $tanggal = Carbon::now()->subMonths($i);

            $labels[] = $tanggal->translatedFormat('M Y');

            $dataPemasukan[] = (float) Transaction::where('user_id', $userId)
                ->where('type', 'income')
                ->whereMonth('transaction_date', $tanggal->month)
                ->whereYear('transaction_date', $tanggal->year)
                ->sum('amount');

            $dataPengeluaran[] = (float) Transaction::where('user_id', $userId)
                ->where('type', 'expense')
                ->whereMonth('transaction_date', $tanggal->month)
                ->whereYear('transaction_date', $tanggal->year)
                ->sum('amount');
        }

        return view('dashboard', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'pemasukanBulanan',
            'pengeluaranBulanan',
            'totalAnggaran',
            'sisaAnggaran',
            'peringatanAnggaran',
            'transaksiTerbaru',
            'labels',
            'dataPemasukan',
            'dataPengeluaran'
        ));
    }
}
