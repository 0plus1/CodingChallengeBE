<?php
namespace Tests\Unit;

use App\Enums\ShiftTypeEnum;
use App\Models\Nurse;
use App\Models\Shift;
use App\Repositories\RosterFormatterRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Tests\TestCase;

class RosterFormatterRepositoryTest extends TestCase
{
    protected $rosterFormatter;

    protected function setUp(): void
    {
        parent::setUp();
        $this->rosterFormatter = new RosterFormatterRepository();
    }

    public function testFormatRoster()
    {
        // Arrange
        $shift = new Shift([
            'date' => Carbon::parse('2022-01-01'),
            'type' => ShiftTypeEnum::Morning->value,
        ]);

        $shift->nurses = collect([
            1 => new Nurse([
                'shift_id' => '1',
                'nurse_id' => '1',
                'name'     => 'Iskra'
            ]),
            2 => new Nurse([
                'shift_id' => '1',
                'nurse_id' => '2',
                'name'     => 'Andronicus'
            ])
        ]);

        $roster = new Collection([$shift]);

        // Act
        $result = $this->rosterFormatter->formatRoster($roster);

        // Assert
        $this->assertCount(1, $result);
        $this->assertEquals('2022-01-01 | morning | Iskra, Andronicus', $result->first());
    }
}
