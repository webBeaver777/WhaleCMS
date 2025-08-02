<?php

namespace App\Http\Integrations\Metaforce\Plugins;

use Saloon\Http\PendingRequest;

trait DisableSSL
{
    public function bootDisableSSL(PendingRequest $pendingRequest): void
    {
        $pendingRequest->config()->merge([
            'verify' => false,
        ]);
    }
}
