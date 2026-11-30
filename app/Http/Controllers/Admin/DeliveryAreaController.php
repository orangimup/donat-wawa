<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryArea;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DeliveryAreaController extends Controller
{
    private const PER_PAGE = 10;

    public const STATUS_LABELS = [
        'active' => 'Active',
        'inactive' => 'Inactive',
    ];

    public function __construct()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
    }

    public function index(Request $request): View|RedirectResponse
    {
        $status = $request->get('status', 'all');
        $search = trim((string) $request->get('search', ''));
        $sort = $request->get('sort', 'area');

        if (! DeliveryArea::query()->exists()) {
            (new \Database\Seeders\DeliveryAreaSeeder())->run();
        }

        $query = DeliveryArea::query();

        if ($status === 'active') {
            $query->available();
        } elseif ($status === 'inactive') {
            $query->where(fn (Builder $q) => $q->where('is_active', false)->orWhereNull('fee'));
        }

        if ($search !== '') {
            $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search) . '%';

            $query->where(fn (Builder $q) => $q
                ->where('village', 'like', $like)
                ->orWhere('district', 'like', $like)
                ->orWhere('city', 'like', $like)
                ->orWhere('fee', 'like', $like));
        }

        match ($sort) {
            'latest' => $query->orderByDesc('id'),
            'distance' => $query->orderByRaw('distance_km is null')->orderBy('distance_km')->orderBy('village'),
            'fee_low' => $query->orderByRaw('fee is null')->orderBy('fee')->orderBy('village'),
            'fee_high' => $query->orderByRaw('fee is null')->orderByDesc('fee')->orderBy('village'),
            default => $query->orderBy('city')->orderBy('district')->orderBy('village'),
        };

        $areas = $query->paginate(self::PER_PAGE)->withQueryString();

        if ($areas->isEmpty() && $areas->currentPage() > 1) {
            $request->session()->reflash();

            return redirect()->route('admin.delivery-area', array_merge($request->query(), ['page' => $areas->lastPage()]));
        }

        return view('admin.delivery-area-index', [
            'areas' => $areas,
            'status' => $status,
            'search' => $search,
            'sort' => $sort,
            'statusLabels' => self::STATUS_LABELS,
            'cities' => config('shipping.cities'),
            'districts' => DeliveryArea::query()->distinct()->orderBy('district')->pluck('district'),
            'feeGuide' => config('shipping.fee_guide'),
            'originLabel' => config('shipping.origin_label'),
            'retryMode' => $request->old('_mode'),
            'retryId' => $request->old('_area_id'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, null);

        $area = DeliveryArea::updateOrCreate(
            ['city' => $data['city'], 'district' => $data['district'], 'village' => $data['village']],
            ['distance_km' => $data['distance_km'], 'fee' => $data['fee'], 'is_active' => $data['is_active']]
        );

        $message = $area->wasRecentlyCreated
            ? __('Delivery area :name has been added.', ['name' => $area->village])
            : __('Delivery area :name already existed, so its fee has been updated.', ['name' => $area->village]);

        return back()->with('status', $message);
    }

    public function update(Request $request, int $area): RedirectResponse
    {
        $model = DeliveryArea::findOrFail($area);

        $model->update($this->validated($request, $model->id));

        return back()->with('status', __('Delivery area :name has been updated.', ['name' => $model->village]));
    }

    public function destroy(int $area): RedirectResponse
    {
        $model = DeliveryArea::findOrFail($area);
        $name = $model->village;

        $model->delete();

        return back()->with('status', __('Delivery area :name has been deleted.', ['name' => $name]));
    }

    private function validated(Request $request, ?int $ignoreId): array
    {
        $request->merge([
            'district' => $this->clean($request->input('district')),
            'village' => $this->clean($request->input('village')),
        ]);

        $request->validate([
            'city' => ['required', Rule::in(config('shipping.cities'))],
            'district' => ['required', 'string', 'max:60'],
            'village' => [
                'required', 'string', 'max:80',
                function (string $attribute, mixed $value, \Closure $fail) use ($request, $ignoreId) {
                    if ($ignoreId === null) {
                        return;
                    }

                    $exists = DeliveryArea::query()
                        ->where('city', $request->input('city'))
                        ->where('district', $request->input('district'))
                        ->where('village', $value)
                        ->whereKeyNot($ignoreId)
                        ->exists();

                    if ($exists) {
                        $fail(__('This area already exists.'));
                    }
                },
            ],
            'distance_km' => ['nullable', 'numeric', 'min:0', 'max:99.9'],
            'fee' => ['nullable', 'required_if:is_active,1', 'integer', 'min:0', 'max:1000000'],
            'is_active' => ['required', 'in:0,1'],
        ], [
            'city.required' => __('Please choose the city.'),
            'city.in' => __('Please choose the city.'),
            'district.required' => __('Please enter the district (kecamatan).'),
            'village.required' => __('Please enter the village (kelurahan/desa).'),
            'distance_km.numeric' => __('The distance must be a number, e.g. 4.5.'),
            'distance_km.min' => __('The distance cannot be negative.'),
            'distance_km.max' => __('The distance is too large.'),
            'fee.required_if' => __('Please enter the delivery fee.'),
            'fee.integer' => __('The delivery fee must be a whole number.'),
            'fee.min' => __('The delivery fee cannot be negative.'),
            'fee.max' => __('The delivery fee is too large.'),
        ]);

        $distance = $request->input('distance_km');
        $fee = $request->input('fee');

        return [
            'city' => $request->input('city'),
            'district' => $request->input('district'),
            'village' => $request->input('village'),
            'distance_km' => ($distance === null || $distance === '') ? null : round((float) $distance, 1),
            'fee' => ($fee === null || $fee === '') ? null : (int) $fee,
            'is_active' => $request->input('is_active') === '1',
        ];
    }

    private function clean(mixed $value): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', (string) $value));
    }
}