<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Genre::create([
            'name' => 'Action',
            'description' => 'Genre yang menekankan pada adegan aksi, pertempuran, dan kecepatan'
        ]);

        Genre::create([
            'name' => 'Inspiratif',
            'description' => 'Berisi kisah-kisah yang membangkitkan semangat, motivasi, dan memberikan pelajaran hidup.'
        ]);

        Genre::create([
            'name' => 'Komedi',
            'description' => 'Genre yang bertujuan untuk menghibur dan memancing tawa pembaca melalui cerita lucu atau satir.'
        ]);

        Genre::create([
            'name' => 'Sastra',
            'description' => 'Karya tulis yang memiliki nilai seni, keindahan bahasa, dan kedalaman makna.'
        ]);

        Genre::create([
            'name' => 'Roman',
            'description' => 'Kisah yang berfokus pada hubungan percintaan dan emosi para tokohnya.'
        ]);

        Genre::create([
            'name' => 'Biografi',
            'description' => 'Tulisan yang menceritakan riwayat hidup seseorang berdasarkan fakta dan data otentik.'
        ]);

        Genre::create([
            'name' => 'Fantasi',
            'description' => 'Genre yang melibatkan sihir, dunia mitos, dan unsur-unsur supranatural.'
        ]);

        Genre::create([
            'name' => 'Misteri',
            'description' => 'Cerita yang penuh dengan teka-teki, ketegangan, dan investigasi untuk memecahkan suatu kasus.'
        ]);

        Genre::create([
            'name' => 'Sains Fiksi',
            'description' => 'Fiksi spekulatif yang berpusat pada konsep ilmiah, teknologi canggih, dan kehidupan di luar bumi.'
        ]);
    }
}
