<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin
        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@amikom.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Create Regular Users
        $users = [
            User::factory()->create([
                'name' => 'Budi Santoso',
                'email' => 'budi@students.amikom.ac.id',
                'password' => Hash::make('password'),
                'nim_nik' => '21.11.1234',
            ]),
            User::factory()->create([
                'name' => 'Siti Aminah',
                'email' => 'siti@students.amikom.ac.id',
                'password' => Hash::make('password'),
                'nim_nik' => '21.11.5678',
            ]),
        ];

        // 3. Create Items
        $categories = ['Elektronik', 'Dokumen', 'Aksesoris', 'Pakaian', 'Kartu Identitas', 'Lainnya'];
        $locations = ['Parkiran Gedung 1', 'Perpustakaan', 'Kantin Universitas', 'Lab Komputer 4', 'Masjid Kampus', 'Gedung BSC'];

        // Add dummy Lost Items
        foreach ($users as $user) {
            for ($i = 0; $i < 3; $i++) {
                Item::create([
                    'user_id' => $user->id,
                    'type' => 'lost',
                    'title' => 'Kehilangan ' . $categories[array_rand($categories)],
                    'description' => 'Barang ini hilang sekitar jam 10 pagi. Tolong hubungi saya jika menemukan.',
                    'category' => $categories[array_rand($categories)],
                    'location' => $locations[array_rand($locations)],
                    'status' => 'active',
                ]);
            }
        }

        // Add dummy Found Items
        foreach ($users as $user) {
            for ($i = 0; $i < 2; $i++) {
                Item::create([
                    'user_id' => $user->id,
                    'type' => 'found',
                    'title' => 'Ditemukan ' . $categories[array_rand($categories)],
                    'description' => 'Saya menemukan barang ini. Silakan hubungi saya untuk verifikasi kepemilikan.',
                    'category' => $categories[array_rand($categories)],
                    'location' => $locations[array_rand($locations)],
                    'status' => 'active',
                ]);
            }
        }

        // Add some resolved items
        Item::create([
            'user_id' => $users[0]->id,
            'type' => 'lost',
            'title' => 'Dompet Kulit Hitam',
            'description' => 'Dompet hilang di kantin. SUDAH DITEMUKAN.',
            'category' => 'Lainnya',
            'location' => 'Kantin Universitas',
            'status' => 'resolved',
        ]);
    }
}
