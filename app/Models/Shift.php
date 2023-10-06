<?php

namespace App\Models;

use App\Enums\ShiftTypeEnum;
use Jenssegers\Model\Model;

class Shift extends Model 
{
    /**
     * Fillable
     *
     * @var array
     */
    protected $fillable = [
        'date',
        'type',
        'nurses'
    ];
    
    /**
     * casts
     *
     * @var array
     */
    protected $casts = [
        'date' => 'date',
        'type' => ShiftTypeEnum::class
    ];
}