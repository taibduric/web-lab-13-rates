<?php
namespace Tests;

use App\Rates;
use PHPUnit\Framework\TestCase;

final class RatesTest extends TestCase
{
    public function test_includes_base_and_only_supported_rates(): void
    {
        $raw = ['base' => 'EUR', 'date' => '2026-12-29',
            'rates' => ['USD' => 1.06, 'CHF' => 0.92, 'JPY' => 180]];
        $this->assertSame([
            'date' => '2026-12-29',
            'rates' => ['EUR' => 1, 'USD' => 1.06, 'CHF' => 0.92],
        ], Rates::summarize($raw));
    }

    public function test_missing_rates_return_empty_result(): void
    {
        $this->assertSame([], Rates::summarize(['base' => 'EUR', 'date' => '2026-12-29']));
    }

    public function test_zero_rate_is_excluded(): void
    {
        $raw = ['base' => 'EUR', 'date' => '2026-12-29', 'rates' => ['USD' => 0, 'GBP' => 0.83]];
        $this->assertSame(['EUR' => 1, 'GBP' => 0.83], Rates::summarize($raw)['rates']);
    }
}
