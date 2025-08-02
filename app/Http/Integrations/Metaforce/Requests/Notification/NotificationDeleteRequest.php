<?php

namespace App\Http\Integrations\Metaforce\Requests\Notification;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class NotificationDeleteRequest extends Request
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
        return sprintf('/notifications/%s', $this->id);
    }
}
