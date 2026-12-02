<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Expense;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /** Dashboard */
    public function dashboard(): View
    {
        $today = todayStr();
        $month = now()->format('Y-m');

        $tx = Transaction::query();
        $incomeToday = $tx->clone()->whereDate('date', $today)->sum('total');
        $incomeMonth = $tx->clone()->where('date', 'like', "$month-%")->sum('total');
        $expensesMonth = Expense::query()->where('date', 'like', "$month-%")->sum('amount');
        $expensesToday = Expense::query()->whereDate('date', $today)->sum('amount');
        $profitMonth = $incomeMonth - $expensesMonth;

        // last 7 days
        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i);
            $ds = $d->toDateString();
            $inc = Transaction::whereDate('date', $ds)->sum('total');
            $days[] = [
                'label' => ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'][$d->dayOfWeek],
                'inc' => $inc,
            ];
        }
        $maxInc = max(1, ...array_column($days, 'inc'));

        // top services
        $topSvc = TransactionItem::selectRaw('name, COUNT(*) as c')
            ->groupBy('name')
            ->orderByDesc('c')
            ->limit(4)
            ->pluck('c', 'name');

        $recent = Transaction::latest()->with('items')->limit(6)->get();

        return view('dashboard', compact(
            'incomeToday', 'incomeMonth', 'expensesMonth', 'expensesToday',
            'profitMonth', 'days', 'maxInc', 'topSvc', 'recent', 'today'
        ));
    }

    /** Cashier / new transaction form */
    public function cashier(Request $request): View
    {
        $services = Service::orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();

        return view('cashier', compact('services', 'customers'));
    }

    /** Transactions list */
    public function transactions(): View
    {
        $list = Transaction::latest()->with('items')->get();
        return view('transactions', compact('list'));
    }

    /** Catalog */
    public function catalog(): View
    {
        $services = Service::orderBy('name')->get();
        return view('catalog', compact('services'));
    }

    /** Customers */
    public function customers(): View
    {
        $customers = Customer::orderBy('name')->get();
        return view('customers', compact('customers'));
    }

    /** Expenses */
    public function expenses(): View
    {
        $expenses = Expense::orderByDesc('date')->orderByDesc('id')->get();
        $month = now()->format('Y-m');
        $monthTotal = Expense::where('date', 'like', "$month-%")->sum('amount');
        $totalAll = Expense::sum('amount');

        $cats = Expense::selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->pluck('total', 'category');

        return view('expenses', compact('expenses', 'monthTotal', 'totalAll', 'cats'));
    }

    /** Settings */
    public function settings(): View
    {
        $settings = \App\Models\Setting::asArray();
        $counts = [
            'services' => Service::count(),
            'customers' => Customer::count(),
            'transactions' => Transaction::count(),
            'expenses' => Expense::count(),
        ];
        return view('settings', compact('settings', 'counts'));
    }
}
