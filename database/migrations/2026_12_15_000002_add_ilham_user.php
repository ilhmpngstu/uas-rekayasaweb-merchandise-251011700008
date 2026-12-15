<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        User::updateOrCreate(
            ['username' => 'ilhampangestu612@gmail.com'],
            [
                'name' => 'Ilham Pangestu',
                'email' => 'ilhampangestu612@gmail.com',
                'password' => Hash::make('admin123'),
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        User::where('username', 'ilhampangestu612@gmail.com')->delete();
    }
};
