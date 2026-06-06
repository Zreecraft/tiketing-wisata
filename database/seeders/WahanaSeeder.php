<?php

namespace Database\Seeders;

use App\Models\Wahana;
use Illuminate\Database\Seeder;

class WahanaSeeder extends Seeder
{
    public function run(): void
    {
        $wahanas = [
            [
                'name' => 'Dunia Air Atlantis',
                'slug' => 'dunia-air-atlantis',
                'description' => 'Kolam renang premium dengan waterboom raksasa, lazy river sepanjang 200 meter, dan area splash playground untuk anak-anak. Nikmati sensasi bermain air di bawah sinar matahari tropis dengan pemandangan alam yang memukau.',
                'price' => 50000,
                'image' => 'dunia-air-atlantis.jpg',
                'quota' => 200,
                'is_active' => true,
            ],
            [
                'name' => 'Bianglala Senja',
                'slug' => 'bianglala-senja',
                'description' => 'Wahana kincir ria setinggi 50 meter yang menawarkan panorama sunset spektakuler dari ketinggian. Gondola VIP dengan AC dan kursi empuk menjadikan pengalaman ini tak terlupakan bagi pasangan dan keluarga.',
                'price' => 25000,
                'image' => 'bianglala-senja.jpg',
                'quota' => 150,
                'is_active' => true,
            ],
            [
                'name' => 'Kora Kora',
                'slug' => 'kora-kora',
                'description' => 'Wahana perahu ayun raksasa yang memberikan sensasi berayun di udara dengan sudut kemiringan ekstrem. Rasakan adrenalin mendebarkan seolah berlayar menerjang ombak badai di samudra lepas!',
                'price' => 35000,
                'image' => 'kora-kora.jpg',
                'quota' => 100,
                'is_active' => true,
            ],
            [
                'name' => 'Safari Virtual Zoo',
                'slug' => 'safari-virtual-zoo',
                'description' => 'Pengalaman edukasi satwa liar dengan teknologi Virtual Reality terbaru. Jelajahi habitat asli hewan-hewan eksotis dari seluruh dunia tanpa batas. Cocok untuk anak-anak yang sedang belajar tentang alam.',
                'price' => 40000,
                'image' => 'safari-virtual-zoo.jpg',
                'quota' => 120,
                'is_active' => true,
            ],
            [
                'name' => 'Roller Coaster Halilintar',
                'slug' => 'roller-coaster-halilintar',
                'description' => 'Wahana roller coaster berkecepatan tinggi dengan putaran loop 360 derajat yang menegangkan! Rasakan sensasi meluncur cepat dan berputar-putar di udara yang memompa adrenalin Anda sampai batas maksimal.',
                'price' => 60000,
                'image' => 'roller-coaster-halilintar.jpg',
                'quota' => 80,
                'is_active' => true,
            ],
        ];

        foreach ($wahanas as $wahana) {
            Wahana::create($wahana);
        }
    }
}
