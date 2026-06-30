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
     * Jalankan seeder untuk mengisi database aplikasi dengan data awal.
     */
    public function run(): void
    {
        // 1. Membuat akun Administrator (Admin utama sistem)
        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@amikom.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Membuat akun Pengguna Biasa (Mahasiswa)
        $users = [
            User::factory()->create([
                'name' => 'Fahru Alvito',
                'email' => 'fahru@students.amikom.ac.id',
                'password' => Hash::make('password'),
                'nim_nik' => '25.22.2561',
            ]),
            User::factory()->create([
                'name' => 'Gefa Lintang Permata',
                'email' => 'gefa@students.amikom.ac.id',
                'password' => Hash::make('password'),
                'nim_nik' => '25.22.2567',
            ]),
            User::factory()->create([
                'name' => 'Tsania Alfina Nur',
                'email' => 'tsania@students.amikom.ac.id',
                'password' => Hash::make('password'),
                'nim_nik' => '25.22.2570',
            ]),
        ];

        // 3. Menyiapkan daftar data dasar (Kategori dan Lokasi) untuk diacak nantinya
        $categories = ['Elektronik', 'Dokumen', 'Aksesoris', 'Pakaian', 'Kartu Identitas', 'Lainnya'];
        $locations = ['Parkiran Gedung 1', 'Perpustakaan', 'Kantin Universitas', 'Lab Komputer 4', 'Masjid Kampus', 'Gedung BSC'];

        // 4. Mendefinisikan daftar barang spesifik beserta nama, kategori, gambar, dan status (hilang/ditemukan)
        $itemTypes = [
            ['name' => 'Gelang', 'category' => 'Aksesoris', 'image' => 'gelang.jpg', 'type' => 'lost'],
            ['name' => 'Tumbler', 'category' => 'Lainnya', 'image' => 'tumbler.jpg', 'type' => 'found'],
            ['name' => 'Dokumen', 'category' => 'Dokumen', 'image' => 'dokumen.jpg', 'type' => 'lost'],
            ['name' => 'Cardigan', 'category' => 'Pakaian', 'image' => 'cardigan.jpg', 'type' => 'found'],
            ['name' => 'Corsa', 'category' => 'Pakaian', 'image' => 'korsa (1).jpg', 'type' => 'lost'],
            ['name' => 'Jaket', 'category' => 'Pakaian', 'image' => 'jaket.jpg', 'type' => 'found'],
            ['name' => 'Kunci Motor', 'category' => 'Aksesoris', 'image' => 'kunci motor hilang.jpg', 'type' => 'lost'],
            ['name' => 'KTM', 'category' => 'Kartu Identitas', 'image' => 'ktm.jpg', 'type' => 'found'],
            ['name' => 'Jam Tangan', 'category' => 'Aksesoris', 'image' => 'jam tangan hilang.jpg', 'type' => 'lost'],
            ['name' => 'Laptop', 'category' => 'Elektronik', 'image' => 'laptop.jpg', 'type' => 'found'],
            ['name' => 'Buku', 'category' => 'Lainnya', 'image' => 'buku.jpg', 'type' => 'lost'],
        ];

        // 5. Menentukan lokasi direktori penyimpanan gambar di folder storage public
        $targetDir = storage_path('app/public/items');
        
        // 6. Memeriksa apakah folder tersebut sudah ada, jika belum maka buat folder baru
        if (!\Illuminate\Support\Facades\File::exists($targetDir)) {
            \Illuminate\Support\Facades\File::makeDirectory($targetDir, 0755, true);
        }

        // 7. Melakukan perulangan untuk setiap barang yang ada di dalam daftar $itemTypes
        foreach ($itemTypes as $index => $itemData) {
            // a. Memilih pengguna secara bergantian (Budi, lalu Siti, lalu Budi lagi, dst.)
            $user = $users[$index % count($users)]; 

            // b. Menyimpan data barang ke dalam tabel 'items' di database
            $item = Item::create([
                'user_id' => $user->id,
                'type' => $itemData['type'],
                'title' => $itemData['name'],
                'description' => 'Barang ini ' . ($itemData['type'] == 'lost' ? 'hilang' : 'ditemukan') . ' sekitar jam 10 pagi. Tolong hubungi saya.',
                'category' => $itemData['category'],
                'location' => $locations[array_rand($locations)], // Pilih lokasi secara acak
                'status' => 'active',
            ]);

            // c. Menyiapkan jalur/path file gambar asli dari folder 'gambar' di direktori utama
            $sourcePath = base_path('gambar/' . $itemData['image']);
            
            // d. Memeriksa apakah file gambar asli benar-benar ada
            if (\Illuminate\Support\Facades\File::exists($sourcePath)) {
                // e. Membuat nama file baru yang unik (menggunakan uniqid) agar tidak terjadi tumpang tindih nama gambar
                $newFilename = uniqid() . '_' . $itemData['image'];
                
                // f. Menyalin gambar dari folder 'gambar' ke folder 'storage/app/public/items'
                \Illuminate\Support\Facades\File::copy($sourcePath, $targetDir . '/' . $newFilename);
                
                // g. Menyimpan informasi file gambar ke dalam tabel 'item_photos' dan merelasikannya ke barang terkait
                \App\Models\ItemPhoto::create([
                    'item_id' => $item->id,
                    'path' => 'items/' . $newFilename,
                ]);
            }
        }
    }
}
