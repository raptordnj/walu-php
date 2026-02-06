<?php

declare(strict_types=1);

namespace Walu\Core\Http;

use Symfony\Component\HttpClient\HttpClient as SymfonyHttpClient;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Walu\Core\Config;

final class HttpClient
{
    private HttpClientInterface $client;

    public function __construct(private Config $config)
    {
        $options = (array) $this->config->get('http.options', []);
        $this->client = SymfonyHttpClient::create($options);
    }

    public function client(): HttpClientInterface
    {
        return $this->client;
    }

    public function pending(): PendingRequest
    {
        $pending = new PendingRequest($this->client, (array) $this->config->get('http.defaults', []));
        $base = (string) $this->config->get('http.base_url', '');
        if ($base !== '') {
            $pending = $pending->baseUrl($base);
        }

        return $pending;
    }

    public function __call(string $method, array $arguments): mixed
    {
        return $this->pending()->{$method}(...$arguments);
    }
}
