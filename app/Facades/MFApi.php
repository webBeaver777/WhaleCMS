<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static withToken()
 * @method static send(\App\Http\Integrations\Metaforce\Requests\LoginRequest $param)
 */
class MFApi extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'metaforce.api';
    }
}
