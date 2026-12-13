<?php

declare(strict_types=1);

namespace App\Support;

use App\Support\Generated\BusinessApiOperations;
use ResourceBundle;

/** Format integer minor units exactly, using the settlement currency’s fraction digits. */
final class Money
{
    public static function format(mixed $minor, mixed $currency): string
    {
        if ((! is_int($minor) && ! (is_string($minor) && preg_match('/\A-?\d+\z/', $minor) === 1))
            || ! is_string($currency) || preg_match('/\A[A-Za-z]{3}\z/', $currency) !== 1
        ) {
            return 'Unavailable';
        }

        $code = strtoupper($currency);
        $policy = BusinessApiOperations::COUNTRY_CURRENCY_SCALES;
        static $currencies;
        $currencies ??= ResourceBundle::create('en', 'ICUDATA-curr')?->get('Currencies');
        $scale = match (true) {
            in_array($code, $policy['undefined'], true) => null,
            in_array($code, $policy['whole'], true) => 0,
            in_array($code, $policy['three'], true) => 3,
            in_array($code, $policy['four'], true) => 4,
            in_array($code, $policy['two_digit_fallback'], true), $currencies?->get($code) !== null => 2,
            default => null,
        };
        if ($scale === null) {
            return 'Unavailable';
        }
        $raw = (string) $minor;
        $digits = ltrim($raw, '-0');
        if (in_array($code, $policy['whole_in_hundredths'], true) && $digits !== '') {
            if (! str_ends_with($digits, '00')) {
                return 'Unavailable';
            }
            $digits = substr($digits, 0, -2);
        }
        $digits = str_pad($digits, $scale + 1, '0', STR_PAD_LEFT);
        $whole = $scale === 0 ? $digits : substr($digits, 0, -$scale);
        $fraction = $scale === 0 ? '' : '.'.substr($digits, -$scale);
        $sign = str_starts_with($raw, '-') && trim($digits, '0') !== '' ? '-' : '';

        return $code.' '.$sign.preg_replace('/\B(?=(\d{3})+(?!\d))/', ',', $whole).$fraction;
    }
}
