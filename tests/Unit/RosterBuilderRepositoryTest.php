<?php
namespace Tests\Unit;

use App\Models\Nurse;
use App\Models\Shift;
use App\Repositories\RosterBuilderRepository;
use App\Interfaces\RosterFormatterInterface;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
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
        Storage::fake('local');
        $filename = 'nurses.json';
        $nurses = [
            "Iskra",
            "Andronicus",
            "Tipene",
            "Jaroslav",
            "Damjana",
            "Onfroi",
            "Mari",
            "Tipporah",
            "Aurica",
            "Yu-Mi",
            "Maja",
            "Suzette",
            "Ziyaeddin",
            "Hoggraer",
            "Angharad",
            "Emil",
            "Adad",
            "Dazhdbog",
            "Matheo",
            "Dorofei",
            "Daniel",
            "Dagmar",
            "Rüstəm",
            "Liam",
            "Rabea",
            "Eseoghene",
            "Yehowah",
            "Madyson",
            "Melaniya",
            "Rosine",
            "Laxmi",
            "Omobolanle",
            "Johnnie",
            "Deryck",
            "Nikodemos",
            "Lana",
            "Eusébio",
            "Martin",
            "Misha",
            "Carolien",
            "Ivane",
            "Ignas",
            "Sunčica",
            "Jon",
            "Berendina",
            "Vinicio",
            "Alli",
            "Detlev",
            "Tola",
            "Ehmed"
          ];
        Storage::put($filename, json_encode($nurses));

        $startDate = Carbon::parse('2022-01-01');
        $endDate = Carbon::parse('2022-01-31');

        $period = CarbonPeriod::create($startDate,'1 days', $endDate);

        // Act
        $nurses = RosterBuilderRepository::loadNursesFromFile($filename);

        $result = RosterBuilderRepository::buildRoster($nurses, $startDate, $endDate);

        //Should be 31 days in the period
        $this->assertCount(31, $period);

        //Should be 93 results as 31 days x 3 shifts
        $this->assertCount(93, $result);

        //Should be an instace of shift class
        $this->assertInstanceOf(Shift::class, $result->first());

        $this->assertEquals('2022-01-01', $result->first()->date->toDateString());

        $this->assertEquals('morning', $result->first()->type);

        $this->assertCount(5, $result->first()->nurses);

    }
}
