<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class SettingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'shop_name' => 'required|string|max:100',
            'currency' => 'required|string|max:20',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
        ]);
        Setting::set('shop_name', $data['shop_name']);
        Setting::set('currency', $data['currency']);
        Setting::set('tax_rate', (string) ($data['tax_rate'] ?? '0'));
        return back()->with('success', 'Pengaturan disimpan.');
    }

    public function export(): RedirectResponse
    {
        $data = [
            'settings' => Setting::all()->toArray(),
            'services' => \App\Models\Service::all(),
            'customers' => \App\Models\Customer::all(),
            'transactions' => \App\Models\Transaction::with('items')->get(),
            'expenses' => \App\Models\Expense::all(),
        ];
        $filename = 'cashier-cuci-sepatu-' . todayStr() . '.json';
        $content = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        return response($content, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }

    public function reset(): RedirectResponse
    {
        \App\Models\Service::truncate();
        \App\Models\Customer::truncate();
        \App\Models\Transaction::truncate();
        \App\Models\TransactionItem::truncate();
        \App\Models\Expense::truncate();
        Setting::truncate();
        $this->seed([\Database\Seeders\DatabaseSeeder::class]);
        return back()->with('success', 'Semua data direset ke awal.');
    }

    private function seed($seeder)
    {
        $this->app['seeder']->call($seeder);
    }
}
