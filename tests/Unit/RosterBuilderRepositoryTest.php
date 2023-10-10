<?php
namespace Tests\Unit;

use App\Enums\ShiftTypeEnum;
use App\Models\Nurse;
use App\Models\Shift;
use App\Repositories\RosterBuilderRepository;
use App\Repositories\Exceptions\RosterBuilderRepositoryException;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RosterBuilderRepositoryTest extends TestCase
{
    /**
     *
     * @var RosterBuilderRepository $rosterBuilder
     */
    protected $rosterBuilder;

    /**
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->rosterBuilder = new RosterBuilderRepository();
    }

    public function testLoadNursesFromFile()
    {
        // Arrange
        Storage::fake('local');
        $filename = 'test.json';
        $nurses = ['Iskra', 'Andronicus', 'Tipene', 'Jaroslav'];
        Storage::put($filename, json_encode($nurses));

        // Act
        RosterBuilderRepository::loadNursesFromFile($filename);

        // Assert
        //$this->assertDatabaseCount('nurses', 4); // To check whether it is matching to database count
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
        //Start and End date
        $startDate = Carbon::parse('2022-01-01');
        $endDate   = Carbon::parse('2022-01-31');

        // Act
        $result = $this->rosterBuilder->buildRoster($startDate, $endDate);

        // Assert
        $this->assertCount(93, $result);
        $this->assertInstanceOf(Shift::class, $result->first());
        $this->assertEquals(ShiftTypeEnum::Morning, $result->first()->type);
        $this->assertEquals($endDate, $result->last()->date);       
    }
}
