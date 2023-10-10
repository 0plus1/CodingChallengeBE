<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NurseShiftMapping extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'nurse_shift_mapping';

    /**
     * The primary key associated with the table.
     *
     * @var int
     */
    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['nurse_id', 'shift_id'];

    /**
     * Get the nurse details
     */
    public function getNurse(): BelongsTo
    {
        return $this->belongsTo(Nurse::class, 'nurse_id');
    }

    /**
     * Get the shift details
     */
    public function getShift(): BelongsTo
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }    
}