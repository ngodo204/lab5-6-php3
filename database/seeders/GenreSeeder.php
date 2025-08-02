<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $list = ['Hành động', 'Hài', 'Kinh dị', 'Tình cảm', 'Viễn tưởng', 'Phiêu lưu'];
        foreach ($list as $name) {
            Genre::firstOrCreate(['name' => $name]);
        }
    }
}
