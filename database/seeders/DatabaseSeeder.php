<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed settings (key-value)
        Setting::set('shop_name', 'Fynal Clean');
        Setting::set('currency', 'Rp ');
        Setting::set('tax_rate', '0');

        // Seed catalog services (skip if already present)
        if (!Service::exists()) {
            Service::create(['name' => 'Cuci Sepatu Biasa', 'price' => 15000, 'duration' => '30 menit']);
            Service::create(['name' => 'Cuci Sepatu Premium', 'price' => 25000, 'duration' => '45 menit']);
            Service::create(['name' => 'Cuci + Pewarnaan', 'price' => 40000, 'duration' => '60 menit']);
            Service::create(['name' => 'Cuci + Pelapis Anti Air', 'price' => 35000, 'duration' => '50 menit']);
            Service::create(['name' => 'Cuci Sepatu Anak', 'price' => 10000, 'duration' => '25 menit']);
            Service::create(['name' => 'Cuci + Dry Clean', 'price' => 30000, 'duration' => '55 menit']);
        }
    }
}
