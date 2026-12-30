<?php
namespace App;

final class Rates
{
    public static function summarize(array $raw): array
    {
        if (($raw['base'] ?? null) !== 'EUR' || empty($raw['date'])) {
            return [];
        }
        $rates = ['EUR' => 1];
        foreach (['USD', 'GBP', 'CHF'] as $code) {
            $value = $raw['rates'][$code] ?? null;
            if (is_numeric($value) && $value > 0) {
                $rates[$code] = (float) $value;
            }
        }
        return count($rates) > 1 ? ['date' => $raw['date'], 'rates' => $rates] : [];
    }
}
