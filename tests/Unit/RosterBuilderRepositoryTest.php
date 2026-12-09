<?php

namespace Tests\Unit;

use App\Exceptions\InvalidNurseFile;
use App\Models\Nurse;
use App\Repositories\RosterBuilderRepository;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\UnableToReadFile;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RosterBuilderRepositoryTest extends TestCase
{
    public function test_load_nurses_from_file()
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

    public function test_build_roster()
    {
        $this->markTestIncomplete('Implement the roster builder as part of the challenge.');
    }

    #[DataProvider('invalidNurseFiles')]
    public function test_rejects_invalid_nurse_file_contents(string $contents, string $message): void
    {
        Storage::fake('local')->put('nurses.json', $contents);

        $this->expectException(InvalidNurseFile::class);
        $this->expectExceptionMessage($message);

        RosterBuilderRepository::loadNursesFromFile('nurses.json');
    }

    public static function invalidNurseFiles(): array
    {
        return [
            'malformed JSON' => ['["Iskra",', 'contains invalid JSON'],
            'JSON null' => ['null', 'must contain a JSON array'],
            'scalar' => ['"Iskra"', 'must contain a JSON array'],
            'object with numeric keys' => ['{"0":"Iskra"}', 'must contain a JSON array'],
            'nested array' => ['["Iskra", ["Tipene"]]', 'position 2'],
            'null name' => ['["Iskra", null]', 'position 2'],
            'numeric name' => ['["Iskra", 42]', 'position 2'],
            'blank name' => ['["Iskra", " "]', 'position 2'],
            'Unicode whitespace' => ['["Iskra", "\u00a0"]', 'position 2'],
        ];
    }

    public function test_reports_an_unreadable_file_when_storage_returns_null(): void
    {
        Storage::shouldReceive('fileExists')->with('nurses.json')->once()->andReturnTrue();
        Storage::shouldReceive('get')->with('nurses.json')->once()->andReturnNull();

        $this->expectException(InvalidNurseFile::class);
        $this->expectExceptionMessage('Could not read file nurses.json.');

        RosterBuilderRepository::loadNursesFromFile('nurses.json');
    }

    public function test_reports_an_unreadable_file_when_storage_throws(): void
    {
        Storage::shouldReceive('fileExists')->with('nurses.json')->once()->andReturnTrue();
        Storage::shouldReceive('get')->with('nurses.json')->once()
            ->andThrow(UnableToReadFile::fromLocation('nurses.json'));

        $this->expectException(InvalidNurseFile::class);
        $this->expectExceptionMessage('Could not read file nurses.json.');

        RosterBuilderRepository::loadNursesFromFile('nurses.json');
    }
}
