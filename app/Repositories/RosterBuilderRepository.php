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
        // How many days
        $daysOfDifference = $endDate->diffInDays($startDate);

        // Prep the collection to return
        $allShifts = new Collection();

        // This is a helper
        $sTypes = [Shift::SHIFT_TYPE_MORNING,Shift::SHIFT_TYPE_EVENING, Shift::SHIFT_TYPE_NIGHT];

        // For each day (inclusive?)
        for ($x = 0; $x <= $daysOfDifference; $x++) {
            // Clone the date to avoid issues
            $todayDate = clone $startDate;
            $todayDate = $todayDate->addDay($x);

            // Go through the three types
            foreach($sTypes as $st) {
                // Pop 5 people from the array
                $selectedFiveNurses = $nurses->splice(0,5);

                // Create a shift
                $newMorning = new Shift([
                    'date' => $todayDate,
                    'type' => $st, // Our temp array helps here
                    'nurses' => $selectedFiveNurses]); // Put the five nurses into the shift

                // Replenish the nurses by adding the selected five to the end
                // Otherwise, we might run out of them
                $nurses = $nurses->merge($selectedFiveNurses);

                // Add the items to the collection
                $allShifts->add($newMorning);
            }
        }

        // Return the list created
        return $allShifts;
    }


}
