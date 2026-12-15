<?php

namespace Database\Factories;

use App\Models\Merchandise;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Merchandise>
 */
class MerchandiseFactory extends Factory
{
    public function definition(): array
    {
        $events = [
            'UNPAM Tech Fest 2026',
            'Dies Natalis UNPAM ke-46',
            'Seminar Nasional Sistem Informasi',
            'Pamulang Informatics Cup',
            'Expo Kewirausahaan FILKOM',
        ];

        $categories = ['Apparel', 'Aksesoris', 'Stationery', 'Drinkware', 'Collectibles'];

        return [
            'id_barang' => 'MRC-' . fake()->unique()->numerify('###'),
            'gambar' => null,
            'nama_barang' => fake()->words(3, true),
            'event_terkait' => fake()->randomElement($events),
            'harga' => fake()->numberBetween(15, 250) * 1000,
            'stok' => fake()->numberBetween(5, 120),
            'kategori' => fake()->randomElement($categories),
            'deskripsi' => fake()->sentence(12),
        ];
    }
}
