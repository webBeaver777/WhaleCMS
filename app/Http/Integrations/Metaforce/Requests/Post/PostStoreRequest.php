<?php

namespace App\Http\Integrations\Metaforce\Requests\Post;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class PostStoreRequest extends Request implements HasBody
{
    use HasJsonBody;
    
    private $data;

    /**
     * The HTTP method of the request
     */
    protected Method $method = Method::POST;

    public function __construct(private $request)
    {
        $this->data = $request->only([
            'type',
            'categories',
            'date_event',
            'is_favorite',
            'is_archive',
            'views',
            'name',
            'body',
            'img',
            'name_ru',
            'body_ru',
            'img_ru',
        ]);
    }

    /**
     * The endpoint for the request
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/posts');
    }

    protected function defaultBody(): array
    {
        return $this->data;
    }
}
