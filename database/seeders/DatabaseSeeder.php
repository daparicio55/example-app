<?php

namespace Database\Seeders;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Database\Seeders\CategoriaSeeder;
use Database\Seeders\ClienteSeeder;
use Database\Seeders\LibroSeeder;

use Database\Seeders\AutoreSeeder;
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
        $this->call([
            CategoriaSeeder::class,
            ClienteSeeder::class,            
            AutoreSeeder::class,
            UserSeeder::class,
            LibroSeeder::class,
        ]);

        
    }
}
