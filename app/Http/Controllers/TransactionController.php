<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;

class TransactionController extends Controller
{

    public function index(Request $request)
    {
        $userId = auth()->id();

        $query = Transaction::with('category')
            ->where('user_id', $userId);

        // Pencarian berdasarkan keterangan
        if ($request->filled('q')) {
            $query->where('description', 'like', '%' . $request->q . '%');
        }

        // Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id)
                ->whereHas('category', function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                });
        }

        // Filter jenis transaksi
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter tanggal awal
        if ($request->filled('tanggal_awal')) {
            $query->whereDate('transaction_date', '>=', $request->tanggal_awal);
        }

        // Filter tanggal akhir
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('transaction_date', '<=', $request->tanggal_akhir);
        }

        $transactions = $query
            ->latest('transaction_date')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::where('user_id', $userId)
            ->orderBy('name')
            ->get();

        return view('transactions.index', compact(
            'transactions',
            'categories'
        ));
    }


    // Menampilkan form tambah transaksi
    public function create()
    {
        $categories = Category::where('user_id', auth()->id())
            ->orderBy('name')
            ->get();

        return view('transactions.create', compact('categories'));
    }

    // Menyimpan transaksi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:1',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string|max:1000',
        ]);

        $category = Category::where('user_id', auth()->id())
            ->findOrFail($validated['category_id']);

        if ($category->type !== $validated['type']) {
            return back()->withErrors([
                'category_id' => 'Kategori tidak sesuai dengan jenis transaksi.',
            ])->withInput();
        }

        Transaction::create([
            'user_id' => auth()->id(),
            'category_id' => $validated['category_id'],
            'type' => $validated['type'],
            'amount' => $validated['amount'],
            'transaction_date' => $validated['transaction_date'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(Transaction $transaction)
    {
        abort_unless($transaction->user_id === auth()->id(), 403);

        $categories = Category::where('user_id', auth()->id())
            ->orderBy('name')
            ->get();

        return view('transactions.edit', compact(
            'transaction',
            'categories'
        ));
    }

    // Memperbarui transaksi
    public function update(Request $request, Transaction $transaction)
    {
        abort_unless($transaction->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:1',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string|max:1000',
        ]);

        $category = Category::where('user_id', auth()->id())
            ->findOrFail($validated['category_id']);

        if ($category->type !== $validated['type']) {
            return back()->withErrors([
                'category_id' => 'Kategori tidak sesuai dengan jenis transaksi.',
            ])->withInput();
        }

        $transaction->update($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    // Menghapus transaksi
    public function destroy(Transaction $transaction)
    {
        abort_unless($transaction->user_id === auth()->id(), 403);

        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}
