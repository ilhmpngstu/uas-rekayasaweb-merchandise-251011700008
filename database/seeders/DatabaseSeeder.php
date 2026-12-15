<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Ilham Pangestu (Admin)',
                'email' => 'admin@unpam.ac.id',
                'password' => Hash::make('admin123'),
            ]
        );

        User::updateOrCreate(
            ['username' => 'ilhampangestu612@gmail.com'],
            [
                'name' => 'Ilham Pangestu',
                'email' => 'ilhampangestu612@gmail.com',
                'password' => Hash::make('admin123'),
            ]
        );

        $this->call([
            MerchandiseSeeder::class,
        ]);
    }
}
