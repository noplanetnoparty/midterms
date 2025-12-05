<?php

namespace App\Console\Commands;

use App\Services\FecDataImporter;
use Illuminate\Console\Command;

class SyncFecCandidates extends Command
{
    protected $signature = 'fec:sync {--cycle= : Election cycle year (e.g., 2024, 2026)}';

    protected $description = 'Sync candidates from FEC bulk data';

    public function handle(FecDataImporter $importer)
    {
        $cycle = $this->option('cycle');

        if ($cycle) {
            $this->info("Syncing FEC candidates for {$cycle} cycle...");
        } else {
            $this->info('Syncing FEC candidates for current cycle...');
        }

        try {
            $stats = $importer->importCandidates($cycle ? (int) $cycle : null);

            $this->table(
                ['Metric', 'Count'],
                [
                    ['Files Downloaded', $stats['downloaded']],
                    ['Rows Processed', $stats['processed']],
                    ['Candidates Created', $stats['created']],
                    ['Candidates Updated', $stats['updated']],
                    ['Errors', $stats['errors']],
                ]
            );

            $this->info('FEC candidate sync completed successfully!');

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Failed to sync FEC candidates: {$e->getMessage()}");
            return Command::FAILURE;
        }
    }
}
