<?php

namespace App\Repositories;

use App\Interfaces\RosterBuilderInterface;
use App\Models\Nurse;
use App\Models\Shift;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class RosterBuilderRepository implements RosterBuilderInterface
{
    public static function loadNursesFromFile(string $filename): Collection
    {
        // Check if file exists
        if (!Storage::exists($filename)) {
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

    public static function buildRoster(Collection $nurses, Carbon $startDate, Carbon $endDate): Collection {
        // Add a seed for reproducibility
        srand(12345);

        // How many days
        $daysOfDifference = $endDate->diffInDays($startDate);

        // Prep the collection to return
        $allShifts = new Collection();

        // This is a helper
        $sTypes = [Shift::SHIFT_TYPE_MORNING,Shift::SHIFT_TYPE_EVENING, Shift::SHIFT_TYPE_NIGHT];

        // For each day (inclusive?)
        for ($x = 0; $x <= $daysOfDifference; $x++) {
            // Get 15 random people without repeats
            /*
             * It satisfies both points (5 people per shift) and single shift per day
             * BUT there is a problem:
             * 1) Some people can work multiple consecutive days
             * 2) While others may never work.
             * This doesn't seem a problem out right because the guidelines say nothing about it.
             */
            $fullDayNurses = $nurses->random(15);

            // Go through the three types
            foreach($sTypes as $st) {
                // Create a shift
                $newMorning = new Shift([
                    'date' => $startDate->addDay($x),
                    'type' => $st, // Our temp array helps here
                    'nurses' => $fullDayNurses->splice(0,5)]);

                // Add the items to the collection
                $allShifts->add($newMorning);
            }
        }

        // Return the list created
        return $allShifts;
    }
}
