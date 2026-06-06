<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        Jurusan::create(['nama_jurusan' => 'Sistem Informasi']);
        Jurusan::create(['nama_jurusan' => 'Teknik Informatika']);
    }
    
}