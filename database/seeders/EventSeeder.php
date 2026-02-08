<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Past Event
        Event::create([
            'title' => 'Kebaktian Natal 2024',
            'description' => 'Perayaan Natal bersama jemaat WCM. Mari kita bersama-sama merayakan kelahiran Yesus Kristus dengan penuh sukacita.',
            'date' => now()->subMonth(),
            'location' => 'Gedung Gereja WCM',
            'speaker_name' => 'Pdt. David Santoso',
            'speaker_role' => 'Gembala Jemaat',
            'is_active' => true,
        ]);

        // Upcoming Events
        Event::create([
            'title' => 'Retret Pemuda 2025',
            'description' => 'Retret khusus untuk pemuda-pemudi gereja. Tema: "Bangkit untuk Kristus". Acara 3 hari 2 malam yang akan penuh dengan pembelajaran firman Tuhan, pujian penyembahan, dan persekutuan.',
            'date' => now()->addWeeks(2),
            'location' => 'Villa Puncak, Bogor',
            'speaker_name' => 'Pdt. Joshua Manurung',
            'speaker_role' => 'Pembicara Tamu',
            'is_active' => true,
        ]);

        Event::create([
            'title' => 'Seminar Keluarga Kristen',
            'description' => 'Seminar tentang membangun keluarga yang kudus dan diberkati Tuhan. Topik meliputi: komunikasi dalam keluarga, pendidikan anak Kristen, dan keuangan keluarga.',
            'date' => now()->addWeeks(3),
            'location' => 'Aula Gereja WCM',
            'speaker_name' => 'Dr. Peter Wijaya',
            'speaker_role' => 'Konselor Keluarga',
            'is_active' => true,
        ]);

        Event::create([
            'title' => 'Ibadah Paskah 2025',
            'description' => 'Perayaan Paskah - Kebangkitan Yesus Kristus. Acara spesial dengan drama musikal dan khotbah inspiratif.',
            'date' => now()->addMonths(2),
            'location' => 'Gedung Gereja WCM',
            'speaker_name' => 'Pdt. David Santoso',
            'speaker_role' => 'Gembala Jemaat',
            'is_active' => true,
        ]);

        Event::create([
            'title' => 'Konser Rohani "Nyanyian Baru"',
            'description' => 'Konser rohani dengan berbagai worship leader dan penyanyi rohani. Mari bersama-sama memuji dan menyembah Tuhan.',
            'date' => now()->addMonth(),
            'location' => 'Gedung Gereja WCM',
            'speaker_name' => 'Various Artists',
            'speaker_role' => 'Worship Leaders',
            'is_active' => true,
        ]);

        Event::create([
            'title' => 'Bakti Sosial - Berbagi Kasih',
            'description' => 'Kegiatan bakti sosial memberikan bantuan kepada masyarakat kurang mampu. Mari berbagi kasih Kristus melalui tindakan nyata.',
            'date' => now()->addWeeks(4),
            'location' => 'Kelurahan Sukamaju, Jakarta Timur',
            'is_active' => true,
        ]);
    }
}