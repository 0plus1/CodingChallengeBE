<?php

namespace App\Models;

use App\Enums\ShiftTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model 
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'shifts';

    /**
     * The primary key associated with the table.
     *
     * @var int
     */
    protected $primaryKey = 'id';

    /**
     * Fillable
     *
     * @var array
     */
    protected $fillable = [
        'date',
        'type',
    ];
    
    protected $casts = [
        'date' => 'date',
        'type' => ShiftTypeEnum::class
    ];

    /**
     * Get the mapping for the shift.
     */
    public function getMapping(): HasMany
    {
        return $this->hasMany(NurseShiftMapping::class, 'shift_id');
    }

    // Get Nurses for shift
    public function nurses(): BelongsToMany
    {
        return $this->belongsToMany(Nurse::class, NurseShiftMapping::class);
    }
}