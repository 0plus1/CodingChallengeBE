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
        $filename = 'nurses.json';  
        $nurses = RosterBuilderRepository::loadNursesFromFile($filename);
        $startDate = Carbon::parse('2022-01-01');
        $endDate = Carbon::parse('2022-01-02');  // Just testing for 2 days for simplicity
    
        // Act
        $result = RosterBuilderRepository::buildRoster($nurses, $startDate, $endDate);
    
        // Assert
        $this->assertCount(2, $result);  // Should have 2 days of rosters
    
        // Check the first day
        $firstDay = $result->first();
        $this->assertEquals('2022-01-01', $firstDay['date']);
        $this->assertCount(5, $firstDay['shifts']['morning']);
        $this->assertCount(5, $firstDay['shifts']['evening']);
        $this->assertCount(5, $firstDay['shifts']['night']);
    }
    
    
}
