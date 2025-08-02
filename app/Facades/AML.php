<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class AML extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'aml.bot';
    }
}
