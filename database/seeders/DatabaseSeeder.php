<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        // Password untuk semua akun demo: "password"
        $pass = Hash::make('password');

        // ---------- users ----------
        DB::table('users')->insert([
            [
                'full_name' => 'Putri Ayu', 'email' => 'putri@everwear.id',
                'password_hash' => $pass, 'phone_number' => '081234567890',
                'city' => 'Malang', 'address' => 'Jl. Soekarno Hatta No. 9, Malang',
                'wallet_balance' => 500000, 'everpoints' => 120,
                'membership_level' => 'Gold', 'created_at' => $now,
            ],
            [
                'full_name' => 'Rangga Dwi', 'email' => 'rangga@everwear.id',
                'password_hash' => $pass, 'phone_number' => '081298765432',
                'city' => 'Surabaya', 'address' => 'Jl. Darmo No. 21, Surabaya',
                'wallet_balance' => 250000, 'everpoints' => 40,
                'membership_level' => 'Silver', 'created_at' => $now,
            ],
        ]);

        // ---------- items (milik Rangga, seller_id = 2) ----------
        $items = [
            ['Dress Batik', 'Dress', 'M', 'Seperti Baru', 'Lokal', 'Dress batik motif klasik, bahan katun adem, cocok untuk acara semi-formal.', 85000, 0, 'sell', 'dress-batik.jpg'],
            ['Jaket Denim', 'Outer', 'L', 'Sangat Baik', 'Levis', 'Jaket denim biru klasik, jahitan rapi, tanpa cacat.', 120000, 0, 'sell', 'denim.jpg'],
            ['Kemeja Flanel', 'Atasan', 'M', 'Baik', 'Uniqlo', 'Kemeja flanel kotak-kotak hangat untuk cuaca dingin.', 55000, 0, 'sell', 'flanel.jpg'],
            ['Rok Vintage', 'Bawahan', 'S', 'Sangat Baik', 'Vintage', 'Rok plisket vintage, warna earth tone, tersedia untuk sewa harian.', 0, 15000, 'rent', 'rok.jpg'],
            ['Blouse Korean', 'Atasan', 'M', 'Baik', 'Korea', 'Blouse gaya korean look, lembut dan nyaman.', 88000, 0, 'sell', 'blouse.jpg'],
            ['Celana Denim', 'Bawahan', 'L', 'Baik', 'Lea', 'Celana denim straight cut, kondisi terawat.', 95000, 0, 'sell', 'denim-pants.jpg'],
            ['Outer Oversize', 'Outer', 'L', 'Seperti Baru', 'H&M', 'Outer oversize netral, mudah dipadukan.', 140000, 0, 'sell', 'outer.jpg'],
            ['Sweater Rajut', 'Atasan', 'M', 'Baik', 'Lokal', 'Sweater rajut hangat warna krem.', 110000, 0, 'sell', 'sweater.jpg'],
            ['Gaun Pesta', 'Dress', 'M', 'Seperti Baru', 'Import', 'Gaun pesta elegan, ideal untuk wisuda atau acara formal. Sewa harian.', 0, 45000, 'rent', 'dress-pesta.jpg'],
            ['Kebaya Modern', 'Dress', 'L', 'Sangat Baik', 'Lokal', 'Kebaya modern untuk acara formal dan wisuda. Tersedia untuk sewa.', 0, 40000, 'rent', 'kebaya.jpg'],
        ];

        foreach ($items as $it) {
            $id = DB::table('items')->insertGetId([
                'seller_id' => 2, 'item_name' => $it[0], 'category' => $it[1],
                'size' => $it[2], 'condition_level' => $it[3], 'brand' => $it[4],
                'description' => $it[5], 'price' => $it[6], 'rent_price_per_day' => $it[7],
                'type' => $it[8], 'status' => 'active', 'created_at' => $now,
            ]);

            // gambar placeholder untuk tiap item (bisa diganti upload nanti)
            DB::table('item_images')->insert([
                'item_id' => $id, 'image_url' => 'assets/img/' . $it[9], 'is_primary' => 1,
            ]);
        }

        // ---------- notifications ----------
        DB::table('notifications')->insert([
            [
                'user_id' => 1, 'title' => 'Selamat datang di EverWear',
                'message' => 'Akun kamu berhasil dibuat. Mulai jelajahi EverStyle, EverRent, dan EverCare!',
                'type' => 'info', 'is_read' => 0, 'created_at' => $now,
            ],
            [
                'user_id' => 1, 'title' => 'EverPoints bertambah',
                'message' => 'Kamu mendapat 120 EverPoints dari aktivitas sebelumnya.',
                'type' => 'points', 'is_read' => 0, 'created_at' => $now,
            ],
        ]);
    }
}