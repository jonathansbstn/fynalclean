<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class CustomerController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:30',
        ]);
        $customer = Customer::create($data);

        if ($request->expectsJson()) {
            return response()->json($customer);
        }
        return back()->with('success', 'Pelanggan ditambahkan.');
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:30',
        ]);
        $customer->update($data);
        return back()->with('success', 'Pelanggan diupdate.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();
        return back()->with('success', 'Pelanggan dihapus.');
    }

    /** Customer detail with transaction history (JSON, for modal) */
    public function show(Customer $customer): JsonResponse
    {
        $txs = Transaction::where('customer_id', $customer->id)->latest()->get(['no', 'date', 'total']);
        $spent = $txs->sum('total');
        return response()->json([
            'id' => $customer->id,
            'name' => $customer->name,
            'phone' => $customer->phone,
            'txCount' => $txs->count(),
            'spent' => $spent,
            'transactions' => $txs,
        ]);
    }
}
