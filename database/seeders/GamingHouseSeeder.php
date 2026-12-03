<?php

namespace Database\Seeders;

use App\Models\Addon;
use App\Models\Category;
use App\Models\Station;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GamingHouseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Akun 3 Role (Superadmin, Admin, User)
        User::updateOrCreate(
            ['email' => 'superadmin@gaminghouse.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123'),
                'role' => 'superadmin',
                'phone' => '081200000001',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@gaminghouse.com'],
            [
                'name' => 'Kasir Admin 1',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '081200000002',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@gaminghouse.com'],
            [
                'name' => 'Player Satu',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'phone' => '081200000003',
            ]
        );

        // 2. Seed Contoh Kategori (Fully Customizable oleh Admin nantinya)
        $ps5Vip = Category::create([
            'name' => 'PS5 VIP Lounge',
            'description' => 'Ruangan privat ber-AC dengan sofa besar, TV 4K 120Hz, dan 2 stik DualSense.',
            'is_active' => true,
        ]);

        $pcRtx = Category::create([
            'name' => 'PC Gaming RTX Pro',
            'description' => 'PC spesifikasi kompetitif untuk game FPS & AAA dengan monitor 240Hz.',
            'is_active' => true,
        ]);

        $simRacing = Category::create([
            'name' => 'Sim Racing Cockpit',
            'description' => 'Kokpit balap lengkap dengan Direct Drive Wheelbase dan Triple Monitor.',
            'is_active' => true,
        ]);

        // 3. Seed Contoh Station / Unit per Kategori
        Station::create([
            'category_id' => $ps5Vip->id,
            'name' => 'VIP-PS5-01',
            'specifications' => 'PlayStation 5 Disc Edition, LG OLED 55" 120Hz, 2x DualSense, Netflix & Spotify Ready',
            'hourly_rate' => 25000,
            'status' => 'available',
        ]);

        Station::create([
            'category_id' => $ps5Vip->id,
            'name' => 'VIP-PS5-02',
            'specifications' => 'PlayStation 5 Slim, Samsung QLED 55" 120Hz, 2x DualSense',
            'hourly_rate' => 25000,
            'status' => 'maintenance', // Contoh unit sedang perawatan
        ]);

        Station::create([
            'category_id' => $pcRtx->id,
            'name' => 'PC-PRO-01',
            'specifications' => 'Intel Core i7-13700K, RTX 4070 Ti, RAM 32GB DDR5, Monitor 27" 240Hz, Mechanical Keyboard',
            'hourly_rate' => 15000,
            'status' => 'available',
        ]);

        Station::create([
            'category_id' => $pcRtx->id,
            'name' => 'PC-PRO-02',
            'specifications' => 'Intel Core i7-13700K, RTX 4070 Ti, RAM 32GB DDR5, Monitor 27" 240Hz, Mechanical Keyboard',
            'hourly_rate' => 15000,
            'status' => 'available',
        ]);

        Station::create([
            'category_id' => $simRacing->id,
            'name' => 'SIM-RIG-01',
            'specifications' => 'Logitech G Pro Direct Drive, Load Cell Pedals, Bucket Seat, Triple 32" Curved',
            'hourly_rate' => 40000,
            'status' => 'available',
        ]);

        // 4. Seed Contoh Add-ons / Fasilitas Tambahan
        Addon::create([
            'name' => 'Extra DualSense Controller',
            'description' => 'Tambahan 1 stik PS5 untuk main mabar 3-4 orang.',
            'price' => 10000,
            'is_active' => true,
        ]);

        Addon::create([
            'name' => 'PlayStation VR2 Headset',
            'description' => 'Perangkat Virtual Reality khusus station PS5.',
            'price' => 25000,
            'is_active' => true,
        ]);

        Addon::create([
            'name' => 'Paket Snack & Minuman Gamer',
            'description' => '1 Kentang Goreng + 1 Es Kopi Susu / Teh.',
            'price' => 18000,
            'is_active' => true,
        ]);
    }
}