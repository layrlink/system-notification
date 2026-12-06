<?php

namespace Layrlink\LaravelUbuntuNotifier\Drivers;

use Closure;
use Layrlink\LaravelUbuntuNotifier\Contracts\NotificationDriver;
use Layrlink\LaravelUbuntuNotifier\Exceptions\UbuntuNotificationException;
use Layrlink\LaravelUbuntuNotifier\NotificationMessage;

class MobileDriver implements NotificationDriver
{
    protected ?string $lastOutput = null;

    /**
     * @param array<string, mixed> $config
     * @param (Closure(string, array<string, mixed>, array<int, string>): array{success: bool, output: string|null, status: int}): void|null $httpSender
     */
    public function __construct(
        protected array $config = [],
        protected ?Closure $httpSender = null,
    ) {}

    public function lastOutput(): ?string
    {
        return $this->lastOutput;
    }

    public function send(NotificationMessage $message): bool
    {
        $this->lastOutput = null;
        $throwOnFailure = (bool) ($this->config['throw_on_failure'] ?? false);
        $endpoint = $this->config['endpoint'] ?? null;

        if (! is_string($endpoint) || $endpoint === '') {
            if ($throwOnFailure) {
                throw new UbuntuNotificationException('Mobile notification endpoint is not configured.');
            }

            return false;
        }

        $payload = $this->buildPayload($message);
        $headers = $this->buildHeaders();

        if ($this->httpSender !== null) {
            $result = ($this->httpSender)($endpoint, $payload, $headers);
            $this->lastOutput = $result['output'] ?? null;

            if (! ($result['success'] ?? false) && $throwOnFailure) {
                throw UbuntuNotificationException::commandFailed(
                    $endpoint,
                    (string) ($result['output'] ?? 'HTTP request failed'),
                    (int) ($result['status'] ?? 1)
                );
            }

            return (bool) ($result['success'] ?? false);
        }

        return $this->sendViaCurl($endpoint, $payload, $headers, $throwOnFailure);
    }

    /**
     * @return array<string, mixed>
     */
    public function buildPayload(NotificationMessage $message): array
    {
        return array_filter([
            'title' => $message->title,
            'body' => $message->body !== '' ? $message->body : null,
            'image' => $message->image ?? $message->icon,
            'sound' => $message->sound,
            'urgency' => $message->urgency,
            'app_name' => $message->appName ?? ($this->config['app_name'] ?? null),
            'data' => $message->data !== [] ? $message->data : null,
        ], static fn (mixed $value): bool => $value !== null);
    }

    /**
     * @return array<int, string>
     */
    protected function buildHeaders(): array
    {
        $headers = [
            'Content-Type: application/json',
            'Accept: application/json',
        ];

        $token = $this->config['token'] ?? null;
        if (is_string($token) && $token !== '') {
            $headers[] = 'Authorization: Bearer '.$token;
        }

        return $headers;
    }

    /**
     * @param array<string, mixed> $payload
     * @param array<int, string> $headers
     */
    protected function sendViaCurl(string $endpoint, array $payload, array $headers, bool $throwOnFailure): bool
    {
        if (! function_exists('curl_init')) {
            if ($throwOnFailure) {
                throw new UbuntuNotificationException('PHP cURL extension is required for the mobile driver.');
            }

            return false;
        }

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_THROW_ON_ERROR),
            CURLOPT_TIMEOUT => (int) ($this->config['timeout'] ?? 10),
        ]);

        $response = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        $this->lastOutput = is_string($response) && $response !== '' ? $response : null;

        if ($response === false || $status < 200 || $status >= 300) {
            if ($throwOnFailure) {
                throw UbuntuNotificationException::commandFailed(
                    $endpoint,
                    $error !== '' ? $error : (string) $response,
                    $status > 0 ? $status : 1
                );
            }

            return false;
        }

        return true;
    }
}
