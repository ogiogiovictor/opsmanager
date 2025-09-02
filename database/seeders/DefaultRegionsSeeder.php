<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class DefaultRegionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Region::query()->count() > 0) {
            return;
        }

        $regions = [
            ['region' => 'Oyo', 'businesshub' => 'Oyo', 'service_center' => 'Iwo'],
            ['region' => 'Osun', 'businesshub' => 'Kubwa', 'service_center' => 'Depe'],
            ['region' => 'Kwara', 'businesshub' => 'Maraba', 'service_center' => 'Dapa'],
            ['region' => 'Ibadan', 'businesshub' => 'Apata', 'service_center' => 'Soka'],
            ['region' => 'Ogun', 'businesshub' => 'Dada', 'service_center' => 'Isabella'],
        ];

        foreach ($regions as $r) {
            Region::create($r);
        }
    }
}

