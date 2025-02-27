<?php

namespace App\Console\Commands;

use App\Models\ConsolidateGeneration;
use App\Models\ConsolidateMapping;
use App\Models\TeacherStudent;
use Illuminate\Console\Command;

class GenerateConsolidated extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate_consolidate:process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        ConsolidateGeneration::markGenerationAsInProcess(3);
        ConsolidateMapping::buildConsolidated();
        ConsolidateMapping::updateColumnA();
        TeacherStudent::reassignTeacherIds();
        ConsolidateGeneration::markGenerationAsInProcess(1);
    }
}
