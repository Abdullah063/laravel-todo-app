<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        #bu şekilde tek seferde tüm seedleri çalıştırabiliriz
        $this->call([UserSeeder::class,
                      CategorySeeder::class,
                      TodoSeeder::class]);
         
    }
}
