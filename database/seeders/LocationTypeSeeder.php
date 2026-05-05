<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\LocationType;

class LocationTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            'Portal',
            'Farm',
            'Base',
            'Ponto de interesse',
            'Spawner',
            'Vila',
        ];

        foreach ($types as $type) {
            LocationType::create(['name' => $type]);    
        }
    }
}
