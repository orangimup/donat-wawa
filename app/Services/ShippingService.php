<?php

namespace App\Services;

use App\Models\DeliveryArea;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ShippingService
{
    public function __construct(private RegionService $regions)
    {
    }

    public function quote(int $areaId): array
    {
        $area = DeliveryArea::query()->find($areaId);

        if ($area === null) {
            throw new ShippingException(
                __('We could not find that delivery area. Please choose it from the list.'),
                ShippingException::NOT_FOUND
            );
        }

        if (! $area->is_available) {
            throw new ShippingException(
                __('Sorry, we do not deliver to :area yet.', ['area' => $area->village]),
                ShippingException::OUT_OF_RANGE
            );
        }

        return [
            'area_id' => $area->id,
            'fee' => $area->fee,
            'distance_km' => $area->distance_km,
            'address_area' => $area->full_label,
            'zone' => $area->village,
        ];
    }

    public function resolve(string $regencyId, string $districtId, string $villageId): DeliveryArea
    {
        $city = $this->regions->find($this->regions->regencies(), $regencyId);
        $district = $this->regions->find($this->regions->districts($regencyId), $districtId);
        $village = $this->regions->find($this->regions->villages($districtId), $villageId);

        if ($city === null || $district === null || $village === null) {
            throw new ShippingException(
                __('We could not find that delivery area. Please choose it from the list.'),
                ShippingException::NOT_FOUND
            );
        }

        $existing = DeliveryArea::query()
            ->whereRaw('lower(city) = ?', [mb_strtolower($city['name'])])
            ->get()
            ->first(fn(DeliveryArea $row) => $this->normalize($row->district) === $this->normalize($district['name'])
                && $this->normalize($row->village) === $this->normalize($village['name']));

        $fixed = config('shipping.village_fees')[mb_strtolower($district['name'])][mb_strtolower($village['name'])] ?? null;

        if ($existing !== null) {
            if ($fixed !== null && ($existing->fee !== $fixed || ! $existing->is_active)) {
                $existing->update(['fee' => $fixed, 'is_active' => true]);
            }

            return $existing;
        }

        if ($fixed !== null) {
            return DeliveryArea::create([
                'city' => $city['name'],
                'district' => $district['name'],
                'village' => $village['name'],
                'distance_km' => null,
                'fee' => $fixed,
                'is_active' => true,
            ]);
        }

        $distance = $this->distanceKm($village['name'], $district['name'], $city['name']);
        $fee = DeliveryArea::guideFee($distance);

        return DeliveryArea::create([
            'city' => $city['name'],
            'district' => $district['name'],
            'village' => $village['name'],
            'distance_km' => round($distance, 1),
            'fee' => $fee,
            'is_active' => $fee !== null,
        ]);
    }

    private function normalize(string $value): string
    {
        return preg_replace('/[^a-z0-9]/', '', mb_strtolower($value));
    }

    private function distanceKm(string $village, string $district, string $city): float
    {
        $point = $this->geocode("{$village}, {$district}, {$city}")
            ?? $this->geocode("{$village}, {$city}")
            ?? $this->geocode("{$district}, {$city}");

        if ($point !== null) {
            $road = $this->roadDistance($point['lat'], $point['lng']);

            return $road ?? $this->haversine($point['lat'], $point['lng']) * (float) config('shipping.road_factor', 1.3);
        }

        $known = $this->districtAverage($city, $district);

        if ($known !== null) {
            return $known;
        }

        throw new ShippingException(
            __('Could not calculate the shipping fee right now. Please try again.'),
            ShippingException::UNAVAILABLE,
            503
        );
    }

    private function districtAverage(string $city, string $district): ?float
    {
        $values = DeliveryArea::query()
            ->whereNotNull('distance_km')
            ->whereRaw('lower(city) = ?', [mb_strtolower($city)])
            ->get()
            ->filter(fn(DeliveryArea $row) => $this->normalize($row->district) === $this->normalize($district))
            ->pluck('distance_km');

        return $values->isEmpty() ? null : (float) $values->avg();
    }

    private function geocode(string $query): ?array
    {
        try {
            $response = Http::timeout(8)
                ->withHeaders(['User-Agent' => config('shipping.user_agent')])
                ->acceptJson()
                ->get(config('shipping.geocode_api'), [
                    'q' => $query . ', Jawa Timur, Indonesia',
                    'format' => 'json',
                    'limit' => 1,
                    'countrycodes' => 'id',
                    'viewbox' => config('shipping.viewbox'),
                    'bounded' => 1,
                ]);
        } catch (\Throwable $e) {
            Log::warning('Shipping: geocode request failed', ['query' => $query, 'detail' => $e->getMessage()]);

            return null;
        }

        if (! $response->successful()) {
            Log::warning('Shipping: geocode rejected', ['query' => $query, 'status' => $response->status()]);

            return null;
        }

        $hit = $response->json()[0] ?? null;

        if ($hit === null) {
            return null;
        }

        return ['lat' => (float) $hit['lat'], 'lng' => (float) $hit['lon']];
    }

    private function roadDistance(float $lat, float $lng): ?float
    {
        $originLat = config('shipping.origin_lat');
        $originLng = config('shipping.origin_lng');
        $url = rtrim(config('shipping.route_api'), '/') . "/{$originLng},{$originLat};{$lng},{$lat}";

        try {
            $response = Http::timeout(8)->acceptJson()->get($url, ['overview' => 'false']);
        } catch (\Throwable $e) {
            return null;
        }

        $meters = $response->successful() ? $response->json('routes.0.distance') : null;

        return $meters === null ? null : $meters / 1000;
    }

    private function haversine(float $lat, float $lng): float
    {
        $originLat = deg2rad(config('shipping.origin_lat'));
        $originLng = deg2rad(config('shipping.origin_lng'));
        $lat = deg2rad($lat);
        $lng = deg2rad($lng);

        $a = sin(($lat - $originLat) / 2) ** 2
            + cos($originLat) * cos($lat) * sin(($lng - $originLng) / 2) ** 2;

        return 6371 * 2 * asin(min(1, sqrt($a)));
    }
}