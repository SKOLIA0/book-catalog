<?php

namespace app\services;

use RuntimeException;

class SmsPilotClient
{
    private const ENDPOINT = 'https://smspilot.ru/api2.php';

    private string $apiKey;
    private string $from;
    private int $test;

    public function __construct(string $apiKey, string $from = 'INFORM', int $test = 1)
    {
        $apiKey = trim($apiKey);
        if ($apiKey === '') {
            throw new RuntimeException('SmsPilot apiKey is empty (check config/params-local.php).');
        }

        $this->apiKey = $apiKey;
        $this->from = $from !== '' ? $from : 'INFORM';
        $this->test = $test ? 1 : 0;
    }

    public function sendSms(string $phone, string $text): array
    {
        $phone = trim($phone);
        if (!preg_match('/^\d{10,15}$/', $phone)) {
            throw new RuntimeException('Phone must be 10-15 digits (normalized).');
        }

        $text = trim($text);
        if ($text === '') {
            throw new RuntimeException('SMS text is empty.');
        }

        $payload = [
            'apikey' => $this->apiKey,
            'from' => $this->from,
            'test' => $this->test,
            'send' => [
                [
                    'to' => $phone,
                    'text' => $text,
                ],
            ],
        ];

        $response = $this->postJson(self::ENDPOINT, $payload);

        if (isset($response['error'])) {
            $code = $response['error']['code'] ?? '';
            $desc = $response['error']['description_ru'] ?? ($response['error']['description'] ?? 'Unknown error');
            throw new RuntimeException('SmsPilot error ' . $code . ': ' . $desc);
        }

        return $response;
    }

    private function postJson(string $url, array $payload): array
    {
        $json = json_encode($payload, JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            throw new RuntimeException('Failed to encode JSON payload.');
        }

        $ch = curl_init($url);
        if ($ch === false) {
            throw new RuntimeException('Failed to init curl.');
        }

        $postFields = http_build_query(['json' => $json], '', '&', PHP_QUERY_RFC3986);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postFields,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/x-www-form-urlencoded; charset=utf-8',
            ],
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 20,
        ]);

        $raw = curl_exec($ch);
        $errNo = curl_errno($ch);
        $err = curl_error($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);

        curl_close($ch);

        if ($raw === false) {
            throw new RuntimeException('SmsPilot request failed: #' . $errNo . ' ' . $err);
        }

        if ($code < 200 || $code >= 300) {
            throw new RuntimeException('SmsPilot HTTP ' . $code . ': ' . $raw);
        }

        $data = json_decode($raw, true);
        if (!is_array($data)) {
            throw new RuntimeException('SmsPilot invalid JSON response: ' . $raw);
        }

        return $data;
    }

}
