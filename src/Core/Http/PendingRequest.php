<?php

declare(strict_types=1);

namespace Walu\Core\Http;

use Symfony\Contracts\HttpClient\HttpClientInterface;

final class PendingRequest
{
    private array $options = [];
    private array $headers = [];
    private array $query = [];
    private ?string $baseUrl = null;
    private ?string $bodyFormat = null;

    public function __construct(
        private HttpClientInterface $client,
        array $options = []
    ) {
        $this->options = $options;
    }

    public function baseUrl(string $baseUrl): self
    {
        $clone = clone $this;
        $clone->baseUrl = rtrim($baseUrl, '/');
        return $clone;
    }

    public function withHeaders(array $headers): self
    {
        $clone = clone $this;
        $clone->headers = array_merge($this->headers, $headers);
        return $clone;
    }

    public function withToken(string $token, string $type = 'Bearer'): self
    {
        return $this->withHeaders(['Authorization' => trim($type . ' ' . $token)]);
    }

    public function acceptJson(): self
    {
        return $this->withHeaders(['Accept' => 'application/json']);
    }

    public function asJson(): self
    {
        $clone = clone $this;
        $clone->bodyFormat = 'json';
        $clone->headers = array_merge($this->headers, ['Content-Type' => 'application/json']);
        return $clone;
    }

    public function asForm(): self
    {
        $clone = clone $this;
        $clone->bodyFormat = 'form';
        $clone->headers = array_merge($this->headers, ['Content-Type' => 'application/x-www-form-urlencoded']);
        return $clone;
    }

    public function timeout(float $seconds): self
    {
        $clone = clone $this;
        $clone->options['timeout'] = $seconds;
        return $clone;
    }

    public function query(array $query): self
    {
        $clone = clone $this;
        $clone->query = array_merge($this->query, $query);
        return $clone;
    }

    public function withOptions(array $options): self
    {
        $clone = clone $this;
        $clone->options = array_replace($this->options, $options);
        return $clone;
    }

    public function get(string $url, array $query = []): HttpResponse
    {
        return $this->request('GET', $url, null, ['query' => $query]);
    }

    public function post(string $url, array|string $data = []): HttpResponse
    {
        return $this->request('POST', $url, $data);
    }

    public function put(string $url, array|string $data = []): HttpResponse
    {
        return $this->request('PUT', $url, $data);
    }

    public function patch(string $url, array|string $data = []): HttpResponse
    {
        return $this->request('PATCH', $url, $data);
    }

    public function delete(string $url, array|string $data = []): HttpResponse
    {
        return $this->request('DELETE', $url, $data);
    }

    private function request(string $method, string $url, array|string|null $data = null, array $options = []): HttpResponse
    {
        $finalUrl = $this->resolveUrl($url);
        $mergedOptions = $this->options;

        $query = $options['query'] ?? [];
        $mergedOptions['query'] = array_merge($this->query, $query);

        if ($this->headers !== []) {
            $mergedOptions['headers'] = array_merge($mergedOptions['headers'] ?? [], $this->headers);
        }

        if ($data !== null) {
            if ($this->bodyFormat === 'json') {
                $mergedOptions['json'] = $data;
            } elseif ($this->bodyFormat === 'form' && is_array($data)) {
                $mergedOptions['body'] = http_build_query($data);
            } else {
                $mergedOptions['body'] = $data;
            }
        }

        return new HttpResponse($this->client->request($method, $finalUrl, $mergedOptions));
    }

    private function resolveUrl(string $url): string
    {
        if ($this->baseUrl === null) {
            return $url;
        }

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        return $this->baseUrl . '/' . ltrim($url, '/');
    }
}
