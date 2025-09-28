<?php

namespace act-training\LaravelVersions\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \act-training\LaravelVersions\LaravelVersions
 */
class LaravelVersions extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \act-training\LaravelVersions\LaravelVersions::class;
    }
}
