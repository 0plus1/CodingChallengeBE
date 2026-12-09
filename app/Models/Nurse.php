<?php

namespace App\Models;

use Illuminate\Support\Arr;

class Nurse extends RosterModel
{
    public function fill($attributes)
    {
        return parent::fill(Arr::only(Arr::from($attributes), ['name']));
    }
}
