<?php

namespace App\Repositories;

use App\Interfaces\RosterBuilderInterface;
use App\Models\Nurse;
use App\Models\Shift;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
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
        $period = CarbonPeriod::create($startDate,'1 days', $endDate);

        $shiftTypes = array("morning", "evening", "night");
        
        $shifts = collect();

        // Iterate over the period
        foreach ($period as $key=>$date) {
            $tempDate = $date->format('Y-m-d');
            $tempNurses = collect();
            foreach ($shiftTypes as $shiftType) {
                $shiftNurses = $nurses->random(5);
                $diff = $shiftNurses->diff($tempNurses);
                if($diff->count() != 5){
                    $newShiftNurse = collect();
                    $newShiftNurse = $newShiftNurse->merge($diff);
                    $tempNurses = $tempNurses->merge($diff);
                    $matchingNurses = $shiftNurses->diff($diff);
                    foreach ($matchingNurses as $shiftNurse) {
                        $replacedNurse = self::checkNurseInCollection($nurses,$tempNurses,$shiftNurse);
                        $newShiftNurse = $newShiftNurse->push($replacedNurse);
                        $tempNurses = $tempNurses->push($replacedNurse);
                    }
                    $shifts->push(new Shift(['date' => Carbon::parse($tempDate),'type' => $shiftType, 'nurses' => $newShiftNurse]));
                    unset($newShiftNurse);
                }
                else{
                    $tempNurses = $tempNurses->merge($shiftNurses);
                    $shifts->push(new Shift(['date' => Carbon::parse($tempDate),'type' => $shiftType, 'nurses' => $shiftNurses]));
                }
            }
            unset($tempNurses);
        }
        return $shifts;
    }

    private static function checkNurseInCollection(Collection $nurses, Collection $shiftNurses, Nurse $nurse): Nurse {
        if($shiftNurses->contains('name', $nurse->name)) {
            $tempNurse = $nurses->random();
            return self::checkNurseInCollection($nurses,$shiftNurses,$tempNurse);
        }
        return $nurse;
    }
}