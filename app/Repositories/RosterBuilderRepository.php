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

    public static function buildRoster(Collection $nurses, Carbon $startDate, Carbon $endDate): Collection
    {
        $roster = new Collection();
        $currentDate = $startDate->copy();
        
        while ($currentDate<=$endDate) {

            // randomly pick 5 nurses for morning shift
            $morningShiftNurses = $nurses->unique()->random(5);
            // avoid fetching the morning shift nurses in evening shift
            $eveningShiftNurses = $nurses->diff($morningShiftNurses)->unique()->random(5);
            // avoid fetching the morning and evening shift nurses in night shift
            $nightShiftNurses = $nurses->diff($morningShiftNurses)->diff($eveningShiftNurses)->unique()->random(5);

            $morningShift = new Shift([
                'date' => Carbon::parse($currentDate),
                'type' => 'morning',
                'nurses' => $morningShiftNurses,
            ]);

            $eveningShift = new Shift([
                'date' => Carbon::parse($currentDate),
                'type' => 'evening',
                'nurses' => $eveningShiftNurses,
            ]);

            $nightShift = new Shift([
                'date' => Carbon::parse($currentDate),
                'type' => 'night',
                'nurses' => $nightShiftNurses,
            ]);

            $roster->push($morningShift, $eveningShift, $nightShift);
            $currentDate->addDay();
        }
        // print_r($roster);
        // exit;
        return $roster;
    }
}