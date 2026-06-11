<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        Kategori::create(['name' => 'Makanan Utama', 'slug' => 'makanan-utama', 'color' => 'red']);
        Kategori::create(['name' => 'Minuman', 'slug' => 'minuman', 'color' => 'blue']);
        Kategori::create(['name' => 'Cemilan', 'slug' => 'cemilan', 'color' => 'yellow']);
        Kategori::create(['name' => 'Dessert', 'slug' => 'dessert', 'color' => 'green']);
        Kategori::create(['name' => 'Sarapan', 'slug' => 'sarapan', 'color' => 'purple']);
    }
}
