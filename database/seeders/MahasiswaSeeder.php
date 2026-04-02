<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nim' => '19552011124',
                'nama' => 'Piastri',
                'email' => 'piastri13@gmail.com',
                'id_jurusan' => '1'
            ],
            [
                'nim' => '19552011125',
                'nama' => 'Oskar',
                'email' => 'oskar13@gmail.com',
                'id_jurusan' => '1'
            ],
            [
                'nim' => '19552011124',
                'nama' => 'Russel',
                'email' => 'russel13@gmail.com',
                'id_jurusan' => '2'
            ],
        ];

        foreach ($data as $mhs) {
            Mahasiswa::create($mhs);
        }
    }
}
