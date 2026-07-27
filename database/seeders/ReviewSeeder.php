<?php

namespace Database\Seeders;

use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        // customer_id = 1 (Demo User / user@gmail.com)
        // customer_id = 2 (vania)
        $reviews = [
            // Nadia Putri — sty-001
            ['stylist_id' => 'sty-001', 'customer_id' => 1, 'rating' => 5, 'comment' => 'Warna rambutnya cakep banget dan tahan lama.', 'created_at' => '2026-04-24 10:00:00'],
            ['stylist_id' => 'sty-001', 'customer_id' => 2, 'rating' => 5, 'comment' => 'Konsultasi detail, hasil sesuai ekspektasi.', 'created_at' => '2026-03-11 14:30:00'],
            // Rizky Ananda — sty-002
            ['stylist_id' => 'sty-002', 'customer_id' => 1, 'rating' => 5, 'comment' => 'Potongannya rapi dan mudah di-styling.', 'created_at' => '2026-05-02 11:00:00'],
            ['stylist_id' => 'sty-002', 'customer_id' => 2, 'rating' => 5, 'comment' => 'Stylist ramah, cocok untuk makeover.', 'created_at' => '2026-04-08 09:15:00'],
            // Maya Sari — sty-003
            ['stylist_id' => 'sty-003', 'customer_id' => 1, 'rating' => 5, 'comment' => 'Rambut terasa lebih lembut setelah treatment.', 'created_at' => '2026-05-06 16:45:00'],
            ['stylist_id' => 'sty-003', 'customer_id' => 2, 'rating' => 5, 'comment' => 'Prosesnya nyaman dan hasilnya terlihat.', 'created_at' => '2026-04-19 13:20:00'],
            // Dewi Lestari — sty-004
            ['stylist_id' => 'sty-004', 'customer_id' => 1, 'rating' => 5, 'comment' => 'Tone balayage-nya halus dan elegan.', 'created_at' => '2026-04-29 15:00:00'],
            ['stylist_id' => 'sty-004', 'customer_id' => 2, 'rating' => 5, 'comment' => 'Hasil natural dan cocok dengan skin tone.', 'created_at' => '2026-03-17 10:30:00'],
            // Putra Mahendra — sty-005
            ['stylist_id' => 'sty-005', 'customer_id' => 1, 'rating' => 5, 'comment' => 'Fade cut rapi, detailnya bagus.', 'created_at' => '2026-05-01 12:00:00'],
            ['stylist_id' => 'sty-005', 'customer_id' => 2, 'rating' => 5, 'comment' => 'Pelayanan cepat dan hasil memuaskan.', 'created_at' => '2026-04-13 17:45:00'],
            // Intan Permata — sty-006
            ['stylist_id' => 'sty-006', 'customer_id' => 1, 'rating' => 5, 'comment' => 'Styling nikahan tahan seharian dan cantik.', 'created_at' => '2026-05-07 20:00:00'],
            ['stylist_id' => 'sty-006', 'customer_id' => 2, 'rating' => 5, 'comment' => 'Sangat teliti dan profesional.', 'created_at' => '2026-02-26 08:30:00'],
        ];

        foreach ($reviews as $review) {
            Review::create($review);
        }
    }
}
