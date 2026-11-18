<?php

namespace Database\Seeders;

use App\Models\Enclosure;
use Illuminate\Database\Seeder;

class EnclosureSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Savannah', 'Rainforest', 'Aquatic', 'Tropical Forests and Grasslands', 'Wetland', 'Grassland Zone'] as $zoneName) {
            Enclosure::query()->firstOrCreate(['zone_name' => $zoneName]);
        }
    }
}
