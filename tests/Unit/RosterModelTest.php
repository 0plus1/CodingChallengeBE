<?php

namespace Tests\Unit;

use App\Models\Nurse;
use App\Models\Shift;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class RosterModelTest extends TestCase
{
    public function test_nurse_supports_model_attribute_access(): void
    {
        $nurse = new Nurse(['name' => 'Iskra']);

        $this->assertSame('Iskra', $nurse->getAttribute('name'));
        $this->assertNull($nurse->getAttribute('missing'));
        $this->assertSame(['name' => 'Iskra'], $nurse->toArray());
        $this->assertSame($nurse, $nurse->setAttribute('name', 'Tipene'));
        $this->assertSame('Tipene', $nurse->name);
    }

    public function test_shift_supports_model_attribute_access(): void
    {
        $date = Carbon::parse('2026-03-01');
        $shift = new Shift(['date' => $date, 'type' => Shift::SHIFT_TYPE_MORNING]);

        $this->assertSame($date, $shift->getAttribute('date'));
        $this->assertSame(['date' => $date, 'type' => Shift::SHIFT_TYPE_MORNING], $shift->toArray());
        $this->assertSame($shift, $shift->setAttribute('type', Shift::SHIFT_TYPE_EVENING));
        $this->assertSame(Shift::SHIFT_TYPE_EVENING, $shift['type']);
    }
}
