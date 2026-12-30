<?php
namespace App;

final class FrankfurterClient
{
    public static function latest(): array
    {
        $url = 'https://api.frankfurter.dev/v1/latest?base=EUR&symbols=USD,GBP,CHF';
        $context = stream_context_create(['http' => ['timeout' => 8]]);
        $json = @file_get_contents($url, false, $context);
        if ($json === false) {
            throw new \RuntimeException('Rates unavailable');
        }
        return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    }
}
