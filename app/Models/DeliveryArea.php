<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Satu kelurahan/desa tujuan pengantaran dengan tarif ongkir tetapnya.
 */
class DeliveryArea extends Model
{
    protected $fillable = ['city', 'district', 'village', 'distance_km', 'fee', 'is_active'];

    protected function casts(): array
    {
        return [
            'distance_km' => 'float',
            'fee' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /** Hanya area yang aktif dan sudah punya tarif yang boleh dipilih pembeli. */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_active', true)->whereNotNull('fee');
    }

    public function getIsAvailableAttribute(): bool
    {
        return $this->is_active && $this->fee !== null;
    }

    /** "Blimbing, Kota Malang" */
    public function getAreaLabelAttribute(): string
    {
        return 'Kec. ' . $this->district . ', ' . $this->city;
    }

    /** Alamat area untuk disimpan di pesanan: "Balearjosari, Kec. Blimbing, Kota Malang". */
    public function getFullLabelAttribute(): string
    {
        return $this->village . ', ' . $this->area_label;
    }

    /** Saran tarif dari rentang jarak di config (hanya acuan untuk admin). */
    public static function guideFee(float $km): ?int
    {
        foreach (config('shipping.fee_guide', []) as [$min, $max, $fee]) {
            if ($km >= $min && $km < $max) {
                return (int) $fee;
            }
        }

        return null;
    }

    /**
     * Pohon pilihan untuk dropdown checkout: kota => kecamatan => [kelurahan]. Hanya area yang tersedia.
     *
     * @return array<int, array{city: string, districts: array<int, array{district: string, villages: array<int, array{id: int, village: string, fee: int}>}>}>
     */
    public static function checkoutTree(): array
    {
        $tree = [];

        foreach (static::query()->available()->orderBy('city')->orderBy('district')->orderBy('village')->get() as $area) {
            $tree[$area->city][$area->district][] = [
                'id' => $area->id,
                'village' => $area->village,
                'fee' => $area->fee,
            ];
        }

        $out = [];

        foreach ($tree as $city => $districts) {
            $list = [];

            foreach ($districts as $district => $villages) {
                $list[] = ['district' => $district, 'villages' => $villages];
            }

            $out[] = ['city' => $city, 'districts' => $list];
        }

        return $out;
    }
}
