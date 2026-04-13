<?php

namespace DigiPay;

/**
 * Internal HTTP client using native cURL.
 */
class HttpClient
{
    private string $apiKey;
    private string $baseUrl;
    private int $timeout;

    public function __construct(string $apiKey, string $baseUrl, int $timeout = 30)
    {
        $this->apiKey   = $apiKey;
        $this->baseUrl  = rtrim($baseUrl, '/');
        $this->timeout  = $timeout;
    }

    public function get(string $path): array
    {
        return $this->request('GET', $path);
    }

    public function post(string $path, array $body): array
    {
        return $this->request('POST', $path, $body);
    }

    private function request(string $method, string $path, ?array $body = null): array
    {
        $url = $this->baseUrl . $path;
        $ch  = curl_init($url);

        $headers = [
            'x-api-key: ' . $this->apiKey,
            'Content-Type: application/json',
            'Accept: application/json',
        ];

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $this->timeout,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_CUSTOMREQUEST  => $method,
        ]);

        if ($body !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        }

        $raw    = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error  = curl_error($ch);
        // curl_close deprecated in PHP 8.5 (no-op since 8.0)

        if ($error) {
            throw new DigiPayException("cURL error: $error");
        }

        $decoded = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new DigiPayException("Invalid JSON response (HTTP $status)", $status);
        }

        if (empty($decoded['success'])) {
            throw new DigiPayException(
                $decoded['message'] ?? "API error (HTTP $status)",
                $status,
                $decoded
            );
        }

        return $decoded['data'] ?? $decoded;
    }
}
