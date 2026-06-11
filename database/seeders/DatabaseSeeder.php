<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\User;
use App\Models\Resep;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([KategoriSeeder::class, UserSeeder::class]);

        Resep::factory(10)->recycle([
            Kategori::all(),
            User::all()
        ])->create();
    }
}
