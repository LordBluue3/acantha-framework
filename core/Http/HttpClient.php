<?php

declare(strict_types=1);

namespace Core\Http;

final class HttpClient
{
    public function get(string $url, array $headers = []): array
    {
        return $this->request('GET', $url, null, $headers);
    }

    public function post(string $url, ?array $data = null, array $headers = []): array
    {
        return $this->request('POST', $url, $data, $headers);
    }

    public function put(string $url, ?array $data = null, array $headers = []): array
    {
        return $this->request('PUT', $url, $data, $headers);
    }

    public function delete(string $url, array $headers = []): array
    {
        return $this->request('DELETE', $url, null, $headers);
    }

    private function request(string $method, string $url, ?array $data, array $headers): array
    {
        $ch = curl_init();

        $options = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $this->buildHeaders($headers),
            CURLOPT_TIMEOUT => 30,
        ];

        if ($data !== null && in_array($method, ['POST', 'PUT', 'PATCH'])) {
            $options[CURLOPT_POSTFIELDS] = json_encode($data);
        }

        curl_setopt_array($ch, $options);

        $response = curl_exec($ch);
        $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        curl_close($ch);

        if ($error) {
            throw new \RuntimeException("HTTP Error: {$error}");
        }

        return [
            'status' => $statusCode,
            'body' => $response !== false ? json_decode($response, true) : null,
        ];
    }

    private function buildHeaders(array $headers): array
    {
        $formatted = ['Content-Type: application/json'];

        foreach ($headers as $key => $value) {
            $formatted[] = "{$key}: {$value}";
        }

        return $formatted;
    }
}
