<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GenerateRosterTest extends TestCase
{
    public function testCommandWithInvalidArguments()
    {
        // Arrange
        Storage::fake('local');

        // Act & Assert
        $this->artisan('app:generate-roster', [
            'filename' => '',
            'start-date' => 'invalid date',
            'end-date' => 'invalid date'
        ])->expectsOutput('The filename field is required.')
            ->expectsOutput('The start-date field must match the format Y-m-d.')
            ->expectsOutput('The end-date field must match the format Y-m-d.')
            ->expectsOutput('The end-date field must be a date after or equal to start-date.')
            ->assertFailed();
    }

    public function testCommandStartDateInThePast()
    {
        // Arrange
        Storage::fake('local');
        Storage::put('test.json', '{}');

        // Act & Assert
        $this->artisan('app:generate-roster', [
            'filename' => 'test.json',
            'start-date' => '2022-01-01',
            'end-date' => '2023-10-11'
        ])->expectsOutput('The start-date field must be a date after today.')
            ->assertFailed();
    }

    public function testCommandEndDateBeforeStartDate()
    {
        // Arrange
        Storage::fake('local');
        Storage::put('test.json', 'content');

        // Act & Assert
        $this->artisan('app:generate-roster', [
            'filename' => 'test.json',
            'start-date' => '2023-10-11',
            'end-date' => '2023-10-10'
        ])->expectsOutput('The end-date field must be a date after or equal to start-date.')
            ->assertFailed();
    }

    public function testCommandFileDoesNotExist()
    {
        // Arrange
        Storage::fake('local');

        // Act & Assert
        $this->artisan('app:generate-roster', [
            'filename' => 'nonexistent.json',
            'start-date' => '2023-10-10',
            'end-date' => '2023-10-11'
        ])->expectsOutput('File nonexistent.json does not exist')->assertFailed();
    }
}
