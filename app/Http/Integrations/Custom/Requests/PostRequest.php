<?php

namespace App\Http\Integrations\Custom\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Contracts\Body\HasBody;
use Saloon\Traits\Body\HasJsonBody;

class PostRequest extends Request implements HasBody
{
    use HasJsonBody;

    public function __construct(
        private readonly string $endpoint,
        private readonly array $payload
    ) {
    }

    /**
     * The HTTP method of the request
     */
    protected Method $method = Method::POST;

    /**
     * The endpoint for the request
     */
    public function resolveEndpoint(): string
    {
        return $this->endpoint;
    }

    protected function defaultBody(): array
    {
        return $this->payload;
    }
}
