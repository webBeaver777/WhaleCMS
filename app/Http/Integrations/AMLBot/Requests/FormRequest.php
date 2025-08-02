<?php

namespace App\Http\Integrations\AMLBot\Requests;

use Exception;
use Saloon\Enums\Method;
use Saloon\Http\Request;

class FormRequest extends Request
{
    /**
     * The HTTP method of the request
     */
    protected Method $method = Method::POST;

    /**
     * The endpoint for the request
     */
    public function resolveEndpoint(): string
    {
        $form_id = env('AML_API_FORM_ID');

        if (empty($form_id)) {
            throw new Exception('AML form_id not defined');
        }

        return sprintf('/forms/%s/urls', $form_id);
    }
}
