<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'CloudTroops Admin',
            'email' => 'admin@cloudtroops.local',
        ]);

        Product::create([
            'name' => 'KucekPro',
            'slug' => 'kucekpro',
            'tagline' => 'Aplikasi operasional laundry untuk kasir, produksi, dan tracking pelanggan.',
            'description' => 'KucekPro membantu bisnis laundry mengelola order, nota, work order, QR tracking, dan status produksi dari satu dashboard.',
            'category' => 'SaaS UMKM',
            'stage' => 'live',
            'goal' => 'early_customers',
            'website_url' => 'https://laundry.proyek.org',
            'demo_url' => 'https://laundry.proyek.org',
            'support_url' => null,
            'owner_name' => 'CloudTroops Demo Founder',
            'owner_email' => 'founder@cloudtroops.local',
            'tags' => ['laundry', 'umkm', 'pos'],
            'upvotes_count' => 12,
        ]);
    }
}
