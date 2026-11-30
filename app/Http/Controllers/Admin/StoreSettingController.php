<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreSettingController extends Controller
{
    public function __construct()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
    }

    public function edit(): View
    {
        $setting = StoreSetting::current();

        return view('admin.store-settings', [
            'setting' => $setting,
            'state' => $setting->state(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ordering_enabled' => ['required', 'in:0,1'],
            'order_open' => ['required', 'date_format:H:i'],
            'order_close' => ['required', 'date_format:H:i', 'after:order_open'],
        ], [
            'order_open.required' => __('Please enter the opening time.'),
            'order_open.date_format' => __('Enter the time like 09:00.'),
            'order_close.required' => __('Please enter the closing time.'),
            'order_close.date_format' => __('Enter the time like 21:00.'),
            'order_close.after' => __('The closing time must be later than the opening time.'),
        ]);

        StoreSetting::current()->update([
            'ordering_enabled' => $data['ordering_enabled'] === '1',
            'order_open' => $data['order_open'],
            'order_close' => $data['order_close'],
        ]);

        return back()->with('status', __('Store settings have been saved.'));
    }
}
