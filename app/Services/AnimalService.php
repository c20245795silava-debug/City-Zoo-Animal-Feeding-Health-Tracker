<?php

namespace App\Services;

use App\Models\Animal;
use Illuminate\Support\Facades\DB;

class AnimalService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function createAnimal(array $data): Animal
    {
        return DB::transaction(fn () => Animal::create($this->sanitizeAnimalData($data)));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateAnimal(Animal $animal, array $data): Animal
    {
        return DB::transaction(function () use ($animal, $data) {
            $animal->update($this->sanitizeAnimalData($data));

            return $animal->refresh();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function sanitizeAnimalData(array $data): array
    {
        foreach (['animal_tag_id', 'species'] as $field) {
            if (isset($data[$field])) {
                $data[$field] = trim(strip_tags((string) $data[$field]));
            }
        }

        if (isset($data['animal_tag_id'])) {
            $data['animal_tag_id'] = strtoupper($data['animal_tag_id']);
        }

        return $data;
    }
}
