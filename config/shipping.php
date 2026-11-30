<?php

return [

    'origin_label' => 'Balearjosari, Kec. Blimbing, Kota Malang',

    'origin_lat' => (float) env('SHIPPING_ORIGIN_LAT', -7.9300),
    'origin_lng' => (float) env('SHIPPING_ORIGIN_LNG', 112.6500),

    'province_id' => '35',
    'areas' => [
        '3573' => [],
        '3507' => ['Singosari'],
    ],

    'villages' => [
        'singosari' => ['Pagentan', 'Losari', 'Candirenggo', 'Watugede'],
    ],

    'fee_guide' => [
        [0, 3, 3000],
        [3, 6, 5000],
        [6, 9, 8000],
        [9, 12, 10000],
        [12, 15, 15000],
        [15, 20, 20000],
        [20, 25, 25000],
    ],

    'village_fees' => [
        'blimbing' => [
            'balearjosari' => 3000, 'arjosari' => 3000, 'polowijen' => 3000,
            'purwodadi' => 5000, 'blimbing' => 5000, 'pandanwangi' => 5000, 'purwantoro' => 5000,
            'bunulrejo' => 8000, 'kesatrian' => 8000, 'polehan' => 8000, 'jodipan' => 8000,
        ],
        'singosari' => [
            'candirenggo' => 5000, 'pagentan' => 8000, 'losari' => 8000, 'watugede' => 8000,
        ],
    ],

    'cities' => ['Kota Malang', 'Kabupaten Malang'],

    'region_api' => 'https://emsifa.github.io/api-wilayah-indonesia/api',
    'geocode_api' => 'https://nominatim.openstreetmap.org/search',
    'route_api' => 'https://router.project-osrm.org/route/v1/driving',
    'user_agent' => env('SHIPPING_USER_AGENT', 'DonatWawaCheckout/1.0'),
    'viewbox' => '112.40,-7.70,112.90,-8.20',
    'road_factor' => 1.3,

];