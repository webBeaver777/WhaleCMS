<?php

namespace App\Support\Api;

use App\Http\Integrations\Metaforce\ApiConnector as MFApiConnector;
use Illuminate\Validation\ValidationException;
use Saloon\Exceptions\Request\FatalRequestException;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Response;

class MFApiManager
{
    private MFApiConnector $client;

    public function __construct() {
        $this->client = new MFApiConnector;
    }

    /**
     * @throws RequestException
     * @throws ValidationException
     * @throws \JsonException
     */
    public function send($request): Response
    {
        try {

            return $this->client->send($request);

        } catch (FatalRequestException $e) {

            throw ValidationException::withMessages([
                'message' => json_encode($e->getMessage(), JSON_THROW_ON_ERROR),
            ]);

        }
    }

    public function withToken(): self
    {
        $this->client->headers()->add('Authorization', sprintf('Bearer %s', $this->getToken()));
        return $this;
    }

    private function getToken()
    {
        $token = session()->get('remember_token');

        if(app()->environment('testing')) {
            $token = env('MF_API_TESTING_REMEMBER_TOKEN');
        }

        return $token;
    }
}
