<?php

namespace Tests\Unit;

use App\Models\Nurse;
use App\Models\Shift;
use App\Repositories\Exceptions\RosterBuilderRepositoryException;
use App\Repositories\RosterBuilderRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RosterBuilderRepositoryTest extends TestCase
{
    public function testLoadNursesFromFile()
    {
        // Arrange
        Storage::fake('local');
        $filename = 'test.json';
        $nurses = ['Iskra', 'Andronicus', 'Tipene', 'Jaroslav'];
        Storage::put($filename, json_encode($nurses));

        // Act
        $result = RosterBuilderRepository::loadNursesFromFile($filename);

        // Assert
        $this->assertCount(4, $result);
        $this->assertInstanceOf(Nurse::class, $result->first());
        $this->assertEquals('Iskra', $result->first()->name);
    }

    public function testLoadNursesFromFileFileDoesNotExist()
    {
        // Arrange
        $filename = 'nonexistent.json';

        // Assert
        $this->expectException(RosterBuilderRepositoryException::class);
        $this->expectExceptionMessage("File {$filename} does not exist");

        // Act
        RosterBuilderRepository::loadNursesFromFile($filename);
    }

    public function testLoadNursesFromFileWhenFileIsEmpty()
    {
        // Arrange
        Storage::fake('local');
        $filename = 'empty.json';
        Storage::put($filename, '');

        // Assert
        $this->expectException(RosterBuilderRepositoryException::class);
        $this->expectExceptionMessage(RosterBuilderRepository::class." > The file {$filename} is empty");

        // Act
        RosterBuilderRepository::loadNursesFromFile($filename);
    }

    public function testLoadNursesFromFileWhenFileIsNotValidJSON()
    {
        // Arrange
        Storage::fake('local');
        $filename = 'invalid.json';
        Storage::put($filename, 'not-json');

        // Assert
        $this->expectException(RosterBuilderRepositoryException::class);
        $this->expectExceptionMessage(RosterBuilderRepository::class." > The file {$filename} is not a valid JSON file");

        // Act
        RosterBuilderRepository::loadNursesFromFile($filename);
    }


    public function testBuildRoster()
    {
        // Arrange
        $nurses = collect([
            'Alice', 'Bob', 'Charlie', 'David', 'Eve', 'Frank', 'Grace', 'Hannah', 'Isaac', 'Jack', 'Kylie', 'Liam',
            'Megan', 'Nate', 'Olivia'
        ])
            ->map(fn($name) => new Nurse(['name' => $name]));
        $startDate = Carbon::parse('2023-10-01');
        $endDate = Carbon::parse('2023-10-03');

        // Act
        $roster = RosterBuilderRepository::buildRoster($nurses, $startDate, $endDate);

        // Assert
        $this->assertCount(9, $roster);

        foreach ($roster as $shift) {
            $this->assertCount(5, $shift->nurses);
        }

        // Ensure no nurse works more than once a day
        $allNurseNames = $roster->flatMap(fn($shift) => $shift->nurses->pluck('name'))->unique();
        $this->assertCount(15, $allNurseNames);
    }

    public function testNurseRotation()
    {
        // Arrange
        $nurses = collect(['Alice', 'Bob', 'Charlie', 'David', 'Eve', 'Frank', 'Grace', 'Hannah', 'Isaac', 'Jack'])
            ->map(fn($name) => new Nurse(['name' => $name]));

        $startDate = Carbon::parse('2023-10-01');
        $endDate = Carbon::parse('2023-10-02');

        // Act
        $roster = RosterBuilderRepository::buildRoster($nurses, $startDate, $endDate);

        // Assert
        // Get nurses for first day
        $firstDayNurses = $roster->slice(0, 3)->flatMap(fn($shift) => $shift->nurses->pluck('name'));

        // Get nurses for second day
        $secondDayNurses = $roster->slice(3, 3)->flatMap(fn($shift) => $shift->nurses->pluck('name'));

        // Ensure there's some rotation
        $this->assertNotEquals($firstDayNurses->sort()->values(), $secondDayNurses->sort()->values());
    }
}
