<?php
namespace Tests\Unit;

use App\Models\Nurse;
use App\Models\Shift;
use App\Repositories\RosterBuilderRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Repositories\Exceptions\RosterBuilderRepositoryException;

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
        $result = RosterBuilderRepository::loadNursesFromFile($filename);

        // Assert
        $this->assertCount(4, $result);
        $this->assertInstanceOf(Nurse::class, $result->first());
        $this->assertEquals('Iskra', $result->first()->name);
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
        $endDate   = Carbon::parse('2022-01-31');

        // Act
        $result = $this->rosterBuilder->buildRoster($nurses, $startDate, $endDate);

        // Assert
        $this->assertCount(93, $result);
        $this->assertInstanceOf(Shift::class, $result->first());
        $this->assertCount(5, $result->first()->nurses);
        $this->assertEquals('morning', $result->first()->type);
        $this->assertEquals($endDate, $result->last()->date);       
    }

    public function testBuildRosterNursesNotFound() {
        // Arrange
        Storage::fake('local');
        $filename = 'test.json';

        // Nurses
        $nurses = collect();

        Storage::put($filename, json_encode($nurses));

        //Load the nurses from file
        $nurses    = RosterBuilderRepository::loadNursesFromFile($filename);

        //Start and End date
        $startDate = Carbon::parse('2023-10-01');
        $endDate   = Carbon::parse('2023-10-10');        

        // Assert
        $this->expectException(RosterBuilderRepositoryException::class);
        $this->expectExceptionMessage("No Nurse Information found.");    
        
        // Act
        $this->rosterBuilder->buildRoster($nurses, $startDate, $endDate); 
    }
}
