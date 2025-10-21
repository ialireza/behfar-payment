<?php

namespace IAliReza\BehfarPayment\Facades;

use Illuminate\Support\Facades\Facade;

class Behfar extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'behfar';
    }
}
