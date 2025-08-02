<?php

namespace App\Http\Integrations\Metaforce\Requests\Notification;

use Cache;
use Saloon\Enums\Method;
use Saloon\Http\Request;

class NotificationIndexRequest extends Request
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
        return '/notifications';
    }

    public function defaultQuery(): array
    {
        return [
            'page' => $this->page,
        ];
    }
}
