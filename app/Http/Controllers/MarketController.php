<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class MarketController extends Controller
{
    private const CACHE_KEY = 'indian_market_movers_v1';
    private const REFRESH_LOCK_KEY = 'indian_market_movers_refresh_lock';

    // Major liquid NIFTY 50 constituents (NSE symbols)
    private const NSE_STOCKS = [
        'RELIANCE.NS'   => 'Reliance Industries',
        'TCS.NS'        => 'Tata Consultancy Services',
        'HDFCBANK.NS'   => 'HDFC Bank',
        'ICICIBANK.NS'  => 'ICICI Bank',
        'INFY.NS'       => 'Infosys',
        'BHARTIARTL.NS' => 'Bharti Airtel',
        'SBIN.NS'       => 'State Bank of India',
        'ITC.NS'        => 'ITC Ltd',
        'LT.NS'         => 'Larsen & Toubro',
        'HINDUNILVR.NS' => 'Hindustan Unilever',
        'KOTAKBANK.NS'  => 'Kotak Mahindra Bank',
        'AXISBANK.NS'   => 'Axis Bank',
        'BAJFINANCE.NS' => 'Bajaj Finance',
        'MARUTI.NS'     => 'Maruti Suzuki',
        'SUNPHARMA.NS'  => 'Sun Pharma',
        'TITAN.NS'      => 'Titan Company',
        'NTPC.NS'       => 'NTPC Ltd',
        'ULTRACEMCO.NS' => 'UltraTech Cement',
        'WIPRO.NS'      => 'Wipro',
        'HCLTECH.NS'    => 'HCL Technologies',
        'M&M.NS'        => 'Mahindra & Mahindra',
        'POWERGRID.NS'  => 'Power Grid Corp',
        'ONGC.NS'       => 'ONGC',
        'COALINDIA.NS'  => 'Coal India',
        'ADANIENT.NS'   => 'Adani Enterprises',
        'ADANIPORTS.NS' => 'Adani Ports',
        'ASIANPAINT.NS' => 'Asian Paints',
        'TATASTEEL.NS'  => 'Tata Steel',
        'BAJAJFINSV.NS' => 'Bajaj Finserv',
        'TECHM.NS'      => 'Tech Mahindra',
        'JSWSTEEL.NS'   => 'JSW Steel',
        'CIPLA.NS'      => 'Cipla',
        'DRREDDY.NS'    => 'Dr. Reddy\'s Labs',
        'TRENT.NS'      => 'Trent Ltd',
        'BEL.NS'        => 'Bharat Electronics',
        'NESTLEIND.NS'  => 'Nestle India',
    ];

    public function index()
    {
        return view('market');
    }

    public function data(Request $request)
    {
        $store = Cache::store('file');

        // Allow manual refresh at most once per 45 seconds to avoid API throttling
        if ($request->boolean('refresh') && !$store->has(self::REFRESH_LOCK_KEY)) {
            $store->forget(self::CACHE_KEY);
            $store->put(self::REFRESH_LOCK_KEY, true, 45);
        }

        $payload = $store->remember(self::CACHE_KEY, 300, function () {
            return $this->fetchMarketMovers();
        });

        if (empty($payload['gainers']) && empty($payload['losers'])) {
            $store->forget(self::CACHE_KEY);

            return response()->json([
                'success' => false,
                'message' => 'Unable to fetch market data right now. Please try refreshing again shortly.',
            ], 503);
        }

        return response()->json([
            'success' => true,
            'data'    => $payload,
        ]);
    }

    private function fetchMarketMovers(): array
    {
        $headers = [
            'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36',
            'Accept'     => 'application/json',
        ];

        $allSymbols = array_merge(['^NSEI', '^BSESN'], array_keys(self::NSE_STOCKS));
        $chunks = array_chunk($allSymbols, 15);
        $quotes = [];

        foreach ($chunks as $chunk) {
            $responses = Http::pool(function (Pool $pool) use ($chunk, $headers) {
                foreach ($chunk as $symbol) {
                    $encoded = rawurlencode($symbol);
                    $pool->as($symbol)
                        ->withHeaders($headers)
                        ->timeout(8)
                        ->get("https://query1.finance.yahoo.com/v8/finance/chart/{$encoded}?interval=1d&range=1d");
                }
            });

            foreach ($responses as $symbol => $res) {
                if (!$res instanceof Response || !$res->successful()) {
                    continue;
                }

                $meta = data_get($res->json(), 'chart.result.0.meta');
                if (!$meta || !isset($meta['regularMarketPrice'])) {
                    continue;
                }

                $price = (float) $meta['regularMarketPrice'];
                $prevClose = (float) ($meta['chartPreviousClose'] ?? $meta['previousClose'] ?? 0);

                if ($price <= 0 || $prevClose <= 0) {
                    continue;
                }

                $change = round($price - $prevClose, 2);
                $changePct = round(($change / $prevClose) * 100, 2);

                $quotes[$symbol] = [
                    'symbol'         => str_replace('.NS', '', $symbol),
                    'name'           => self::NSE_STOCKS[$symbol] ?? ($meta['shortName'] ?? $symbol),
                    'price'          => round($price, 2),
                    'prev_close'     => round($prevClose, 2),
                    'change'         => $change,
                    'change_percent' => $changePct,
                    'day_high'       => isset($meta['regularMarketDayHigh']) ? round((float) $meta['regularMarketDayHigh'], 2) : null,
                    'day_low'        => isset($meta['regularMarketDayLow']) ? round((float) $meta['regularMarketDayLow'], 2) : null,
                ];
            }
        }

        $indices = [
            'nifty'  => $quotes['^NSEI'] ?? null,
            'sensex' => $quotes['^BSESN'] ?? null,
        ];

        unset($quotes['^NSEI'], $quotes['^BSESN']);
        $stocks = array_values($quotes);

        $gainers = array_values(array_filter($stocks, fn ($s) => $s['change_percent'] > 0));
        usort($gainers, fn ($a, $b) => $b['change_percent'] <=> $a['change_percent']);

        $losers = array_values(array_filter($stocks, fn ($s) => $s['change_percent'] < 0));
        usort($losers, fn ($a, $b) => $a['change_percent'] <=> $b['change_percent']);

        return [
            'indices'    => $indices,
            'gainers'    => array_slice($gainers, 0, 10),
            'losers'     => array_slice($losers, 0, 10),
            'total_read' => count($stocks),
            'updated_at' => now('Asia/Kolkata')->format('d M Y, h:i A') . ' IST',
        ];
    }
}