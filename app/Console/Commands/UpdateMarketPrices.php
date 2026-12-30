<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TwelveDataService;

class UpdateMarketPrices extends Command
{
    protected $signature = 'prices:market';
    protected $description = 'Fetch and update forex, stock, ETF, and index prices';

    public function handle()
    {
        $this->info('Fetching market prices...');

        $service = new TwelveDataService();

        if (!$service->hasApiKey()) {
            $this->warn('⚠ TwelveData API key is not configured. Running fallback for Forex assets.');
        }

        $counts = $service->updatePrices();

        foreach ($counts as $class => $count) {
            $this->info("Updated {$count} {$class} assets.");
        }

        $total = array_sum($counts);
        $this->info("Total: {$total} market assets updated.");

        return 0;
    }
}
