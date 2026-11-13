<?php

namespace CodeHqDk\MyDashboard\UrlMonitorWidget;

class UrlMonitorService
{
    /**
     * @param array<int, array{name?: string, url?: string}> $websites
     * @return array<int, array{name: string, url: string, is_online: bool|null, status: string, status_code: int|null, latency_ms: int|null}>
     */
    public function listWebsitesStatus(array $websites): array
    {
        $results = [];

        foreach ($websites as $website) {
            $name = (string) ($website['name'] ?? '');
            $url = (string) ($website['url'] ?? '');

            if ($url === '') {
                continue;
            }

            $status = $this->checkWebsiteStatus($url);

            $results[] = [
                'name' => $name !== '' ? $name : $url,
                'url' => $url,
                'is_online' => $status['is_online'],
                'status' => $status['status'],
                'status_code' => $status['status_code'],
                'latency_ms' => $status['latency_ms'],
            ];
        }

        return $results;
    }

    /**
     * @return array{is_online: bool|null, status: string, status_code: int|null, latency_ms: int|null}
     */
    private function checkWebsiteStatus(string $url): array
    {
        $start = microtime(true);

        try {
            $context = stream_context_create([
                'http' => [
                    'method' => 'GET',
                    'timeout' => 5,
                    'ignore_errors' => true,
                    'user_agent' => 'MyDashboard-UrlMonitor/1.0',
                ],
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
            ]);

            $body = @file_get_contents($url, false, $context);
            $statusCode = null;
            $statusText = 'Ukendt';

            if (is_array($http_response_header ?? null) && count($http_response_header) > 0) {
                $statusLine = $http_response_header[0] ?? '';
                if (preg_match('/^HTTP\/\S+\s+(\d{3})\b/', $statusLine, $matches) === 1) {
                    $statusCode = (int) $matches[1];
                    $statusText = $this->formatStatusText($statusCode);
                }
            }

            if ($body === false || $statusCode === null) {
                return [
                    'is_online' => null,
                    'status' => 'Ukendt',
                    'status_code' => null,
                    'latency_ms' => $this->toLatencyMs($start),
                ];
            }

            $isOnline = $statusCode >= 200 && $statusCode < 400;

            return [
                'is_online' => $isOnline,
                'status' => $statusText,
                'status_code' => $statusCode,
                'latency_ms' => $this->toLatencyMs($start),
            ];
        } catch (\Throwable $e) {
            return [
                'is_online' => false,
                'status' => 'Offline',
                'status_code' => null,
                'latency_ms' => $this->toLatencyMs($start),
            ];
        }
    }

    private function formatStatusText(int $statusCode): string
    {
        $reason = match ($statusCode) {
            200 => '200 OK',
            201 => '201 Created',
            204 => '204 No Content',
            301 => '301 Moved Permanently',
            302 => '302 Found',
            304 => '304 Not Modified',
            400 => '400 Bad Request',
            401 => '401 Unauthorized',
            403 => '403 Forbidden',
            404 => '404 Not Found',
            429 => '429 Too Many Requests',
            500 => '500 Internal Server Error',
            502 => '502 Bad Gateway',
            503 => '503 Service Unavailable',
            default => $statusCode . ' HTTP',
        };

        return $reason;
    }

    private function toLatencyMs(float $start): int
    {
        return (int) round((microtime(true) - $start) * 1000);
    }
}
