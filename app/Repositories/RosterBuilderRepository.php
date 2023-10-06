<?php

namespace App\Repositories;

use App\Interfaces\RosterBuilderInterface;
use App\Models\Nurse;
use App\Models\Shift;
use App\Repositories\Exceptions\RosterBuilderRepositoryException;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Carbon\CarbonPeriod;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use JsonException;

class RosterBuilderRepository implements RosterBuilderInterface
{
    public static function loadNursesFromFile(string $filename): Collection
    {
        // Check if file exists
        if (!Storage::exists($filename)) {
            throw new RosterBuilderRepositoryException(self::class."File {$filename} does not exist");
        }

        // Get the file content
        $content = Storage::get($filename);

        if (!$content) {
            throw new RosterBuilderRepositoryException(self::class." > The file {$filename} is empty");
        }

        // Decode the JSON content to array
        try {
            $nurses = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new RosterBuilderRepositoryException(self::class." > The file {$filename} is not a valid JSON file");
        }

        // Map the array to Nurse objects
        $nurses = collect($nurses)->map(function ($nurseName) {
            return new Nurse(['name' => $nurseName]);
        });

        return $nurses;
    }

    public static function buildRoster(Collection $nurses, Carbon $startDate, Carbon $endDate): Collection
    {
        $roster = collect();
        $shifts = [Shift::SHIFT_TYPE_MORNING, Shift::SHIFT_TYPE_EVENING, Shift::SHIFT_TYPE_NIGHT];
        $period = CarbonPeriod::create($startDate, $endDate);

        foreach ($period as $date) {
            foreach ($shifts as $shift) {
                $scheduledNurses = self::getNextAvailableNurses($nurses, 5);
                $nurses = $nurses->concat($scheduledNurses);
                $shift = self::createShift($date, $shift, $scheduledNurses);
                $roster->push($shift);
            }
        }

        return $roster;
    }

    private static function createShift(CarbonInterface $date, string $shift, Collection $nurses): Shift
    {
        return new Shift([
            'date' => $date,
            'shift' => $shift,
            'nurses' => $nurses
        ]);
    }

    private static function getNextAvailableNurses(Collection $nurses, int $count): Collection
    {
        $result = $nurses->splice(0, $count);


        return $result;
    }
}
