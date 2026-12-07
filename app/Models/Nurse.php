<?php

namespace App\Models;

use Illuminate\Support\Arr;
use Illuminate\Support\Fluent;

class Nurse extends Fluent
{
    public function fill($attributes)
    {
        return parent::fill(Arr::only(Arr::from($attributes), ['name']));
    }
}
