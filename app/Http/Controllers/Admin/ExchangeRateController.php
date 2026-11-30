<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ExchangeRateController extends Controller
{
    public function update(Request $request)
    {
        $validated = $request->validate([
            'usd_to_mmk_rate' => ['required', 'numeric', 'min:1', 'max:1000000'],
        ]);

        $newRate = (float) $validated['usd_to_mmk_rate'];
        $oldRate = get_usd_to_mmk_rate();

        Cache::forever('custom_usd_to_mmk_rate', $newRate);

        return redirect()
            ->back()
            ->with(
                'success',
                'Exchange rate updated from ' . number_format($oldRate, 0) . ' to ' . number_format($newRate, 0) . ' MMK.'
            );
    }
}
