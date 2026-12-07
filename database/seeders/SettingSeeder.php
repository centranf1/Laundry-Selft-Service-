<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            'business_name' => '',
            'timezone' => 'Asia/Jakarta',
            'currency' => 'IDR',
            'pricing_minimum_amount' => '5000',
            'pricing_maximum_amount' => '100000',
            'pricing_rounding_increment' => '1000',
        ] as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
