<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class RegionService
{
    public function regencies(): array
    {
        $province = config('shipping.province_id');
        $allowed = array_map('strval', array_keys(config('shipping.areas')));

        return array_values(array_filter(
            $this->fetch("regencies/{$province}"),
            fn(array $row) => in_array($row['id'], $allowed, true)
        ));
    }

    public function districts(string $regencyId): array
    {
        $areas = config('shipping.areas');

        if (! isset($areas[$regencyId])) {
            return [];
        }

        $rows = $this->fetch("districts/{$regencyId}");
        $only = $areas[$regencyId];

        if ($only === []) {
            return $rows;
        }

        $only = array_map('mb_strtolower', $only);

        return array_values(array_filter(
            $rows,
            fn(array $row) => in_array(mb_strtolower($row['name']), $only, true)
        ));
    }

    public function villages(string $districtId): array
    {
        if (! preg_match('/^\d{7}$/', $districtId)) {
            return [];
        }

        $regencyId = substr($districtId, 0, 4);

        $district = $this->find($this->districts($regencyId), $districtId);

        if ($district === null) {
            return [];
        }

        $rows = $this->fetch("villages/{$districtId}");
        $only = config('shipping.villages')[mb_strtolower($district['name'])] ?? null;

        if ($only === null) {
            return $rows;
        }

        $only = array_map('mb_strtolower', $only);

        return array_values(array_filter(
            $rows,
            fn(array $row) => in_array(mb_strtolower($row['name']), $only, true)
        ));
    }

    public function find(array $rows, string $id): ?array
    {
        foreach ($rows as $row) {
            if ($row['id'] === $id) {
                return $row;
            }
        }

        return null;
    }

    private function fetch(string $path): array
    {
        $cacheKey = 'regions:' . str_replace('/', ':', $path);
        $cached = Cache::get($cacheKey);

        if (is_array($cached)) {
            return $cached;
        }

        try {
            $response = Http::timeout(8)->retry(2, 200)->acceptJson()
                ->get(rtrim(config('shipping.region_api'), '/') . "/{$path}.json");
        } catch (\Throwable $e) {
            return [];
        }

        if (! $response->successful() || ! is_array($response->json())) {
            return [];
        }

        $rows = array_map(fn(array $row) => [
            'id' => (string) $row['id'],
            'name' => $this->cleanName((string) $row['name']),
        ], $response->json());

        usort($rows, fn($a, $b) => strcmp($a['name'], $b['name']));

        Cache::put($cacheKey, $rows, now()->addDays(30));

        return $rows;
    }

    private function cleanName(string $name): string
    {
        $name = Str::title(Str::lower(trim($name)));

        return preg_replace('/^Kab\.?\s+/', 'Kabupaten ', $name);
    }
}