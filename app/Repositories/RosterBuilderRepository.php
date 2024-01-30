<?php

namespace App\Repositories;

use App\Exceptions\NotEnoughNursesException;
use App\Interfaces\RosterBuilderInterface;
use App\Models\Nurse;
use App\Models\Shift;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class RosterBuilderRepository implements RosterBuilderInterface
{
    const NURSES_PER_SHIFT = 5;

    public static function loadNursesFromFile(string $filename): Collection
    {
        // Check if file exists
        if (! Storage::exists($filename)) {
            throw new Exception("File {$filename} does not exist");
        }

        // Get the file content
        $content = Storage::get($filename);

        // Decode the JSON content to array
        $nurses = json_decode($content, true);

        // Map the array to Nurse objects
        $nurses = collect($nurses)->map(function ($nurseName) {
            return new Nurse(['name' => $nurseName]);
        });

        return $nurses;
    }

    public static function buildRoster(Collection $nurses, Carbon $startDate, Carbon $endDate): Collection
    {
        $shiftTypes = [Shift::SHIFT_TYPE_MORNING, Shift::SHIFT_TYPE_EVENING, Shift::SHIFT_TYPE_NIGHT];

        // $nurses = $nurses->shuffle();

        if ($nurses->count() < (self::NURSES_PER_SHIFT * count($shiftTypes))) {
            throw new NotEnoughNursesException('Not enough nurses to roster an entire day');
        }

        // prepare enough nurses to cover all the dates
        $requiredShifts = ($startDate->diffInDays($endDate) + 1) * count($shiftTypes);
        $requiredNurses = ($requiredShifts) * self::NURSES_PER_SHIFT;
        $nurseCollection = collect();
        for ($i = 0; $i < ceil($requiredNurses / $nurses->count()); $i++) {
            $nurseCollection = $nurseCollection->concat($nurses);
        }

        // separate nurses into shifts
        $shiftCounter = 0;
        $currentDate = $startDate->copy();

        return $nurseCollection
            ->chunk(self::NURSES_PER_SHIFT)
            ->map(function ($nurseChunk) use ($shiftTypes, &$shiftCounter, &$currentDate) {

                // create a copy of the date that increases every 3 shifts
                $date = $currentDate->copy()->addDays($shiftCounter / count($shiftTypes));

                // increment the shift counter
                $shiftCounter++;

                // create a new shift with the current nurse chunk and counter
                return new Shift([
                    'date' => $date,
                    'type' => $shiftTypes[($shiftCounter - 1) % count($shiftTypes)],
                    'nurses' => $nurseChunk,
                ]);
            })
            ->slice(0, $requiredShifts);
    }
}
