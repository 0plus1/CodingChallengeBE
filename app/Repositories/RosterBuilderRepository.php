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

    /**
     * Generate roster based on the given nurses and timeframe
     *
     * @param Collection $nurses
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return Collection
     */
    public static function buildRoster(Collection $nurses, Carbon $startDate, Carbon $endDate): Collection
    {
        $shiftTypes = [Shift::SHIFT_TYPE_MORNING, Shift::SHIFT_TYPE_EVENING, Shift::SHIFT_TYPE_NIGHT];

        $shifts = collect();
        $toBeRosteredNurses = $nurses;

        for($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            foreach($shiftTypes as $shiftType) {
                // fetch nurses who are available on that day when $toBeRosteredNurses has less than the 5 nurses
                if (count($toBeRosteredNurses) < 5) {
                    $availableNurses = $nurses->reject(function ($nurse) use ($date, $shiftType, $shifts) {
                        return $shifts->contains(function ($shift) use ($nurse, $date, $shiftType) {
                            return $shift['date']->isSameDay($date) &&
                                in_array($nurse['name'], $shift['nurses']->pluck('name')->toArray());
                        });
                    });
                    $toBeRosteredNurses = $toBeRosteredNurses->merge($availableNurses)->unique('name');
                }

                // fetch 5 random nurses
                $rosteredNurses = $toBeRosteredNurses->random(5);

                // remove the 5 rostered nurses from the available pool
                $toBeRosteredNurses = $toBeRosteredNurses->diff($rosteredNurses);

                $shifts->push(new Shift([
                    'date' => $date->copy(),
                    'type' => $shiftType,
                    'nurses' => $rosteredNurses
                ]));
            }
        }

        return $shifts;
    }
}
