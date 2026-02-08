<?php

namespace Database\Seeders;

use App\Models\Carousel;
use Illuminate\Database\Seeder;

class CarouselSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Carousel::create([
            'image_url' => 'https://via.placeholder.com/1200x500/25745A/FFFFFF?text=Welcome+to+WCM',
            'link_url' => null, // ← Ubah jadi null dulu
            'link_type' => null,
            'display_order' => 1,
            'is_active' => true,
        ]);

        Carousel::create([
            'image_url' => 'https://via.placeholder.com/1200x500/AF8050/FFFFFF?text=Retret+Pemuda+2025',
            'link_url' => '/events', // ← Ubah jadi path langsung
            'link_type' => 'internal',
            'internal_route' => 'events.index',
            'display_order' => 2,
            'is_active' => true,
        ]);

        Carousel::create([
            'image_url' => 'https://via.placeholder.com/1200x500/333333/FFFFFF?text=Seminar+Keluarga',
            'link_url' => '/events', // ← Ubah jadi path langsung
            'link_type' => 'internal',
            'internal_route' => 'events.index',
            'display_order' => 3,
            'is_active' => true,
        ]);

        Carousel::create([
            'image_url' => 'https://via.placeholder.com/1200x500/039900/FFFFFF?text=Join+Us+Every+Sunday',
            'link_url' => null,
            'link_type' => null,
            'display_order' => 4,
            'is_active' => true,
        ]);
    }
}