<?php

namespace App\Repositories;

use App\Exceptions\InvalidNurseFile;
use App\Interfaces\RosterBuilderInterface;
use App\Models\Nurse;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use JsonException;
use League\Flysystem\FilesystemException;

class RosterBuilderRepository implements RosterBuilderInterface
{
    public static function loadNursesFromFile(string $filename): Collection
    {
        try {
            if (! Storage::fileExists($filename)) {
                throw new InvalidNurseFile("File {$filename} does not exist or is not a file.");
            }

            $content = Storage::get($filename);
        } catch (FilesystemException $exception) {
            throw new InvalidNurseFile("Could not read file {$filename}.", previous: $exception);
        }

        if ($content === null) {
            throw new InvalidNurseFile("Could not read file {$filename}.");
        }

        try {
            $nurseNames = json_decode($content, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new InvalidNurseFile("File {$filename} contains invalid JSON.", previous: $exception);
        }

        if (! is_array($nurseNames)) {
            throw new InvalidNurseFile("File {$filename} must contain a JSON array of nurse names.");
        }

        return collect($nurseNames)->map(function ($name, int $index) use ($filename): Nurse {
            if (! is_string($name) || Str::trim($name) === '') {
                $position = $index + 1;

                throw new InvalidNurseFile("Nurse name at position {$position} in {$filename} must be a non-blank string.");
            }

            return new Nurse(['name' => $name]);
        });
    }

    public static function buildRoster(Collection $nurses, Carbon $startDate, Carbon $endDate): Collection
    {
        throw new Exception('Not implemented');
    }
}
