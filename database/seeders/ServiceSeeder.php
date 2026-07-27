<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'id' => 'svc-001',
                'name' => 'Haircut Basic',
                'category' => 'Haircut',
                'description' => 'Potong rambut basic sesuai bentuk wajah.',
                'duration_minutes' => 45,
                'price' => 95000,
                'is_popular' => true,
            ],
            [
                'id' => 'svc-002',
                'name' => 'Haircut + Blow',
                'category' => 'Haircut',
                'description' => 'Potong rambut dan blow untuk hasil lebih rapi.',
                'duration_minutes' => 60,
                'price' => 135000,
                'is_popular' => true,
            ],
            [
                'id' => 'svc-003',
                'name' => 'Hair Coloring Full',
                'category' => 'Coloring',
                'description' => 'Pewarnaan rambut full dengan pilihan warna premium.',
                'duration_minutes' => 180,
                'price' => 450000,
                'is_popular' => true,
            ],
            [
                'id' => 'svc-004',
                'name' => 'Balayage Package',
                'category' => 'Coloring',
                'description' => 'Teknik balayage natural termasuk toning.',
                'duration_minutes' => 210,
                'price' => 650000,
                'is_popular' => true,
            ],
            [
                'id' => 'svc-005',
                'name' => 'Hair Spa Relax',
                'category' => 'Treatment',
                'description' => 'Perawatan rambut dan kulit kepala dengan cream spa.',
                'duration_minutes' => 75,
                'price' => 175000,
                'is_popular' => false,
            ],
            [
                'id' => 'svc-006',
                'name' => 'Keratin Treatment',
                'category' => 'Treatment',
                'description' => 'Nutrisi intensif untuk rambut halus dan mudah diatur.',
                'duration_minutes' => 120,
                'price' => 390000,
                'is_popular' => true,
            ],
            [
                'id' => 'svc-007',
                'name' => 'Scalp Detox',
                'category' => 'Treatment',
                'description' => 'Deep cleansing untuk kulit kepala berminyak.',
                'duration_minutes' => 60,
                'price' => 145000,
                'is_popular' => false,
            ],
            [
                'id' => 'svc-008',
                'name' => 'Bridal Hairdo',
                'category' => 'Styling',
                'description' => 'Styling rambut bridal termasuk aksesori dasar.',
                'duration_minutes' => 150,
                'price' => 520000,
                'is_popular' => false,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
