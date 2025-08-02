<?php

namespace App\Http\Integrations\AMLBot\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetVerificationRequest extends Request
{
    /**
     * The HTTP method of the request
     */
    protected Method $method = Method::GET;

    private string $verification_id;

    public function __construct($verification_id)
    {
        $this->verification_id = $verification_id;
    }

    /**
     * The endpoint for the request
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/verifications/' . $this->verification_id);
    }
}
