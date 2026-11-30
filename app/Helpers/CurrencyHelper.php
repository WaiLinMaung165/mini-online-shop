<?php

use Illuminate\Support\Facades\Cache;

if (!function_exists('get_usd_to_mmk_rate')) {
    function get_usd_to_mmk_rate(): float
    {
        $cachedRate = Cache::get('custom_usd_to_mmk_rate');
        if (is_numeric($cachedRate) && (float) $cachedRate > 0) {
            return (float) $cachedRate;
        }

        return (float) config('app.currency.rate', 3660);
    }
}

if (!function_exists('format_compact_number')) {
    function format_compact_number(float $amount, int $decimals = 2): string
    {
        $absAmount = abs($amount);
        $sign = $amount < 0 ? '-' : '';

        if ($absAmount >= 1000000) {
            $formatted = number_format($absAmount / 1000000, 1);
            $formatted = rtrim(rtrim($formatted, '0'), '.');
            return $sign . $formatted . 'm';
        }

        if ($absAmount >= 10000) {
            $formatted = number_format($absAmount / 1000, 1);
            $formatted = rtrim(rtrim($formatted, '0'), '.');
            return $sign . $formatted . 'k';
        }

        return $sign . number_format($absAmount, $decimals);
    }
}

if (!function_exists('format_money')) {
    function format_money(float|int|string $amount, ?string $currency = null, bool $compact = false): string
    {
        $numericAmount = (float) $amount;
        $activeCurrency = strtoupper($currency ?? session('currency', 'USD'));

        if ($activeCurrency === 'MMK') {
            $mmkAmount = $numericAmount * get_usd_to_mmk_rate();
            $displayAmount = $compact
                ? format_compact_number($mmkAmount, 0)
                : number_format($mmkAmount, 0);

            return $displayAmount . ' ကျပ်';
        }

        return '$' . number_format($numericAmount, 2);
    }
}

if (!function_exists('format_money_tooltip')) {
    function format_money_tooltip(float|int|string $amount, ?string $currency = null): string
    {
        return format_money($amount, $currency, false);
    }
}
