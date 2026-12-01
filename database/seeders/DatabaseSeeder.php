<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'password' => Hash::make('admin'),
            'role' => 'admin',
        ]);

        foreach ([
            ['kode' => 'B001', 'nama' => 'BUKU', 'stok' => '10'],
            ['kode' => '001', 'nama' => 'Meja 80x40', 'stok' => '10'],
            ['kode' => '007', 'nama' => 'Pulpen Merah', 'stok' => '23'],
        ] as $barang) {
            Barang::create($barang);
        }
    }
}
