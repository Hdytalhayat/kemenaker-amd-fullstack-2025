<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Treatment;

class TreatmentSeeder extends Seeder
{
    public function run()
    {
        $treatments = [
            ['name' => 'Vaksinasi Rabies', 'description' => 'Pemberian vaksin untuk mencegah rabies.'],
            ['name' => 'Grooming Lengkap', 'description' => 'Mandi, potong kuku, dan bersihkan telinga.'],
            ['name' => 'Pemeriksaan Rutin', 'description' => 'Pemeriksaan kesehatan umum tahunan.'],
            ['name' => 'Sterilisasi Kucing Jantan', 'description' => 'Operasi untuk mencegah reproduksi pada kucing jantan.'],
            ['name' => 'Pembersihan Karang Gigi', 'description' => 'Membersihkan plak dan karang pada gigi hewan.'],
            ['name' => 'Konsultasi Dokter', 'description' => 'Konsultasi umum mengenai kesehatan hewan.'],
        ];

        foreach ($treatments as $treatment) {
            Treatment::updateOrCreate(
                ['name' => $treatment['name']],
                ['description' => $treatment['description']]
            );
        }
    }
}