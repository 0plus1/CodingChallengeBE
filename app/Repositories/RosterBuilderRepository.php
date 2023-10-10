<?php

namespace App\Repositories;

use App\Interfaces\RosterBuilderInterface;
use App\Models\Nurse;
use App\Models\Shift;
use App\Models\NurseShiftMapping;
use App\Enums\ShiftTypeEnum;
use Carbon\Carbon;
use App\Repositories\Exceptions\RosterBuilderRepositoryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class RosterBuilderRepository implements RosterBuilderInterface
{
    /**
     * Load Nurses from the file
     *
     * @param string $filename
     * @return void
     */
    public static function loadNursesFromFile(string $filename): void
    {
        // Check if file exists
        if (!Storage::exists($filename)) {
            throw new RosterBuilderRepositoryException("File {$filename} does not exist");
        }

        // Get the file content
        $content = Storage::get($filename);

        // Decode the JSON content to array
        $nursesArr = json_decode($content, true);

        // Save to Nurses table
        foreach ($nursesArr as $nurseName) {  
            $nurses = new Nurse();

            //Check the nurse already exists and then fill with save
            //TO DISCUSS - This should be based on email or mobile number
            
            $nurses->fill(['name' => $nurseName]);
            $nurses->save();
        }
    }

    /**
     * Building Roster for Nurses based on start date and end date
     *
     * @param Collection $nurses
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return Collection
     */
    public function buildRoster(Carbon $startDate, Carbon $endDate): Collection
    {
        $count = Nurse::count();

        // Check whether Nurse exists
        if ($count == 0) {
            throw new RosterBuilderRepositoryException("No Nurse Information found.");
        }

        // Result collection instantiation
        $result = new Collection();

        while ($startDate <= $endDate) {
            // Check whether the date has already existing shifts 
            // TO DISCUSS - COLLECT REQUIREMENT (To update or ignore)  

            // $isShiftExists = (bool) check based on the date in shift model ?? false;

            // Get last nurse id from mapping table
            $lastMappedNurseId = NurseShiftMapping::orderBy('id', 'DESC')->first()->nurse_id ?? 0;

            if ($lastMappedNurseId === $count) {
                $lastMappedNurseId = 0;
            }

            // Allocate shifts based on the $lastMappedNurseId
            // Get Nurses data
            $nurses = Nurse::where('id', '>', $lastMappedNurseId)
                        ->take(15) // TODO: Add 15 - number of nurses times number of shifts to config variable
                        ->get();

            for ($i = 1; $i <= count($nurses); $i++) {
                $shift = Shift::latest('id')->first() ?? null;
                if ($i > 10) {
                    $type = ShiftTypeEnum::Night;
                    if ($i === 11) {
                        $shift = $this->createShift($startDate, $type);
                        $result->push($shift);
                    }
                } else if ($i > 5) {
                    $type = ShiftTypeEnum::Evening;
                    if ($i === 6) {
                        $shift = $this->createShift($startDate, $type);
                        $result->push($shift);
                    }
                } else if ($i > 0 && $i < 6) {
                    $type = ShiftTypeEnum::Morning;
                    if ($i === 1) {
                        $shift = $this->createShift($startDate, $type);
                        $result->push($shift);
                    }
                }

                //Map shifts with nurse IDs
                $nurseShiftMapping = new NurseShiftMapping();

                //Map shifts with nurse IDs
                $nurseShiftMapping->fill([
                    'nurse_id' => $nurses[$i-1]->id,
                    'shift_id' => $shift->id,
                ])->save();  
            }

            // Add a day to the start date to loop through until the end date
            $startDate->addDay();
        }

        return $result;
    }

    /**
     * Create Shift for Nurses
     *
     * @param Carbon $startDate
     * @param ShiftTypeEnum $type
     * @return Shift
     */
    private function createShift(Carbon $startDate, ShiftTypeEnum $type): Shift
    {
        // Shift model instantiation
        $shift = new Shift();

        // Fill values and save shift
        $shift->fill([
            'date'   => Carbon::parse($startDate),
            'type'   => $type->value,
        ])->save();

        return $shift;
    }
}