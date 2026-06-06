<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::create(['nama' => 'rafly', 'nim' => '251110110', 'jurusan_id' => 1]);
        Mahasiswa::create(['nama' => 'asep', 'nim' => '22110398', 'jurusan_id' => 1]);
        Mahasiswa::create(['nama' => 'ujang', 'nim' => '22110399', 'jurusan_id' => 2]);
        Mahasiswa::create(['nama' => 'usep', 'nim' => '22110400', 'jurusan_id' => 2]);
    }
}