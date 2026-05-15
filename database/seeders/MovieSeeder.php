<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Movie;
use Illuminate\Support\Facades\DB;

class MovieSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Movie::truncate();
        Movie::create([
            'title' => 'Avatar',
            'genre' => 'Fantasy, Action',
            'description' => 'Menceritakan tentang kehidupan manusia di masa depan yang mengalami krisis energi dan mencari sumber energi di planet Pandora.',
            'poster_url' => 'https://cdn.antaranews.com/cache/360x240/2025/09/30/Avatar.jpg',
            'price' => 45000
        ]);
        Movie::create([
            'title' => 'Zootopia',
            'genre' => 'Fantasy, Comedy',
            'description' => 'Zootopia adalah kota hewan fiksi yang dihuni oleh berbagai jenis hewan dari seluruh dunia.',
            'poster_url' => 'https://tse3.mm.bing.net/th/id/OIP.xX47D_5uHzcQS5VkJBwsSAHaLH?w=480&h=720&rs=1&pid=ImgDetMain&o=7&rm=3',
            'price' => 40000
        ]);

        // 3. DRAGON (How to Train Your Dragon)
        Movie::create([
            'title' => 'Dragon',
            'genre' => 'Action, Fantasy',
            'description' => 'Perjalanan Hiccup, seorang remaja Viking yang menjalin persahabatan dengan seekor naga bernama Toothless.',
            'poster_url' => 'https://image.tmdb.org/t/p/original/uTjtdq7mHyq2oN4Yvw9bSdKSmUe.jpg',
            'price' => 35000
        ]);

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}