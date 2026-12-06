<?php

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\Enclosure;
use App\Models\FeedingLog;
use App\Models\FeedType;
use App\Models\Zookeeper;
use Illuminate\Database\Seeder;

class DemoAnimalSeeder extends Seeder
{
    public function run(): void
    {
        $enclosure = Enclosure::query()->firstOrCreate(['zone_name' => 'Savannah']);
        $keeper = Zookeeper::query()->firstOrCreate(['name' => 'Keeper']);
        $feed = FeedType::query()->firstOrCreate(['name' => 'Meat']);

        $animal = Animal::query()->firstOrCreate(
            ['animal_tag_id' => 'LION-06'],
            ['species' => 'Lion', 'enclosure_id' => $enclosure->id],
        );

        FeedingLog::query()->firstOrCreate(
            ['animal_id' => $animal->id, 'feeding_date' => '2026-11-09', 'feeding_time' => '09:30'],
            [
                'zookeeper_id' => $keeper->id,
                'feed_type_id' => $feed->id,
                'feed_quantity_kg' => 2,
                'health_condition' => 'Good',
                'vet_check_required' => false,
            ],
        );
    }
}
