<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index()
    {
        $budgets = Budget::with('category')
            ->where('user_id', auth()->id())
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->paginate(10);

        return view('budgets.index', compact('budgets'));
    }

    public function create()
    {
        $categories = Category::where('user_id', auth()->id())
            ->where('type', 'expense')
            ->orderBy('name')
            ->get();

        return view('budgets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|integer',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2100',
            'amount' => 'required|numeric|min:1',
        ]);

        $category = Category::where('user_id', auth()->id())
            ->where('type', 'expense')
            ->findOrFail($validated['category_id']);

        Budget::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'category_id' => $category->id,
                'month' => $validated['month'],
                'year' => $validated['year'],
            ],
            [
                'amount' => $validated['amount'],
            ]
        );

        return redirect()->route('budgets.index')
            ->with('success', 'Anggaran berhasil disimpan.');
    }

    public function edit(Budget $budget)
    {
        abort_unless($budget->user_id === auth()->id(), 403);

        $categories = Category::where('user_id', auth()->id())
            ->where('type', 'expense')
            ->orderBy('name')
            ->get();

        return view('budgets.edit', compact('budget', 'categories'));
    }

    public function update(Request $request, Budget $budget)
    {
        abort_unless($budget->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'category_id' => 'required|integer',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2100',
            'amount' => 'required|numeric|min:1',
        ]);

        $category = Category::where('user_id', auth()->id())
            ->where('type', 'expense')
            ->findOrFail($validated['category_id']);

        $budget->update([
            'category_id' => $category->id,
            'month' => $validated['month'],
            'year' => $validated['year'],
            'amount' => $validated['amount'],
        ]);

        return redirect()->route('budgets.index')
            ->with('success', 'Anggaran berhasil diperbarui.');
    }

    public function destroy(Budget $budget)
    {
        abort_unless($budget->user_id === auth()->id(), 403);

        $budget->delete();

        return redirect()->route('budgets.index')
            ->with('success', 'Anggaran berhasil dihapus.');
    }
}
