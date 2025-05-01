<?php

namespace Primapwd\Skaf\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Primapwd\Skaf\Skaf
 */
class Skaf extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Primapwd\Skaf\Skaf::class;
    }
}
