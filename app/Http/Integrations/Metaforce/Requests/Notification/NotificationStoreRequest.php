<?php

namespace App\Http\Integrations\Metaforce\Requests\Notification;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class NotificationStoreRequest extends Request implements HasBody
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
            'title',
            'content',
        ]);
    }

    /**
     * The endpoint for the request
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/notifications');
    }

    protected function defaultBody(): array
    {
        return $this->data;
    }
}
