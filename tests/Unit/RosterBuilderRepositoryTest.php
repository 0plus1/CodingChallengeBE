<?php
namespace Tests\Unit;

use App\Enums\ShiftTypeEnum;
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
        //$this->assertDatabaseCount('nurses', 4); --> To check whether it is matching to database count
        $this->assertEquals('Iskra', Nurse::first()->name);
    }

    public function testLoadNursesFromFileNotExists() {
        // Arrange
        $filename = 'test.json';

        // Exception
        $this->expectException(RosterBuilderRepositoryException::class);
        $this->expectExceptionMessage("File {$filename} does not exist");    
        
        // Act
        RosterBuilderRepository::loadNursesFromFile($filename);
    }

    public function testBuildRoster()
    {
        // Arrange
        Storage::fake('local');
        $filename = 'test.json';

        // Nurses
        $nurses = ['Iskra', 'Andronicus', 'Tipene', 'Jaroslav', 'Jaroslav', 
                   'Onfroi', 'Mari', 'Tipporah', 'Aurica', 'Yu-Mi',
                   'Maja', 'Suzette', 'Ziyaeddin', 'Hoggraer', 'Angharad'
                ];

        Storage::put($filename, json_encode($nurses));

        //Load the nurses from file
        $nurses    = RosterBuilderRepository::loadNursesFromFile($filename);

        //Start and End date
        $startDate = Carbon::parse('2022-01-01');
        $endDate   = Carbon::parse('2022-01-01');

        // Act
        $result = RosterBuilderRepository::buildRoster($startDate, $endDate);

        // Assert
        $this->assertCount(3, $result);
        $this->assertInstanceOf(Shift::class, $result->first());
        $this->assertCount(5, $result->first()->nurses);
        $this->assertEquals(ShiftTypeEnum::Morning, $result->first()->type);
        $this->assertEquals($endDate, $result->last()->date);       
    }
}
