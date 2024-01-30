<?php

namespace App\Exceptions;

use Exception;

class NotEnoughNursesException extends Exception
{
    public function render()
    {
        return 'Not enough nurses to roster an entire day';
    }
}
