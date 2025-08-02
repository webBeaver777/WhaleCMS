<?php

namespace App\Http\Integrations\Metaforce\Requests\Post;

use Cache;
use Saloon\Enums\Method;
use Saloon\Http\Request;

class PostIndexRequest extends Request
{
    private $page;
    /**
     * The HTTP method of the request
     */
    protected Method $method = Method::GET;

    public function __construct($request = null)
    {
        $this->page = $request->page ?? 1;
    }

    /**
     * The endpoint for the request
     */
    public function resolveEndpoint(): string
    {
        return '/posts';
    }

    public function defaultQuery(): array
    {
        return [
            'page' => $this->page,
        ];
    }
}
