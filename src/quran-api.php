<?php

declare(strict_types=1);

function sendQuranJson(int $status, array $payload): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

function handleQuranRequest(mixed $route): never
{
    $number = null;

    if ($route !== 'surahs') {
        if (!is_string($route) || !preg_match('~\Asurah/([1-9][0-9]{0,2})\z~', $route, $match)) {
            sendQuranJson(400, ['error' => 'طلب غير صالح']);
        }

        $number = (int) $match[1];
        if ($number > 114) {
            sendQuranJson(400, ['error' => 'رقم السورة غير صالح']);
        }
    }

    try {
        $dataPath = __DIR__ . '/quran-data.json';
        if (!is_readable($dataPath)) {
            throw new RuntimeException('Local Quran data is missing or unreadable.');
        }

        $json = file_get_contents($dataPath);
        if ($json === false) {
            throw new RuntimeException('Could not read local Quran data.');
        }

        $surahs = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($surahs) || count($surahs) !== 114) {
            throw new RuntimeException('Unexpected Quran data structure.');
        }

        if ($number === null) {
            $data = array_map(static function (array $surah): array {
                unset($surah['ayahs']);
                return $surah;
            }, $surahs);
        } else {
            $data = $surahs[$number - 1];
        }
    } catch (RuntimeException | JsonException $error) {
        error_log('Quran data: ' . $error->getMessage());
        sendQuranJson(503, ['error' => 'تعذر تحميل بيانات القرآن حالياً']);
    }

    sendQuranJson(200, ['code' => 200, 'status' => 'OK', 'data' => $data]);
}
