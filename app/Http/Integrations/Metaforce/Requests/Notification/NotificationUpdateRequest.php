<?php

namespace App\Http\Integrations\Metaforce\Requests\Notification;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class NotificationUpdateRequest extends Request implements HasBody
{
    use HasJsonBody;
    
    private $data;

    /**
     * The HTTP method of the request
     */
    protected Method $method = Method::PUT;

    public function __construct(private $request, private int $id)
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
        return sprintf('/notifications/%s', $this->id);
    }

    protected function defaultBody(): array
    {
        return $this->data;
    }
}
