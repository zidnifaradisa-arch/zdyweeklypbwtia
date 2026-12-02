<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswa')->insert([
            [
                'nama' => 'jede',
                'nim' => '13242520009',
                'prodi' => 'Arsitektur',
                'email' => 'jed@gmail.com',
                'nohp' => '081234567890',
                'foto' => 'foto/jed.jpg',
            ],
            [
                'nama' => 'apiz',
                'nim' => '132425200',
                'prodi' => 'civil',
                'email' => 'piz@gmail.com',
                'nohp' => '607682701',
                'foto' => 'foto/piz.jpg',
            ],
        ]);
    }
}
