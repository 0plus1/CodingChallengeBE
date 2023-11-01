<?php

namespace App\Repositories;

use App\Interfaces\RosterBuilderInterface;
use App\Models\Nurse;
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

    public static function buildRoster(Collection $nurses, Carbon $startDate, Carbon $endDate): Collection
    {
        $roster = new Collection();
    
        // Loop through each day from start to end date
        for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
            
            // Initialize shifts for the day
            $dayShifts = [
                'morning' => [],
                'evening' => [],
                'night' => []
            ];
    
            // Shuffle nurses for random assignment
            $shuffledNurses = $nurses->shuffle();
    
            // Iterator for nurse assignment
            $nurseIterator = 0;
    
            // Assign nurses to shifts
            foreach ($dayShifts as $shift => &$nurseList) {
                for ($i = 0; $i < 5; $i++) {
                    $nurseList[] = $shuffledNurses[$nurseIterator]->name;
                    $nurseIterator++;
                }
            }
    
            // Add the shifts to the roster for the day
            $roster->push([
                'date' => $date->toDateString(),
                'shifts' => $dayShifts
            ]);
        }
    
        return $roster;
    }
    
}