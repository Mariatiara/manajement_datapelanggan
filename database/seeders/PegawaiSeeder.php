<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pegawai;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        $pendidikan = [
            'SD',
            'SMP',
            'SMA/SMK',
            'D3',
            'S1',
            'S2',
            'S3'
        ];

        for ($i = 1; $i <= 50; $i++) {

            Pegawai::create([
                'nama_pegawai' => fake()->name(),

                'jenis_kelamin' =>
                    fake()->randomElement([
                        'Laki-laki',
                        'Perempuan'
                    ]),

                'pendidikan_terakhir' =>
                    fake()->randomElement($pendidikan),

                'tanggal_lahir' =>
                    fake()->dateTimeBetween(
                        '-55 years',
                        '-20 years'
                    )->format('Y-m-d'),
            ]);
        }
    }
}