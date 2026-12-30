<?php

namespace App\Services;

use App\Models\TradingAsset;
use App\Models\SettingsCont;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TwelveDataService
{
    protected $apiKey;
    protected $baseUrl = 'https://api.twelvedata.com';

    /**
     * Mapping of asset class to default symbols.
     */
    protected $assetSymbols = [
        'forex' => [
            'EUR/USD', 'GBP/USD', 'USD/JPY', 'AUD/USD', 'USD/CHF',
            'NZD/USD', 'USD/CAD', 'EUR/GBP', 'EUR/JPY', 'GBP/JPY',
            'XAU/USD', 'XAG/USD',
        ],
        'stock' => [
            'AAPL', 'MSFT', 'GOOGL', 'AMZN', 'TSLA', 'NVDA', 'META',
            'NFLX', 'AMD', 'INTC', 'PYPL', 'DIS', 'BA', 'JPM',
        ],
        'etf' => [
            'SPY', 'QQQ', 'IWM', 'VTI', 'EEM', 'GLD', 'TLT', 'XLF', 'ARKK', 'DIA',
        ],
        'index' => [
            'SPX', 'IXIC', 'DJI', 'FTSE', 'DAX', 'N225', 'HSI', 'STOXX50E',
        ],
    ];

    /**
     * Friendly display names for known symbols.
     */
    protected $symbolNames = [
        // Forex
        'EUR/USD' => 'Euro / US Dollar',
        'GBP/USD' => 'British Pound / US Dollar',
        'USD/JPY' => 'US Dollar / Japanese Yen',
        'AUD/USD' => 'Australian Dollar / US Dollar',
        'USD/CHF' => 'US Dollar / Swiss Franc',
        'NZD/USD' => 'New Zealand Dollar / US Dollar',
        'USD/CAD' => 'US Dollar / Canadian Dollar',
        'EUR/GBP' => 'Euro / British Pound',
        'EUR/JPY' => 'Euro / Japanese Yen',
        'GBP/JPY' => 'British Pound / Japanese Yen',
        'XAU/USD' => 'Gold / US Dollar',
        'XAG/USD' => 'Silver / US Dollar',
        // Stocks
        'AAPL' => 'Apple Inc.',
        'MSFT' => 'Microsoft Corporation',
        'GOOGL' => 'Alphabet Inc.',
        'AMZN' => 'Amazon.com Inc.',
        'TSLA' => 'Tesla Inc.',
        'NVDA' => 'NVIDIA Corporation',
        'META' => 'Meta Platforms Inc.',
        'NFLX' => 'Netflix Inc.',
        'AMD' => 'Advanced Micro Devices',
        'INTC' => 'Intel Corporation',
        'PYPL' => 'PayPal Holdings',
        'DIS' => 'Walt Disney Co.',
        'BA' => 'Boeing Company',
        'JPM' => 'JPMorgan Chase & Co.',
        // ETFs
        'SPY' => 'SPDR S&P 500 ETF',
        'QQQ' => 'Invesco QQQ Trust',
        'IWM' => 'iShares Russell 2000 ETF',
        'VTI' => 'Vanguard Total Stock Market ETF',
        'EEM' => 'iShares MSCI Emerging Markets ETF',
        'GLD' => 'SPDR Gold Shares',
        'TLT' => 'iShares 20+ Year Treasury Bond ETF',
        'XLF' => 'Financial Select Sector SPDR Fund',
        'ARKK' => 'ARK Innovation ETF',
        'DIA' => 'SPDR Dow Jones Industrial Average ETF',
        // Indices
        'SPX' => 'S&P 500',
        'IXIC' => 'NASDAQ Composite',
        'DJI' => 'Dow Jones Industrial Average',
        'FTSE' => 'FTSE 100',
        'DAX' => 'DAX Performance Index',
        'N225' => 'Nikkei 225',
        'HSI' => 'Hang Seng Index',
        'STOXX50E' => 'EURO STOXX 50',
    ];

    protected $creditsPerMinute = 8;

    public function __construct()
    {
        $settings = SettingsCont::find(1);
        $this->apiKey = $settings->twelvedata_api_key ?? null;
    }

    public function hasApiKey(): bool
    {
        return !empty($this->apiKey);
    }

    public function getTotalSymbolCount(): int
    {
        $count = 0;
        foreach ($this->assetSymbols as $symbols) {
            $count += count($symbols);
        }
        return $count;
    }

    public function getCreditsPerMinute(): int
    {
        return $this->creditsPerMinute;
    }

    /**
     * Fetch and update all market asset prices (forex, stock, etf, index).
     * Returns associative array of counts per asset class.
     */
    public function updatePrices(): array
    {
        $counts = ['forex' => 0, 'stock' => 0, 'etf' => 0, 'index' => 0];

        if (!$this->apiKey) {
            Log::warning('TwelveData API key not configured. Using Exchange API fallback for Forex.');
            $counts['forex'] = $this->updateForexFromExchangeApi();
            return $counts;
        }

        // Collect all symbols across all classes
        $allSymbols = [];
        foreach ($this->assetSymbols as $assetClass => $symbols) {
            foreach ($symbols as $symbol) {
                $allSymbols[] = ['symbol' => $symbol, 'asset_class' => $assetClass];
            }
        }

        $chunks = array_chunk($allSymbols, $this->creditsPerMinute);

        foreach ($chunks as $i => $chunk) {
            // Avoid heavy sleep blocking when executing inside web request context
            if ($i > 0 && app()->runningInConsole()) {
                sleep(2); // Reduced sleep to prevent long cron blockages
            }

            $symbolList = array_column($chunk, 'symbol');
            $result = $this->fetchAndUpdateBatch($symbolList, $chunk);

            if ($result['rate_limited']) {
                Log::warning('TwelveData 429 rate limit detected. Switching Forex to Exchange API fallback.');
                $forexCount = $this->updateForexFromExchangeApi();
                $counts['forex'] = max($counts['forex'], $forexCount);
                break; // Stop further TwelveData calls for this run
            }

            foreach ($result['counts'] as $assetClass => $count) {
                $counts[$assetClass] = ($counts[$assetClass] ?? 0) + $count;
            }
        }

        // If forex failed or updated 0 assets from TwelveData, fallback to free Exchange API
        if (($counts['forex'] ?? 0) === 0) {
            $counts['forex'] = $this->updateForexFromExchangeApi();
        }

        return $counts;
    }

    /**
     * Fetch quotes for a batch of symbols (max 8) and update the database.
     */
    protected function fetchAndUpdateBatch(array $symbols, array $symbolMeta): array
    {
        $counts = [];
        $rateLimited = false;

        try {
            $symbolString = implode(',', $symbols);

            $response = Http::timeout(15)->get($this->baseUrl . '/quote', [
                'symbol' => $symbolString,
                'apikey' => $this->apiKey,
            ]);

            if (!$response->successful()) {
                Log::warning("TwelveData API HTTP error: " . $response->status() . ' - ' . $response->body());
                if ($response->status() === 429) {
                    $rateLimited = true;
                }
                return ['counts' => $counts, 'rate_limited' => $rateLimited];
            }

            $data = $response->json();

            // Check for top-level rate limit or error response
            if (isset($data['code']) && in_array($data['code'], [429, 401, 403, 400])) {
                Log::warning("TwelveData API warning {$data['code']}: " . ($data['message'] ?? 'Unknown'));
                if ($data['code'] === 429) {
                    $rateLimited = true;
                }
                return ['counts' => $counts, 'rate_limited' => $rateLimited];
            }

            // Single symbol returns flat object; multiple returns keyed by symbol
            if (count($symbols) === 1) {
                $data = [$symbols[0] => $data];
            }

            foreach ($symbolMeta as $meta) {
                $symbol = $meta['symbol'];
                $assetClass = $meta['asset_class'];
                $quote = $data[$symbol] ?? null;

                if (!$quote || (isset($quote['code']) && $quote['code'] !== 200)) {
                    continue;
                }

                if (empty($quote['close']) || floatval($quote['close']) <= 0) {
                    continue;
                }

                $name = $quote['name'] ?? ($this->symbolNames[$symbol] ?? $symbol);

                TradingAsset::updateOrCreate(
                    [
                        'external_id' => $symbol,
                    ],
                    [
                        'name' => $name,
                        'symbol' => $symbol,
                        'asset_class' => $assetClass,
                        'price' => floatval($quote['close']),
                        'price_change_24h' => isset($quote['change']) ? floatval($quote['change']) : null,
                        'price_change_pct_24h' => isset($quote['percent_change']) ? floatval($quote['percent_change']) : null,
                        'high_24h' => isset($quote['high']) ? floatval($quote['high']) : null,
                        'low_24h' => isset($quote['low']) ? floatval($quote['low']) : null,
                        'volume_24h' => isset($quote['volume']) ? floatval($quote['volume']) : null,
                        'data_source' => 'twelvedata',
                    ]
                );
                $counts[$assetClass] = ($counts[$assetClass] ?? 0) + 1;
            }

            return ['counts' => $counts, 'rate_limited' => $rateLimited];
        } catch (\Exception $e) {
            Log::warning("TwelveData API exception: " . $e->getMessage());
            return ['counts' => $counts, 'rate_limited' => $rateLimited];
        }
    }

    /**
     * Fallback to free open.er-api.com for Forex pair calculations when TwelveData fails or hits 429.
     */
    public function updateForexFromExchangeApi(): int
    {
        try {
            $response = Http::timeout(10)->get('https://open.er-api.com/v6/latest/USD');

            if (!$response->successful()) {
                return 0;
            }

            $data = $response->json();
            $rates = $data['rates'] ?? [];
            if (empty($rates)) {
                return 0;
            }

            $forexPairs = [
                'EUR/USD' => isset($rates['EUR']) && $rates['EUR'] > 0 ? (1 / $rates['EUR']) : null,
                'GBP/USD' => isset($rates['GBP']) && $rates['GBP'] > 0 ? (1 / $rates['GBP']) : null,
                'USD/JPY' => $rates['JPY'] ?? null,
                'AUD/USD' => isset($rates['AUD']) && $rates['AUD'] > 0 ? (1 / $rates['AUD']) : null,
                'USD/CHF' => $rates['CHF'] ?? null,
                'NZD/USD' => isset($rates['NZD']) && $rates['NZD'] > 0 ? (1 / $rates['NZD']) : null,
                'USD/CAD' => $rates['CAD'] ?? null,
                'EUR/GBP' => (isset($rates['EUR'], $rates['GBP']) && $rates['EUR'] > 0) ? ($rates['GBP'] / $rates['EUR']) : null,
                'EUR/JPY' => (isset($rates['EUR'], $rates['JPY']) && $rates['EUR'] > 0) ? ($rates['JPY'] / $rates['EUR']) : null,
                'GBP/JPY' => (isset($rates['GBP'], $rates['JPY']) && $rates['GBP'] > 0) ? ($rates['JPY'] / $rates['GBP']) : null,
            ];

            $count = 0;
            foreach ($forexPairs as $symbol => $computedPrice) {
                if ($computedPrice === null || $computedPrice <= 0) {
                    continue;
                }

                TradingAsset::updateOrCreate(
                    [
                        'external_id' => $symbol,
                    ],
                    [
                        'name' => $this->symbolNames[$symbol] ?? $symbol,
                        'symbol' => $symbol,
                        'asset_class' => 'forex',
                        'price' => floatval($computedPrice),
                        'data_source' => 'open.er-api',
                    ]
                );
                $count++;
            }

            if ($count > 0) {
                Log::info("Updated {$count} forex assets using open.er-api fallback.");
            }

            return $count;
        } catch (\Exception $e) {
            Log::error('Exchange API forex fallback exception: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Test the API connection. Returns true on success, error message on failure.
     */
    public function testConnection()
    {
        if (!$this->apiKey) {
            return 'API key is not configured.';
        }

        try {
            $response = Http::timeout(10)->get($this->baseUrl . '/quote', [
                'symbol' => 'AAPL',
                'apikey' => $this->apiKey,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['code']) && $data['code'] === 401) {
                    return 'Invalid API key.';
                }
                return true;
            }

            return 'HTTP ' . $response->status() . ': ' . $response->body();
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
