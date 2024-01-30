<?php

namespace Tests\Unit;

use App\Exceptions\NotEnoughNursesException;
use App\Models\Nurse;
use App\Models\Shift;
use App\Repositories\RosterBuilderRepository;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RosterBuilderRepositoryTest extends TestCase
{
    use WithFaker;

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
        $faker = $this->faker;
        $nurses = collect(range(1, 20), function () use ($faker) {
            return new Nurse(['name' => $faker->firstName()]);
        });

        $startDate = Carbon::parse('2022-01-01');
        $endDate = Carbon::parse('2022-01-31');

        // Act
        $result = RosterBuilderRepository::buildRoster($nurses, $startDate, $endDate);

        // Assert
        $this->assertInstanceOf(Shift::class, $result->first(), 'a roster should contain a collection of shifts');
        $this->assertCount(RosterBuilderRepository::NURSES_PER_SHIFT, $result->first()->nurses, 'there should be 5 nurses per shift');
        $this->assertEquals(Shift::SHIFT_TYPE_MORNING, $result[0]->type, 'the first shift is the morning shift');
        $this->assertEquals(Shift::SHIFT_TYPE_EVENING, $result[1]->type, 'the second shift is the evening shift');
        $this->assertEquals(Shift::SHIFT_TYPE_NIGHT, $result[2]->type, 'the third shift is the night shift');
        $this->assertEquals(Shift::SHIFT_TYPE_MORNING, $result[3]->type, 'the fourth shift should be the morning shift again');

        $this->assertEquals('2022-01-01', $result[0]->date->format('Y-m-d'), 'the first shift is the first date');
        $this->assertEquals('2022-01-01', $result[1]->date->format('Y-m-d'), 'the second shift is the first date');
        $this->assertEquals('2022-01-01', $result[2]->date->format('Y-m-d'), 'the third shift is the first date');
        $this->assertEquals('2022-01-02', $result[3]->date->format('Y-m-d'), 'the fourth shift is the next date');
    }

    public function testBuildRosterNotEnoughNursesException()
    {
        // Arrange
        $faker = $this->faker;
        $nurses = collect(range(1, 5), function () use ($faker) {
            return new Nurse(['name' => $faker->firstName()]);
        });

        $startDate = Carbon::parse('2022-01-01');
        $endDate = Carbon::parse('2022-01-31');

        // Expect
        $this->expectException(NotEnoughNursesException::class);

        // Act
        $result = RosterBuilderRepository::buildRoster($nurses, $startDate, $endDate);
    }
}
