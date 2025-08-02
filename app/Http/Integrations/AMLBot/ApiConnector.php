<?php

namespace App\Http\Integrations\AMLBot;

use Exception;
use Saloon\Http\Connector;
use Saloon\Traits\Plugins\AcceptsJson;

class ApiConnector extends Connector
{
    use AcceptsJson;

    /**
     * The Base URL of the API
     * @throws Exception
     */
    public function resolveBaseUrl(): string
    {
        return 'https://kyc-api.amlbot.com';
    }

    /**
     * Default headers for every request
     */
    protected function defaultHeaders(): array
    {
        $token = env('AML_API_TOKEN');

        if (empty($token)) {
            throw new Exception('AML token not defined');
        }

        return [
            'Authorization' => sprintf('Token %s', $token),
        ];
    }

    /**
     * Default HTTP client options
     */
    protected function defaultConfig(): array
    {
        return [];
    }
}
