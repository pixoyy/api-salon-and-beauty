<?php

namespace Database\Seeders;

use App\Models\Stylist;
use Illuminate\Database\Seeder;

class StylistSeeder extends Seeder
{
    public function run(): void
    {
        $stylists = [
            [
                'id' => 'sty-001',
                'name' => 'Nadia Putri',
                'specialization' => 'Color Specialist',
                'rating' => 4.9,
                'review_count' => 128,
                'experience_years' => 8,
                'photo_url' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?w=800',
                'skills' => ['Balayage', 'Hair Coloring', 'Highlight'],
                'bio' => 'Spesialis pewarnaan rambut natural dan modern look.',
            ],
            [
                'id' => 'sty-002',
                'name' => 'Rizky Ananda',
                'specialization' => 'Haircut Specialist',
                'rating' => 4.8,
                'review_count' => 102,
                'experience_years' => 7,
                'photo_url' => 'https://images.unsplash.com/photo-1521119989659-a83eee488004?w=800',
                'skills' => ['Layer Cut', 'Bob Cut', 'Pixie Cut'],
                'bio' => 'Ahli haircut presisi untuk semua bentuk wajah.',
            ],
            [
                'id' => 'sty-003',
                'name' => 'Maya Sari',
                'specialization' => 'Treatment Specialist',
                'rating' => 4.9,
                'review_count' => 141,
                'experience_years' => 10,
                'photo_url' => 'https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?w=800',
                'skills' => ['Hair Spa', 'Keratin', 'Scalp Detox'],
                'bio' => 'Fokus pada kesehatan kulit kepala dan nutrisi rambut.',
            ],
            [
                'id' => 'sty-004',
                'name' => 'Dewi Lestari',
                'specialization' => 'Balayage Expert',
                'rating' => 4.8,
                'review_count' => 95,
                'experience_years' => 6,
                'photo_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=800',
                'skills' => ['Balayage', 'Ombre', 'Babylights'],
                'bio' => 'Membuat dimensi warna rambut dengan teknik modern.',
            ],
            [
                'id' => 'sty-005',
                'name' => 'Putra Mahendra',
                'specialization' => 'Men Styling Specialist',
                'rating' => 4.7,
                'review_count' => 74,
                'experience_years' => 5,
                'photo_url' => 'https://images.unsplash.com/photo-1504593811423-6dd665756598?w=800',
                'skills' => ['Fade Cut', 'Pompadour', 'Beard Trim'],
                'bio' => 'Stylist pria untuk potongan modern dan premium grooming.',
            ],
            [
                'id' => 'sty-006',
                'name' => 'Intan Permata',
                'specialization' => 'Bridal Hair Specialist',
                'rating' => 5.0,
                'review_count' => 88,
                'experience_years' => 9,
                'photo_url' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=800',
                'skills' => ['Updo', 'Bridal Styling', 'Hair Accessories'],
                'bio' => 'Spesialis hair do acara formal dan wedding.',
            ],
        ];

        foreach ($stylists as $stylist) {
            Stylist::create($stylist);
        }
    }
}
