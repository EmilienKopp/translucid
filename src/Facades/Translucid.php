<?php

declare(strict_types=1);

namespace Splitstack\Translucid\Facades;

use Illuminate\Support\Facades\Facade;

final class Translucid extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'translucid';
    }
}
