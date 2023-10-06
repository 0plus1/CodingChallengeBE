<?php

namespace App\Repositories;

use App\Enums\ShiftTypeEnum;
use App\Interfaces\RosterBuilderInterface;
use App\Models\Nurse;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use App\Models\Shift;
use App\Repositories\Exceptions\RosterBuilderRepositoryException;


class RosterBuilderRepository implements RosterBuilderInterface
{
    /**
     * Load Nurses from the file
     *
     * @param string $filename
     * @return Collection
     */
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
     * Building Roster for Nurses based on start date and end date
     *
     * @param Collection $nurses
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return Collection
     */
    public function buildRoster(Collection $nurses, Carbon $startDate, Carbon $endDate): Collection
    {
        // Check whether the nurses exists
        if ($nurses->count() == 0) {
            throw new RosterBuilderRepositoryException("No Nurse Information found.");
        }

        // Result collection instantiation
        $result = new Collection();
        
        // Loop through the start and end date and get random nurses for each shift without repeating on the same day
        while ($startDate <= $endDate) {
            $morningNurses = $this->createShift($nurses->random(5), $startDate, ShiftTypeEnum::Morning);
            $eveningNurses = $this->createShift($nurses->diff($morningNurses)->random(5), $startDate, ShiftTypeEnum::Evening);
            $nightNurses   = $this->createShift($nurses->diff($eveningNurses)->diff($morningNurses)->random(5), $startDate, ShiftTypeEnum::Night);   
            
            // Pushing shifts to collections
            $result->push($morningNurses, $eveningNurses, $nightNurses);

            // Add a day to the start date to loop through until the end date
            $startDate->addDay();         
        }

        // returns the collection with all shifts between start and end dates
        return $result;
    }

    /**
     * Create Shift for Nurses
     *
     * @param Collection $nurses
     * @param Carbon $startDate
     * @param ShiftTypeEnum $type
     * @return Shift
     */
    private function createShift(Collection $nurses, Carbon $startDate, ShiftTypeEnum $type): Shift
    {
        // Shift model instantiation
        $shift = new Shift();

        // Fill values and return the shift model
        return $shift->fill([
            'date'   => Carbon::parse($startDate),
            'type'   => $type->value,
            'nurses' => $nurses
        ]);
    }
}