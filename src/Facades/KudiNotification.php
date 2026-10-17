<?php

namespace Toneflix\KudiSmsNotification\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Toneflix\KudiSmsNotification\KudiNotification
 */
class KudiNotification extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \Toneflix\KudiSmsNotification\KudiNotification::class;
    }
}
