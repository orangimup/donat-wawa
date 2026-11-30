<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    public const STATE_OPEN = 'open';
    public const STATE_CLOSING_SOON = 'closing_soon';
    public const STATE_CLOSED_MANUAL = 'closed_manual';
    public const STATE_CLOSED_HOURS = 'closed_hours';

    protected $fillable = ['ordering_enabled', 'order_open', 'order_close'];

    protected function casts(): array
    {
        return [
            'ordering_enabled' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return static::query()->first() ?? static::query()->create([
            'ordering_enabled' => true,
            'order_open' => config('shop.default_order_open'),
            'order_close' => config('shop.default_order_close'),
        ]);
    }
    public function opensAt(): string
    {
        return substr((string) $this->order_open, 0, 5);
    }
    
    public function closesAt(): string
    {
        return substr((string) $this->order_close, 0, 5);
    }

    public function state(?CarbonInterface $at = null): string
    {
        if (! $this->ordering_enabled) {
            return self::STATE_CLOSED_MANUAL;
        }

        $now = $this->localNow($at);
        $opensAt = $this->todayAt($this->opensAt(), $now);
        $closesAt = $this->todayAt($this->closesAt(), $now);

        if ($now->lt($opensAt) || $now->gte($closesAt)) {
            return self::STATE_CLOSED_HOURS;
        }

        $warning = (int) config('shop.closing_warning_minutes', 30);

        if ($warning > 0 && $now->gte($closesAt->subMinutes($warning))) {
            return self::STATE_CLOSING_SOON;
        }

        return self::STATE_OPEN;
    }

    public function isOrderingOpen(?CarbonInterface $at = null): bool
    {
        return in_array($this->state($at), [self::STATE_OPEN, self::STATE_CLOSING_SOON], true);
    }

    public function publicStatus(?CarbonInterface $at = null): array
    {
        $now = $this->localNow($at);
        $state = $this->state($now);
        $open = in_array($state, [self::STATE_OPEN, self::STATE_CLOSING_SOON], true);

        $opensAt = $this->todayAt($this->opensAt(), $now);
        $closesAt = $this->todayAt($this->closesAt(), $now);
        $warning = (int) config('shop.closing_warning_minutes', 30);

        $title = null;
        $detail = null;
        $message = null;
        $nextChange = null;
        $closesIso = null;
        $opensIso = null;

        switch ($state) {
            case self::STATE_CLOSING_SOON:
                $message = __('Ordering closes at :time WIB.', ['time' => $this->clock($this->closesAt())]);
                $title = __('Closing soon');
                $detail = $message;
                $nextChange = $closesAt;
                $closesIso = $closesAt->toIso8601String();
                break;

            case self::STATE_CLOSED_MANUAL:
                $message = __('We are not taking orders right now. Please check back later.');
                $title = __('Ordering paused');
                $detail = $message;
                break;

            case self::STATE_CLOSED_HOURS:
                $beforeOpening = $now->lt($opensAt);
                $nextOpen = $beforeOpening ? $opensAt : $opensAt->addDay();
                $message = $this->closedByHoursMessage($now);
                $title = __('Ordering closed');
                $detail = __($beforeOpening
                    ? 'It opens today at :time WIB.'
                    : 'It opens tomorrow at :time WIB.',
                    ['time' => $this->clock($this->opensAt())]
                );
                $nextChange = $nextOpen;
                $opensIso = $nextOpen->toIso8601String();
                break;

            default: 
                $warnAt = $closesAt->subMinutes($warning);
                $nextChange = ($warning > 0 && $now->lt($warnAt)) ? $warnAt : $closesAt;
                break;
        }

        if (! $this->ordering_enabled) {
            $nextChange = null;
        }

        return [
            'open' => $open,
            'state' => $state,
            'hours' => [
                'open' => $this->clock($this->opensAt()),
                'close' => $this->clock($this->closesAt()),
            ],
            'title' => $title,
            'detail' => $detail,
            'message' => $message,
            'tone' => match ($state) {
                self::STATE_CLOSING_SOON => 'warning',
                self::STATE_CLOSED_MANUAL, self::STATE_CLOSED_HOURS => 'closed',
                default => null,
            },
            'closes_at' => $closesIso,
            'opens_at' => $opensIso,
            'next_change_at' => $nextChange?->toIso8601String(),
            'server_time' => $now->toIso8601String(),
            'version' => substr(md5($state . '|' . $this->opensAt() . '|' . $this->closesAt()), 0, 12),
        ];
    }

    private function closedByHoursMessage(CarbonInterface $now): string
    {
        $beforeOpening = $now->lt($this->todayAt($this->opensAt(), CarbonImmutable::instance($now)));

        return __($beforeOpening
            ? 'Ordering is closed right now. It opens today at :time WIB.'
            : 'Ordering is closed right now. It opens tomorrow at :time WIB.',
            ['time' => $this->clock($this->opensAt())]
        );
    }

    private function localNow(?CarbonInterface $at): CarbonImmutable
    {
        $tz = config('shop.timezone', 'Asia/Jakarta');

        return CarbonImmutable::instance($at ?? now())->setTimezone($tz);
    }

    private function todayAt(string $time, CarbonImmutable $now): CarbonImmutable
    {
        [$h, $m] = array_map('intval', explode(':', $time));

        return $now->setTime($h, $m, 0);
    }

    private function clock(string $time): string
    {
        return str_replace(':', '.', $time);
    }
}
