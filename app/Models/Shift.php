<?php

namespace App\Models;

use Illuminate\Support\Arr;
use Illuminate\Support\Fluent;

class Shift extends Fluent
{
    public const SHIFT_TYPE_MORNING = 'morning';

    public const SHIFT_TYPE_EVENING = 'evening';

    public const SHIFT_TYPE_NIGHT = 'night';

    public function fill($attributes)
    {
        return parent::fill(Arr::only(Arr::from($attributes), ['date', 'type', 'nurses']));
    }
}
