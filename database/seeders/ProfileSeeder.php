<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        profile::create(['user_id' => 1, 'phone' => '0895365124593', 'address' => 'Bandung']);
        Profile::create(['user_id' => 2, 'phone' => '08123456789', 'address' => 'Bandung']);
        Profile::create(['user_id' => 3, 'phone' => '08987654321', 'address' => 'bandung']);
        Profile::create(['user_id' => 4, 'phone' => '0822783649374', 'address' => 'bandung']);
    }
}