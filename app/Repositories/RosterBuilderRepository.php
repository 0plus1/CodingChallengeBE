<?php

namespace App\Repositories;

use App\Interfaces\RosterBuilderInterface;
use App\Models\Nurse;
use App\Repositories\Exceptions\RosterBuilderRepositoryException;
use Carbon\Carbon;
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
        throw new Exception('Not implemented');
    }
}
