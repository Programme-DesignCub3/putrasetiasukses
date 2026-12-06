<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        Partner::query()->forceDelete();

        $items = [
            ['name' => 'Krakatau Steel'],
            ['name' => 'PT Sahabat Baja Sejahtera'],
            ['name' => 'Gunung Garuda'],
            ['name' => 'Master Steel'],
            ['name' => 'Lautan Steel'],
            ['name' => 'Krakatau Posco'],
            ['name' => 'Interworld Steel'],
            ['name' => 'JFE Steel'],
            ['name' => 'Nippon Steel'],
            ['name' => 'Toyo Kohan'],
            ['name' => 'Dharma Polimetal'],
            ['name' => 'Bakrie Metal'],
            ['name' => 'Hanil Jaya Steel'],
            ['name' => 'Sarana Steel'],
            ['name' => 'BlueScope Steel'],
            ['name' => 'Essar Steel'],
        ];

        foreach ($items as $item) {
            Partner::query()->create($item);
        }
    }
}
