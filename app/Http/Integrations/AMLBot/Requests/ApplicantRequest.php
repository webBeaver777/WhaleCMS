<?php

namespace App\Http\Integrations\AMLBot\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class ApplicantRequest extends Request
{
    /**
     * The HTTP method of the request
     */
    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $applicant_id
    ) {

    }

    /**
     * The endpoint for the request
     */
    public function resolveEndpoint(): string
    {
        return sprintf('/applicants/%s', $this->applicant_id);
    }
}
