<?php

declare(strict_types=1);

namespace Core\WebSocket;

final class WebSocketClient
{
    private mixed $socket = null;
    private bool $connected = false;

    public function connect(string $url): bool
    {
        $parts = parse_url($url);
        $host = $parts['host'] ?? '';
        $port = $parts['port'] ?? ($parts['scheme'] === 'wss' ? 443 : 80);
        $path = $parts['path'] ?? '/';
        $query = isset($parts['query']) ? '?' . $parts['query'] : '';

        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ]
        ]);

        $address = ($parts['scheme'] === 'wss' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
        
        $this->socket = stream_socket_client(
            $address,
            $errno,
            $errstr,
            30,
            STREAM_CLIENT_CONNECT,
            $context
        );

        if (!$this->socket) {
            throw new \RuntimeException("Failed to connect: {$errstr}");
        }

        $this->performHandshake($host, $path . $query);
        $this->connected = true;

        return true;
    }

    public function send(string $data): bool
    {
        if (!$this->connected) {
            return false;
        }

        $frame = $this->encode($data);
        return fwrite($this->socket, $frame) !== false;
    }

    public function receive(?int $timeout = null): ?string
    {
        if (!$this->connected) {
            return null;
        }

        if ($timeout !== null) {
            stream_set_timeout($this->socket, $timeout);
        }

        $data = fread($this->socket, 8192);

        if ($data === false || $data === '') {
            return null;
        }

        return $this->decode($data);
    }

    public function close(): void
    {
        if ($this->socket) {
            fclose($this->socket);
            $this->connected = false;
        }
    }

    public function isConnected(): bool
    {
        return $this->connected;
    }

    private function performHandshake(string $host, string $path): void
    {
        $key = base64_encode(random_bytes(16));

        $headers = [
            "GET {$path} HTTP/1.1",
            "Host: {$host}",
            "Upgrade: websocket",
            "Connection: Upgrade",
            "Sec-WebSocket-Key: {$key}",
            "Sec-WebSocket-Version: 13",
            "",
            ""
        ];

        fwrite($this->socket, implode("\r\n", $headers));
        
        $response = '';
        while (($line = fgets($this->socket)) !== false) {
            $response .= $line;
            if (trim($line) === '') {
                break;
            }
        }

        if (!str_contains($response, '101 Switching Protocols')) {
            throw new \RuntimeException('WebSocket handshake failed');
        }
    }

    private function encode(string $data): string
    {
        $frame = chr(0x81);
        $length = strlen($data);

        if ($length <= 125) {
            $frame .= chr($length | 0x80);
        } elseif ($length <= 65535) {
            $frame .= chr(126 | 0x80) . pack('n', $length);
        } else {
            $frame .= chr(127 | 0x80) . pack('J', $length);
        }

        $mask = random_bytes(4);
        $frame .= $mask;

        for ($i = 0; $i < $length; $i++) {
            $frame .= $data[$i] ^ $mask[$i % 4];
        }

        return $frame;
    }

    private function decode(string $data): string
    {
        $length = ord($data[1]) & 127;
        $offset = 2;

        if ($length === 126) {
            $length = unpack('n', substr($data, 2, 2))[1];
            $offset = 4;
        } elseif ($length === 127) {
            $length = unpack('J', substr($data, 2, 8))[1];
            $offset = 10;
        }

        return substr($data, $offset, $length);
    }
}
