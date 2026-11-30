<?php

namespace App\Http\Controllers;

use App\Models\StoreSetting;
use Illuminate\Http\JsonResponse;

class StoreStatusController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()
            ->json(StoreSetting::current()->publicStatus())
            ->header('Cache-Control', 'no-store, max-age=0');
    }
}
