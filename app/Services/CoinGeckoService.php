<?php

namespace App\Services;

use App\Models\TradingAsset;
use App\Models\SettingsCont;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CoinGeckoService
{
    protected $apiKey;
    protected $baseUrl = 'https://api.coingecko.com/api/v3';

    /**
     * Map of Binance USDT symbols to CoinGecko coin metadata.
     */
    protected array $binanceSymbolMap = [
        'BTCUSDT'  => ['id' => 'bitcoin', 'name' => 'Bitcoin', 'symbol' => 'BTC', 'logo' => 'https://assets.coingecko.com/coins/images/1/large/bitcoin.png'],
        'ETHUSDT'  => ['id' => 'ethereum', 'name' => 'Ethereum', 'symbol' => 'ETH', 'logo' => 'https://assets.coingecko.com/coins/images/279/large/ethereum.png'],
        'SOLUSDT'  => ['id' => 'solana', 'name' => 'Solana', 'symbol' => 'SOL', 'logo' => 'https://assets.coingecko.com/coins/images/4128/large/solana.png'],
        'BNBUSDT'  => ['id' => 'binancecoin', 'name' => 'BNB', 'symbol' => 'BNB', 'logo' => 'https://assets.coingecko.com/coins/images/825/large/bnb-icon2_2x.png'],
        'XRPUSDT'  => ['id' => 'ripple', 'name' => 'XRP', 'symbol' => 'XRP', 'logo' => 'https://assets.coingecko.com/coins/images/44/large/xrp-symbol-white-128.png'],
        'ADAUSDT'  => ['id' => 'cardano', 'name' => 'Cardano', 'symbol' => 'ADA', 'logo' => 'https://assets.coingecko.com/coins/images/975/large/cardano.png'],
        'DOGEUSDT' => ['id' => 'dogecoin', 'name' => 'Dogecoin', 'symbol' => 'DOGE', 'logo' => 'https://assets.coingecko.com/coins/images/5/large/dogecoin.png'],
        'DOTUSDT'  => ['id' => 'polkadot', 'name' => 'Polkadot', 'symbol' => 'DOT', 'logo' => 'https://assets.coingecko.com/coins/images/12171/large/polkadot.png'],
        'AVAXUSDT' => ['id' => 'avalanche-2', 'name' => 'Avalanche', 'symbol' => 'AVAX', 'logo' => 'https://assets.coingecko.com/coins/images/12559/large/Avalanche_Circle_RedWhite_Trans.png'],
        'LINKUSDT' => ['id' => 'chainlink', 'name' => 'Chainlink', 'symbol' => 'LINK', 'logo' => 'https://assets.coingecko.com/coins/images/877/large/chainlink-new-logo.png'],
        'LTCUSDT'  => ['id' => 'litecoin', 'name' => 'Litecoin', 'symbol' => 'LTC', 'logo' => 'https://assets.coingecko.com/coins/images/2/large/litecoin.png'],
        'MATICUSDT' => ['id' => 'polygon-ecosystem-token', 'name' => 'Polygon', 'symbol' => 'MATIC', 'logo' => 'https://assets.coingecko.com/coins/images/4713/large/polygon.png'],
        'SHIBUSDT' => ['id' => 'shiba-inu', 'name' => 'Shiba Inu', 'symbol' => 'SHIB', 'logo' => 'https://assets.coingecko.com/coins/images/11939/large/shiba.png'],
        'NEARUSDT' => ['id' => 'near', 'name' => 'NEAR Protocol', 'symbol' => 'NEAR', 'logo' => 'https://assets.coingecko.com/coins/images/10365/large/near.png'],
        'TRXUSDT'  => ['id' => 'tron', 'name' => 'TRON', 'symbol' => 'TRX', 'logo' => 'https://assets.coingecko.com/coins/images/1094/large/tron-logo.png'],
        'UNIUSDT'  => ['id' => 'uniswap', 'name' => 'Uniswap', 'symbol' => 'UNI', 'logo' => 'https://assets.coingecko.com/coins/images/12504/large/uniswap-uni.png'],
        'PEPEUSDT' => ['id' => 'pepe', 'name' => 'Pepe', 'symbol' => 'PEPE', 'logo' => 'https://assets.coingecko.com/coins/images/29850/large/pepe-token.png'],
        'SUIUSDT'  => ['id' => 'sui', 'name' => 'Sui', 'symbol' => 'SUI', 'logo' => 'https://assets.coingecko.com/coins/images/26375/large/sui-ocean-square.png'],
        'APTUSDT'  => ['id' => 'aptos', 'name' => 'Aptos', 'symbol' => 'APT', 'logo' => 'https://assets.coingecko.com/coins/images/26455/large/aptos_mark_BLK.png'],
        'BCHUSDT'  => ['id' => 'bitcoin-cash', 'name' => 'Bitcoin Cash', 'symbol' => 'BCH', 'logo' => 'https://assets.coingecko.com/coins/images/780/large/bitcoin-cash-circle.png'],
        'XLMUSDT'  => ['id' => 'stellar', 'name' => 'Stellar', 'symbol' => 'XLM', 'logo' => 'https://assets.coingecko.com/coins/images/100/large/Stellar_lumens.png'],
        'XMRUSDT'  => ['id' => 'monero', 'name' => 'Monero', 'symbol' => 'XMR', 'logo' => 'https://assets.coingecko.com/coins/images/69/large/monero-symbol-on-white-480.png'],
        'ETCUSDT'  => ['id' => 'ethereum-classic', 'name' => 'Ethereum Classic', 'symbol' => 'ETC', 'logo' => 'https://assets.coingecko.com/coins/images/453/large/ethereum-classic-logo.png'],
        'FILUSDT'  => ['id' => 'filecoin', 'name' => 'Filecoin', 'symbol' => 'FIL', 'logo' => 'https://assets.coingecko.com/coins/images/12817/large/filecoin.png'],
        'INJUSDT'  => ['id' => 'injective-protocol', 'name' => 'Injective', 'symbol' => 'INJ', 'logo' => 'https://assets.coingecko.com/coins/images/12882/large/Secondary_Symbol.png'],
        'FETUSDT'  => ['id' => 'artificial-superintelligence-alliance', 'name' => 'Fetch.ai', 'symbol' => 'FET', 'logo' => 'https://assets.coingecko.com/coins/images/5681/large/Fetch.jpg'],
        'TAOUSDT'  => ['id' => 'bittensor', 'name' => 'Bittensor', 'symbol' => 'TAO', 'logo' => 'https://assets.coingecko.com/coins/images/29307/large/tao.png'],
        'TIAUSDT'  => ['id' => 'celestia', 'name' => 'Celestia', 'symbol' => 'TIA', 'logo' => 'https://assets.coingecko.com/coins/images/31967/large/celestia.png'],
        'SEIUSDT'  => ['id' => 'sei-network', 'name' => 'Sei', 'symbol' => 'SEI', 'logo' => 'https://assets.coingecko.com/coins/images/31247/large/sei.png'],
        'STXUSDT'  => ['id' => 'blockstack', 'name' => 'Stacks', 'symbol' => 'STX', 'logo' => 'https://assets.coingecko.com/coins/images/2069/large/Stacks_logo_full_color.png'],
        'AAVEUSDT' => ['id' => 'aave', 'name' => 'Aave', 'symbol' => 'AAVE', 'logo' => 'https://assets.coingecko.com/coins/images/12645/large/AAVE.png'],
        'ICPUSDT'  => ['id' => 'internet-computer', 'name' => 'Internet Computer', 'symbol' => 'ICP', 'logo' => 'https://assets.coingecko.com/coins/images/14495/large/Internet_Computer_logo.png'],
        'RUNEUSDT' => ['id' => 'thorchain', 'name' => 'THORChain', 'symbol' => 'RUNE', 'logo' => 'https://assets.coingecko.com/coins/images/6595/large/RUNE.png'],
        'BONKUSDT' => ['id' => 'bonk', 'name' => 'Bonk', 'symbol' => 'BONK', 'logo' => 'https://assets.coingecko.com/coins/images/28600/large/bonk.jpg'],
        'WIFUSDT'  => ['id' => 'dogwifhat', 'name' => 'dogwifhat', 'symbol' => 'WIF', 'logo' => 'https://assets.coingecko.com/coins/images/33566/large/dogwifhat.jpg'],
        'FLOKIUSDT' => ['id' => 'floki', 'name' => 'FLOKI', 'symbol' => 'FLOKI', 'logo' => 'https://assets.coingecko.com/coins/images/16746/large/FLOKI.png'],
    ];

    public function __construct()
    {
        $settings = SettingsCont::find(1);
        $this->apiKey = $settings->coingecko_api_key ?? null;
    }

    /**
     * Fetch and update crypto asset prices from CoinGecko, with automatic fallback to Binance / CoinLore.
     * Returns count of assets updated.
     */
    public function updatePrices(): int
    {
        // 1. Try CoinGecko primary source
        try {
            $headers = ['Accept' => 'application/json'];
            if ($this->apiKey) {
                $headers['x-cg-demo-key'] = $this->apiKey;
            }

            $response = Http::withHeaders($headers)
                ->timeout(15)
                ->get($this->baseUrl . '/coins/markets', [
                    'vs_currency' => 'usd',
                    'order' => 'market_cap_desc',
                    'per_page' => 35,
                    'page' => 1,
                    'sparkline' => 'false',
                ]);

            if ($response->successful()) {
                $coins = $response->json();
                $count = 0;

                foreach ($coins as $coin) {
                    TradingAsset::updateOrCreate(
                        [
                            'external_id' => $coin['id'],
                        ],
                        [
                            'name' => $coin['name'],
                            'symbol' => strtoupper($coin['symbol']),
                            'asset_class' => 'crypto',
                            'price' => $coin['current_price'] ?? 0,
                            'price_change_24h' => $coin['price_change_24h'] ?? null,
                            'price_change_pct_24h' => $coin['price_change_percentage_24h'] ?? null,
                            'high_24h' => $coin['high_24h'] ?? null,
                            'low_24h' => $coin['low_24h'] ?? null,
                            'volume_24h' => $coin['total_volume'] ?? null,
                            'market_cap' => $coin['market_cap'] ?? null,
                            'logo_url' => $coin['image'] ?? null,
                            'data_source' => 'coingecko',
                        ]
                    );
                    $count++;
                }

                return $count;
            }

            Log::warning("CoinGecko API returned HTTP {$response->status()} (likely rate limited). Falling back to Binance / CoinLore...");
        } catch (\Exception $e) {
            Log::warning('CoinGecko API exception: ' . $e->getMessage() . '. Falling back to Binance / CoinLore...');
        }

        // 2. Fallback to Binance Public API
        $binanceCount = $this->updatePricesFromBinance();
        if ($binanceCount > 0) {
            return $binanceCount;
        }

        // 3. Fallback to CoinLore API (unauthenticated free global public ticker)
        return $this->updatePricesFromCoinLore();
    }

    /**
     * Fallback price fetch using Binance Public 24hr Ticker API.
     */
    public function updatePricesFromBinance(): int
    {
        try {
            $endpoints = [
                'https://api.binance.com/api/v3/ticker/24hr',
                'https://data-api.binance.vision/api/v3/ticker/24hr',
            ];

            $tickers = null;
            foreach ($endpoints as $url) {
                $response = Http::timeout(5)->get($url);
                if ($response->successful()) {
                    $tickers = $response->json();
                    break;
                }
            }

            if (!$tickers || !is_array($tickers)) {
                return 0;
            }

            $count = 0;
            $tickerMap = [];
            foreach ($tickers as $ticker) {
                if (isset($ticker['symbol'])) {
                    $tickerMap[$ticker['symbol']] = $ticker;
                }
            }

            foreach ($this->binanceSymbolMap as $binanceSymbol => $meta) {
                if (!isset($tickerMap[$binanceSymbol])) {
                    continue;
                }

                $item = $tickerMap[$binanceSymbol];
                $price = floatval($item['lastPrice'] ?? 0);
                if ($price <= 0) {
                    continue;
                }

                TradingAsset::updateOrCreate(
                    [
                        'external_id' => $meta['id'],
                    ],
                    [
                        'name' => $meta['name'],
                        'symbol' => $meta['symbol'],
                        'asset_class' => 'crypto',
                        'price' => $price,
                        'price_change_24h' => floatval($item['priceChange'] ?? 0),
                        'price_change_pct_24h' => floatval($item['priceChangePercent'] ?? 0),
                        'high_24h' => floatval($item['highPrice'] ?? 0),
                        'low_24h' => floatval($item['lowPrice'] ?? 0),
                        'volume_24h' => floatval($item['quoteVolume'] ?? 0),
                        'market_cap' => null,
                        'logo_url' => $meta['logo'] ?? null,
                        'data_source' => 'binance',
                    ]
                );
                $count++;
            }

            if ($count > 0) {
                Log::info("Successfully updated {$count} crypto assets using Binance fallback API.");
            }

            return $count;
        } catch (\Exception $e) {
            Log::warning('Binance fallback API exception: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Fallback using free public CoinLore API.
     */
    public function updatePricesFromCoinLore(): int
    {
        try {
            $response = Http::timeout(10)->get('https://api.coinlore.net/api/tickers/', [
                'start' => 0,
                'limit' => 50,
            ]);

            if (!$response->successful()) {
                Log::error('CoinLore fallback API returned HTTP ' . $response->status());
                return 0;
            }

            $coins = $response->json()['data'] ?? [];
            $count = 0;

            foreach ($coins as $coin) {
                $price = floatval($coin['price_usd'] ?? 0);
                if ($price <= 0) {
                    continue;
                }

                $externalId = strtolower($coin['nameid'] ?? $coin['name']);

                TradingAsset::updateOrCreate(
                    [
                        'external_id' => $externalId,
                    ],
                    [
                        'name' => $coin['name'],
                        'symbol' => strtoupper($coin['symbol']),
                        'asset_class' => 'crypto',
                        'price' => $price,
                        'price_change_pct_24h' => isset($coin['percent_change_24h']) ? floatval($coin['percent_change_24h']) : null,
                        'volume_24h' => isset($coin['volume24']) ? floatval($coin['volume24']) : null,
                        'market_cap' => isset($coin['market_cap_usd']) ? floatval($coin['market_cap_usd']) : null,
                        'data_source' => 'coinlore',
                    ]
                );
                $count++;
            }

            if ($count > 0) {
                Log::info("Successfully updated {$count} crypto assets using CoinLore fallback API.");
            }

            return $count;
        } catch (\Exception $e) {
            Log::error('CoinLore fallback API exception: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Test the API connection. Returns true on success, error message on failure.
     */
    public function testConnection()
    {
        try {
            $headers = ['Accept' => 'application/json'];
            if ($this->apiKey) {
                $headers['x-cg-demo-key'] = $this->apiKey;
            }

            $response = Http::withHeaders($headers)
                ->timeout(10)
                ->get($this->baseUrl . '/ping');

            if ($response->successful()) {
                return true;
            }

            // CoinGecko rate limited / failing — test CoinLore fallback
            $fallbackTest = Http::timeout(5)->get('https://api.coinlore.net/api/tickers/?start=0&limit=1');
            if ($fallbackTest->successful()) {
                return true; // Fallback provider online
            }

            return 'HTTP ' . $response->status() . ': CoinGecko rate-limited. Fallback active.';
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Fetch the current USD price of a cryptocurrency.
     * Defaults to Ethereum. Returns null on failure.
     */
    public function getCryptoPrice(string $coinId = 'ethereum'): ?float
    {
        // 1. Try CoinGecko
        try {
            $headers = ['Accept' => 'application/json'];
            if ($this->apiKey) {
                $headers['x-cg-demo-key'] = $this->apiKey;
            }

            $response = Http::withHeaders($headers)
                ->timeout(10)
                ->get($this->baseUrl . '/simple/price', [
                    'ids'           => $coinId,
                    'vs_currencies' => 'usd',
                ]);

            if ($response->successful()) {
                $price = $response->json()[$coinId]['usd'] ?? null;
                if ($price) {
                    return floatval($price);
                }
            }
        } catch (\Exception $e) {
            Log::warning("CoinGecko single price fetch failed for {$coinId}: " . $e->getMessage());
        }

        // 2. Fallback to CoinLore
        try {
            $response = Http::timeout(5)->get('https://api.coinlore.net/api/tickers/', [
                'start' => 0,
                'limit' => 50,
            ]);

            if ($response->successful()) {
                $coins = $response->json()['data'] ?? [];
                foreach ($coins as $coin) {
                    if (strtolower($coin['nameid'] ?? '') === strtolower($coinId) || strtolower($coin['symbol'] ?? '') === strtolower($coinId)) {
                        return floatval($coin['price_usd']);
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error("CoinLore single price fetch failed for {$coinId}: " . $e->getMessage());
        }

        return null;
    }
}
