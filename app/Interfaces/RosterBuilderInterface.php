<?php

namespace App\Interfaces;

use App\Exceptions\InvalidNurseFile;
use Carbon\Carbon;
use Illuminate\Support\Collection;

interface RosterBuilderInterface
{
    /** @throws InvalidNurseFile */
    public static function loadNursesFromFile(string $filename): Collection;

    public static function buildRoster(Collection $nurses, Carbon $startDate, Carbon $endDate): Collection;
}
