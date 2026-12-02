<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class TransactionController extends Controller
{
    /** Store a new transaction (AJAX JSON from cashier) */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'customer_id' => 'nullable|integer',
            'customer_name' => 'nullable|string|max:100',
            'customer_phone' => 'nullable|string|max:30',
            'items' => 'required|array|min:1',
            'items.*.service_id' => 'nullable|integer',
            'items.*.name' => 'required|string|max:100',
            'items.*.price' => 'required|integer|min:0',
            'items.*.qty' => 'required|integer|min:1',
            'discount' => 'nullable|integer|min:0',
            'pay_method' => 'required|in:tunai,qris,transfer',
        ]);

        $now = now();
        $subtotal = 0;
        foreach ($data['items'] as $it) {
            $subtotal += $it['price'] * $it['qty'];
        }
        $discount = $data['discount'] ?? 0;
        $taxRate = (float) \App\Models\Setting::get('tax_rate', '0');
        $tax = (int) round(($subtotal - $discount) * $taxRate / 100);
        $total = max(0, $subtotal - $discount) + $tax;

        // determine next transaction number
        $maxNo = Transaction::max('no');
        $no = ($maxNo ?? 0) + 1;

        // resolve customer
        $customer = null;
        if (!empty($data['customer_id'])) {
            $customer = Customer::find($data['customer_id']);
        }

        $tx = Transaction::create([
            'no' => $no,
            'customer_id' => $customer?->id,
            'customer_name' => $customer?->name ?? $data['customer_name'] ?? null,
            'customer_phone' => $customer?->phone ?? $data['customer_phone'] ?? null,
            'date' => $now->toDateString(),
            'time' => $now->format('H:i'),
            'discount' => $discount,
            'tax' => $tax,
            'total' => $total,
            'pay_method' => $data['pay_method'],
        ]);

        foreach ($data['items'] as $it) {
            $tx->items()->create([
                'service_id' => $it['service_id'] ?? null,
                'name' => $it['name'],
                'price' => $it['price'],
                'qty' => $it['qty'],
            ]);
        }

        return response()->json([
            'success' => true,
            'transaction' => $tx->load('items'),
        ]);
    }

    /** Transaction detail (JSON, for modal) */
    public function show(Transaction $transaction): JsonResponse
    {
        $tx = $transaction->load('items');
        $subtotal = $tx->items->sum(fn($i) => $i->price * $i->qty);
        return response()->json([
            'id' => $tx->id,
            'no' => $tx->no,
            'date' => $tx->date->format('Y-m-d'),
            'time' => $tx->time,
            'customer_name' => $tx->customer_name,
            'customer_phone' => $tx->customer_phone,
            'pay_method' => $tx->pay_method,
            'items' => $tx->items,
            'discount' => $tx->discount,
            'tax' => $tx->tax,
            'total' => $tx->total,
            'subtotal' => $subtotal,
        ]);
    }

    /** Printable receipt view */
    public function receipt(Transaction $transaction): View
    {
        $tx = $transaction->load('items');
        $subtotal = $tx->items->sum(fn($i) => $i->price * $i->qty);
        return view('receipts.print', [
            'tx' => $tx,
            'subtotal' => $subtotal,
            'shopName' => Setting::get('shop_name', 'Fynal Clean'),
            'currency' => Setting::get('currency', 'Rp '),
        ]);
    }

    public function destroy(Transaction $transaction): JsonResponse|RedirectResponse
    {
        $transaction->delete();
        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Transaksi dihapus.');
    }
}
