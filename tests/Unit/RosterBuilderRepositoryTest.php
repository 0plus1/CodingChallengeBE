<?php
namespace Tests\Unit;

use App\Models\Nurse;
use App\Models\Shift;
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

    public function testBuildRoster()
    {
        // Arrange
        $nurses = collect([
            'Nurse 1',
            'Nurse 2',
            'Nurse 3',
            'Nurse 4',
            'Nurse 5',
            'Nurse 6',
            'Nurse 7',
            'Nurse 8',
            'Nurse 9',
            'Nurse 10',
            'Nurse 11',
            'Nurse 12',
            'Nurse 13',
            'Nurse 14',
            'Nurse 15',
            'Nurse 16',
            'Nurse 17',
            'Nurse 18',
            'Nurse 19',
            'Nurse 20',
        ]);
        $startDate = Carbon::parse('2022-01-01');
        $endDate = Carbon::parse('2022-01-31');

        // Act
        $result = RosterBuilderRepository::buildRoster($nurses, $startDate, $endDate);
        
        // Assert
        $this->assertCount(93, $result); // 3 shifts per day for 31 days
        $this->assertEquals($startDate->toDateString(), $result->first()->date->toDateString());
        $this->assertEquals($endDate->toDateString(), $result->last()->date->toDateString());

        $this->assertCount(5, $result->first()->nurses); // only 5 nurses should be returned 
        $this->assertCount(5, $result->last()->nurses); // only 5 nurses should be returned 

        $this->assertEquals('morning', $result->first()->type); // first shift type should be morning
        $this->assertEquals('night', $result->last()->type); // last shift type should be night

    }
}
