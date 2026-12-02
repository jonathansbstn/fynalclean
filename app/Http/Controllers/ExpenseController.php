<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ExpenseController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'date' => 'required|date',
            'category' => 'required|string|max:50',
            'amount' => 'required|integer|min:0',
            'note' => 'nullable|string|max:255',
        ]);
        Expense::create($data);
        return back()->with('success', 'Pengeluaran dicatat.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $expense->delete();
        return back()->with('success', 'Pengeluaran dihapus.');
    }
}
