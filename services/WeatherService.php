<?php

class WeatherService
{
    private static function request(string $url): ?array
    {
        $curl = curl_init($url);

        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_USERAGENT => 'ProxiGo/1.0 contact: admin@proxigo.local'
        ]);

        $response = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($response === false || $status !== 200) {
            return null;
        }

        $data = json_decode($response, true);

        return is_array($data) ? $data : null;
    }

private static function findLocation(string $address): ?array
{
    $parts = array_map('trim', explode(',', $address));
    $candidates = [$address];

    foreach (array_reverse($parts) as $part) {
        if ($part !== '' && stripos($part, 'tunisia') === false) {
            $candidates[] = $part;
        }
    }

    foreach (array_unique($candidates) as $candidate) {
        $url = 'https://nominatim.openstreetmap.org/search?' . http_build_query([
            'q' => $candidate . ', Tunisia',
            'format' => 'jsonv2',
            'limit' => 1,
            'countrycodes' => 'tn'
        ]);

        $results = self::request($url);

        if (!empty($results[0]['lat']) && !empty($results[0]['lon'])) {
            return [
                'latitude' => (float) $results[0]['lat'],
                'longitude' => (float) $results[0]['lon'],
                'name' => $results[0]['display_name'] ?? $candidate
            ];
        }
    }

    return null;
}
    public static function getForecast(string $address, string $date): ?array
    {
        $timezone = new DateTimeZone('Africa/Tunis');
        $eventDate = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            substr($date, 0, 10),
            $timezone
        );
        $today = new DateTimeImmutable('today', $timezone);

        if (!$eventDate || $eventDate < $today || $eventDate > $today->modify('+15 days')) {
            return null;
        }

        $location = self::findLocation(trim($address));

        if (!$location) {
            return null;
        }

        $weatherUrl = 'https://api.open-meteo.com/v1/forecast?' . http_build_query([
            'latitude' => $location['latitude'],
            'longitude' => $location['longitude'],
            'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max',
            'timezone' => 'Africa/Tunis',
            'forecast_days' => 16
        ]);

        $weather = self::request($weatherUrl);

        if (empty($weather['daily']['time'])) {
            return null;
        }

        $index = array_search(
            $eventDate->format('Y-m-d'),
            $weather['daily']['time'],
            true
        );

        if ($index === false) {
            return null;
        }

        return [
            'city' => $location['name'],
            'temperature_max' => $weather['daily']['temperature_2m_max'][$index] ?? null,
            'temperature_min' => $weather['daily']['temperature_2m_min'][$index] ?? null,
            'precipitation_probability' => $weather['daily']['precipitation_probability_max'][$index] ?? null,
            'weather_code' => $weather['daily']['weather_code'][$index] ?? null
        ];
    }
}
