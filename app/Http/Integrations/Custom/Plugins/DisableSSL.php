<?php

namespace App\Http\Integrations\Custom\Plugins;

use Saloon\Http\PendingRequest;

trait DisableSSL
{
    public function bootDisableSSL(PendingRequest $pendingRequest): void
    {
        if (app()->environment('local')) {
            $pendingRequest->config()->merge([
                'verify' => false,
            ]);
        }
    }
}
