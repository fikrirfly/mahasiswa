<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'rafly',
            'email' => 'rafly@gmail.com',
        ]);
        User::factory()->create([
            'name' => 'asep',
            'email' => 'asep@gmail.com',
        ]);

        User::factory()->create([
            'name' => 'ujang',
            'email' => 'ujang@gmail.com',
        ]);

        User::factory()->create([
            'name' => 'usep',
            'email' => 'usep@gmail.com',
        ]);

        $this->call([
            JurusanSeeder::class,
            MahasiswaSeeder::class,
            ProfileSeeder::class, 
]);
    }
}