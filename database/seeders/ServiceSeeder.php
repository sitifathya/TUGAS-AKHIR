<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            // 1. Kategori: Reguler & Event
            [
                'name' => 'Graduation/Bridesmaid/Party Makeup',
                'category' => 'Reguler',
                'price' => 250000,
                'description' => 'Makeup untuk wisuda, bridesmaid, atau pesta. Sudah termasuk hijabdo simpel.',
                'duration_minutes' => 60,
                'status' => 'active',
            ],
            [
                'name' => 'Engagement/Siraman/Birthday Makeup',
                'category' => 'Reguler',
                'price' => 350000,
                'description' => 'Makeup untuk lamaran, siraman, atau ulang tahun. Sudah termasuk hijabdo simpel.',
                'duration_minutes' => 90,
                'status' => 'active',
            ],
            [
                'name' => 'Prewedding/Photoshoot (Standard)',
                'category' => 'Prewedding',
                'price' => 400000,
                'description' => 'Makeup untuk sesi foto prewedding atau photoshoot standar.',
                'duration_minutes' => 90,
                'status' => 'active',
            ],
            [
                'name' => 'Prewedding/Photoshoot (Retouch + Standby)',
                'category' => 'Prewedding',
                'price' => 500000,
                'description' => 'Makeup prewedding dengan layanan standby 2 jam untuk retouch.',
                'duration_minutes' => 120,
                'status' => 'active',
            ],

            // 2. Kategori: Wedding
            [
                'name' => 'Akad Only',
                'category' => 'Wedding',
                'price' => 750000,
                'description' => 'Makeup khusus untuk acara Akad Nikah.',
                'duration_minutes' => 120,
                'status' => 'active',
            ],
            [
                'name' => 'Resepsi Only',
                'category' => 'Wedding',
                'price' => 850000,
                'description' => 'Makeup khusus untuk acara Resepsi Pernikahan.',
                'duration_minutes' => 120,
                'status' => 'active',
            ],
            [
                'name' => 'Akad & Resepsi Package',
                'category' => 'Wedding',
                'price' => 1500000,
                'description' => 'Paket makeup untuk Akad dan Resepsi. Termasuk standby 3 jam.',
                'duration_minutes' => 240, // Est. Total time
                'status' => 'active',
            ],

            // 3. Add-ons (Layanan Tambahan)
            [
                'name' => 'Charge per Hour (Standby)',
                'category' => 'Add-on',
                'price' => 50000,
                'description' => 'Biaya tambahan untuk standby per jam.',
                'duration_minutes' => 60,
                'status' => 'active',
            ],
            [
                'name' => 'Hairdo by Partner',
                'category' => 'Add-on',
                'price' => 150000, // Range handled in description often, or average
                'description' => 'Jasa penataan rambut oleh partner (Range: Rp 150.000 - Rp 200.000).',
                'duration_minutes' => 45,
                'status' => 'active',
            ],
            [
                'name' => 'Hijabdo by Partner',
                'category' => 'Add-on',
                'price' => 100000, // Range handled
                'description' => 'Jasa penataan hijab profesional oleh partner (Range: Rp 100.000 - Rp 150.000).',
                'duration_minutes' => 30,
                'status' => 'active',
            ],
        ];

        foreach ($services as $service) {
            \App\Models\Service::updateOrCreate(
                ['name' => $service['name']], // Check by name so we don't duplicate if re-run
                $service
            );
        }
    }
}
