<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Bundle packages are rows in menu_items (category = bundle). Only the ones whose
        // sale window includes today are shown, so the admin can rotate them weekly/monthly.
        $bundles = MenuItem::query()
            ->withReserved()
            ->currentBundles()
            ->orderByRaw("badge = 'best_seller' desc")
            ->orderByRaw('available_until is null')
            ->orderBy('available_until')
            ->latest()
            ->take(4)
            ->get()
            ->map(fn(MenuItem $item) => $this->present($item) + [
                'period_label' => $item->period_label,
            ]);

        $menuItems = MenuItem::query()
            ->withReserved()
            ->onMenu()
            ->where('status', 'active')
            ->orderByRaw("badge = 'best_seller' desc")
            ->orderByRaw("badge = 'new' desc")
            ->latest()
            ->take(8)
            ->get()
            ->map(fn(MenuItem $item) => $this->present($item));

        return view('user.home', compact('bundles', 'menuItems'));
    }

    private function present(MenuItem $item): array
    {
        return [
            'slug' => $item->slug,
            'name' => $item->name,
            'description' => $item->description,
            'image' => $item->image_url,
            'price' => $item->price,
            'price_formatted' => $item->price_formatted,
            'badge' => $item->badge,
            'status' => $item->is_available ? 'available' : 'unavailable',
            'category' => $item->category,
        ];
    }
}
