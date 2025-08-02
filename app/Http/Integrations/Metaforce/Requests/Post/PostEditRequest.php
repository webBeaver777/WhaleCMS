<?php

namespace App\Http\Integrations\Metaforce\Requests\Post;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class PostEditRequest extends Request
{
    private $id;
    /**
     * The HTTP method of the request
     */
    protected Method $method = Method::GET;

    public function __construct($id)
    {
        $this->id = $id;
    }

    /**
     * The endpoint for the request
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/posts/%s', $this->id);
    }
}
