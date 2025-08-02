<?php

namespace App\Http\Integrations\Metaforce\Requests\Post;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class PostDeleteRequest extends Request
{
    /**
     * The HTTP method of the request
     */
    protected Method $method = Method::DELETE;

    public function __construct(
        private int $id
    ) {
    }

    /**
     * The endpoint for the request
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/posts/%s', $this->id);
    }
}
