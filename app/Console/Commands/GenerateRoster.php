<?php

namespace App\Console\Commands;

use App\Exceptions\InvalidNurseFile;
use App\Interfaces\RosterBuilderInterface;
use App\Interfaces\RosterFormatterInterface;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class GenerateRoster extends Command
{
    public function __construct(
        private RosterBuilderInterface $rosterBuilder,
        private RosterFormatterInterface $rosterFormatter
    ) {
        parent::__construct();
    }

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-roster
                            {filename : filename of the nurses file to import, in JSON format}
                            {start-date : the first date of the period to roster, in YYYY-MM-DD format}
                            {end-date : the last date of the period to roster, in YYYY-MM-DD format}
    ';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Build a nurses roster';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $filename = $this->argument('filename');
        $startDate = $this->argument('start-date');
        $endDate = $this->argument('end-date');

        if (! $this->validateArguments($filename, $startDate, $endDate)) {
            return self::INVALID;
        }

        try {
            $nurses = $this->rosterBuilder->loadNursesFromFile($filename);
        } catch (InvalidNurseFile $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Generating roster for {$filename} from {$startDate} to {$endDate}");

        $rosters = $this->rosterBuilder->buildRoster($nurses, Carbon::parse($startDate), Carbon::parse($endDate));

        $this->info(
            $this->rosterFormatter->formatRoster(
                $rosters
            )->join("\n")
        );

        return self::SUCCESS;
    }

    public function validateArguments(string $filename, string $startDate, string $endDate): bool
    {
        $validator = Validator::make([
            'filename' => $filename,
            'start-date' => $startDate,
            'end-date' => $endDate,
        ], [
            'filename' => 'required',
            'start-date' => 'required|date_format:Y-m-d',
            'end-date' => 'required|date_format:Y-m-d|after_or_equal:start-date',
        ]);

        if ($validator->fails()) {
            $this->info('Cannot start command, see errors below:');

            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return false;
        }

        return true;
    }
}
