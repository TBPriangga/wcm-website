<?php

namespace Database\Seeders;

use App\Models\DiscipleshipClass;
use Illuminate\Database\Seeder;

class DiscipleshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DiscipleshipClass::create([
            'name' => 'Sekolah Minggu',
            'category' => 'anak',
            'description' => 'Pemuridan untuk anak-anak usia 5-12 tahun. Belajar firman Tuhan dengan cara yang menyenangkan.',
            'mentor' => 'Ibu Sarah Lim',
            'is_active' => true,
        ]);

        DiscipleshipClass::create([
            'name' => 'Youth Movement',
            'category' => 'remaja-pemuda',
            'description' => 'Komunitas pemuda-pemudi yang belajar dan bertumbuh bersama dalam iman. Usia 13-25 tahun.',
            'mentor' => 'Pdt. Joshua Manurung',
            'is_active' => true,
        ]);

        DiscipleshipClass::create([
            'name' => 'Young Professional Fellowship',
            'category' => 'dewasa-muda',
            'description' => 'Persekutuan untuk para profesional muda yang ingin mengintegrasikan iman dalam pekerjaan dan kehidupan sehari-hari.',
            'mentor' => 'Daniel Hartono',
            'is_active' => true,
        ]);

        DiscipleshipClass::create([
            'name' => 'Kelompok Sel Dewasa',
            'category' => 'dewasa-senior',
            'description' => 'Kelompok pemuridan untuk jemaat dewasa. Belajar firman Tuhan dan saling menguatkan dalam iman.',
            'mentor' => 'Pdt. David Santoso',
            'is_active' => true,
        ]);

        DiscipleshipClass::create([
            'name' => 'Persekutuan Kaum Bapa',
            'category' => 'dewasa-senior',
            'description' => 'Persekutuan khusus untuk para bapa. Belajar menjadi pemimpin rohani dalam keluarga.',
            'mentor' => 'Bp. Thomas Wijaya',
            'is_active' => true,
        ]);

        DiscipleshipClass::create([
            'name' => 'Persekutuan Kaum Ibu',
            'category' => 'dewasa-senior',
            'description' => 'Persekutuan khusus untuk para ibu. Saling menguatkan dan belajar membangun keluarga Kristen.',
            'mentor' => 'Ibu Grace Tan',
            'is_active' => true,
        ]);
    }
}