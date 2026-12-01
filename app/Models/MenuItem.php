<?php

namespace App\Models;

use Database\Factories\MenuItemFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MenuItem extends Model
{
    use HasFactory;

    public const CATEGORY_BUNDLE = 'bundle';

    protected $fillable = [
        'id_produk',
        'name',
        'slug',
        'description',
        'category',
        'badge',
        'price',
        'stock',
        'image',
        'status',
        'available_from',
        'available_until',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
            'available_from' => 'date',
            'available_until' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (MenuItem $menuItem) {
            if (blank($menuItem->slug) && filled($menuItem->name)) {
                $menuItem->slug = static::uniqueSlugFor($menuItem->name, $menuItem->id);
            }

            if (blank($menuItem->id_produk)) {
                $menuItem->id_produk = static::nextIdProduk();
            }
        });
    }

    public static function nextIdProduk(): string
    {
        $last = static::query()
            ->where('id_produk', 'like', 'DW-%')
            ->orderByRaw('CAST(SUBSTR(id_produk, 4) AS UNSIGNED) DESC')
            ->value('id_produk');

        $next = $last ? ((int) substr($last, 3)) + 1 : 1;

        return 'DW-' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }

    public static function uniqueSlugFor(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produk';
        $slug = $base;
        $i = 1;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . (++$i);
        }

        return $slug;
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected function priceFormatted(): Attribute
    {
        return Attribute::make(
            get: fn() => 'Rp' . number_format((float) $this->price, 0, ',', '.'),
        );
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn() => match (true) {
                blank($this->image) => asset('assets/images/donat.png'),
                str_starts_with($this->image, 'assets/') => asset($this->image),
                default => asset('storage/' . $this->image),
            },
        );
    }

    protected function categoryLabel(): Attribute
    {
        return Attribute::make(
            get: fn() => match ($this->category) {
                'classics' => __('Classics'),
                'special' => __('Special'),
                self::CATEGORY_BUNDLE => __('Bundle'),
                default => __(ucfirst((string) $this->category)),
            },
        );
    }

    protected function availableStock(): Attribute
    {
        return Attribute::make(
            get: fn() => max(0, $this->stock - $this->reservedQuantity()),
        );
    }

    protected function isAvailable(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->status === 'active' && $this->isWithinSalePeriod() && $this->available_stock > 0,
        );
    }
    private static function reservationQuery(): \Illuminate\Database\Query\Builder
    {
        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('transactions', 'transactions.id_pesanan', '=', 'orders.id_pesanan')
            ->where('orders.status', Order::STATUS_WAITING)
            ->where('orders.created_at', '>', now()->subMinutes(Order::reservationMinutes()))
            ->where(function ($q) {
                $q->whereNull('transactions.status')
                    ->orWhere('transactions.status', '!=', Transaction::STATUS_SETTLED);
            });
    }

    public static function reservedQuantities(iterable $menuItemIds): array
    {
        return static::reservationQuery()
            ->whereIn('order_items.menu_item_id', collect($menuItemIds)->all())
            ->groupBy('order_items.menu_item_id')
            ->selectRaw('order_items.menu_item_id, SUM(order_items.quantity) as reserved')
            ->pluck('reserved', 'menu_item_id')
            ->map(fn($v) => (int) $v)
            ->all();
    }

    public function reservedQuantity(): int
    {
        if (array_key_exists('reserved_qty', $this->attributes)) {
            return (int) $this->attributes['reserved_qty'];
        }

        return (int) static::reservationQuery()
            ->where('order_items.menu_item_id', $this->id)
            ->sum('order_items.quantity');
    }

    public function scopeWithReserved(Builder $query): Builder
    {
        if (empty($query->getQuery()->columns)) {
            $query->select($query->getModel()->getTable() . '.*');
        }

        return $query->addSelect([
            'reserved_qty' => static::reservationQuery()
                ->selectRaw('COALESCE(SUM(order_items.quantity), 0)')
                ->whereColumn('order_items.menu_item_id', 'menu_items.id'),
        ]);
    }

    public function isBundle(): bool
    {
        return $this->category === self::CATEGORY_BUNDLE;
    }

    public function isWithinSalePeriod(): bool
    {
        if (!$this->isBundle()) {
            return true;
        }

        $today = now()->startOfDay();

        return ($this->available_from === null || $this->available_from->lte($today))
            && ($this->available_until === null || $this->available_until->gte($today));
    }

    protected function periodLabel(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->available_until
                ? __('Available until :date', ['date' => $this->available_until->translatedFormat('j M Y')])
                : null,
        );
    }

    public function scopeOnMenu(Builder $query): Builder
    {
        return $query->where('category', '!=', self::CATEGORY_BUNDLE);
    }

    public function scopeCurrentBundles(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query
            ->where('category', self::CATEGORY_BUNDLE)
            ->where('status', 'active')
            ->where(fn($q) => $q->whereNull('available_from')->orWhere('available_from', '<=', $today))
            ->where(fn($q) => $q->whereNull('available_until')->orWhere('available_until', '>=', $today));
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when(filled($term), fn($q) => $q->where('name', 'like', '%' . $term . '%'));
    }

    public function scopeOfCategory(Builder $query, ?string $category): Builder
    {
        return $query->when(
            $category && $category !== 'all',
            fn($q) => $q->where('category', $category)
        );
    }

    public function scopeOfMenuFilter(Builder $query, ?string $filter): Builder
    {
        if (!$filter || $filter === 'all') {
            return $query;
        }

        if (in_array($filter, ['classics', 'special'], true)) {
            return $query->where('category', $filter);
        }

        return $query->where('badge', $filter);
    }

    protected static function newFactory()
    {
        return MenuItemFactory::new();
    }
}