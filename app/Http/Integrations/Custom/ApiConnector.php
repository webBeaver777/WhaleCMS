<?php

namespace App\Http\Integrations\Custom;

use Exception;
use Saloon\Http\Connector;
use Saloon\Traits\Plugins\AcceptsJson;
use App\Http\Integrations\Custom\Plugins\DisableSSL;

class ApiConnector extends Connector
{
    use AcceptsJson,
        DisableSSL;

    public function __construct(
        private readonly string $baseUrl
    ) {
    }

    /**
     * The Base URL of the API
     * @throws Exception
     */
    public function resolveBaseUrl(): string
    {
        if (empty($this->baseUrl)) {
            throw new Exception('MF baseUrl not defined');
        }

        return $this->baseUrl;
    }

    /**
     * Default headers for every request
     */
    protected function defaultHeaders(): array
    {
        return [];
    }

    /**
     * Default HTTP client options
     */
    protected function defaultConfig(): array
    {
        return [];
    }
}
