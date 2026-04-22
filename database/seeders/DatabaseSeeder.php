<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'id_user' => 1,
            'name' => 'Novila Arya Minar Saputra',
            'username' => 'novilarya',
            'password' => 'novilarya123',
            "created_at" => Carbon::now(),
            "updated_at" => Carbon::now()
        ]);

        DB::table('products')->insert([
            [
                "id_produk" => 1,
                "id_user" => 1,
                "nama_produk" => "Laptop",
                "kode_produk" => "LP001",
                "stok" => 5,
                "harga" => 5000000,
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                "id_produk" => 2,
                "id_user" => 1,
                "nama_produk" => "Handphone",
                "kode_produk" => "HP001",
                "stok" => 10,
                "harga" => 2500000,
                "created_at" => now(),
                "updated_at" => now()
            ]
        ]);
    }
}
