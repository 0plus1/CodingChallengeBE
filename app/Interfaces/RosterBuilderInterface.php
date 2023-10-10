<?php

namespace App\Interfaces;

use Carbon\Carbon;
use Illuminate\Support\Collection;

interface RosterBuilderInterface
{
    public static function loadNursesFromFile(string $filename): void;

    public function buildRoster(Carbon $startDate, Carbon $endDate): Collection;
}