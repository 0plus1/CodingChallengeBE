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
        $nurses = collect();
        $startDate = Carbon::parse('2022-01-01');
        $endDate = Carbon::parse('2022-01-31');

        // Act
        $result = RosterBuilderRepository::buildRoster($nurses, $startDate, $endDate);
    }
}
