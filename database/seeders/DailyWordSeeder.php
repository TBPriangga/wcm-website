<?php

namespace Database\Seeders;

use App\Models\DailyWord;
use Illuminate\Database\Seeder;

class DailyWordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dailyWords = [
            [
                'verse' => 'Yohanes 3:16',
                'content' => 'Karena begitu besar kasih Allah akan dunia ini, sehingga Ia telah mengaruniakan Anak-Nya yang tunggal, supaya setiap orang yang percaya kepada-Nya tidak binasa, melainkan beroleh hidup yang kekal.',
                'description' => 'Kasih Allah yang begitu besar kepada kita ditunjukkan melalui pengorbanan Yesus Kristus. Tidak ada kasih yang lebih besar dari ini.',
                'bible_url' => 'https://alkitab.app/v/tb/430316',
                'date' => now()->subDays(6),
            ],
            [
                'verse' => 'Filipi 4:13',
                'content' => 'Segala perkara dapat kutanggung di dalam Dia yang memberi kekuatan kepadaku.',
                'description' => 'Dalam menghadapi tantangan hidup, kita tidak sendirian. Kristus memberikan kekuatan kepada kita untuk menghadapi segala situasi.',
                'bible_url' => 'https://alkitab.app/v/tb/500413',
                'date' => now()->subDays(5),
            ],
            [
                'verse' => 'Mazmur 23:1',
                'content' => 'TUHAN adalah gembalaku, takkan kekurangan aku.',
                'description' => 'Tuhan adalah gembala yang baik. Ia memelihara dan mencukupi segala kebutuhan kita.',
                'bible_url' => 'https://alkitab.app/v/tb/190231',
                'date' => now()->subDays(4),
            ],
            [
                'verse' => 'Roma 8:28',
                'content' => 'Kita tahu sekarang, bahwa Allah turut bekerja dalam segala sesuatu untuk mendatangkan kebaikan bagi mereka yang mengasihi Dia, yaitu bagi mereka yang terpanggil sesuai dengan rencana Allah.',
                'description' => 'Dalam setiap situasi hidup kita, Allah bekerja untuk kebaikan kita. Percayalah pada rencana-Nya yang sempurna.',
                'bible_url' => 'https://alkitab.app/v/tb/450828',
                'date' => now()->subDays(3),
            ],
            [
                'verse' => 'Amsal 3:5-6',
                'content' => 'Percayalah kepada TUHAN dengan segenap hatimu, dan janganlah bersandar kepada pengertianmu sendiri. Akuilah Dia dalam segala lakumu, maka Ia akan meluruskan jalanmu.',
                'description' => 'Mengandalkan Tuhan dalam setiap keputusan hidup kita adalah kunci untuk mendapatkan hikmat dan petunjuk yang benar.',
                'bible_url' => 'https://alkitab.app/v/tb/200305',
                'date' => now()->subDays(2),
            ],
            [
                'verse' => 'Matius 11:28',
                'content' => 'Marilah kepada-Ku, semua yang letih lesu dan berbeban berat, Aku akan memberi kelegaan kepadamu.',
                'description' => 'Yesus mengundang kita yang lelah untuk datang kepada-Nya dan menemukan kelegaan dalam kasih-Nya.',
                'bible_url' => 'https://alkitab.app/v/tb/401128',
                'date' => now()->subDays(1),
            ],
            [
                'verse' => 'Yeremia 29:11',
                'content' => 'Sebab Aku ini mengetahui rancangan-Ku yang ada pada-Mu, demikianlah firman TUHAN, yaitu rancangan damai sejahtera dan bukan rancangan kecelakaan, untuk memberikan kepadamu hari depan yang penuh harapan.',
                'description' => 'Tuhan memiliki rencana yang indah untuk hidup kita. Rencana-Nya adalah untuk memberikan masa depan yang penuh harapan.',
                'bible_url' => 'https://alkitab.app/v/tb/242911',
                'date' => now(),
            ],
            [
                'verse' => 'Yesaya 40:31',
                'content' => 'Tetapi orang-orang yang menanti-nantikan TUHAN mendapat kekuatan baru: mereka seumpama rajawali yang naik terbang dengan kekuatan sayapnya; mereka berlari dan tidak menjadi lesu, mereka berjalan dan tidak menjadi lelah.',
                'description' => 'Menantikan Tuhan bukan berarti pasif, tetapi aktif dalam iman. Mereka yang menanti Tuhan akan mendapat kekuatan baru.',
                'bible_url' => 'https://alkitab.app/v/tb/234031',
                'date' => now()->addDay(),
            ],
        ];

        foreach ($dailyWords as $word) {
            DailyWord::create($word);
        }
    }
}