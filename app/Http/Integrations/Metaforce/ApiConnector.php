<?php

namespace App\Http\Integrations\Metaforce;

use Saloon\Http\PendingRequest;
use Saloon\Http\Response;
use Saloon\Http\Connector;
use Saloon\Traits\Plugins\AcceptsJson;
use Illuminate\Validation\ValidationException;
use App\Http\Integrations\Metaforce\Plugins\DisableSSL;
use Exception;

class ApiConnector extends Connector
{
    use AcceptsJson,
        DisableSSL;

    private bool $authorization = false;

    public function __construct()
    {
        $this->middleware()->onRequest(function (PendingRequest $request) {
            // do something
        });

        $this->middleware()->onResponse(function(Response $response){
            if ($response->status() !== 200) {
                throw ValidationException::withMessages([
                    'message' => json_encode($response->getSenderException()->getMessage()),
                ]);
            }
        });
    }

    public function resolveBaseUrl(): string
    {
        $baseUrl = env('MF_API_URL');

        if(empty($baseUrl))
            throw new Exception('baseUrl not defined');

        return sprintf('%s/admin', $baseUrl);
    }

    /**
     * Default headers for every request
     */
    protected function defaultHeaders(): array
    {
        if(app()->environment('testing')) {
            return [
                'User-Agent' => 'MFApi/Testing',
            ];
        }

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
