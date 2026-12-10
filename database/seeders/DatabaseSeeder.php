<?php

namespace Database\Seeders;

use App\Models\User;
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
        // Akun admin demo untuk panel /admin
        User::updateOrCreate(['email' => 'admin@isiin.test'], [
            'name' => 'Admin Demo',
            'password' => 'password',
        ]);

        $this->call(CatalogSeeder::class);
    }
}
