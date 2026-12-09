<?php

namespace Tests\Feature;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class GenerateRosterTest extends TestCase
{
    #[DataProvider('invalidDates')]
    public function test_rejects_invalid_dates(string $start, string $end, string $message): void
    {
        $this->artisan('app:generate-roster', [
            'filename' => 'nurses.json',
            'start-date' => $start,
            'end-date' => $end,
        ])->expectsOutputToContain($message)->assertExitCode(Command::INVALID);
    }

    public static function invalidDates(): array
    {
        return [
            'invalid date' => ['2026-02-29', '2026-03-01', 'must match the format Y-m-d'],
            'reversed range' => ['2026-03-02', '2026-03-01', 'must be a date after or equal'],
        ];
    }

    #[DataProvider('invalidFiles')]
    public function test_reports_file_errors(string $filename, string $message): void
    {
        $disk = Storage::fake('local');
        $disk->makeDirectory('sample_data');
        $disk->put('malformed.json', '["Iskra",');

        $this->artisan('app:generate-roster', [
            'filename' => $filename,
            'start-date' => '2026-03-01',
            'end-date' => '2026-03-01',
        ])->expectsOutputToContain($message)->assertExitCode(Command::FAILURE);
    }

    public static function invalidFiles(): array
    {
        return [
            'missing file' => ['missing.json', 'does not exist'],
            'directory' => ['sample_data', 'is not a file'],
            'malformed JSON' => ['malformed.json', 'contains invalid JSON'],
        ];
    }
}
