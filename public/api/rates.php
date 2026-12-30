<?php
use App\FrankfurterClient;
use App\Rates;

require __DIR__ . '/../../vendor/autoload.php';
header('Content-Type: application/json');

try {
    $data = Rates::summarize(FrankfurterClient::latest());
    if (!$data) {
        throw new RuntimeException('Missing rates');
    }
    echo json_encode($data);
} catch (Throwable $error) {
    error_log($error->getMessage());
    http_response_code(502);
    echo json_encode(['error' => 'Exchange rates unavailable']);
}
