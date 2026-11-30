<?php

namespace Database\Seeders;

use App\Models\DeliveryArea;
use Illuminate\Database\Seeder;

class DeliveryAreaSeeder extends Seeder
{
    private const VILLAGES = [
        'Kota Malang' => [
            'Blimbing' => ['Balearjosari', 'Arjosari', 'Polowijen', 'Purwodadi', 'Blimbing', 'Pandanwangi', 'Purwantoro', 'Bunulrejo', 'Kesatrian', 'Polehan', 'Jodipan'],
            'Lowokwaru' => ['Tunjungsekar', 'Mojolangu', 'Tulusrejo', 'Lowokwaru', 'Tasikmadu', 'Tunggulwulung', 'Jatimulyo', 'Sumbersari', 'Ketawanggede', 'Dinoyo', 'Merjosari', 'Tlogomas'],
            'Klojen' => ['Kiduldalem', 'Klojen', 'Samaan', 'Kauman', 'Oro-oro Dowo', 'Bareng', 'Gadingkasri', 'Rampal Celaket', 'Sukoharjo', 'Kasin', 'Penanggungan'],
            'Sukun' => ['Sukun', 'Bandungrejosari', 'Ciptomulyo', 'Gadang', 'Karangbesuki', 'Kebonsari', 'Mulyorejo', 'Pisang Candi', 'Tanjungrejo', 'Bakalankrajan', 'Bandulan'],
            'Kedungkandang' => ['Kedungkandang', 'Sawojajar', 'Madyopuro', 'Lesanpuro', 'Cemorokandang', 'Buring', 'Bumiayu', 'Mergosono', 'Kota Lama', 'Wonokoyo', 'Tlogowaru', 'Arjowinangun'],
        ],
        'Kabupaten Malang' => [
            'Singosari' => ['Pagentan', 'Losari', 'Candirenggo', 'Watugede'],
        ],
    ];

    public function run(): void
    {
        foreach (self::VILLAGES as $city => $districts) {
            foreach ($districts as $district => $villages) {
                $fee = config('shipping.district_fees')[$city][$district] ?? null;

                if ($fee === null) {
                    continue;
                }

                foreach ($villages as $village) {
                    DeliveryArea::updateOrCreate(
                        ['city' => $city, 'district' => $district, 'village' => $village],
                        ['distance_km' => null, 'fee' => $fee, 'is_active' => true]
                    );
                }
            }
        }
    }
}