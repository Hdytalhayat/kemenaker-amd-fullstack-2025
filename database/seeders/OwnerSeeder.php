<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Owner;

class OwnerSeeder extends Seeder
{
    public function run()
    {

        Owner::create([
            'name' => 'Budi Santoso',
            'phone_number' => '081234567890',
            'address' => 'Jl. Merdeka No. 10',
            'phone_verified_at' => now() 
        ]);

        Owner::create([
            'name' => 'Citra Lestari',
            'phone_number' => '087654321098',
            'address' => 'Jl. Pahlawan No. 22',
            'phone_verified_at' => now() 
        ]);

        Owner::create([
            'name' => 'Dewi Anggraini',
            'phone_number' => '089988776655',
            'address' => 'Jl. Kenanga No. 5',
            'phone_verified_at' => null
        ]);
    }
}