<?php

namespace App\Models;

use Jenssegers\Model\Model;

class Shift extends Model
{
    const SHIFT_TYPE_MORNING = 'morning';

    const SHIFT_TYPE_EVENING = 'evening';

    const SHIFT_TYPE_NIGHT = 'night';

    protected $fillable = ['date', 'type', 'nurses'];

    protected $casts = [
        'date' => 'date',
    ];
}
