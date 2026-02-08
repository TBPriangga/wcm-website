<?php

namespace Database\Seeders;

use App\Models\SermonSeries;
use App\Models\Sermon;
use Illuminate\Database\Seeder;

class SermonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Series 1: Kasih yang Sejati
        $series1 = SermonSeries::create([
            'title' => 'Kasih yang Sejati',
            'description' => 'Seri khotbah tentang kasih Allah yang sempurna dan bagaimana kita dapat mengasihi sesama dengan kasih yang sejati.',
            'start_date' => now()->subMonths(2),
            'end_date' => now()->subMonth(),
            'is_active' => true,
        ]);

        Sermon::create([
            'series_id' => $series1->id,
            'title' => 'Mengasihi Seperti Kristus',
            'preacher' => 'Pdt. David Santoso',
            'description' => 'Bagaimana Yesus mengajarkan kita untuk mengasihi dengan sempurna.',
            'date' => now()->subMonths(2),
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_active' => true,
        ]);

        Sermon::create([
            'series_id' => $series1->id,
            'title' => 'Kasih Tidak Mencari Kepentingan Sendiri',
            'preacher' => 'Pdt. David Santoso',
            'description' => 'Mengasihi dengan pengorbanan seperti yang Kristus lakukan.',
            'date' => now()->subMonths(2)->addWeek(),
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_active' => true,
        ]);

        // Series 2: Hidup dalam Iman
        $series2 = SermonSeries::create([
            'title' => 'Hidup dalam Iman',
            'description' => 'Membangun kehidupan yang berlandaskan iman kepada Tuhan Yesus Kristus.',
            'start_date' => now()->subMonth(),
            'end_date' => null,
            'is_active' => true,
        ]);

        Sermon::create([
            'series_id' => $series2->id,
            'title' => 'Iman yang Menggerakkan Gunung',
            'preacher' => 'Pdt. Maria Wijaya',
            'description' => 'Kekuatan iman yang dapat mengalahkan segala rintangan dalam hidup.',
            'date' => now()->subWeeks(3),
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_active' => true,
        ]);

        Sermon::create([
            'series_id' => $series2->id,
            'title' => 'Berjalan dalam Iman, Bukan dalam Penglihatan',
            'preacher' => 'Pdt. Maria Wijaya',
            'description' => 'Percaya kepada Tuhan meskipun kita tidak melihat jalan-Nya.',
            'date' => now()->subWeeks(2),
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_active' => true,
        ]);

        Sermon::create([
            'series_id' => $series2->id,
            'title' => 'Iman yang Diuji',
            'preacher' => 'Pdt. Maria Wijaya',
            'description' => 'Ujian iman membuat kita semakin kuat dan dewasa dalam Kristus.',
            'date' => now()->subWeek(),
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_active' => true,
        ]);

        // Series 3: Keluarga yang Diberkati
        $series3 = SermonSeries::create([
            'title' => 'Keluarga yang Diberkati',
            'description' => 'Membangun keluarga yang kudus dan diberkati Tuhan.',
            'start_date' => now(),
            'end_date' => now()->addMonth(),
            'is_active' => true,
        ]);

        Sermon::create([
            'series_id' => $series3->id,
            'title' => 'Fondasi Keluarga Kristen',
            'preacher' => 'Pdt. Daniel Tan',
            'description' => 'Membangun keluarga dengan fondasi yang kuat di dalam Kristus.',
            'date' => now(),
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_active' => true,
        ]);
    }
}