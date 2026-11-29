<?php

namespace Database\Seeders;

use App\Models\ParkingSlot;
use Illuminate\Database\Seeder;

class ParkingSlotSeeder extends Seeder
{
    public function run(): void
    {
        $slots = [
            ['slot_number' => 'A01', 'slot_type' => 'Car'],
            ['slot_number' => 'A02', 'slot_type' => 'Car'],
            ['slot_number' => 'A03', 'slot_type' => 'Car'],
            ['slot_number' => 'M01', 'slot_type' => 'Motorcycle'],
            ['slot_number' => 'M02', 'slot_type' => 'Motorcycle'],
            ['slot_number' => 'V01', 'slot_type' => 'Van'],
        ];

        foreach ($slots as $slot) {
            ParkingSlot::firstOrCreate(
                ['slot_number' => $slot['slot_number']],
                [
                    'slot_type' => $slot['slot_type'],
                    'status' => 'Available',
                ]
            );
        }
    }
}
