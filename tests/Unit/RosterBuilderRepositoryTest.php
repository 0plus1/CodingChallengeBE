<?php
namespace Tests\Unit;

use App\Models\Nurse;
use App\Models\Shift;
use App\Repositories\RosterBuilderRepository;
use Carbon\Carbon;
use Exception;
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

    /**
     * Test function returns list of shifts
     *
     * @return void
     * @throws Exception when file doesn't exist
     */
    public function testBuildRoster(): void
    {
        // Arrange
        $nurses = RosterBuilderRepository::loadNursesFromFile('sample_data/nurses.json');
        $startDate = Carbon::parse('2022-01-01');
        $endDate = Carbon::parse('2022-01-31');

        // Act
        $result = RosterBuilderRepository::buildRoster($nurses, $startDate, $endDate);

        // Assert
        $this->assertCount(93, $result);

        // check that there are 5 nurses for each shift
        foreach ($result as $shift) {
            $nursesInShift = $shift['nurses'];
            $this->assertCount(5, $nursesInShift);
        }

        // check that nurses are not expected to work more than one shift per day
        $shifts = $result->chunk(3);
        foreach ($shifts as $shift) {
            $duplicates = $shift->pluck('nurses')->flatten()->duplicates();
            $this->assertEmpty($duplicates->toArray());
        }
    }
}
