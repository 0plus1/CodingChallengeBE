<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Nurse extends Model 
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'nurses';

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
    protected $fillable = ['name'];

    /**
     * Get the mapping for the shift.
     */
    public function getMapping(): HasMany
    {
        return $this->hasMany(NurseShiftMapping::class, 'nurse_id');
    }
}