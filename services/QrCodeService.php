<?php

class QrCodeService
{
    public static function generate(int $eventId): ?string
    {
        if ($eventId <= 0 || empty($_SERVER['HTTP_HOST'])) {
            return null;
        }

$host = $_SERVER['HTTP_HOST'];
        if (!preg_match('/^[a-zA-Z0-9.-]+(?::[0-9]{1,5})?$/', $host)) {
            return null;
        }

        $scheme = 'http';
        $basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');

        if ($basePath === '.') {
            $basePath = '';
        }

        $eventUrl = $scheme . '://' . $host . $basePath . '/index.php?action=event_details&id=' . $eventId;

        $directory = __DIR__ . '/../assets/images/events';

        if (!is_dir($directory) && !mkdir($directory, 0755, true)) {
            return null;
        }

        $filename = 'qr_event_' . $eventId . '_' . substr(sha1($eventUrl), 0, 8) . '.png';
        $filePath = $directory . '/' . $filename;

        if (is_file($filePath)) {
            return 'assets/images/events/' . $filename;
        }

        $apiUrl = 'https://api.qrserver.com/v1/create-qr-code/?' . http_build_query([
            'size' => '250x250',
            'format' => 'png',
            'data' => $eventUrl
        ]);

        $curl = curl_init($apiUrl);

        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_FOLLOWLOCATION => false
        ]);

        $image = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($image === false || $status !== 200 || substr($image, 0, 8) !== "\x89PNG\r\n\x1a\n") {
            return null;
        }

        if (file_put_contents($filePath, $image) === false) {
            return null;
        }

        return 'assets/images/events/' . $filename;
    }
}
