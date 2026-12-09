<?php

namespace App\Models;

use Illuminate\Support\Fluent;

abstract class RosterModel extends Fluent
{
    public function getAttribute($key): mixed
    {
        return $this->value($key);
    }

    public function setAttribute($key, $value): static
    {
        $this->offsetSet($key, $value);

        return $this;
    }
}
