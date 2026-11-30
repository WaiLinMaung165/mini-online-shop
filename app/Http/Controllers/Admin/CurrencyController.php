<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CurrencyController extends Controller
{
    public function switch(Request $request, string $currency): JsonResponse|RedirectResponse
    {
        $currency = strtoupper($currency);

        if (in_array($currency, ['USD', 'MMK'], true)) {
            session(['currency' => $currency]);
        }

        if ($request->ajax()) {
            return response()->json([
                'currency' => session('currency', 'USD'),
                'rate'     => get_usd_to_mmk_rate(),
            ]);
        }

        return back();
    }

    public function updateRate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rate' => ['required', 'numeric', 'min:1'],
        ]);

        Cache::forever('custom_usd_to_mmk_rate', (float) $validated['rate']);

        return back()->with('success', 'Exchange rate updated successfully.');
    }
}
