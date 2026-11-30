<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Destination;
use App\Models\TourPackage;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@malangventure.id'],
            ['name' => 'Administrator', 'password' => Hash::make('Admin@12345'), 'role' => 'admin', 'phone' => '081234567890']
        );

        $destinations = [
            ['name'=>'Gunung Bromo','city'=>'Probolinggo','category'=>'Alam','address'=>'Taman Nasional Bromo Tengger Semeru','description'=>'Menikmati panorama matahari terbit, lautan pasir, dan lanskap pegunungan.'],
            ['name'=>'Jatim Park 2','city'=>'Batu','category'=>'Keluarga','address'=>'Jl. Oro-Oro Ombo, Kota Batu','description'=>'Destinasi rekreasi edukatif dan keluarga di Kota Batu.'],
            ['name'=>'Museum Angkut','city'=>'Batu','category'=>'Edukasi','address'=>'Jl. Terusan Sultan Agung, Kota Batu','description'=>'Museum transportasi dengan koleksi dan zona tematik menarik.'],
            ['name'=>'Kampung Warna-Warni Jodipan','city'=>'Malang','category'=>'Kota','address'=>'Kelurahan Jodipan, Kota Malang','description'=>'Kawasan kampung tematik dengan lorong warna-warni dan spot foto.'],
            ['name'=>'Pantai Balekambang','city'=>'Malang Selatan','category'=>'Pantai','address'=>'Kecamatan Bantur, Kabupaten Malang','description'=>'Pantai dengan panorama laut selatan dan pura di pulau karang.'],
        ];

        foreach ($destinations as $item) {
            Destination::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                $item + ['slug' => Str::slug($item['name']), 'is_active' => true]
            );
        }

        $packages = [
            ['name'=>'Explore Bromo Sunrise','description'=>'Perjalanan sehari untuk menikmati sunrise dan kawasan Bromo.','duration_days'=>1,'price_per_person'=>450000,'min_participants'=>1,'max_participants'=>15],
            ['name'=>'Malang-Batu City Escape','description'=>'Jelajahi destinasi populer Malang dan Batu dalam perjalanan dua hari.','duration_days'=>2,'price_per_person'=>850000,'min_participants'=>1,'max_participants'=>12],
            ['name'=>'Coastal South Malang','description'=>'Eksplorasi pantai selatan Malang dengan perjalanan tiga hari.','duration_days'=>3,'price_per_person'=>1250000,'min_participants'=>2,'max_participants'=>10],
        ];

        foreach ($packages as $item) {
            $package = TourPackage::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                $item + ['slug' => Str::slug($item['name']), 'is_active' => true]
            );
            if ($package->name === 'Explore Bromo Sunrise') {
                $package->destinations()->sync([Destination::where('name','Gunung Bromo')->value('id') => ['visit_order'=>1]]);
            } elseif ($package->name === 'Malang-Batu City Escape') {
                $package->destinations()->sync([
                    Destination::where('name','Kampung Warna-Warni Jodipan')->value('id') => ['visit_order'=>1],
                    Destination::where('name','Jatim Park 2')->value('id') => ['visit_order'=>2],
                    Destination::where('name','Museum Angkut')->value('id') => ['visit_order'=>3],
                ]);
            } else {
                $package->destinations()->sync([Destination::where('name','Pantai Balekambang')->value('id') => ['visit_order'=>1]]);
            }
        }

        $vehicles = [
            ['name'=>'Toyota Avanza','brand'=>'Toyota','type'=>'MPV','plate_number'=>'N 1201 MV','capacity'=>6,'price_per_day'=>450000,'transmission'=>'Manual','description'=>'Kendaraan keluarga untuk perjalanan dalam dan luar kota.'],
            ['name'=>'Mitsubishi Xpander','brand'=>'Mitsubishi','type'=>'MPV','plate_number'=>'N 1202 MV','capacity'=>6,'price_per_day'=>550000,'transmission'=>'Automatic','description'=>'MPV nyaman untuk perjalanan wisata bersama keluarga.'],
            ['name'=>'Toyota Hiace','brand'=>'Toyota','type'=>'Minibus','plate_number'=>'N 1203 MV','capacity'=>14,'price_per_day'=>1100000,'transmission'=>'Manual','description'=>'Pilihan kendaraan rombongan dan perjalanan grup.'],
        ];
        foreach ($vehicles as $vehicle) {
            Vehicle::updateOrCreate(['name'=>$vehicle['name']], $vehicle + ['is_available'=>true,'is_active'=>true]);
        }
    }
}
