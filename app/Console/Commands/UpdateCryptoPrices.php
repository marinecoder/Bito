<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\CoinGeckoService;
use Illuminate\Support\Facades\Cache;

class UpdateCryptoPrices extends Command
{
    protected $signature = 'prices:crypto';
    protected $description = 'Fetch and update crypto asset prices from CoinGecko';

    public function handle()
    {
        $this->info('Fetching crypto prices from CoinGecko...');

        $service = new CoinGeckoService();
        $count = $service->updatePrices();

        $this->info("Updated {$count} crypto assets.");

        // Bust homepage cache so next visit picks up fresh prices
        Cache::forget('homepage.trading_assets');

        return 0;
    }
}
