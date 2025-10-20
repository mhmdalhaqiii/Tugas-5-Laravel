<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Author::create([
            'name' => 'Ahmad Fuadi',
            'photo' => 'ahmad_fuadi.jpg',
            'bio' => 'Penulis novel inspiratif, terkenal dengan trilogi Negeri 5 Menara.'
        ]);

        Author::create([
            'name' => 'Raditya Dika',
            'photo' => 'raditya_dika.jpg',
            'bio' => 'Dikenal sebagai penulis, komedian, dan sutradara. Karyanya sering bergenre komedi personal.'
        ]);

        Author::create([
            'name' => 'Ayu Utami',
            'photo' => 'ayu_utami.jpg',
            'bio' => 'Salah satu pelopor sastra wangi, dikenal lewat novel Saman yang kontroversial.'
        ]);

        Author::create([
            'name' => 'Tere Liye',
            'photo' => 'tere_liye.jpg',
            'bio' => 'Penulis produktif dengan puluhan novel bestseller di berbagai genre, dari roman hingga fantasi.'
        ]);

        Author::create([
            'name' => 'Pramoedya Ananta Toer',
            'photo' => 'pramoedya.jpg',
            'bio' => 'Sastrawan besar Indonesia dengan karya monumental seperti Tetralogi Buru.'
        ]);

        Author::create([
            'name' => 'Dee Lestari',
            'photo' => 'dee_lestari.jpg',
            'bio' => 'Penulis seri Supernova yang memadukan sains, filsafat, dan spiritualitas dalam fiksi.'
        ]);

        Author::create([
            'name' => 'Andrea Hirata',
            'photo' => 'andrea_hirata.jpg',
            'bio' => 'Terkenal dengan novel Laskar Pelangi yang fenomenal dan telah diadaptasi ke layar lebar.'
        ]);

        Author::create([
            'name' => 'Eka Kurniawan',
            'photo' => 'eka_kurniawan.jpg',
            'bio' => 'Penulis kontemporer yang karyanya telah diterjemahkan ke berbagai bahasa di dunia.'
        ]);
    }
}