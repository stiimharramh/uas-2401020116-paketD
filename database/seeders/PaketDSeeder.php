<?php

namespace Database\Seeders;

use App\Models\Gedung;
use App\Models\Ruang;
use App\Models\User;
use Illuminate\Database\Seeder;

class PaketDSeeder extends Seeder
{
    public function run(): void
    {
        $gedungTeknik = Gedung::firstOrCreate([
            'nama' => 'Gedung Teknik',
        ]);

        $gedungRektorat = Gedung::firstOrCreate([
            'nama' => 'Gedung Rektorat',
        ]);

        Ruang::firstOrCreate(
            ['kode' => 'RG001'],
            [
                'nama' => 'Lab Komputer',
                'gedung_id' => $gedungTeknik->id,
            ]
        );

        Ruang::firstOrCreate(
            ['kode' => 'RG002'],
            [
                'nama' => 'Ruang Seminar',
                'gedung_id' => $gedungRektorat->id,
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@kampus.test'],
            [
                'name' => 'Administrator',
                'password' => bcrypt('Admin12345'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pembaca@kampus.test'],
            [
                'name' => 'Pembaca',
                'password' => bcrypt('Pembaca12345'),
                'role' => 'pembaca',
            ]
        );
    }
}