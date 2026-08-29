<?php

namespace Mattdi\Telebirr\Facades;

use Illuminate\Support\Facades\Facade;

class Telebirr extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'telebirr';
    }
}
